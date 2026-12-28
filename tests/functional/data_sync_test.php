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
class data_sync_test extends thanksforposts_functional_test_case
{
	public function test_move_topic_to_restricted_forum_updates_thanks()
	{
		$this->get_db();

		$prefix = 'ds' . substr(uniqid(), -6);
		$author_name = $prefix . 'author';
		$giver_name = $prefix . 'giver';
		$reader_name = $prefix . 'reader';

		$author_id = $this->create_registered_user($author_name);
		$giver_id = $this->create_registered_user($giver_name);
		$reader_id = $this->create_registered_user($reader_name);

		$forum_id = 0;
		$topic_id = 0;
		$post_ids = [];
		$title = 'Move topic sync ' . uniqid('', true);
		$old_flood_interval = $this->get_config_value('flood_interval');

		try
		{
			$this->set_config_value('flood_interval', 0);

			$this->login($author_name);
			$topic = $this->create_topic(2, $title, 'Move topic sync body');
			$topic_id = (int) $topic['topic_id'];
			$post_ids[] = (int) $topic['post_id'];
			$reply = $this->create_post(2, $topic_id, 'Re: ' . $title, 'Move topic sync reply');
			$this->logout();

			$post_ids[] = (int) $reply['post_id'];

			foreach ($post_ids as $post_id)
			{
				$this->insert_thanks($post_id, $topic_id, 2, $author_id, $giver_id);
			}

			$forum_id = $this->create_restricted_forum('Move topic target ' . $prefix);
			$this->purge_cache();

			$this->login();
			$this->move_topic($topic_id, $forum_id);

			$thanks_rows = $this->get_thanks_rows_by_topic($topic_id);
			$this->assertCount(2, $thanks_rows);
			foreach ($thanks_rows as $row)
			{
				$this->assertSame($forum_id, (int) $row['forum_id']);
				$this->assertSame($topic_id, (int) $row['topic_id']);
				$this->assertSame($author_id, (int) $row['poster_id']);
				$this->assertSame($giver_id, (int) $row['user_id']);
			}

			$this->logout();
			$this->login($reader_name);
			$crawler = self::request('GET', 'app.php/thankslist/post/' . (int) $post_ids[0]);
			$this->assertContainsLang('THANKS_POST_NOT_FOUND', $crawler->filter('html')->text());

			$data = $this->request_profile_data($author_id, false);
			$this->assertSame(0, (int) $data['total']);
			$this->assertStringNotContainsString($giver_name, $data['html']);

			$crawler = self::request('GET', 'memberlist.php?mode=viewprofile&u=' . $author_id);
			$this->assertCount(0, $crawler->filter('dd.thanks-profile-stats'));

			$this->logout();
			$this->login();
			$crawler = self::request('GET', 'app.php/thankslist/post/' . (int) $post_ids[0]);
			$this->assertStringContainsString($title, $crawler->filter('html')->text());

			$data = $this->request_profile_data($author_id, false);
			$this->assertSame(2, (int) $data['total']);
			$this->assertStringContainsString($giver_name, $data['html']);

			$crawler = self::request('GET', 'memberlist.php?mode=viewprofile&u=' . $author_id);
			$this->assertCount(1, $crawler->filter('dd.thanks-profile-stats'));
		}
		finally
		{
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->cleanup_test_data($forum_id, $topic_id, [$author_id, $giver_id, $reader_id], $post_ids);
		}
	}

	public function test_move_post_to_another_forum_updates_thanks()
	{
		$this->get_db();

		$prefix = 'ds' . substr(uniqid(), -6);
		$author_name = $prefix . 'author';
		$giver_name = $prefix . 'giver';
		$reader_name = $prefix . 'reader';

		$author_id = $this->create_registered_user($author_name);
		$giver_id = $this->create_registered_user($giver_name);
		$reader_id = $this->create_registered_user($reader_name);

		$forum_id = 0;
		$source_topic_id = 0;
		$destination_topic_id = 0;
		$post_ids = [];
		$title = 'Move post sync ' . uniqid('', true);
		$old_flood_interval = $this->get_config_value('flood_interval');

		try
		{
			$this->set_config_value('flood_interval', 0);

			$forum_id = $this->create_restricted_forum('Move post target ' . $prefix);
			$this->purge_cache();

			$this->login();
			$destination_topic = $this->create_topic($forum_id, $prefix . ' destination', 'Destination topic body');
			$destination_topic_id = (int) $destination_topic['topic_id'];
			$this->logout();

			$this->login($author_name);
			$source_topic = $this->create_topic(2, $title, 'Move post sync body');
			$source_topic_id = (int) $source_topic['topic_id'];
			$post_ids[] = (int) $source_topic['post_id'];
			$reply = $this->create_post(2, $source_topic_id, 'Re: ' . $title, 'Move post sync reply');
			$this->logout();

			$post_ids[] = (int) $reply['post_id'];

			$this->insert_thanks((int) $reply['post_id'], $source_topic_id, 2, $author_id, $giver_id);

			$this->login();
			$this->merge_posts($source_topic_id, $destination_topic_id, [(int) $reply['post_id']]);

			$crawler = self::request('GET', 'app.php/thankslist/post/' . (int) $reply['post_id']);
			$html = $crawler->filter('html')->text();
			$this->assertStringNotContainsString('Warning:', $html);
			$this->assertStringNotContainsString('Undefined array key', $html);

			$thanks_rows = $this->get_thanks_rows_by_post((int) $reply['post_id']);
			$this->assertCount(1, $thanks_rows);
			$this->assertSame($forum_id, (int) $thanks_rows[0]['forum_id']);
			$this->assertSame($destination_topic_id, (int) $thanks_rows[0]['topic_id']);

			$this->logout();
			$this->login($reader_name);
			$data = $this->request_profile_data($author_id, false);
			$this->assertSame(0, (int) $data['total']);
			$this->assertStringNotContainsString($giver_name, $data['html']);

			$this->logout();
			$this->login();
			$data = $this->request_profile_data($author_id, false);
			$this->assertSame(1, (int) $data['total']);
			$this->assertStringContainsString($giver_name, $data['html']);
		}
		finally
		{
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->cleanup_test_data($forum_id, $source_topic_id, [$author_id, $giver_id, $reader_id], $post_ids);
			if ($forum_id)
			{
				$this->db->sql_query('DELETE FROM ' . TOPICS_TABLE . ' WHERE forum_id = ' . (int) $forum_id);
				$this->purge_cache();
			}
		}
	}

