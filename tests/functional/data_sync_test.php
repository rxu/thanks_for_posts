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
class data_sync_test extends \phpbb_functional_test_case
{
	static protected function setup_extensions()
	{
		return ['gfksx/thanksforposts'];
	}

	public function test_move_topic_to_restricted_forum_updates_thanks_and_stats()
	{
		$this->get_db();
		$this->add_lang_ext('gfksx/thanksforposts', 'thanks_mod');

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
			$this->insert_stats($author_id, 2, 2, 0);
			$this->insert_stats($giver_id, 2, 0, 2);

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

			$this->assertSame(0, (int) $this->get_stats_row($author_id, 2)['received_count']);
			$this->assertSame(2, (int) $this->get_stats_row($author_id, $forum_id)['received_count']);
			$this->assertSame(0, (int) $this->get_stats_row($giver_id, 2)['given_count']);
			$this->assertSame(2, (int) $this->get_stats_row($giver_id, $forum_id)['given_count']);

			$this->logout();
			$this->login($reader_name);
			$crawler = self::request('GET', 'app.php/thankslist/post/' . (int) $post_ids[0]);
			$this->assertStringContainsString($this->lang('THANKS_POST_NOT_FOUND'), $crawler->filter('html')->text());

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

	public function test_move_post_to_another_forum_updates_thanks_and_stats()
	{
		$this->get_db();
		$this->add_lang_ext('gfksx/thanksforposts', 'thanks_mod');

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
			$this->insert_stats($author_id, 2, 1, 0);
			$this->insert_stats($giver_id, 2, 0, 1);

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

			$this->assertSame(0, (int) $this->get_stats_row($author_id, 2)['received_count']);
			$this->assertSame(1, (int) $this->get_stats_row($author_id, $forum_id)['received_count']);
			$this->assertSame(0, (int) $this->get_stats_row($giver_id, 2)['given_count']);
			$this->assertSame(1, (int) $this->get_stats_row($giver_id, $forum_id)['given_count']);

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

	public function test_merge_posts_within_forum_keeps_stats()
	{
		$this->get_db();
		$this->add_lang_ext('gfksx/thanksforposts', 'thanks_mod');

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
			$this->insert_stats($author_id, 2, 1, 0);
			$this->insert_stats($giver_id, 2, 0, 1);

			$this->login();
			$this->merge_posts($source_topic_id, $destination_topic_id, [(int) $reply['post_id']]);

			$thanks_rows = $this->get_thanks_rows_by_post((int) $reply['post_id']);
			$this->assertCount(1, $thanks_rows);
			$this->assertSame(2, (int) $thanks_rows[0]['forum_id']);
			$this->assertSame($destination_topic_id, (int) $thanks_rows[0]['topic_id']);

			$this->assertSame(1, (int) $this->get_stats_row($author_id, 2)['received_count']);
			$this->assertSame(1, (int) $this->get_stats_row($giver_id, 2)['given_count']);
			$this->assertSame(1, (int) $this->get_total_stats($author_id)['received_count']);
			$this->assertSame(1, (int) $this->get_total_stats($giver_id)['given_count']);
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

	public function test_delete_user_retain_removes_thanks_and_adjusts_counters()
	{
		$this->get_db();
		$this->add_lang_ext('gfksx/thanksforposts', 'thanks_mod');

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
			$this->insert_stats($victim_id, 2, 1, 1);
			$this->insert_stats($other_id, 2, 1, 1);

			$this->delete_user_via_acp($victim_id, 'retain');

			$this->assertSame(0, $this->count_rows(USERS_TABLE, 'user_id = ' . $victim_id));
			$this->assertSame(0, $this->count_rows('phpbb_thanks', '(poster_id = ' . $victim_id . ' OR user_id = ' . $victim_id . ')'));
			$this->assertSame(0, $this->count_rows('phpbb_thanks', $this->db->sql_in_set('post_id', $post_ids)));
			$this->assertSame(0, $this->count_rows('phpbb_thanks_stats', 'user_id = ' . $victim_id));
			$this->assertSame(1, $this->count_rows(POSTS_TABLE, 'post_id = ' . $victim_post_id . ' AND poster_id = ' . ANONYMOUS));

			$other_stats = $this->get_stats_row($other_id, 2);
			$this->assertSame(0, (int) $other_stats['received_count']);
			$this->assertSame(0, (int) $other_stats['given_count']);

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
		$this->add_lang_ext('gfksx/thanksforposts', 'thanks_mod');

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
			$this->insert_stats($victim_id, 2, 1, 1);
			$this->insert_stats($other_id, 2, 1, 1);

			$this->delete_user_via_acp($victim_id, 'remove');

			$this->assertSame(0, $this->count_rows(USERS_TABLE, 'user_id = ' . $victim_id));
			$this->assertSame(0, $this->count_rows(POSTS_TABLE, 'poster_id = ' . $victim_id));
			$this->assertSame(0, $this->count_rows('phpbb_thanks', '(poster_id = ' . $victim_id . ' OR user_id = ' . $victim_id . ')'));
			$this->assertSame(0, $this->count_rows('phpbb_thanks', $this->db->sql_in_set('post_id', $post_ids)));
			$this->assertSame(0, $this->count_rows('phpbb_thanks_stats', 'user_id = ' . $victim_id));

			$other_stats = $this->get_stats_row($other_id, 2);
			$this->assertSame(0, (int) $other_stats['received_count']);
			$this->assertSame(0, (int) $other_stats['given_count']);
		}
		finally
		{
			$this->cleanup_test_data(0, $topic_id, [$victim_id, $other_id], $post_ids);
		}
	}

	private function create_registered_user($username)
	{
		$this->create_user($username);
		$this->remove_user_group('NEWLY_REGISTERED', [$username]);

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

	private function get_stats_row($user_id, $forum_id)
	{
		$sql = 'SELECT received_count, given_count
			FROM phpbb_thanks_stats
			WHERE user_id = ' . (int) $user_id . '
				AND forum_id = ' . (int) $forum_id;
		$result = $this->db->sql_query($sql);
		$row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		return $row ?: [
			'received_count'	=> 0,
			'given_count'		=> 0,
		];
	}

	private function get_total_stats($user_id)
	{
		$sql = 'SELECT SUM(received_count) AS received_count, SUM(given_count) AS given_count
			FROM phpbb_thanks_stats
			WHERE user_id = ' . (int) $user_id;
		$result = $this->db->sql_query($sql);
		$row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		return $row ?: [
			'received_count'	=> 0,
			'given_count'		=> 0,
		];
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

	private function count_rows($table, $where_sql)
	{
		$sql = 'SELECT COUNT(*) AS row_count
			FROM ' . $table . '
			WHERE ' . $where_sql;
		$result = $this->db->sql_query($sql);
		$count = (int) $this->db->sql_fetchfield('row_count');
		$this->db->sql_freeresult($result);

		return $count;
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
		$this->assertStringContainsString($this->lang('TOPIC_MOVED_SUCCESS'), $html);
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
		$this->assertStringContainsString($this->lang('POSTS_MERGED_SUCCESS'), $html);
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

	private function cleanup_test_data($forum_id, $topic_id, array $user_ids, array $post_ids)
	{
		if (count($post_ids))
		{
			$sql = 'DELETE FROM phpbb_thanks
				WHERE ' . $this->db->sql_in_set('post_id', $post_ids);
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

				$sql = 'DELETE FROM phpbb_thanks_stats
					WHERE ' . $this->db->sql_in_set('user_id', $user_ids);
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

	private function clear_user_permissions($user_id)
	{
		$sql = 'UPDATE ' . USERS_TABLE . "
			SET user_permissions = '', user_perm_from = 0
			WHERE user_id = " . (int) $user_id;
		$this->db->sql_query($sql);
	}

	private function clear_all_user_permissions()
	{
		$sql = 'UPDATE ' . USERS_TABLE . "
			SET user_permissions = '', user_perm_from = 0";
		$this->db->sql_query($sql);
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
}
