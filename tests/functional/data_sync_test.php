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

			$thanks_type_ids = $this->get_thanks_notification_type_ids();
			foreach ($thanks_type_ids as $type_id)
			{
				$this->db->sql_query('INSERT INTO ' . NOTIFICATIONS_TABLE . ' ' . $this->db->sql_build_array('INSERT', [
					'notification_type_id'	=> $type_id,
					'item_id'				=> (int) $reply['post_id'],
					'item_parent_id'		=> $source_topic_id,
					'user_id'				=> $author_id,
					'notification_time'		=> time(),
					'notification_read'		=> 0,
					'notification_data'		=> serialize(['thankers' => [['user_id' => $giver_id]]]),
				]));
				$this->insert_notification_email($type_id, (int) $reply['post_id'], $source_topic_id, $author_id);
			}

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
			$this->assertSame(count($thanks_type_ids), $this->count_rows(NOTIFICATIONS_TABLE, 'item_id = ' . (int) $reply['post_id'] . ' AND item_parent_id = ' . $destination_topic_id));
			$this->assertSame(count($thanks_type_ids), $this->count_rows('phpbb_notification_emails', 'item_id = ' . (int) $reply['post_id'] . ' AND item_parent_id = ' . $destination_topic_id));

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
						'user_id'				=> ($post_id === $victim_post_id) ? $victim_id : $other_id,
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
			$this->assertSame(0, $this->count_rows(NOTIFICATIONS_TABLE, 'item_id = ' . $victim_post_id . ' AND ' . $this->db->sql_in_set('notification_type_id', $thanks_type_ids)));
			$this->assertSame(2, $this->count_rows(NOTIFICATIONS_TABLE, 'item_id = ' . $other_post_id . ' AND ' . $this->db->sql_in_set('notification_type_id', $thanks_type_ids)));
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

	public function test_mcp_change_poster_preserves_thanks_history()
	{
		$this->get_db();

		$prefix = 'ds' . substr(uniqid(), -6);
		$old_name = $prefix . 'old';
		$new_name = $prefix . 'new';
		$giver_name = $prefix . 'giver';
		$giver2_name = $prefix . 'giver2';

		$old_id = $this->create_registered_user($old_name);
		$new_id = $this->create_registered_user($new_name);
		$giver_id = $this->create_registered_user($giver_name);
		$giver2_id = $this->create_registered_user($giver2_name);

		$topic_id = $post_id = 0;
		$old_flood_interval = $this->get_config_value('flood_interval');
		$old_remove_thanks = $this->get_config_value('remove_thanks');
		$title = 'Change poster history ' . uniqid('', true);

		try
		{
			$this->set_config_value('flood_interval', 0);
			$this->set_config_value('remove_thanks', 1);

			$this->login($old_name);
			$topic = $this->create_topic(2, $title, 'Change poster history body');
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
			$this->assertSame($old_id, (int) $thanks_rows[0]['poster_id']);
			$this->assertSame($giver_id, (int) $thanks_rows[0]['user_id']);

			$old_data = $this->request_profile_data($old_id, false);
			$this->assertSame(1, (int) $old_data['total']);
			$this->assertStringContainsString($giver_name, $old_data['html']);

			$new_data = $this->request_profile_data($new_id, false);
			$this->assertSame(0, (int) $new_data['total']);

			$giver_data = $this->request_profile_data($giver_id, true);
			$this->assertSame(1, (int) $giver_data['total']);

			// The givens list keeps the historical recipient as the post author.
			$crawler = self::request('GET', 'app.php/thankslist/givens/' . $giver_id . '/true');
			$author_cell = $crawler->filter('div.search.post dt.author');
			$this->assertCount(1, $author_cell);
			$this->assertStringContainsString($old_name, $author_cell->text());
			$this->assertStringNotContainsString($new_name, $author_cell->text());
			$this->assertStringContainsString('u=' . $old_id, (string) $author_cell->filter('a')->attr('href'));

			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(1, $rows);
			$this->assertSame('gfksx.thanksforposts.notification.type.thanks', $rows[0]['notification_type_name']);
			$this->assertSame($old_id, (int) $rows[0]['user_id']);
			$this->assertSame($old_id, (int) $rows[0]['notification_data']['poster_id']);
			$this->assertSame($post_id, (int) $rows[0]['notification_data']['post_id']);
			$this->assertSame([$giver_id], $this->get_notification_thanker_ids($rows[0]));

			// Future thanks notify the current author without rewriting the old notification.
			$this->logout();
			$this->login($giver2_name);
			self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));
			$this->logout();

			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(2, $rows);
			$rows_by_user = [];
			foreach ($rows as $row)
			{
				$rows_by_user[(int) $row['user_id']][$row['notification_type_name']] = $row;
			}
			$this->assertSame([$giver_id], $this->get_notification_thanker_ids($rows_by_user[$old_id]['gfksx.thanksforposts.notification.type.thanks']));
			$this->assertSame($old_id, (int) $rows_by_user[$old_id]['gfksx.thanksforposts.notification.type.thanks']['notification_data']['poster_id']);
			$this->assertSame([$giver2_id], $this->get_notification_thanker_ids($rows_by_user[$new_id]['gfksx.thanksforposts.notification.type.thanks']));
			$this->assertSame($new_id, (int) $rows_by_user[$new_id]['gfksx.thanksforposts.notification.type.thanks']['notification_data']['poster_id']);

			// Removing the original thank notifies the original author only.
			$this->login($giver_name);
			self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));
			$this->logout();

			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(3, $rows);
			$rows_by_user = [];
			foreach ($rows as $row)
			{
				$rows_by_user[(int) $row['user_id']][$row['notification_type_name']] = $row;
			}
			$this->assertSame([$giver_id], $this->get_notification_thanker_ids($rows_by_user[$old_id]['gfksx.thanksforposts.notification.type.thanks']));
			$this->assertSame([$giver_id], $this->get_notification_thanker_ids($rows_by_user[$old_id]['gfksx.thanksforposts.notification.type.thanks_remove']));
			$this->assertSame($old_id, (int) $rows_by_user[$old_id]['gfksx.thanksforposts.notification.type.thanks_remove']['notification_data']['poster_id']);
			$this->assertSame([$giver2_id], $this->get_notification_thanker_ids($rows_by_user[$new_id]['gfksx.thanksforposts.notification.type.thanks']));
		}
		finally
		{
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->set_config_value('remove_thanks', $old_remove_thanks);
			$this->cleanup_test_data(0, $topic_id, [$old_id, $new_id, $giver_id, $giver2_id], $post_id ? [$post_id] : []);
		}
	}

	public function test_delete_user_keeps_notification_history()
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
			$this->assertSame([$giver_a_id, $giver_b_id], $this->get_notification_thanker_ids($rows[0]));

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
		$admin_id = (int) key($this->user_exists('admin'));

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
		$admin_id = (int) key($this->user_exists('admin'));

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
			$orphan_post = $this->create_post($source_forum_id, $topic_id, 'Re: ' . $title, 'Delete forum content orphan');
			$orphan_post_id = (int) $orphan_post['post_id'];
			$post_ids[] = $orphan_post_id;

			$thanks_post_ids = [$post_ids[0], $post_ids[1]];
			foreach ($thanks_post_ids as $post_id)
			{
				$this->insert_thanks($post_id, $topic_id, $source_forum_id, $admin_id, $giver_id);
			}

			$thanks_type_ids = $this->get_thanks_notification_type_ids();
			$remove_type = 'gfksx.thanksforposts.notification.type.thanks_remove';
			$remove_type_id = $this->get_notification_type_id($remove_type);
			foreach ($thanks_post_ids as $post_id)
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

			// A post without thanks rows can still have thanks_remove notifications.
			$this->assertSame(0, $this->count_rows('phpbb_thanks', 'post_id = ' . $orphan_post_id));
			$this->db->sql_query('INSERT INTO ' . NOTIFICATIONS_TABLE . ' ' . $this->db->sql_build_array('INSERT', [
				'notification_type_id'	=> $remove_type_id,
				'item_id'				=> $orphan_post_id,
				'item_parent_id'		=> $topic_id,
				'user_id'				=> $admin_id,
				'notification_time'		=> time(),
				'notification_read'		=> 0,
				'notification_data'		=> serialize(['thankers' => [['user_id' => $giver_id]]]),
			]));
			$this->db->sql_query('INSERT INTO phpbb_notification_emails ' . $this->db->sql_build_array('INSERT', [
				'notification_type_id'	=> $remove_type_id,
				'item_id'				=> $orphan_post_id,
				'item_parent_id'		=> $topic_id,
				'user_id'				=> $admin_id,
			]));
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

	public function test_mcp_change_poster_preserves_all_thanks_history()
	{
		$this->get_db();

		$prefix = 'ds' . substr(uniqid(), -6);
		$old_name = $prefix . 'old';
		$new_name = $prefix . 'new';
		$other_name = $prefix . 'other';

		$old_id = $this->create_registered_user($old_name);
		$new_id = $this->create_registered_user($new_name);
		$other_id = $this->create_registered_user($other_name);

		$topic_id = $post_id = 0;
		$old_flood_interval = $this->get_config_value('flood_interval');
		$title = 'Change poster self thanks ' . uniqid('', true);

		try
		{
			$this->set_config_value('flood_interval', 0);

			$this->login($old_name);
			$topic = $this->create_topic(2, $title, 'Change poster self thanks body');
			$topic_id = (int) $topic['topic_id'];
			$post_id = (int) $topic['post_id'];
			$this->logout();

			$this->db->sql_query('DELETE FROM ' . NOTIFICATIONS_TABLE . ' WHERE item_id = ' . $post_id);
			$this->db->sql_query('DELETE FROM phpbb_notification_emails WHERE item_id = ' . $post_id);

			foreach ([$new_name, $other_name] as $giver_name)
			{
				$this->login($giver_name);
				self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));
				$this->logout();
			}

			$this->assertCount(2, $this->get_thanks_rows_by_post($post_id));

			$this->login();
			$this->change_poster_via_mcp($post_id, $new_name);

			$thanks_rows = $this->get_thanks_rows_by_post($post_id);
			$this->assertCount(2, $thanks_rows);
			$thanks_by_user = [];
			foreach ($thanks_rows as $thanks_row)
			{
				$thanks_by_user[(int) $thanks_row['user_id']] = $thanks_row;
			}
			$this->assertSame($old_id, (int) $thanks_by_user[$new_id]['poster_id']);
			$this->assertSame($old_id, (int) $thanks_by_user[$other_id]['poster_id']);

			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(1, $rows);
			$this->assertSame('gfksx.thanksforposts.notification.type.thanks', $rows[0]['notification_type_name']);
			$this->assertSame($old_id, (int) $rows[0]['user_id']);
			$this->assertSame($old_id, (int) $rows[0]['notification_data']['poster_id']);
			$this->assertSame([$other_id, $new_id], $this->get_notification_thanker_ids($rows[0]));

			$old_received = $this->request_profile_data($old_id, false);
			$this->assertSame(2, (int) $old_received['total']);

			$new_received = $this->request_profile_data($new_id, false);
			$this->assertSame(0, (int) $new_received['total']);

			$new_given = $this->request_profile_data($new_id, true);
			$this->assertSame(1, (int) $new_given['total']);

			$other_given = $this->request_profile_data($other_id, true);
			$this->assertSame(1, (int) $other_given['total']);

			// ACP refresh leaves the historical poster_id attribution untouched.
			$this->login();
			$this->admin_login();

			$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-gfksx-thanksforposts-acp-acp_thanks_refresh_module&mode=thanks");
			$form = $crawler->selectButton('Refresh')->form();
			$crawler = self::submit($form);
			$form = $crawler->selectButton('Yes')->form();
			$crawler = self::submit($form);
			$this->assertContainsLang('THANKS_REFRESHED_MSG', $crawler->filter('div[class="successbox"] > p')->text());
			$this->assertSame('0', trim($crawler->filter('dd > span')->eq(0)->text()));

			$thanks_rows = $this->get_thanks_rows_by_post($post_id);
			$this->assertCount(2, $thanks_rows);
			foreach ($thanks_rows as $thanks_row)
			{
				$this->assertSame($old_id, (int) $thanks_row['poster_id']);
			}

			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(1, $rows);
			$this->assertSame($old_id, (int) $rows[0]['user_id']);
			$this->assertSame($old_id, (int) $rows[0]['notification_data']['poster_id']);

			$this->assertSame(2, (int) $this->request_profile_data($old_id, false)['total']);
			$this->assertSame(0, (int) $this->request_profile_data($new_id, false)['total']);
		}
		finally
		{
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->cleanup_test_data(0, $topic_id, [$old_id, $new_id, $other_id], $post_id ? [$post_id] : []);
		}
	}

	public function test_delete_user_keeps_thanks_remove_history()
	{
		$this->get_db();

		$prefix = 'ds' . substr(uniqid(), -6);
		$author_name = $prefix . 'author';
		$giver_name = $prefix . 'giver';

		$author_id = $this->create_registered_user($author_name);
		$giver_id = $this->create_registered_user($giver_name);

		$topic_id = $post_id = 0;
		$old_flood_interval = $this->get_config_value('flood_interval');
		$old_remove_thanks = $this->get_config_value('remove_thanks');
		$title = 'Delete user remove notice ' . uniqid('', true);

		try
		{
			$this->set_config_value('flood_interval', 0);
			$this->set_config_value('remove_thanks', 1);

			$this->login($author_name);
			$topic = $this->create_topic(2, $title, 'Delete user remove notice body');
			$topic_id = (int) $topic['topic_id'];
			$post_id = (int) $topic['post_id'];
			$this->logout();

			$this->db->sql_query('DELETE FROM ' . NOTIFICATIONS_TABLE . ' WHERE item_id = ' . $post_id);
			$this->db->sql_query('DELETE FROM phpbb_notification_emails WHERE item_id = ' . $post_id);

			$this->login($giver_name);
			self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));
			self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));
			$this->logout();

			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(2, $rows);
			$this->assertSame('gfksx.thanksforposts.notification.type.thanks', $rows[0]['notification_type_name']);
			$this->assertSame('gfksx.thanksforposts.notification.type.thanks_remove', $rows[1]['notification_type_name']);
			$this->assertSame($author_id, (int) $rows[1]['user_id']);
			$this->assertSame([$giver_id], $this->get_notification_thanker_ids($rows[1]));

			$remove_type_id = $this->get_notification_type_id('gfksx.thanksforposts.notification.type.thanks_remove');
			$this->assertGreaterThan(0, $remove_type_id);

			$this->insert_notification_email($remove_type_id, $post_id, $topic_id, $author_id);
			$this->assertSame(1, $this->count_rows('phpbb_notification_emails', 'item_id = ' . $post_id));

			$this->delete_user_via_acp($giver_id, 'retain');

			$this->assertSame(0, $this->count_rows(USERS_TABLE, 'user_id = ' . $giver_id));
			$this->assertSame(0, $this->count_rows('phpbb_thanks', 'post_id = ' . $post_id));

			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(2, $rows);
			$this->assertSame($author_id, (int) $rows[1]['user_id']);
			$this->assertSame([$giver_id], $this->get_notification_thanker_ids($rows[1]));
			$this->assertSame(1, $this->count_rows('phpbb_notification_emails', 'item_id = ' . $post_id));
		}
		finally
		{
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->set_config_value('remove_thanks', $old_remove_thanks);
			$this->cleanup_test_data(0, $topic_id, [$author_id, $giver_id], $post_id ? [$post_id] : []);
		}
	}

	public function test_delete_user_keeps_thanks_remove_notification_history()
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
		$old_remove_thanks = $this->get_config_value('remove_thanks');
		$thanks_type = 'gfksx.thanksforposts.notification.type.thanks';
		$remove_type = 'gfksx.thanksforposts.notification.type.thanks_remove';
		$title = 'Delete user remove thankers ' . uniqid('', true);

		try
		{
			$this->set_config_value('flood_interval', 0);
			$this->set_config_value('remove_thanks', 1);

			$this->login($author_name);
			$topic = $this->create_topic(2, $title, 'Delete user remove thankers body');
			$topic_id = (int) $topic['topic_id'];
			$post_id = (int) $topic['post_id'];
			$this->logout();

			$this->db->sql_query('DELETE FROM ' . NOTIFICATIONS_TABLE . ' WHERE item_id = ' . $post_id);
			$this->db->sql_query('DELETE FROM phpbb_notification_emails WHERE item_id = ' . $post_id);

			foreach ([$giver_a_name, $giver_b_name] as $giver_name)
			{
				$this->login($giver_name);
				self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));
				$this->logout();
			}

			foreach ([$giver_a_name, $giver_b_name] as $giver_name)
			{
				$this->login($giver_name);
				self::request('GET', $this->get_thanks_action_url($topic_id, $post_id));
				$this->logout();
			}

			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(2, $rows);
			$this->assertSame($thanks_type, $rows[0]['notification_type_name']);
			$this->assertSame([$giver_b_id, $giver_a_id], $this->get_notification_thanker_ids($rows[0]));
			$this->assertSame($remove_type, $rows[1]['notification_type_name']);
			$this->assertSame([$giver_b_id, $giver_a_id], $this->get_notification_thanker_ids($rows[1]));

			$remove_type_id = $this->get_notification_type_id($remove_type);
			$this->insert_notification_email($remove_type_id, $post_id, $topic_id, $author_id);

			$this->delete_user_via_acp($giver_a_id, 'retain');

			$this->assertSame(0, $this->count_rows(USERS_TABLE, 'user_id = ' . $giver_a_id));
			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(2, $rows);
			$this->assertSame($thanks_type, $rows[0]['notification_type_name']);
			$this->assertSame([$giver_b_id, $giver_a_id], $this->get_notification_thanker_ids($rows[0]));
			$this->assertSame($remove_type, $rows[1]['notification_type_name']);
			$this->assertSame([$giver_b_id, $giver_a_id], $this->get_notification_thanker_ids($rows[1]));
			$this->assertSame(1, $this->count_rows('phpbb_notification_emails', 'item_id = ' . $post_id . ' AND notification_type_id = ' . $remove_type_id));

			$this->delete_user_via_acp($giver_b_id, 'retain');

			$this->assertSame(0, $this->count_rows(USERS_TABLE, 'user_id = ' . $giver_b_id));
			$rows = $this->get_post_notifications($post_id);
			$this->assertCount(2, $rows);
			$this->assertSame($thanks_type, $rows[0]['notification_type_name']);
			$this->assertSame([$giver_b_id, $giver_a_id], $this->get_notification_thanker_ids($rows[0]));
			$this->assertSame($remove_type, $rows[1]['notification_type_name']);
			$this->assertSame([$giver_b_id, $giver_a_id], $this->get_notification_thanker_ids($rows[1]));
			$this->assertSame(1, $this->count_rows('phpbb_notification_emails', 'item_id = ' . $post_id . ' AND notification_type_id = ' . $remove_type_id));
		}
		finally
		{
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->set_config_value('remove_thanks', $old_remove_thanks);
			$this->cleanup_test_data(0, $topic_id, [$author_id, $giver_a_id, $giver_b_id], $post_id ? [$post_id] : []);
		}
	}

	public function test_delete_user_keeps_other_email_only_thanks_remove_notifications()
	{
		$this->get_db();

		$prefix = 'ds' . substr(uniqid(), -6);
		$author_name = $prefix . 'author';
		$giver_name = $prefix . 'giver';
		$author_id = $this->create_registered_user($author_name);
		$giver_id = $this->create_registered_user($giver_name);

		$topic_id = 0;
		$post_ids = [];
		$old_flood_interval = $this->get_config_value('flood_interval');
		$remove_type = 'gfksx.thanksforposts.notification.type.thanks_remove';
		$title = 'Delete user email only remove ' . uniqid('', true);

		try
		{
			$this->set_config_value('flood_interval', 0);

			$this->login($author_name);
			$topic = $this->create_topic(2, $title, 'Delete user email only remove body');
			$topic_id = (int) $topic['topic_id'];
			$post_ids[] = (int) $topic['post_id'];
			$reply = $this->create_post(2, $topic_id, 'Re: ' . $title, 'Delete user email only remove reply');
			$post_ids[] = (int) $reply['post_id'];
			$this->logout();

			$this->db->sql_query('DELETE FROM ' . NOTIFICATIONS_TABLE . ' WHERE ' . $this->db->sql_in_set('item_id', $post_ids));
			$this->db->sql_query('DELETE FROM phpbb_notification_emails WHERE ' . $this->db->sql_in_set('item_id', $post_ids));

			$remove_type_id = $this->get_notification_type_id($remove_type);
			$this->insert_notification_email($remove_type_id, $post_ids[0], $topic_id, $author_id);
			$this->insert_notification_email($remove_type_id, $post_ids[0], $topic_id, $giver_id);
			$this->insert_notification_email($remove_type_id, $post_ids[1], $topic_id, $author_id);
			$this->assertSame(0, $this->count_rows(NOTIFICATIONS_TABLE, $this->db->sql_in_set('item_id', $post_ids)));

			$this->delete_user_via_acp($giver_id, 'retain');

			$this->assertSame(0, $this->count_rows(USERS_TABLE, 'user_id = ' . $giver_id));
			$this->assertSame(0, $this->count_rows('phpbb_notification_emails', 'item_id = ' . $post_ids[0] . ' AND notification_type_id = ' . $remove_type_id . ' AND user_id = ' . $giver_id));
			$this->assertSame(1, $this->count_rows('phpbb_notification_emails', 'item_id = ' . $post_ids[0] . ' AND notification_type_id = ' . $remove_type_id . ' AND user_id = ' . $author_id));
			$this->assertSame(1, $this->count_rows('phpbb_notification_emails', 'item_id = ' . $post_ids[1] . ' AND notification_type_id = ' . $remove_type_id . ' AND user_id = ' . $author_id));
			$this->assertSame(2, $this->count_rows('phpbb_notification_emails', $this->db->sql_in_set('item_id', $post_ids)));
		}
		finally
		{
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->cleanup_test_data(0, $topic_id, [$author_id, $giver_id], $post_ids);
		}
	}
}