	public function test_merge_posts_within_forum_keeps_thanks()
	{
		$this->get_db();

		$prefix = 'ds' . substr(uniqid(), -6);
		$author_name = $prefix . 'author';
		$giver_name = $prefix . 'giver';

		$author_id = $this->create_registered_user($author_name);
		$giver_id = $this->create_registered_user($giver_name);

		$source_topic_id = 0;
		$destination_topic_id = 0;
		$post_ids = [];
		$title = 'Merge posts sync ' . uniqid('', true);
		$old_flood_interval = $this->get_config_value('flood_interval');

		try
		{
			$this->set_config_value('flood_interval', 0);

			$this->login($author_name);
			$source_topic = $this->create_topic(2, $title, 'Merge posts sync body');
			$source_topic_id = (int) $source_topic['topic_id'];
			$post_ids[] = (int) $source_topic['post_id'];
			$reply = $this->create_post(2, $source_topic_id, 'Re: ' . $title, 'Merge posts sync reply');
			$post_ids[] = (int) $reply['post_id'];
			$destination_topic = $this->create_topic(2, $prefix . ' destination', 'Destination topic body');
			$this->logout();

			$destination_topic_id = (int) $destination_topic['topic_id'];
			$post_ids[] = (int) $destination_topic['post_id'];

			$this->insert_thanks((int) $reply['post_id'], $source_topic_id, 2, $author_id, $giver_id);

			$this->login();
			$this->merge_posts($source_topic_id, $destination_topic_id, [(int) $reply['post_id']]);

			$thanks_rows = $this->get_thanks_rows_by_post((int) $reply['post_id']);
			$this->assertCount(1, $thanks_rows);
			$this->assertSame(2, (int) $thanks_rows[0]['forum_id']);
			$this->assertSame($destination_topic_id, (int) $thanks_rows[0]['topic_id']);

			$author_data = $this->request_profile_data($author_id, false);
			$this->assertSame(1, (int) $author_data['total']);
			$giver_data = $this->request_profile_data($giver_id, true);
			$this->assertSame(1, (int) $giver_data['total']);
		}
		finally
		{
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->cleanup_test_data(0, $source_topic_id, [$author_id, $giver_id], $post_ids);
			if ($destination_topic_id)
			{
				$this->db->sql_query('DELETE FROM ' . POSTS_TABLE . ' WHERE topic_id = ' . (int) $destination_topic_id);
				$this->db->sql_query('DELETE FROM ' . TOPICS_TABLE . ' WHERE topic_id = ' . (int) $destination_topic_id);
			}
			$this->purge_cache();
		}
	}

