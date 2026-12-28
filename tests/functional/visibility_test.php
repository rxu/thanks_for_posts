<?php
/**
 *
 * Thanks For Posts.
 * Adds the ability to thank the author and to use per posts/topics/forum rating system based on the count of thanks.
 * An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace gfksx\thanksforposts\tests\functional;

require_once __DIR__ . '/base.php';

/**
 * @group functional
 */
class visibility_test extends thanksforposts_functional_test_case
{
	public function test_hidden_posts_are_filtered_by_visibility()
	{
		$this->get_db();

		$author_id = $this->create_registered_user('vis_author', true);
		$ok_giver_id = $this->create_registered_user('vis_ok');
		$hidden_giver_id = $this->create_registered_user('vis_hidden', true);
		$this->create_registered_user('vis_reader');

		$visible_title = 'Visible thanks topic ' . uniqid('', true);
		$deleted_subject = 'Deleted thanks post ' . uniqid('', true);
		$unapproved_subject = 'Unapproved thanks post ' . uniqid('', true);
		$hidden_topic_title = 'Deleted thanks topic ' . uniqid('', true);

		$this->login('vis_author');
		$topic = $this->create_topic(2, $visible_title, 'Visible thanks body');
		$deleted_reply = $this->create_post(2, $topic['topic_id'], $deleted_subject, 'Deleted thanks body');
		$unapproved_reply = $this->create_post(2, $topic['topic_id'], $unapproved_subject, 'Unapproved thanks body');
		$hidden_topic = $this->create_topic(2, $hidden_topic_title, 'Deleted topic body');
		$this->logout();

		$this->db->sql_query('UPDATE ' . POSTS_TABLE . ' SET post_visibility = ' . ITEM_DELETED . ' WHERE post_id = ' . (int) $deleted_reply['post_id']);
		$this->db->sql_query('UPDATE ' . POSTS_TABLE . ' SET post_visibility = ' . ITEM_UNAPPROVED . ' WHERE post_id = ' . (int) $unapproved_reply['post_id']);
		$this->db->sql_query('UPDATE ' . TOPICS_TABLE . ' SET topic_visibility = ' . ITEM_DELETED . ' WHERE topic_id = ' . (int) $hidden_topic['topic_id']);
		$this->db->sql_query('UPDATE ' . POSTS_TABLE . ' SET post_visibility = ' . ITEM_DELETED . ' WHERE post_id = ' . (int) $hidden_topic['post_id']);
		$this->purge_cache();

		$this->insert_thanks((int) $topic['post_id'], (int) $topic['topic_id'], 2, $author_id, $ok_giver_id);
		$this->purge_cache();

		$old_modal = $this->get_config_value('thanks_list_modal');
		$old_profile_view = $this->get_config_value('thanks_profilelist_view');
		$old_topics_per_page = $this->get_config_value('topics_per_page');
		$rating_config = $this->save_rating_config();

		try
		{
			$this->set_config_value('topics_per_page', 100);
			$this->enable_ratings();

			$this->login('vis_reader');
			$toplist_titles = [];
			foreach (['post', 'topic', 'forum'] as $mode)
			{
				$toplist_titles[$mode] = $this->get_toplist_title($mode);
			}

			$this->insert_thanks((int) $deleted_reply['post_id'], (int) $topic['topic_id'], 2, $author_id, $hidden_giver_id);
			$this->insert_thanks((int) $unapproved_reply['post_id'], (int) $topic['topic_id'], 2, $author_id, $hidden_giver_id);
			$this->insert_thanks((int) $hidden_topic['post_id'], (int) $hidden_topic['topic_id'], 2, $author_id, $hidden_giver_id);

			$this->purge_cache();

			// Hidden thanks must not affect the toplist totals (pagination counts).
			foreach (['post', 'topic', 'forum'] as $mode)
			{
				$this->assertSame($toplist_titles[$mode], $this->get_toplist_title($mode));
			}

			// Guests get the login form instead of any thanks content.
			$this->logout();
			foreach ([
				'app.php/thankslist/post/' . (int) $topic['post_id'],
				'app.php/thankslist/post/' . (int) $unapproved_reply['post_id'],
				'app.php/thankslist/profile/' . $author_id . '/false',
				'app.php/thankslist/givens/' . $author_id . '/false',
				'app.php/toplist?mode=post',
			] as $url)
			{
				$crawler = self::request('GET', $url);
				$this->assertGreaterThan(0, $crawler->filter('input[name="username"]')->count());
				$html = $crawler->filter('html')->text();
				$this->assertStringNotContainsString($visible_title, $html);
				$this->assertStringNotContainsString($deleted_subject, $html);
				$this->assertStringNotContainsString($unapproved_subject, $html);
				$this->assertStringNotContainsString($hidden_topic_title, $html);
			}

			$this->login('vis_reader');

			$crawler = self::request('GET', 'app.php/thankslist/post/' . (int) $topic['post_id']);
			$this->assertStringContainsString($visible_title, $crawler->filter('html')->text());

			foreach ([$deleted_reply['post_id'], $unapproved_reply['post_id'], $hidden_topic['post_id']] as $hidden_post_id)
			{
				$crawler = self::request('GET', 'app.php/thankslist/post/' . (int) $hidden_post_id);
				$this->assertContainsLang('THANKS_POST_NOT_FOUND', $crawler->filter('html')->text());
			}

			$data = $this->request_profile_data($author_id, false);
			$this->assertSame(1, (int) $data['total']);
			$this->assertStringContainsString('vis_ok', $data['html']);
			$this->assertStringNotContainsString('vis_hidden', $data['html']);

			$this->assertSame(0, (int) $this->request_profile_data($hidden_giver_id, true)['total']);
			$this->assertSame(1, (int) $this->request_profile_data($ok_giver_id, true)['total']);

			$crawler = self::request('GET', 'app.php/thankslist/givens/' . $author_id . '/false');
			$this->assertSame(1, $crawler->filter('div[class*="search post"]')->count());
			$this->assertStringContainsString('Search found 1 match', $crawler->filter('h2')->text());
			$search_html = $crawler->filter('html')->text();
			$this->assertStringContainsString($visible_title, $search_html);
			$this->assertStringNotContainsString($deleted_subject, $search_html);
			$this->assertStringNotContainsString($unapproved_subject, $search_html);
			$this->assertStringNotContainsString($hidden_topic_title, $search_html);

			$crawler = self::request('GET', 'app.php/thankslist/givens/' . $ok_giver_id . '/true');
			$this->assertSame(1, $crawler->filter('div[class*="search post"]')->count());
			$this->assertStringContainsString('Search found 1 match', $crawler->filter('h2')->text());

			$crawler = self::request('GET', 'app.php/thankslist/givens/' . $hidden_giver_id . '/true');
			$this->assertSame(0, $crawler->filter('div[class*="search post"]')->count());

			$crawler = self::request('GET', 'app.php/toplist?mode=post');
			$toplist_html = $crawler->filter('html')->text();
			$this->assertStringContainsString($visible_title, $toplist_html);
			$this->assertStringNotContainsString($deleted_subject, $toplist_html);
			$this->assertStringNotContainsString($unapproved_subject, $toplist_html);
			$this->assertStringNotContainsString($hidden_topic_title, $toplist_html);

			$crawler = self::request('GET', 'app.php/toplist?mode=topic');
			$toplist_html = $crawler->filter('html')->text();
			$this->assertStringContainsString($visible_title, $toplist_html);
			$this->assertStringNotContainsString($hidden_topic_title, $toplist_html);

			$this->set_config_value('thanks_list_modal', 0);
			$this->set_config_value('thanks_profilelist_view', 1);

			$crawler = self::request('GET', 'memberlist.php?mode=viewprofile&u=' . $author_id);
			$received = $crawler->filter('#show_thanked');
			$this->assertCount(1, $received);
			$this->assertStringContainsString('vis_ok', $received->text());
			$this->assertStringNotContainsString('vis_hidden', $received->text());

			$crawler = self::request('GET', 'memberlist.php?mode=viewprofile&u=' . $hidden_giver_id);
			$this->assertCount(0, $crawler->filter('#show_thanks'));

			$this->set_config_value('thanks_list_modal', $old_modal);
			$this->set_config_value('thanks_profilelist_view', $old_profile_view);

			$this->logout();
			$this->login();

			$data = $this->request_profile_data($author_id, false);
			$this->assertSame(4, (int) $data['total']);
			$this->assertStringContainsString('vis_ok', $data['html']);
			$this->assertStringContainsString('vis_hidden', $data['html']);

			$hidden_posts = [
				$deleted_reply['post_id']		=> $deleted_subject,
				$unapproved_reply['post_id']	=> $unapproved_subject,
				$hidden_topic['post_id']		=> $hidden_topic_title,
			];
			foreach ($hidden_posts as $hidden_post_id => $hidden_subject)
			{
				$crawler = self::request('GET', 'app.php/thankslist/post/' . (int) $hidden_post_id);
				$post_html = $crawler->filter('html')->text();
				$this->assertNotContainsLang('THANKS_POST_NOT_FOUND', $post_html);
				$this->assertStringContainsString($hidden_subject, $post_html);
			}

			$crawler = self::request('GET', 'app.php/toplist?mode=post');
			$toplist_html = $crawler->filter('html')->text();
			$this->assertStringContainsString($deleted_subject, $toplist_html);
			$this->assertStringContainsString($unapproved_subject, $toplist_html);
			$this->assertStringContainsString($hidden_topic_title, $toplist_html);

			$crawler = self::request('GET', 'app.php/toplist?mode=topic');
			$this->assertStringContainsString($hidden_topic_title, $crawler->filter('html')->text());
		}
		finally
		{
			$this->set_config_value('thanks_list_modal', $old_modal);
			$this->set_config_value('thanks_profilelist_view', $old_profile_view);
			$this->set_config_value('topics_per_page', $old_topics_per_page);
			$this->restore_rating_config($rating_config);
		}
	}

