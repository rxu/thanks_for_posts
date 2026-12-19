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

/**
 * @group functional
 */
class visibility_test extends \phpbb_functional_test_case
{
	static protected function setup_extensions()
	{
		return ['gfksx/thanksforposts'];
	}

	public function test_hidden_posts_are_filtered_by_visibility()
	{
		$this->get_db();
		$this->add_lang_ext('gfksx/thanksforposts', 'thanks_mod');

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

			// Stats are populated so the inline profile lists are rendered in the test.
			$this->insert_stats($author_id, 2, 1, 0);
			$this->insert_stats($ok_giver_id, 2, 0, 1);
			$this->insert_stats($hidden_giver_id, 2, 0, 3);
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
				$this->assertStringContainsString($this->lang('THANKS_POST_NOT_FOUND'), $crawler->filter('html')->text());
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
			$given = $crawler->filter('#show_thanks');
			$this->assertCount(1, $given);
			$this->assertStringNotContainsString('vis_author', $given->text());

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
				$this->assertStringNotContainsString($this->lang('THANKS_POST_NOT_FOUND'), $post_html);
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
		$this->add_lang_ext('gfksx/thanksforposts', 'thanks_mod');

		$author_id = $this->create_registered_user('vis_pw_author', true);
		$giver_id = $this->create_registered_user('vis_pw_giver');
		$this->create_registered_user('vis_pw_reader');

		$title = 'Password forum thanks topic ' . uniqid('', true);

		$this->login('vis_pw_author');
		$topic = $this->create_topic(2, $title, 'Password forum body');
		$this->logout();

		$this->insert_thanks((int) $topic['post_id'], (int) $topic['topic_id'], 2, $author_id, $giver_id);
		$this->insert_stats($author_id, 2, 1, 0);
		$this->insert_stats($giver_id, 2, 0, 1);

		$old_password = $this->get_forum_password(2);
		$rating_config = $this->save_rating_config();
		$password_hash = crypt('vispass', '$2a$10$abcdefghijklmnopqrstuv');

		try
		{
			$this->db->sql_query('UPDATE ' . FORUMS_TABLE . " SET forum_password = '" . $this->db->sql_escape($password_hash) . "' WHERE forum_id = 2");
			$this->purge_cache();
			$this->enable_ratings();

			$this->login('vis_pw_reader');

			$crawler = self::request('GET', 'app.php/thankslist/post/' . (int) $topic['post_id']);
			$this->assertStringContainsString($this->lang('THANKS_POST_NOT_FOUND'), $crawler->filter('html')->text());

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
			$this->assertStringNotContainsString($this->lang('WRONG_PASSWORD'), $crawler->filter('html')->text());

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
		$this->add_lang_ext('gfksx/thanksforposts', 'thanks_mod');

		$author_id = $this->create_registered_user('vis_nr_author', true);
		$giver_id = $this->create_registered_user('vis_nr_giver');
		$reader_id = $this->create_registered_user('vis_nr_reader');

		$title = 'No read forum thanks topic ' . uniqid('', true);

		$this->login('vis_nr_author');
		$topic = $this->create_topic(2, $title, 'No read forum body');
		$this->logout();

		$this->insert_thanks((int) $topic['post_id'], (int) $topic['topic_id'], 2, $author_id, $giver_id);
		$this->insert_stats($author_id, 2, 1, 0);
		$this->insert_stats($giver_id, 2, 0, 1);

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
			$this->assertStringContainsString($this->lang('THANKS_POST_NOT_FOUND'), $crawler->filter('html')->text());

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
		$this->add_lang_ext('gfksx/thanksforposts', 'thanks_mod');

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

	private function create_registered_user($username, $administrator = false)
	{
		$this->create_user($username);
		$this->remove_user_group('NEWLY_REGISTERED', [$username]);
		if ($administrator)
		{
			$this->add_user_group('ADMINISTRATORS', [$username]);
		}

		$user_id = $this->get_user_id($username);
		$this->clear_user_permissions($user_id);

		return $user_id;
	}

	private function get_user_id($username)
	{
		$sql = 'SELECT user_id
			FROM ' . USERS_TABLE . "
			WHERE username_clean = '" . $this->db->sql_escape($username) . "'";
		$result = $this->db->sql_query($sql);
		$user_id = (int) $this->db->sql_fetchfield('user_id');
		$this->db->sql_freeresult($result);

		return $user_id;
	}

	private function insert_thanks($post_id, $topic_id, $forum_id, $poster_id, $user_id)
	{
		$sql = 'INSERT INTO phpbb_thanks ' . $this->db->sql_build_array('INSERT', [
			'post_id'		=> (int) $post_id,
			'poster_id'		=> (int) $poster_id,
			'user_id'		=> (int) $user_id,
			'topic_id'		=> (int) $topic_id,
			'forum_id'		=> (int) $forum_id,
			'thanks_time'	=> time(),
		]);
		$this->db->sql_query($sql);
	}

	private function insert_stats($user_id, $forum_id, $received_count, $given_count)
	{
		$sql = 'INSERT INTO phpbb_thanks_stats ' . $this->db->sql_build_array('INSERT', [
			'user_id'			=> (int) $user_id,
			'forum_id'			=> (int) $forum_id,
			'received_count'	=> (int) $received_count,
			'given_count'		=> (int) $given_count,
		]);
		$this->db->sql_query($sql);
	}

	private function request_profile_data($user_id, $give)
	{
		self::$client->request(
			'GET',
			self::$root_url . 'app.php/thankslist/profile/' . (int) $user_id . '/' . ($give ? 'true' : 'false'),
			[],
			[],
			['HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest']
		);
		$data = json_decode(self::get_content(), true);
		$this->assertIsArray($data);

		return $data;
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

	private function get_acl_option_id($option)
	{
		$sql = 'SELECT auth_option_id
			FROM ' . ACL_OPTIONS_TABLE . "
			WHERE auth_option = '" . $this->db->sql_escape($option) . "'";
		$result = $this->db->sql_query($sql);
		$option_id = (int) $this->db->sql_fetchfield('auth_option_id');
		$this->db->sql_freeresult($result);

		return $option_id;
	}

	private function clear_user_permissions($user_id)
	{
		$sql = 'UPDATE ' . USERS_TABLE . "
			SET user_permissions = '', user_perm_from = 0
			WHERE user_id = " . (int) $user_id;
		$this->db->sql_query($sql);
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

	private function get_config_value($name)
	{
		$sql = 'SELECT config_value
			FROM ' . CONFIG_TABLE . "
			WHERE config_name = '" . $this->db->sql_escape($name) . "'";
		$result = $this->db->sql_query($sql);
		$value = $this->db->sql_fetchfield('config_value');
		$this->db->sql_freeresult($result);

		return $value;
	}

	private function set_config_value($name, $value)
	{
		$sql = 'UPDATE ' . CONFIG_TABLE . "
			SET config_value = '" . $this->db->sql_escape((string) $value) . "'
			WHERE config_name = '" . $this->db->sql_escape($name) . "'";
		$this->db->sql_query($sql);
		$this->purge_cache();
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