	public function test_delete_user_retain_removes_thanks()
	{
		$this->get_db();

		$prefix = 'ds' . substr(uniqid(), -6);
		$victim_name = $prefix . 'victim';
		$other_name = $prefix . 'other';

		$victim_id = $this->create_registered_user($victim_name);
		$other_id = $this->create_registered_user($other_name);

		$topic_id = 0;
		$post_ids = [];
		$title = 'Delete user retain ' . uniqid('', true);

		try
		{
			$this->login($victim_name);
			$topic = $this->create_topic(2, $title, 'Delete user retain body');
			$topic_id = (int) $topic['topic_id'];
			$victim_post_id = (int) $topic['post_id'];
			$post_ids[] = $victim_post_id;
			$this->logout();
			$this->login($other_name);
			$reply = $this->create_post(2, $topic_id, 'Re: ' . $title, 'Delete user retain reply');
			$this->logout();

			$other_post_id = (int) $reply['post_id'];
			$post_ids[] = $other_post_id;

			$this->insert_thanks($victim_post_id, $topic_id, 2, $victim_id, $other_id);
			$this->insert_thanks($other_post_id, $topic_id, 2, $other_id, $victim_id);
			$thanks_type_ids = $this->get_thanks_notification_type_ids();
			foreach ($post_ids as $post_id)
			{
				foreach ($thanks_type_ids as $type_id)
				{
					$this->db->sql_query('INSERT INTO ' . NOTIFICATIONS_TABLE . ' ' . $this->db->sql_build_array('INSERT', [
						'notification_type_id'	=> $type_id,
						'item_id'				=> $post_id,
						'item_parent_id'		=> $topic_id,
						'user_id'				=> $other_id,
						'notification_time'		=> time(),
						'notification_read'		=> 0,
						'notification_data'		=> serialize(['thankers' => [['user_id' => $victim_id]]]),
					]));
				}
			}

			$this->delete_user_via_acp($victim_id, 'retain');

			$this->assertSame(0, $this->count_rows(USERS_TABLE, 'user_id = ' . $victim_id));
			$this->assertSame(0, $this->count_rows('phpbb_thanks', '(poster_id = ' . $victim_id . ' OR user_id = ' . $victim_id . ')'));
			$this->assertSame(0, $this->count_rows('phpbb_thanks', $this->db->sql_in_set('post_id', $post_ids)));
			$this->assertSame(0, $this->count_rows(NOTIFICATIONS_TABLE, $this->db->sql_in_set('item_id', $post_ids) . ' AND ' . $this->db->sql_in_set('notification_type_id', $thanks_type_ids)));
			$this->assertSame(1, $this->count_rows(POSTS_TABLE, 'post_id = ' . $victim_post_id . ' AND poster_id = ' . ANONYMOUS));

			foreach ([false, true] as $give)
			{
				$data = $this->request_profile_data($other_id, $give);
				$this->assertSame(0, (int) $data['total']);
				$this->assertStringNotContainsString('Anonymous', $data['html']);
			}
		}
		finally
		{
			$this->cleanup_test_data(0, $topic_id, [$victim_id, $other_id], $post_ids);
		}
	}

	public function test_delete_user_remove_removes_thanks_and_posts()
	{
		$this->get_db();

		$prefix = 'ds' . substr(uniqid(), -6);
		$victim_name = $prefix . 'victim';
		$other_name = $prefix . 'other';

		$victim_id = $this->create_registered_user($victim_name);
		$other_id = $this->create_registered_user($other_name);

		$topic_id = 0;
		$post_ids = [];
		$title = 'Delete user remove ' . uniqid('', true);

		try
		{
			$this->login($victim_name);
			$topic = $this->create_topic(2, $title, 'Delete user remove body');
			$topic_id = (int) $topic['topic_id'];
			$victim_post_id = (int) $topic['post_id'];
			$post_ids[] = $victim_post_id;
			$this->logout();
			$this->login($other_name);
			$reply = $this->create_post(2, $topic_id, 'Re: ' . $title, 'Delete user remove reply');
			$this->logout();

			$other_post_id = (int) $reply['post_id'];
			$post_ids[] = $other_post_id;

			$this->insert_thanks($victim_post_id, $topic_id, 2, $victim_id, $other_id);
			$this->insert_thanks($other_post_id, $topic_id, 2, $other_id, $victim_id);

			$this->delete_user_via_acp($victim_id, 'remove');

			$this->assertSame(0, $this->count_rows(USERS_TABLE, 'user_id = ' . $victim_id));
			$this->assertSame(0, $this->count_rows(POSTS_TABLE, 'poster_id = ' . $victim_id));
			$this->assertSame(0, $this->count_rows('phpbb_thanks', '(poster_id = ' . $victim_id . ' OR user_id = ' . $victim_id . ')'));
			$this->assertSame(0, $this->count_rows('phpbb_thanks', $this->db->sql_in_set('post_id', $post_ids)));

			foreach ([false, true] as $give)
			{
				$data = $this->request_profile_data($other_id, $give);
				$this->assertSame(0, (int) $data['total']);
			}
		}
		finally
		{
			$this->cleanup_test_data(0, $topic_id, [$victim_id, $other_id], $post_ids);
		}
	}

	public function test_mcp_change_poster_updates_thanks_and_notifications()
	{
		$this->get_db();

		$prefix = 'ds' . substr(uniqid(), -6);
		$old_name = $prefix . 'old';
		$new_name = $prefix . 'new';
		$giver_name = $prefix . 'giver';

		$old_id = $this->create_registered_user($old_name);
		$new_id = $this->create_registered_user($new_name);
		$giver_id = $this->create_registered_user($giver_name);

		$topic_id = $post_id = 0;
		$old_flood_interval = $this->get_config_value('flood_interval');
		$old_remove_thanks = $this->get_config_value('remove_thanks');
		$title = 'Change poster sync ' . uniqid('', true);

		try
		{
			$this->set_config_value('flood_interval', 0);
			$this->set_config_value('remove_thanks', 1);

			$this->login($old_name);
			$topic = $this->create_topic(2, $title, 'Change poster sync body');
			$topic_id = (int) $topic['topic_id'];
			$post_id = (int) $topic['post_id'];
			$this->logout();

			$this->db->sql_query('DELETE FROM ' . NOTIFICATIONS_TABLE . ' WHERE item_id = ' . $post_id);
			$this->db->sql_query('DELETE FROM phpbb_notification_emails WHERE item_id = ' . $post_id);

			$this->login($giver_name);
			self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));
			$this->logout();

			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(1, $rows);
			$this->assertSame('gfksx.thanksforposts.notification.type.thanks', $rows[0]['notification_type_name']);
			$this->assertSame($old_id, (int) $rows[0]['user_id']);