	public function test_password_protected_forum_requires_password()
	{
		$this->get_db();

		$author_id = $this->create_registered_user('vis_pw_author', true);
		$giver_id = $this->create_registered_user('vis_pw_giver');
		$this->create_registered_user('vis_pw_reader');

		$title = 'Password forum thanks topic ' . uniqid('', true);

		$this->login('vis_pw_author');
		$topic = $this->create_topic(2, $title, 'Password forum body');
		$this->logout();

		$this->insert_thanks((int) $topic['post_id'], (int) $topic['topic_id'], 2, $author_id, $giver_id);

		$old_password = $this->get_forum_password(2);
		$rating_config = $this->save_rating_config();
		$password_hash = $this->get_passwords_manager()->hash('vispass');

		try
		{
			$this->db->sql_query('UPDATE ' . FORUMS_TABLE . " SET forum_password = '" . $this->db->sql_escape($password_hash) . "' WHERE forum_id = 2");
			$this->purge_cache();
			$this->enable_ratings();

			$this->login('vis_pw_reader');

			$crawler = self::request('GET', 'app.php/thankslist/post/' . (int) $topic['post_id']);
			$this->assertContainsLang('THANKS_POST_NOT_FOUND', $crawler->filter('html')->text());

			$data = $this->request_profile_data($author_id, false);
			$this->assertSame(0, (int) $data['total']);
			$this->assertStringNotContainsString('vis_pw_giver', $data['html']);

			$crawler = self::request('GET', 'memberlist.php?mode=viewprofile&u=' . $author_id);
			$this->assertCount(0, $crawler->filter('dd.thanks-profile-stats'));

			foreach (['post', 'topic', 'forum'] as $mode)
			{
				$crawler = self::request('GET', 'app.php/toplist?mode=' . $mode);
				$this->assertStringNotContainsString($title, $crawler->filter('html')->text());
			}

			// Entering the forum password unlocks the forum for the current session.
			$crawler = self::request('GET', "viewforum.php?f=2&password=vispass&sid={$this->sid}");
			$this->assertNotContainsLang('WRONG_PASSWORD', $crawler->filter('html')->text());

			$crawler = self::request('GET', 'app.php/thankslist/post/' . (int) $topic['post_id']);
			$this->assertStringContainsString($title, $crawler->filter('html')->text());

			$data = $this->request_profile_data($author_id, false);
			$this->assertSame(1, (int) $data['total']);
			$this->assertStringContainsString('vis_pw_giver', $data['html']);

			$crawler = self::request('GET', 'memberlist.php?mode=viewprofile&u=' . $author_id);
			$this->assertCount(1, $crawler->filter('dd.thanks-profile-stats'));

			$crawler = self::request('GET', 'app.php/toplist?mode=post');
			$this->assertStringContainsString($title, $crawler->filter('html')->text());
		}
		finally
		{
			$this->restore_rating_config($rating_config);
			$this->db->sql_query('UPDATE ' . FORUMS_TABLE . " SET forum_password = '" . $this->db->sql_escape($old_password) . "' WHERE forum_id = 2");
			$this->db->sql_query('DELETE FROM ' . FORUMS_ACCESS_TABLE . ' WHERE forum_id = 2');
			$this->purge_cache();
		}
	}