			$this->login();
			$this->change_poster_via_mcp($post_id, $new_name);

			$thanks_rows = $this->get_thanks_rows_by_post($post_id);
			$this->assertCount(1, $thanks_rows);
			$this->assertSame($new_id, (int) $thanks_rows[0]['poster_id']);
			$this->assertSame($giver_id, (int) $thanks_rows[0]['user_id']);

			$old_data = $this->request_profile_data($old_id, false);
			$this->assertSame(0, (int) $old_data['total']);
			$this->assertStringNotContainsString($giver_name, $old_data['html']);

			$new_data = $this->request_profile_data($new_id, false);
			$this->assertSame(1, (int) $new_data['total']);
			$this->assertStringContainsString($giver_name, $new_data['html']);

			$giver_data = $this->request_profile_data($giver_id, true);
			$this->assertSame(1, (int) $giver_data['total']);

			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(1, $rows);
			$this->assertSame('gfksx.thanksforposts.notification.type.thanks', $rows[0]['notification_type_name']);
			$this->assertSame($new_id, (int) $rows[0]['user_id']);
			$this->assertSame($new_id, (int) $rows[0]['notification_data']['poster_id']);
			$this->assertSame($post_id, (int) $rows[0]['notification_data']['post_id']);
			$this->assertSame($giver_id, (int) $rows[0]['notification_data']['thankers'][0]['user_id']);
			$this->assertSame(0, $this->count_rows(NOTIFICATIONS_TABLE, 'item_id = ' . $post_id . ' AND user_id = ' . $old_id));