	public function test_forum_without_read_permission_is_hidden()
	{
		$this->get_db();

		$author_id = $this->create_registered_user('vis_nr_author', true);
		$giver_id = $this->create_registered_user('vis_nr_giver');
		$reader_id = $this->create_registered_user('vis_nr_reader');

		$title = 'No read forum thanks topic ' . uniqid('', true);

		$this->login('vis_nr_author');
		$topic = $this->create_topic(2, $title, 'No read forum body');
		$this->logout();

		$this->insert_thanks((int) $topic['post_id'], (int) $topic['topic_id'], 2, $author_id, $giver_id);

		$option_id = $this->get_acl_option_id('f_read');
		$sql = 'INSERT INTO ' . ACL_USERS_TABLE . ' (user_id, forum_id, auth_option_id, auth_setting)
			VALUES (' . $reader_id . ', 2, ' . $option_id . ', 0)';
		$this->db->sql_query($sql);
		$this->clear_user_permissions($reader_id);
		$this->purge_cache();

		$rating_config = $this->save_rating_config();

		try
		{
			$this->enable_ratings();
			$this->login('vis_nr_reader');

			$crawler = self::request('GET', 'app.php/thankslist/post/' . (int) $topic['post_id']);
			$this->assertContainsLang('THANKS_POST_NOT_FOUND', $crawler->filter('html')->text());

			$data = $this->request_profile_data($author_id, false);
			$this->assertSame(0, (int) $data['total']);
			$this->assertStringNotContainsString('vis_nr_giver', $data['html']);

			$crawler = self::request('GET', 'memberlist.php?mode=viewprofile&u=' . $author_id);
			$this->assertCount(0, $crawler->filter('dd.thanks-profile-stats'));

			foreach (['post', 'topic', 'forum'] as $mode)
			{
				$crawler = self::request('GET', 'app.php/toplist?mode=' . $mode);
				$this->assertStringNotContainsString($title, $crawler->filter('html')->text());
			}
		}
		finally
		{
			$this->restore_rating_config($rating_config);
			$sql = 'DELETE FROM ' . ACL_USERS_TABLE . '
				WHERE user_id = ' . $reader_id . ' AND forum_id = 2 AND auth_option_id = ' . $option_id;
			$this->db->sql_query($sql);
			$this->clear_user_permissions($reader_id);
			$this->purge_cache();
		}
	}

	public function test_orphan_thanks_rows_are_ignored()
	{
		$this->get_db();

		$author_id = $this->create_registered_user('vis_orphan_author', true);
		$giver_id = $this->create_registered_user('vis_orphan_giver');

		$this->login('vis_orphan_author');
		$title = 'Orphan check topic ' . uniqid('', true);
		$topic = $this->create_topic(2, $title, 'Orphan check body');
		$this->insert_thanks((int) $topic['post_id'], (int) $topic['topic_id'], 2, $author_id, $giver_id);

		$orphan_post_id = (int) $this->get_max_id(POSTS_TABLE, 'post_id') + 100000;
		$orphan_topic_id = (int) $this->get_max_id(TOPICS_TABLE, 'topic_id') + 100000;
		$orphan_forum_id = (int) $this->get_max_id(FORUMS_TABLE, 'forum_id') + 100000;

		$rating_config = $this->save_rating_config();

		try
		{
			$this->enable_ratings();

			$title_before = [];
			foreach (['post', 'topic', 'forum'] as $mode)
			{
				$title_before[$mode] = $this->get_toplist_title($mode);
			}
			$profile_before = (int) $this->request_profile_data($author_id, false)['total'];
			$givens_before = $this->get_givens_result_count($author_id, false);

			$this->insert_thanks($orphan_post_id, $orphan_topic_id, $orphan_forum_id, $author_id, $giver_id);
			$this->purge_cache();

			foreach (['post', 'topic', 'forum'] as $mode)
			{
				$this->assertSame($title_before[$mode], $this->get_toplist_title($mode));
			}
			$this->assertSame($profile_before, (int) $this->request_profile_data($author_id, false)['total']);
			$this->assertSame($givens_before, $this->get_givens_result_count($author_id, false));

			foreach (['post', 'topic', 'forum'] as $mode)
			{
				$crawler = self::request('GET', 'app.php/toplist?mode=' . $mode);
				$html = $crawler->filter('html')->text();
				$this->assertStringNotContainsString('Undefined array key', $html);
				$this->assertStringNotContainsString('Warning:', $html);
			}
		}
		finally
		{
			$this->restore_rating_config($rating_config);
			$this->db->sql_query('DELETE FROM phpbb_thanks WHERE post_id = ' . $orphan_post_id);
			$this->purge_cache();
		}
	}

	public function test_deleted_user_thanks_rows_are_ignored_by_live_aggregates()
	{
		$this->get_db();

		$prefix = 'vd' . substr(uniqid(), -6);
		$author_name = $prefix . 'a';
		$giver_name = $prefix . 'g';
		$reader_name = $prefix . 'r';
		$title = 'Deleted user thanks topic ' . uniqid('', true);

		$author_id = $this->create_registered_user($author_name);
		$giver_id = $this->create_registered_user($giver_name);
		$this->create_registered_user($reader_name);

		$topic_id = 0;
		$post_ids = [];
		$saved_config = [];
		$config_names = [
			'thanks_show_count',
			'thanks_counters_view',
			'thanks_profilelist_view',
			'thanks_list_modal',
			'thanks_top_number',
			'topics_per_page',
		];
		$old_flood_interval = $this->get_config_value('flood_interval');
		$rating_config = $this->save_rating_config();

		try
		{
			foreach ($config_names as $config_name)
			{
				$saved_config[$config_name] = $this->get_config_value($config_name);
			}

			$this->set_config_value('flood_interval', 0);
			$this->login($author_name);
			$topic = $this->create_topic(2, $title, 'Deleted user thanks body');
			$topic_id = (int) $topic['topic_id'];
			$post_ids[] = (int) $topic['post_id'];
			$reply = $this->create_post(2, $topic_id, 'Re: ' . $title, 'Deleted user thanks reply body');
			$post_ids[] = (int) $reply['post_id'];
			$this->logout();

			$this->insert_thanks((int) $topic['post_id'], $topic_id, 2, $author_id, $giver_id);

			$this->set_config_value('thanks_show_count', 1);
			$this->set_config_value('thanks_counters_view', 1);
			$this->set_config_value('thanks_profilelist_view', 1);
			$this->set_config_value('thanks_list_modal', 1);
			$this->set_config_value('thanks_top_number', 100);
			$this->set_config_value('topics_per_page', 100);
			$this->enable_ratings();
			$this->purge_cache();

			$this->login($reader_name);
			$forum_name = $this->get_forum_name(2);
			$before = [
				'post'			=> $this->get_toplists_row('post', $title),
				'topic'			=> $this->get_toplists_row('topic', $title),
				'forum'			=> $this->get_toplists_row('forum', $forum_name),
				'viewforum'		=> $this->get_viewforum_topic_rating($title),
				'index_forum'	=> $this->get_index_forum_rating($forum_name),
			];
			$this->assertNotNull($before['post']);
			$this->assertNotNull($before['topic']);
			$this->assertNotNull($before['forum']);
			$this->assertSame(1, $before['post']['count']);
			$this->assertSame(1, $before['topic']['count']);
			$this->assertNotNull($before['viewforum']);
			$this->assertNotNull($before['index_forum']);

			$missing_user_id = (int) $this->get_max_id(USERS_TABLE, 'user_id') + 100000;
			for ($i = 0; $i < 3; $i++)
			{
				$this->insert_thanks((int) $topic['post_id'], $topic_id, 2, $author_id, $missing_user_id + $i);
			}
			$this->insert_thanks((int) $reply['post_id'], $topic_id, 2, $author_id, $missing_user_id + 10);
			// The poster of this row no longer exists; the giver still does.
			$this->insert_thanks((int) $reply['post_id'], $topic_id, 2, $missing_user_id, $giver_id);
			$this->purge_cache();

			$after = [
				'post'			=> $this->get_toplists_row('post', $title),
				'topic'			=> $this->get_toplists_row('topic', $title),
				'forum'			=> $this->get_toplists_row('forum', $forum_name),
				'viewforum'		=> $this->get_viewforum_topic_rating($title),
				'index_forum'	=> $this->get_index_forum_rating($forum_name),
			];
			$this->assertSame($before['post'], $after['post']);
			$this->assertSame($before['topic'], $after['topic']);
			$this->assertSame($before['forum'], $after['forum']);
			$this->assertSame($before['viewforum'], $after['viewforum']);
			$this->assertSame($before['index_forum'], $after['index_forum']);

			$this->assertSame(1, (int) $this->request_profile_data($author_id, false)['total']);
			$this->assertSame(1, (int) $this->request_profile_data($giver_id, true)['total']);

			$crawler = self::request('GET', 'memberlist.php?mode=viewprofile&u=' . (int) $author_id);
			$profile_stats = $crawler->filter('dd.thanks-profile-stats');
			$this->assertCount(1, $profile_stats);
			$this->assertStringContainsString('1 time', $profile_stats->text());

			$crawler = self::request('GET', 'viewtopic.php?f=2&t=' . (int) $topic_id . '&p=' . (int) $topic['post_id']);
			$this->assertStringContainsString('1 time', $crawler->filter('dd[data-user-receive-id="' . (int) $author_id . '"]')->text());

			$crawler = self::request('GET', 'app.php/thankslist?top=100');
			$this->assertStringNotContainsString('Anonymous', $crawler->filter('table.table1 tbody')->text());
			$this->assertSame(['givens' => 0, 'received' => 1], $this->get_thankslist_counts($author_name));
			$this->assertSame(['givens' => 1, 'received' => 0], $this->get_thankslist_counts($giver_name));

			$crawler = self::request('GET', 'index.php');
			$toplist_text = $crawler->filter('.stat-block.thanks-list')->text();
			$this->assertStringContainsString($author_name . ' (1)', $toplist_text);
			$this->assertStringNotContainsString('Anonymous', $toplist_text);

			$this->assertSame(1, $this->get_givens_result_count($author_id, false));
			$this->assertSame(1, $this->get_givens_result_count($giver_id, true));

			$this->logout();
			$crawler = self::request('GET', 'viewtopic.php?f=2&t=' . (int) $topic_id);
			$badge = $crawler->filter('.thanks-badge[data-post-id="' . (int) $topic['post_id'] . '"]');
			$this->assertCount(1, $badge);
			$this->assertSame('1', trim($badge->text()));
		}
		finally
		{
			foreach ($saved_config as $config_name => $config_value)
			{
				$this->set_config_value($config_name, $config_value);
			}
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->restore_rating_config($rating_config);
			if (count($post_ids))
			{
				$this->db->sql_query('DELETE FROM phpbb_thanks WHERE ' . $this->db->sql_in_set('post_id', $post_ids));
			}
			if ($topic_id)
			{
				$this->db->sql_query('DELETE FROM ' . POSTS_TABLE . ' WHERE topic_id = ' . (int) $topic_id);
				$this->db->sql_query('DELETE FROM ' . TOPICS_TABLE . ' WHERE topic_id = ' . (int) $topic_id);
			}
			$this->purge_cache();
		}
	}