			$this->logout();
			$this->login($giver_name);
			self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));
			$this->logout();

			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(1, $rows);
			$this->assertSame('gfksx.thanksforposts.notification.type.thanks_remove', $rows[0]['notification_type_name']);
			$this->assertSame($new_id, (int) $rows[0]['user_id']);
			$this->assertSame($new_id, (int) $rows[0]['notification_data']['poster_id']);
			$this->assertSame(0, $this->count_rows(NOTIFICATIONS_TABLE, 'item_id = ' . $post_id . ' AND user_id = ' . $old_id));
		}
		finally
		{
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->set_config_value('remove_thanks', $old_remove_thanks);
			$this->cleanup_test_data(0, $topic_id, [$old_id, $new_id, $giver_id], $post_id ? [$post_id] : []);
		}
	}

	public function test_delete_user_keeps_notifications_for_remaining_thankers()
	{
		$this->get_db();

		$prefix = 'ds' . substr(uniqid(), -6);
		$author_name = $prefix . 'author';
		$giver_a_name = $prefix . 'ga';
		$giver_b_name = $prefix . 'gb';

		$author_id = $this->create_registered_user($author_name);
		$giver_a_id = $this->create_registered_user($giver_a_name);
		$giver_b_id = $this->create_registered_user($giver_b_name);

		$topic_id = $post_id = 0;
		$old_flood_interval = $this->get_config_value('flood_interval');
		$title = 'Delete user keep notification ' . uniqid('', true);

		try
		{
			$this->set_config_value('flood_interval', 0);

			$this->login($author_name);
			$topic = $this->create_topic(2, $title, 'Delete user keep notification body');
			$topic_id = (int) $topic['topic_id'];
			$post_id = (int) $topic['post_id'];
			$this->logout();

			$this->db->sql_query('DELETE FROM ' . NOTIFICATIONS_TABLE . ' WHERE item_id = ' . $post_id);
			$this->db->sql_query('DELETE FROM phpbb_notification_emails WHERE item_id = ' . $post_id);

			$this->login($giver_b_name);
			self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));
			$this->logout();
			$this->login($giver_a_name);
			self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));
			$this->logout();

			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(1, $rows);
			$this->assertSame([$giver_a_id, $giver_b_id], $this->get_notification_thanker_ids($rows[0]));

			$this->delete_user_via_acp($giver_a_id, 'retain');

			$this->assertSame(0, $this->count_rows(USERS_TABLE, 'user_id = ' . $giver_a_id));

			$thanks_rows = $this->get_thanks_rows_by_post($post_id);
			$this->assertCount(1, $thanks_rows);
			$this->assertSame($author_id, (int) $thanks_rows[0]['poster_id']);
			$this->assertSame($giver_b_id, (int) $thanks_rows[0]['user_id']);

			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(1, $rows);
			$this->assertSame('gfksx.thanksforposts.notification.type.thanks', $rows[0]['notification_type_name']);
			$this->assertSame($author_id, (int) $rows[0]['user_id']);
			$this->assertSame($author_id, (int) $rows[0]['notification_data']['poster_id']);
			$this->assertSame([$giver_b_id], $this->get_notification_thanker_ids($rows[0]));

			$author_data = $this->request_profile_data($author_id, false);
			$this->assertSame(1, (int) $author_data['total']);
			$this->assertStringContainsString($giver_b_name, $author_data['html']);
		}
		finally
		{
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->cleanup_test_data(0, $topic_id, [$author_id, $giver_a_id, $giver_b_id], $post_id ? [$post_id] : []);
		}
	}

	public function test_acp_move_forum_content_updates_thanks_and_rating()
	{
		$this->get_db();

		$prefix = 'ds' . substr(uniqid(), -6);
		$giver_name = $prefix . 'giver';
		$giver_id = $this->create_registered_user($giver_name);
		$admin_id = $this->get_user_id('admin');

		$source_forum_id = $this->create_restricted_forum('Move content source ' . $prefix);
		$source_forum_name = $this->get_forum_name($source_forum_id);
		$topic_id = $post_id = 0;
		$old_flood_interval = $this->get_config_value('flood_interval');
		$old_forum_reput = $this->get_config_value('thanks_forum_reput_view');
		$title = 'Move forum content sync ' . uniqid('', true);

		try
		{
			$this->set_config_value('flood_interval', 0);
			$this->set_config_value('thanks_forum_reput_view', 1);

			$this->login();
			$target_forum_name = $this->get_forum_name(2);
			$before_row = $this->get_toplists_row('forum', $target_forum_name);
			$before_count = $before_row ? $before_row['count'] : 0;

			$topic = $this->create_topic($source_forum_id, $title, 'Move forum content body');
			$topic_id = (int) $topic['topic_id'];
			$post_id = (int) $topic['post_id'];
			$this->insert_thanks($post_id, $topic_id, $source_forum_id, $admin_id, $giver_id);
			$this->purge_cache();

			$this->admin_login();
			$this->delete_forum_via_acp($source_forum_id, 'move', 2);

			$thanks_rows = $this->get_thanks_rows_by_post($post_id);
			$this->assertCount(1, $thanks_rows);
			$this->assertSame(2, (int) $thanks_rows[0]['forum_id']);
			$this->assertSame($topic_id, (int) $thanks_rows[0]['topic_id']);
			$this->assertSame($admin_id, (int) $thanks_rows[0]['poster_id']);
			$this->assertSame($giver_id, (int) $thanks_rows[0]['user_id']);

			$sql = 'SELECT forum_id FROM ' . POSTS_TABLE . ' WHERE post_id = ' . $post_id;
			$result = $this->db->sql_query($sql);
			$this->assertSame(2, (int) $this->db->sql_fetchfield('forum_id'));
			$this->db->sql_freeresult($result);

			$sql = 'SELECT forum_id FROM ' . TOPICS_TABLE . ' WHERE topic_id = ' . $topic_id;
			$result = $this->db->sql_query($sql);
			$this->assertSame(2, (int) $this->db->sql_fetchfield('forum_id'));
			$this->db->sql_freeresult($result);

			$this->assertSame(0, $this->count_rows(FORUMS_TABLE, 'forum_id = ' . $source_forum_id));
			$this->assertSame(1, $this->count_rows('phpbb_thanks', 'post_id = ' . $post_id . ' AND forum_id = 2'));

			$row = $this->get_toplists_row('forum', $target_forum_name);
			$this->assertNotNull($row);
			$this->assertSame($before_count + 1, $row['count']);
			$crawler = self::request('GET', 'app.php/toplist?mode=forum');
			$this->assertStringNotContainsString($source_forum_name, $crawler->filter('html')->text());
		}
		finally
		{
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->set_config_value('thanks_forum_reput_view', $old_forum_reput);
			$this->cleanup_test_data($source_forum_id, $topic_id, [$giver_id], $post_id ? [$post_id] : []);
		}
	}

	public function test_acp_delete_forum_content_removes_thanks_and_notifications()
	{
		$this->get_db();

		$prefix = 'ds' . substr(uniqid(), -6);
		$giver_name = $prefix . 'giver';
		$giver_id = $this->create_registered_user($giver_name);
		$admin_id = $this->get_user_id('admin');

		$source_forum_id = $this->create_restricted_forum('Delete content source ' . $prefix);
		$source_forum_name = $this->get_forum_name($source_forum_id);
		$topic_id = 0;
		$post_ids = [];
		$old_flood_interval = $this->get_config_value('flood_interval');
		$old_forum_reput = $this->get_config_value('thanks_forum_reput_view');
		$title = 'Delete forum content sync ' . uniqid('', true);

		try
		{
			$this->set_config_value('flood_interval', 0);
			$this->set_config_value('thanks_forum_reput_view', 1);

			$this->login();
			$topic = $this->create_topic($source_forum_id, $title, 'Delete forum content body');
			$topic_id = (int) $topic['topic_id'];
			$post_ids[] = (int) $topic['post_id'];
			$reply = $this->create_post($source_forum_id, $topic_id, 'Re: ' . $title, 'Delete forum content reply');
			$post_ids[] = (int) $reply['post_id'];

			foreach ($post_ids as $post_id)
			{
				$this->insert_thanks($post_id, $topic_id, $source_forum_id, $admin_id, $giver_id);
			}

			$thanks_type_ids = $this->get_thanks_notification_type_ids();
			foreach ($post_ids as $post_id)
			{
				foreach ($thanks_type_ids as $type_id)
				{
					$notification_data = [
						'notification_type_id'	=> $type_id,
						'item_id'				=> $post_id,
						'item_parent_id'		=> $topic_id,
						'user_id'				=> $admin_id,
						'notification_time'		=> time(),
						'notification_read'		=> 0,
						'notification_data'		=> serialize(['thankers' => [['user_id' => $giver_id]]]),
					];
					$this->db->sql_query('INSERT INTO ' . NOTIFICATIONS_TABLE . ' ' . $this->db->sql_build_array('INSERT', $notification_data));

					$email_data = [
						'notification_type_id'	=> $type_id,
						'item_id'				=> $post_id,
						'item_parent_id'		=> $topic_id,
						'user_id'				=> $admin_id,
					];
					$this->db->sql_query('INSERT INTO phpbb_notification_emails ' . $this->db->sql_build_array('INSERT', $email_data));
				}
			}
			$this->purge_cache();

			$this->admin_login();
			$this->delete_forum_via_acp($source_forum_id, 'delete');

			$this->assertSame(0, $this->count_rows(FORUMS_TABLE, 'forum_id = ' . $source_forum_id));
			$this->assertSame(0, $this->count_rows(TOPICS_TABLE, 'topic_id = ' . $topic_id));
			$this->assertSame(0, $this->count_rows(POSTS_TABLE, $this->db->sql_in_set('post_id', $post_ids)));
			$this->assertSame(0, $this->count_rows('phpbb_thanks', $this->db->sql_in_set('post_id', $post_ids)));
			$this->assertSame(0, $this->count_rows('phpbb_thanks', 'forum_id = ' . $source_forum_id));
			$this->assertSame(0, $this->count_rows(NOTIFICATIONS_TABLE, $this->db->sql_in_set('item_id', $post_ids) . ' AND ' . $this->db->sql_in_set('notification_type_id', $thanks_type_ids)));
			$this->assertSame(0, $this->count_rows('phpbb_notification_emails', $this->db->sql_in_set('item_id', $post_ids) . ' AND ' . $this->db->sql_in_set('notification_type_id', $thanks_type_ids)));

			$crawler = self::request('GET', 'app.php/toplist?mode=forum');
			$html = $crawler->filter('html')->text();
			$this->assertStringNotContainsString('Warning:', $html);
			$this->assertStringNotContainsString('Undefined array key', $html);
			$this->assertStringNotContainsString($source_forum_name, $html);
		}
		finally
		{
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->set_config_value('thanks_forum_reput_view', $old_forum_reput);
			$this->cleanup_test_data($source_forum_id, $topic_id, [$giver_id], $post_ids);
		}
	}

	private function get_thanks_notification_type_ids()
	{
		$sql = 'SELECT notification_type_id
			FROM ' . NOTIFICATION_TYPES_TABLE . "
			WHERE notification_type_name IN (
				'gfksx.thanksforposts.notification.type.thanks',
				'gfksx.thanksforposts.notification.type.thanks_remove'
			)";
		$result = $this->db->sql_query($sql);
		$type_ids = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$type_ids[] = (int) $row['notification_type_id'];
		}
		$this->db->sql_freeresult($result);

		return $type_ids;
	}

	private function get_thanks_rows_by_topic($topic_id)
	{
		$sql = 'SELECT post_id, topic_id, forum_id, poster_id, user_id
			FROM phpbb_thanks
			WHERE topic_id = ' . (int) $topic_id . '
			ORDER BY post_id';
		$result = $this->db->sql_query($sql);
		$rows = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$rows[] = $row;
		}
		$this->db->sql_freeresult($result);

		return $rows;
	}

	private function get_thanks_rows_by_post($post_id)
	{
		$sql = 'SELECT post_id, topic_id, forum_id, poster_id, user_id
			FROM phpbb_thanks
			WHERE post_id = ' . (int) $post_id;
		$result = $this->db->sql_query($sql);
		$rows = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$rows[] = $row;
		}
		$this->db->sql_freeresult($result);

		return $rows;
	}

	private function create_restricted_forum($name)
	{
		$sql = 'SELECT * FROM ' . FORUMS_TABLE . ' WHERE forum_id = 2';
		$result = $this->db->sql_query($sql);
		$forum_row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);
		$this->assertNotEmpty($forum_row, 'The default forum is required to create a restricted test forum.');

		$sql = 'SELECT MAX(right_id) AS max_right FROM ' . FORUMS_TABLE;
		$result = $this->db->sql_query($sql);
		$max_right = (int) $this->db->sql_fetchfield('max_right');
		$this->db->sql_freeresult($result);

		$new_left = $max_right + 1;
		$new_right = $max_right + 2;

		$sql = 'UPDATE ' . FORUMS_TABLE . '
			SET right_id = right_id + 2
			WHERE right_id >= ' . $new_left;
		$this->db->sql_query($sql);

		unset($forum_row['forum_id']);
		$forum_row = array_merge($forum_row, [
			'parent_id'				=> 1,
			'left_id'				=> $new_left,
			'right_id'				=> $new_right,
			'forum_name'			=> $name,
			'forum_desc'			=> '',
			'forum_desc_bitfield'	=> '',
			'forum_desc_uid'		=> '',
			'forum_link'			=> '',
			'forum_password'		=> '',
			'forum_style'			=> 0,
			'forum_image'			=> '',
			'forum_rules'			=> '',
			'forum_rules_link'		=> '',
			'forum_rules_bitfield'	=> '',
			'forum_rules_uid'		=> '',
			'forum_topics_per_page'	=> 0,
			'forum_type'			=> FORUM_POST,
			'forum_status'			=> ITEM_UNLOCKED,
			'forum_last_post_id'	=> 0,
			'forum_last_poster_id'	=> 0,
			'forum_last_post_subject'=> '',
			'forum_last_post_time'	=> 0,
			'forum_last_poster_name'=> '',
			'forum_last_poster_colour'=> '',
			'forum_posts_approved'	=> 0,
			'forum_posts_unapproved'=> 0,
			'forum_posts_softdeleted'=> 0,
			'forum_topics_approved'	=> 0,
			'forum_topics_unapproved'=> 0,
			'forum_topics_softdeleted'=> 0,
		]);

		$sql = 'INSERT INTO ' . FORUMS_TABLE . ' ' . $this->db->sql_build_array('INSERT', $forum_row);
		$this->db->sql_query($sql);
		$forum_id = (int) $this->db->sql_nextid();
		$this->assertGreaterThan(0, $forum_id);

		// Copy forum permissions from the default forum except for the REGISTERED
		// group, so regular users cannot read the forum while administrators can.
		$sql = 'INSERT INTO ' . ACL_GROUPS_TABLE . ' (group_id, forum_id, auth_option_id, auth_role_id, auth_setting)
			SELECT group_id, ' . $forum_id . ', auth_option_id, auth_role_id, auth_setting
			FROM ' . ACL_GROUPS_TABLE . '
			WHERE forum_id = 2
				AND group_id <> 2';
		$this->db->sql_query($sql);

		$this->clear_all_user_permissions();
		$this->purge_cache();

		return $forum_id;
	}

	private function delete_restricted_forum($forum_id)
	{
		if (!$forum_id)
		{
			return;
		}

		$sql = 'SELECT left_id, right_id
			FROM ' . FORUMS_TABLE . '
			WHERE forum_id = ' . (int) $forum_id;
		$result = $this->db->sql_query($sql);
		$row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		$sql = 'DELETE FROM ' . ACL_GROUPS_TABLE . ' WHERE forum_id = ' . (int) $forum_id;
		$this->db->sql_query($sql);
		$sql = 'DELETE FROM ' . FORUMS_TABLE . ' WHERE forum_id = ' . (int) $forum_id;
		$this->db->sql_query($sql);

		if ($row)
		{
			$sql = 'UPDATE ' . FORUMS_TABLE . '
				SET right_id = right_id - 2
				WHERE right_id >= ' . (int) $row['right_id'];
			$this->db->sql_query($sql);
			$sql = 'UPDATE ' . FORUMS_TABLE . '
				SET left_id = left_id - 2
				WHERE left_id >= ' . (int) $row['left_id'];
			$this->db->sql_query($sql);
		}
	}

	private function move_topic($topic_id, $target_forum_id)
	{
		$this->add_lang('mcp');
		$crawler = $this->get_quickmod_page($topic_id, 'MOVE_TOPIC');
		$form = $crawler->selectButton($this->lang('YES'))->form();
		$form['to_forum_id'] = $target_forum_id;
		$crawler = self::submit($form);

		$html = $crawler->filter('html')->text();
		$this->assertContainsLang('TOPIC_MOVED_SUCCESS', $html);
		$this->assertStringNotContainsString('Warning:', $html);
		$this->assertStringNotContainsString('Undefined array key', $html);
	}

	private function merge_posts($source_topic_id, $destination_topic_id, array $post_ids)
	{
		$this->add_lang('mcp');
		$url = 'mcp.php?' . http_build_query([
			'i'				=> 'main',
			'mode'			=> 'topic_view',
			't'				=> (int) $source_topic_id,
			'action'		=> 'merge_posts',
			'to_topic_id'	=> (int) $destination_topic_id,
			'post_id_list'	=> array_map('intval', $post_ids),
			'sid'			=> $this->sid,
		]);

		$crawler = self::request('GET', $url);
		$form = $crawler->selectButton($this->lang('YES'))->form();
		$crawler = self::submit($form);

		$html = $crawler->filter('html')->text();
		$this->assertContainsLang('POSTS_MERGED_SUCCESS', $html);
		$this->assertStringNotContainsString('Warning:', $html);
		$this->assertStringNotContainsString('Undefined array key', $html);
	}

	private function delete_user_via_acp($user_id, $mode)
	{
		$this->login();
		$this->admin_login();

		$crawler = self::request('GET', 'adm/index.php?sid=' . $this->sid . '&i=users&mode=overview&u=' . (int) $user_id);
		$form = $crawler->filter('form#user_delete')->selectButton('Submit')->form();
		$form['delete_type'] = $mode;
		$crawler = self::submit($form);

		$form = $crawler->selectButton('Yes')->form();
		$crawler = self::submit($form);

		$html = $crawler->filter('html')->text();
		$this->assertStringNotContainsString('Warning:', $html);
		$this->assertStringNotContainsString('Undefined array key', $html);
	}

	private function change_poster_via_mcp($post_id, $username)
	{
		$crawler = self::request('GET', 'mcp.php?i=main&mode=post_details&f=2&p=' . (int) $post_id . '&sid=' . $this->sid);
		$form = $crawler->filter('form#mcp_chgposter')->selectButton('action[chgposter]')->form();
		$form['username'] = $username;
		$crawler = self::submit($form);

		$html = $crawler->filter('html')->text();
		$this->assertStringNotContainsString('Warning:', $html);
		$this->assertStringNotContainsString('Undefined array key', $html);
	}

	private function delete_forum_via_acp($forum_id, $action_posts, $posts_to_id = 0)
	{
		$crawler = self::request('GET', 'adm/index.php?sid=' . $this->sid . '&i=acp_forums&mode=manage&action=delete&f=' . (int) $forum_id);
		$form = $crawler->filter('form#acp_forum')->selectButton('Submit')->form();
		$form['action_posts'] = $action_posts;
		if ($action_posts === 'move')
		{
			$form['posts_to_id'] = (int) $posts_to_id;
		}
		$crawler = self::submit($form);

		$html = $crawler->filter('html')->text();
		$this->assertStringNotContainsString('Warning:', $html);
		$this->assertStringNotContainsString('Undefined array key', $html);
	}

	private function get_thanks_action_url($topic_id, $post_id)
	{
		$crawler = self::request('GET', "viewtopic.php?f=2&t={$topic_id}&sid={$this->sid}");
		$link = $crawler->filter('a[id="lnk_thanks_post' . (int) $post_id . '"]');
		$this->assertCount(1, $link, 'Expected a thanks action for post ' . (int) $post_id);

		return str_replace('./', '', html_entity_decode($link->attr('href')));
	}

	private function get_post_notifications($post_ids)
	{
		$post_ids = (array) $post_ids;
		$sql = 'SELECT n.user_id, n.item_id, n.notification_data, nt.notification_type_name
			FROM ' . NOTIFICATIONS_TABLE . ' n
			INNER JOIN ' . NOTIFICATION_TYPES_TABLE . ' nt
				ON nt.notification_type_id = n.notification_type_id
			WHERE ' . $this->db->sql_in_set('n.item_id', $post_ids) . '
			ORDER BY n.item_id ASC, nt.notification_type_name ASC';
		$result = $this->db->sql_query($sql);
		$rows = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$row['notification_data'] = $row['notification_data'] ? unserialize($row['notification_data']) : [];
			$rows[] = $row;
		}
		$this->db->sql_freeresult($result);

		return $rows;
	}

	private function get_notification_thanker_ids($row)
	{
		$thankers = $row['notification_data']['thankers'] ?? [];

		return array_map('intval', array_column($thankers, 'user_id'));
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

			return ['count' => $thanks_count];
		}

		return null;
	}

	private function cleanup_test_data($forum_id, $topic_id, array $user_ids, array $post_ids)
	{
		if (count($post_ids))
		{
			$sql = 'DELETE FROM phpbb_thanks
				WHERE ' . $this->db->sql_in_set('post_id', $post_ids);
			$this->db->sql_query($sql);

			$sql = 'DELETE FROM ' . NOTIFICATIONS_TABLE . '
				WHERE ' . $this->db->sql_in_set('item_id', $post_ids);
			$this->db->sql_query($sql);

			$sql = 'DELETE FROM phpbb_notification_emails
				WHERE ' . $this->db->sql_in_set('item_id', $post_ids);
			$this->db->sql_query($sql);
		}

		if ($topic_id)
		{
			$sql = 'DELETE FROM phpbb_thanks
				WHERE topic_id = ' . (int) $topic_id;
			$this->db->sql_query($sql);
		}

		if (count($user_ids))
		{
			$user_ids = array_values(array_filter(array_map('intval', $user_ids)));
			if (count($user_ids))
			{
				$sql = 'DELETE FROM phpbb_thanks
					WHERE ' . $this->db->sql_in_set('user_id', $user_ids) . '
						OR ' . $this->db->sql_in_set('poster_id', $user_ids);
				$this->db->sql_query($sql);
			}
		}

		if ($topic_id)
		{
			$sql = 'DELETE FROM ' . POSTS_TABLE . ' WHERE topic_id = ' . (int) $topic_id;
			$this->db->sql_query($sql);
			$sql = 'DELETE FROM ' . TOPICS_TABLE . ' WHERE topic_id = ' . (int) $topic_id;
			$this->db->sql_query($sql);
		}

		if ($forum_id)
		{
			$sql = 'DELETE FROM ' . POSTS_TABLE . ' WHERE forum_id = ' . (int) $forum_id;
			$this->db->sql_query($sql);
			$sql = 'DELETE FROM ' . TOPICS_TABLE . ' WHERE forum_id = ' . (int) $forum_id;
			$this->db->sql_query($sql);
			$this->delete_restricted_forum($forum_id);
			$this->clear_all_user_permissions();
		}

		$this->purge_cache();
	}

}