	public function test_hidden_and_orphan_thanks_do_not_affect_ratings_and_maxima()
	{
		$this->get_db();

		$prefix = 'vr' . substr(uniqid(), -6);
		$author_name = $prefix . 'a';
		$visible_giver_name = $prefix . 'vg';
		$reader_name = $prefix . 'r';
		$title = 'Visible rating topic ' . uniqid('', true);
		$hidden_topic_title = 'Hidden rating topic ' . uniqid('', true);

		$author_id = $this->create_registered_user($author_name);
		$visible_giver_id = $this->create_registered_user($visible_giver_name);
		$hidden_giver_ids = [];
		for ($i = 0; $i < 8; $i++)
		{
			$hidden_giver_ids[] = $this->create_registered_user($prefix . 'hg' . $i);
		}
		$this->create_registered_user($reader_name);

		$topic_id = 0;
		$hidden_topic_id = 0;
		$post_ids = [];
		$topic_ids = [];
		$hidden_reply_ids = [];
		$orphan_post_ids = [];
		$rating_config = $this->save_rating_config();
		$old_topics_per_page = $this->get_config_value('topics_per_page');
		$old_flood_interval = $this->get_config_value('flood_interval');

		try
		{
			$this->set_config_value('flood_interval', 0);
			$this->login($author_name);
			$topic = $this->create_topic(2, $title, 'Visible rating body');
			$topic_id = (int) $topic['topic_id'];
			$visible_post_id = (int) $topic['post_id'];
			$topic_ids[] = $topic_id;
			$post_ids[] = $visible_post_id;

			for ($i = 0; $i < 3; $i++)
			{
				$reply = $this->create_post(2, $topic_id, 'Re: ' . $title . ' ' . $i, 'Hidden rating body ' . $i);
				$hidden_reply_ids[] = (int) $reply['post_id'];
				$post_ids[] = (int) $reply['post_id'];
			}

			$hidden_topic = $this->create_topic(2, $hidden_topic_title, 'Hidden topic rating body');
			$hidden_topic_id = (int) $hidden_topic['topic_id'];
			$hidden_topic_post_id = (int) $hidden_topic['post_id'];
			$topic_ids[] = $hidden_topic_id;
			$post_ids[] = $hidden_topic_post_id;
			$this->logout();

			$this->db->sql_query('UPDATE ' . POSTS_TABLE . ' SET post_visibility = ' . ITEM_DELETED . '
				WHERE ' . $this->db->sql_in_set('post_id', [$hidden_reply_ids[0], $hidden_reply_ids[1]]));
			$this->db->sql_query('UPDATE ' . POSTS_TABLE . ' SET post_visibility = ' . ITEM_UNAPPROVED . '
				WHERE post_id = ' . (int) $hidden_reply_ids[2]);
			$this->db->sql_query('UPDATE ' . TOPICS_TABLE . ' SET topic_visibility = ' . ITEM_DELETED . '
				WHERE topic_id = ' . (int) $hidden_topic_id);
			$this->db->sql_query('UPDATE ' . POSTS_TABLE . ' SET post_visibility = ' . ITEM_DELETED . '
				WHERE post_id = ' . (int) $hidden_topic_post_id);
			$this->purge_cache();

			$this->insert_thanks($visible_post_id, $topic_id, 2, $author_id, $visible_giver_id);

			$this->set_config_value('topics_per_page', 100);
			$this->enable_ratings();
			$this->purge_cache();
			$this->login($reader_name);

			$forum_name = $this->get_forum_name(2);
			$titles_before = [];
			foreach (['post', 'topic', 'forum'] as $mode)
			{
				$titles_before[$mode] = $this->get_toplist_title($mode);
			}

			$before = [
				'post'			=> $this->get_toplists_row('post', $title),
				'topic'			=> $this->get_toplists_row('topic', $title),
				'forum'			=> $this->get_toplists_row('forum', $forum_name),
				'viewforum'		=> $this->get_viewforum_topic_rating($title),
				'index_forum'	=> $this->get_index_forum_rating($forum_name),
			];
			$this->assertNotNull($before['post']);
			$this->assertNotNull($before['topic']);
			$this->assertNotNull($before['forum']);
			$this->assertSame(1, $before['post']['count']);
			$this->assertSame(1, $before['topic']['count']);
			$this->assertNotNull($before['viewforum']);
			$this->assertNotNull($before['index_forum']);

			foreach ($hidden_reply_ids as $hidden_reply_id)
			{
				foreach ($hidden_giver_ids as $hidden_giver_id)
				{
					$this->insert_thanks($hidden_reply_id, $topic_id, 2, $author_id, $hidden_giver_id);
				}
			}
			foreach ($hidden_giver_ids as $hidden_giver_id)
			{
				$this->insert_thanks($hidden_topic_post_id, $hidden_topic_id, 2, $author_id, $hidden_giver_id);
			}

			$orphan_post_id = (int) $this->get_max_id(POSTS_TABLE, 'post_id') + 100000;
			$orphan_topic_id = (int) $this->get_max_id(TOPICS_TABLE, 'topic_id') + 100000;
			$orphan_post_ids[] = $orphan_post_id;
			$orphan_post_ids[] = $orphan_post_id + 1;
			$this->insert_thanks($orphan_post_id, $orphan_topic_id, 2, $author_id, $hidden_giver_ids[0]);
			$this->insert_thanks($orphan_post_id + 1, $topic_id, 2, $author_id, $hidden_giver_ids[0]);
			$this->purge_cache();

			foreach (['post', 'topic', 'forum'] as $mode)
			{
				$this->assertSame($titles_before[$mode], $this->get_toplist_title($mode));
			}

			$after = [
				'post'			=> $this->get_toplists_row('post', $title),
				'topic'			=> $this->get_toplists_row('topic', $title),
				'forum'			=> $this->get_toplists_row('forum', $forum_name),
				'viewforum'		=> $this->get_viewforum_topic_rating($title),
				'index_forum'	=> $this->get_index_forum_rating($forum_name),
			];
			$this->assertSame($before['post'], $after['post']);
			$this->assertSame($before['topic'], $after['topic']);
			$this->assertSame($before['forum'], $after['forum']);
			$this->assertSame($before['viewforum'], $after['viewforum']);
			$this->assertSame($before['index_forum'], $after['index_forum']);

			foreach (['post', 'topic', 'forum'] as $mode)
			{
				$html = self::request('GET', 'app.php/toplist?mode=' . $mode)->filter('html')->text();
				$this->assertStringNotContainsString($hidden_topic_title, $html);
			}

			// A moderator who can see hidden content gets consistent ratings
			// from a separate visibility-aware cache entry.
			$this->logout();
			$this->login();
			$admin_topic = $this->get_toplists_row('topic', $title);
			$this->assertNotNull($admin_topic);
			$this->assertSame(25, $admin_topic['count']);
			$admin_hidden_topic = $this->get_toplists_row('topic', $hidden_topic_title);
			$this->assertNotNull($admin_hidden_topic);
			$this->assertSame(8, $admin_hidden_topic['count']);
		}
		finally
		{
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->set_config_value('topics_per_page', $old_topics_per_page);
			$this->restore_rating_config($rating_config);
			$cleanup_post_ids = array_merge($post_ids, $orphan_post_ids);
			if (count($cleanup_post_ids))
			{
				$this->db->sql_query('DELETE FROM phpbb_thanks
					WHERE ' . $this->db->sql_in_set('post_id', $cleanup_post_ids));
			}
			if (count($topic_ids))
			{
				$this->db->sql_query('DELETE FROM phpbb_thanks
					WHERE ' . $this->db->sql_in_set('topic_id', $topic_ids));
				$this->db->sql_query('DELETE FROM ' . POSTS_TABLE . '
					WHERE ' . $this->db->sql_in_set('topic_id', $topic_ids));
				$this->db->sql_query('DELETE FROM ' . TOPICS_TABLE . '
					WHERE ' . $this->db->sql_in_set('topic_id', $topic_ids));
			}
			$this->purge_cache();
		}
	}

	public function test_hidden_thanks_do_not_affect_user_counters_and_lists()
	{
		$this->get_db();

		$prefix = 'vs' . substr(uniqid(), -6);
		$author_name = $prefix . 'a';
		$giver_name = $prefix . 'g';
		$reader_name = $prefix . 'r';
		$title = 'Visible stats topic ' . uniqid('', true);

		$author_id = $this->create_registered_user($author_name);
		$giver_id = $this->create_registered_user($giver_name);
		$this->create_registered_user($reader_name);

		$topic_id = 0;
		$post_ids = [];
		$saved_config = [];
		$config_names = [
			'thanks_post_reput_view',
			'thanks_topic_reput_view',
			'thanks_forum_reput_view',
			'thanks_counters_view',
			'thanks_profilelist_view',
			'thanks_list_modal',
			'thanks_top_number',
		];
		$old_flood_interval = $this->get_config_value('flood_interval');

		try
		{
			foreach ($config_names as $config_name)
			{
				$saved_config[$config_name] = $this->get_config_value($config_name);
			}
			$this->set_config_value('flood_interval', 0);

			$this->login($author_name);
			$topic = $this->create_topic(2, $title, 'Visible stats body');
			$topic_id = (int) $topic['topic_id'];
			$post_ids[] = (int) $topic['post_id'];

			$author_reply = $this->create_post(2, $topic_id, 'Re: ' . $title . ' author', 'Author reply body');
			$author_reply_id = (int) $author_reply['post_id'];
			$post_ids[] = $author_reply_id;
			$this->logout();

			$this->login($giver_name);
			$giver_reply = $this->create_post(2, $topic_id, 'Re: ' . $title . ' giver', 'Giver reply body');
			$giver_reply_id = (int) $giver_reply['post_id'];
			$post_ids[] = $giver_reply_id;
			$this->logout();

			$this->insert_thanks($author_reply_id, $topic_id, 2, $author_id, $giver_id);

			$this->set_config_value('thanks_post_reput_view', 1);
			$this->set_config_value('thanks_topic_reput_view', 1);
			$this->set_config_value('thanks_forum_reput_view', 1);
			$this->set_config_value('thanks_counters_view', 1);
			$this->set_config_value('thanks_profilelist_view', 1);
			$this->set_config_value('thanks_list_modal', 1);
			$this->set_config_value('thanks_top_number', 100);
			$this->purge_cache();
			$this->login($reader_name);

			$this->assertVisibleThanksSurfaces($author_id, $author_name, $giver_id, $giver_name, $topic_id, $title, true);

			// Soft-delete the thanked reply.
			$this->db->sql_query('UPDATE ' . POSTS_TABLE . ' SET post_visibility = ' . ITEM_DELETED . '
				WHERE post_id = ' . (int) $author_reply_id);
			$this->purge_cache();

			$this->assertVisibleThanksSurfaces($author_id, $author_name, $giver_id, $giver_name, $topic_id, $title, false);

			// Restoring the post restores the counters.
			$this->db->sql_query('UPDATE ' . POSTS_TABLE . ' SET post_visibility = ' . ITEM_APPROVED . '
				WHERE post_id = ' . (int) $author_reply_id);
			$this->purge_cache();

			$this->assertVisibleThanksSurfaces($author_id, $author_name, $giver_id, $giver_name, $topic_id, $title, true);

			// Hiding the whole topic also hides its thanks for regular users.
			$this->db->sql_query('UPDATE ' . TOPICS_TABLE . ' SET topic_visibility = ' . ITEM_DELETED . '
				WHERE topic_id = ' . (int) $topic_id);
			$this->db->sql_query('UPDATE ' . POSTS_TABLE . ' SET post_visibility = ' . ITEM_DELETED . '
				WHERE ' . $this->db->sql_in_set('post_id', $post_ids));
			$this->purge_cache();

			$this->assertVisibleThanksSurfaces($author_id, $author_name, $giver_id, $giver_name, $topic_id, $title, false, false);

			// Restoring the topic and its posts restores the counters again.
			$this->db->sql_query('UPDATE ' . TOPICS_TABLE . ' SET topic_visibility = ' . ITEM_APPROVED . '
				WHERE topic_id = ' . (int) $topic_id);
			$this->db->sql_query('UPDATE ' . POSTS_TABLE . ' SET post_visibility = ' . ITEM_APPROVED . '
				WHERE ' . $this->db->sql_in_set('post_id', $post_ids));
			$this->purge_cache();

			$this->assertVisibleThanksSurfaces($author_id, $author_name, $giver_id, $giver_name, $topic_id, $title, true);
		}
		finally
		{
			foreach ($saved_config as $config_name => $config_value)
			{
				$this->set_config_value($config_name, $config_value);
			}
			$this->set_config_value('flood_interval', $old_flood_interval);
			if (count($post_ids))
			{
				$this->db->sql_query('DELETE FROM phpbb_thanks
					WHERE ' . $this->db->sql_in_set('post_id', $post_ids));
			}
			if ($topic_id)
			{
				$this->db->sql_query('DELETE FROM phpbb_thanks WHERE topic_id = ' . (int) $topic_id);
				$this->db->sql_query('DELETE FROM ' . POSTS_TABLE . ' WHERE topic_id = ' . (int) $topic_id);
				$this->db->sql_query('DELETE FROM ' . TOPICS_TABLE . ' WHERE topic_id = ' . (int) $topic_id);
			}
			$this->purge_cache();
		}
	}

	public function test_approved_post_in_hidden_topic_is_hidden()
	{
		$this->get_db();

		$prefix = 'vh' . substr(uniqid(), -6);
		$author_name = $prefix . 'a';
		$giver_name = $prefix . 'g';
		$reader_name = $prefix . 'r';
		$title = 'Hidden topic approved post ' . uniqid('', true);
		$reply_subject = 'Hidden topic approved reply ' . uniqid('', true);

		$author_id = $this->create_registered_user($author_name);
		$giver_id = $this->create_registered_user($giver_name);
		$this->create_registered_user($reader_name);

		$post_id = $topic_id = 0;
		$saved_config = [];
		$config_names = [
			'thanks_list_modal',
			'thanks_profilelist_view',
			'thanks_top_number',
			'topics_per_page',
		];
		$old_flood_interval = $this->get_config_value('flood_interval');
		$rating_config = $this->save_rating_config();

		try
		{
			foreach ($config_names as $config_name)
			{
				$saved_config[$config_name] = $this->get_config_value($config_name);
			}

			$this->set_config_value('flood_interval', 0);
			$this->login($author_name);
			$topic = $this->create_topic(2, $title, 'Hidden topic body');
			$topic_id = (int) $topic['topic_id'];
			$reply = $this->create_post(2, $topic_id, $reply_subject, 'Approved reply in hidden topic body');
			$post_id = (int) $reply['post_id'];
			$this->logout();

			$this->insert_thanks($post_id, $topic_id, 2, $author_id, $giver_id);

			$this->set_config_value('thanks_list_modal', 1);
			$this->set_config_value('thanks_profilelist_view', 1);
			$this->set_config_value('thanks_top_number', 100);
			$this->set_config_value('topics_per_page', 100);
			$this->enable_ratings();

			foreach ([ITEM_UNAPPROVED, ITEM_DELETED] as $topic_visibility)
			{
				$this->db->sql_query('UPDATE ' . TOPICS_TABLE . '
					SET topic_visibility = ' . (int) $topic_visibility . '
					WHERE topic_id = ' . $topic_id);
				$this->db->sql_query('UPDATE ' . POSTS_TABLE . '
					SET post_visibility = ' . ITEM_APPROVED . '
					WHERE post_id = ' . $post_id);
				$this->purge_cache();

				$this->login($reader_name);

				$crawler = self::request('GET', 'app.php/thankslist/post/' . $post_id);
				$this->assertContainsLang('THANKS_POST_NOT_FOUND', $crawler->filter('html')->text());

				foreach ([
					[$author_id, false, $giver_name],
					[$giver_id, true, $author_name],
				] as [$profile_id, $give, $hidden_name])
				{
					$data = $this->request_profile_data($profile_id, $give);
					$this->assertSame(0, (int) $data['total']);
					$this->assertStringNotContainsString($hidden_name, $data['html']);
				}

				foreach ([
					[$author_id, false],
					[$giver_id, true],
				] as [$profile_id, $give])
				{
					$crawler = self::request('GET', 'app.php/thankslist/givens/' . $profile_id . '/' . ($give ? 'true' : 'false'));
					$this->assertSame(0, $crawler->filter('div[class*="search post"]')->count());
				}

				$crawler = self::request('GET', 'app.php/toplist?mode=post');
				$toplist_html = $crawler->filter('html')->text();
				$this->assertStringNotContainsString($reply_subject, $toplist_html);
				$this->assertStringNotContainsString($title, $toplist_html);

				$crawler = self::request('GET', 'memberlist.php?mode=viewprofile&u=' . $author_id);
				$this->assertCount(0, $crawler->filter('dd.thanks-profile-stats'));

				$crawler = self::request('GET', 'index.php');
				$toplist_text = $crawler->filter('.stat-block.thanks-list')->count()
					? $crawler->filter('.stat-block.thanks-list')->text()
					: '';
				$this->assertStringNotContainsString($author_name, $toplist_text);

				$this->set_config_value('thanks_list_modal', 0);
				$crawler = self::request('GET', 'memberlist.php?mode=viewprofile&u=' . $author_id);
				$this->assertCount(0, $crawler->filter('#show_thanked'));
				$crawler = self::request('GET', 'memberlist.php?mode=viewprofile&u=' . $giver_id);
				$this->assertCount(0, $crawler->filter('#show_thanks'));
				$this->set_config_value('thanks_list_modal', 1);

				// Moderators with m_approve still see the content according to phpBB visibility rules.
				$this->logout();
				$this->login();

				$crawler = self::request('GET', 'app.php/thankslist/post/' . $post_id);
				$post_html = $crawler->filter('html')->text();
				$this->assertNotContainsLang('THANKS_POST_NOT_FOUND', $post_html);
				$this->assertStringContainsString($reply_subject, $post_html);

				$data = $this->request_profile_data($author_id, false);
				$this->assertSame(1, (int) $data['total']);
				$this->assertStringContainsString($giver_name, $data['html']);

				$crawler = self::request('GET', 'app.php/toplist?mode=post');
				$this->assertStringContainsString($reply_subject, $crawler->filter('html')->text());

				$crawler = self::request('GET', 'memberlist.php?mode=viewprofile&u=' . $author_id);
				$this->assertCount(1, $crawler->filter('dd.thanks-profile-stats'));

				$this->logout();
			}
		}
		finally
		{
			foreach ($saved_config as $config_name => $config_value)
			{
				$this->set_config_value($config_name, $config_value);
			}
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->restore_rating_config($rating_config);
			if ($post_id)
			{
				$this->db->sql_query('DELETE FROM phpbb_thanks WHERE post_id = ' . $post_id);
			}
			if ($topic_id)
			{
				$this->db->sql_query('DELETE FROM ' . POSTS_TABLE . ' WHERE topic_id = ' . $topic_id);
				$this->db->sql_query('DELETE FROM ' . TOPICS_TABLE . ' WHERE topic_id = ' . $topic_id);
			}
			$this->purge_cache();
		}
	}

	private function assertVisibleThanksSurfaces($author_id, $author_name, $giver_id, $giver_name, $topic_id, $title, $visible, $topic_visible = true)
	{
		$author_data = $this->request_profile_data($author_id, false);
		$giver_data = $this->request_profile_data($giver_id, true);
		$this->assertSame($visible ? 1 : 0, (int) $author_data['total']);
		$this->assertSame($visible ? 1 : 0, (int) $giver_data['total']);
		$this->assertSame($visible, strpos($author_data['html'], $giver_name) !== false);
		$this->assertSame($visible, strpos($giver_data['html'], $author_name) !== false);

		$crawler = self::request('GET', 'memberlist.php?mode=viewprofile&u=' . (int) $author_id);
		$this->assertCount($visible ? 1 : 0, $crawler->filter('dd.thanks-profile-stats'));

		$this->set_config_value('thanks_list_modal', 0);
		$crawler = self::request('GET', 'memberlist.php?mode=viewprofile&u=' . (int) $author_id);
		$this->assertCount($visible ? 1 : 0, $crawler->filter('#show_thanked'));
		$this->assertSame($visible, strpos($crawler->filter('#show_thanked')->count() ? $crawler->filter('#show_thanked')->text() : '', $giver_name) !== false);

		$crawler = self::request('GET', 'memberlist.php?mode=viewprofile&u=' . (int) $giver_id);
		$this->assertCount($visible ? 1 : 0, $crawler->filter('#show_thanks'));
		$this->assertSame($visible, strpos($crawler->filter('#show_thanks')->count() ? $crawler->filter('#show_thanks')->text() : '', $author_name) !== false);
		$this->set_config_value('thanks_list_modal', 1);

		$crawler = self::request('GET', 'app.php/thankslist');
		$body_text = $crawler->filter('table.table1 tbody')->count() ? $crawler->filter('table.table1 tbody')->text() : '';
		$this->assertSame($visible, strpos($body_text, $author_name) !== false);
		$this->assertSame($visible, strpos($body_text, $giver_name) !== false);

		$crawler = self::request('GET', 'index.php');
		$toplist_text = $crawler->filter('.stat-block.thanks-list')->count() ? $crawler->filter('.stat-block.thanks-list')->text() : '';
		$this->assertSame($visible, strpos($toplist_text, $author_name . ' (1)') !== false);

		if ($topic_visible)
		{
			$crawler = self::request('GET', 'viewtopic.php?f=2&t=' . (int) $topic_id);
			$this->assertSame($visible, $crawler->filter('dd[data-user-receive-id="' . (int) $author_id . '"] a')->count() > 0);
			$this->assertSame($visible, $crawler->filter('dd[data-user-give-id="' . (int) $giver_id . '"] a')->count() > 0);
		}

		$rating = $this->get_viewforum_topic_rating($title);
		$this->assertSame($visible, $rating !== null);
	}

	private function get_forum_name($forum_id)
	{
		$sql = 'SELECT forum_name
			FROM ' . FORUMS_TABLE . '
			WHERE forum_id = ' . (int) $forum_id;
		$result = $this->db->sql_query($sql);
		$forum_name = (string) $this->db->sql_fetchfield('forum_name');
		$this->db->sql_freeresult($result);

		return $forum_name;
	}

	private function get_toplists_row($mode, $title)
	{
		$crawler = self::request('GET', 'app.php/toplist?mode=' . $mode);
		$rows = $crawler->filter('li.row');
		for ($i = 0, $count = $rows->count(); $i < $count; $i++)
		{
			$row = $rows->eq($i);
			if (strpos($row->text(), $title) === false)
			{
				continue;
			}

			$thanks_count = 0;
			if (preg_match('/^\s*(\d+)/', $row->filter('dd.posts')->text(), $matches))
			{
				$thanks_count = (int) $matches[1];
			}

			$percent = null;
			if (preg_match('/(\d+(?:\.\d+)?)\s*%/', $row->filter('dd.lastpost')->text(), $matches))
			{
				$percent = $matches[1];
			}

			return [
				'count'		=> $thanks_count,
				'percent'	=> $percent,
			];
		}

		return null;
	}

	private function get_viewforum_topic_rating($title)
	{
		$crawler = self::request('GET', 'viewforum.php?f=2');
		$rows = $crawler->filter('li.row');
		for ($i = 0, $count = $rows->count(); $i < $count; $i++)
		{
			$row = $rows->eq($i);
			if (strpos($row->text(), $title) === false)
			{
				continue;
			}

			$rating = $row->filter('.thanks-reput-line');
			if (!$rating->count())
			{
				return null;
			}

			if (preg_match('/(\d+(?:\.\d+)?)\s*%/', $rating->text(), $matches))
			{
				return $matches[1];
			}

			return null;
		}

		return null;
	}

	private function get_index_forum_rating($forum_name)
	{
		$crawler = self::request('GET', 'index.php');
		$rows = $crawler->filter('li.row');
		for ($i = 0, $count = $rows->count(); $i < $count; $i++)
		{
			$row = $rows->eq($i);
			if (strpos($row->text(), $forum_name) === false)
			{
				continue;
			}

			$rating = $row->filter('.thanks-reput-forum-row');
			if (!$rating->count())
			{
				return null;
			}

			if (preg_match('/(\d+(?:\.\d+)?)\s*%/', $rating->text(), $matches))
			{
				return $matches[1];
			}

			return null;
		}

		return null;
	}

	private function get_toplist_title($mode)
	{
		$crawler = self::request('GET', 'app.php/toplist?mode=' . $mode);

		return trim($crawler->filter('title')->text());
	}

	private function get_givens_result_count($user_id, $give)
	{
		$crawler = self::request('GET', 'app.php/thankslist/givens/' . (int) $user_id . '/' . ($give ? 'true' : 'false'));

		return $crawler->filter('div[class*="search post"]')->count();
	}

	private function get_thankslist_counts($username)
	{
		$crawler = self::request('GET', 'app.php/thankslist?top=100');
		$rows = $crawler->filter('table.table1 tbody tr');
		for ($i = 0, $count = $rows->count(); $i < $count; $i++)
		{
			$row = $rows->eq($i);
			$cells = $row->filter('td');
			if (!$cells->count() || strpos($cells->eq(0)->text(), $username) === false)
			{
				continue;
			}

			return [
				'givens'	=> (int) trim($cells->eq(2)->text()),
				'received'	=> (int) trim($cells->eq(3)->text()),
			];
		}

		return null;
	}

	private function get_max_id($table, $column)
	{
		$sql = 'SELECT MAX(' . $column . ') AS max_id FROM ' . $table;
		$result = $this->db->sql_query($sql);
		$max_id = (int) $this->db->sql_fetchfield('max_id');
		$this->db->sql_freeresult($result);

		return $max_id;
	}

	private function get_forum_password($forum_id)
	{
		$sql = 'SELECT forum_password FROM ' . FORUMS_TABLE . ' WHERE forum_id = ' . (int) $forum_id;
		$result = $this->db->sql_query($sql);
		$password = (string) $this->db->sql_fetchfield('forum_password');
		$this->db->sql_freeresult($result);

		return $password;
	}

	private function save_rating_config()
	{
		$config = [];
		foreach (['thanks_post_reput_view', 'thanks_topic_reput_view', 'thanks_forum_reput_view'] as $name)
		{
			$config[$name] = $this->get_config_value($name);
		}

		return $config;
	}

	private function enable_ratings()
	{
		foreach (['thanks_post_reput_view', 'thanks_topic_reput_view', 'thanks_forum_reput_view'] as $name)
		{
			$this->set_config_value($name, 1);
		}
	}

	private function restore_rating_config(array $config)
	{
		foreach ($config as $name => $value)
		{
			$this->set_config_value($name, $value);
		}
	}
}
