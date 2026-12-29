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
 * Base class with shared helpers for the extension functional tests.
 */
abstract class thanksforposts_functional_test_case extends \phpbb_functional_test_case
{
	/** @var bool Whether the shared thanks fixture has been created in this PHPUnit process */
	protected static $thanks_fixture_seeded = false;

	static protected function setup_extensions()
	{
		return ['gfksx/thanksforposts'];
	}

	protected function setUp(): void
	{
		parent::setUp();

		// Core's ACP index divides by the board age, which is zero on a board
		// installed in the same second as the first admin request.
		$board_startdate = (int) $this->get_config_value('board_startdate');
		if (time() - $board_startdate < 60)
		{
			$this->set_config_value('board_startdate', time() - 86400);
		}

		$this->add_lang_ext('gfksx/thanksforposts', ['info_acp_thanks', 'thanks_mod']);
	}

	/**
	 * Create a registered user outside of the NEWLY_REGISTERED group.
	 *
	 * @param string $username
	 * @param bool   $administrator
	 * @return int
	 */
	protected function create_registered_user($username, $administrator = false)
	{
		$user_id = (int) $this->create_user($username);
		$this->remove_user_group('NEWLY_REGISTERED', [$username]);
		if ($administrator)
		{
			$this->add_user_group('ADMINISTRATORS', [$username]);
		}
		$this->clear_user_permissions($user_id);

		return $user_id;
	}

	/**
	 * @param string $name
	 * @return string
	 */
	protected function get_config_value($name)
	{
		$db = $this->get_db();
		$sql = 'SELECT config_value
			FROM ' . CONFIG_TABLE . "
			WHERE config_name = '" . $db->sql_escape($name) . "'";
		$result = $db->sql_query($sql);
		$value = $db->sql_fetchfield('config_value');
		$db->sql_freeresult($result);

		return $value;
	}

	/**
	 * @param string $name
	 * @param mixed  $value
	 * @return void
	 */
	protected function set_config_value($name, $value)
	{
		$db = $this->get_db();
		$sql = 'UPDATE ' . CONFIG_TABLE . "
			SET config_value = '" . $db->sql_escape((string) $value) . "'
			WHERE config_name = '" . $db->sql_escape($name) . "'";
		$db->sql_query($sql);
		$this->purge_cache();
	}

	/**
	 * @param string $option
	 * @return int
	 */
	protected function get_acl_option_id($option)
	{
		$db = $this->get_db();
		$sql = 'SELECT auth_option_id
			FROM ' . ACL_OPTIONS_TABLE . "
			WHERE auth_option = '" . $db->sql_escape($option) . "'";
		$result = $db->sql_query($sql);
		$option_id = (int) $db->sql_fetchfield('auth_option_id');
		$db->sql_freeresult($result);

		return $option_id;
	}

	/**
	 * phpBB caches a user's resolved permissions in the user_permissions
	 * column of the users table. Clear it so the next request recomputes
	 * them from the (possibly changed) ACL tables.
	 *
	 * @param int $user_id
	 * @return void
	 */
	protected function clear_user_permissions($user_id)
	{
		$db = $this->get_db();
		$sql = 'UPDATE ' . USERS_TABLE . "
			SET user_permissions = '', user_perm_from = 0
			WHERE user_id = " . (int) $user_id;
		$db->sql_query($sql);
	}

	/**
	 * @return void
	 */
	protected function clear_all_user_permissions()
	{
		$db = $this->get_db();
		$sql = 'UPDATE ' . USERS_TABLE . "
			SET user_permissions = '', user_perm_from = 0";
		$db->sql_query($sql);
	}

	/**
	 * @param int $post_id
	 * @param int $topic_id
	 * @param int $forum_id
	 * @param int $poster_id
	 * @param int $user_id
	 * @return void
	 */
	protected function insert_thanks($post_id, $topic_id, $forum_id, $poster_id, $user_id)
	{
		$db = $this->get_db();
		$sql = 'INSERT INTO phpbb_thanks ' . $db->sql_build_array('INSERT', [
			'post_id'		=> (int) $post_id,
			'poster_id'		=> (int) $poster_id,
			'user_id'		=> (int) $user_id,
			'topic_id'		=> (int) $topic_id,
			'forum_id'		=> (int) $forum_id,
			'thanks_time'	=> time(),
		]);
		$db->sql_query($sql);
	}

	/**
	 * @param string $table
	 * @param string $where_sql
	 * @return int
	 */
	protected function count_rows($table, $where_sql)
	{
		$db = $this->get_db();
		$sql = 'SELECT COUNT(*) AS row_count
			FROM ' . $table . '
			WHERE ' . $where_sql;
		$result = $db->sql_query($sql);
		$count = (int) $db->sql_fetchfield('row_count');
		$db->sql_freeresult($result);

		return $count;
	}

	/**
	 * @param string $table
	 * @return array
	 */
	protected function fetch_all($table)
	{
		$db = $this->get_db();
		$result = $db->sql_query('SELECT * FROM ' . $table);
		$rows = $db->sql_fetchrowset($result);
		$db->sql_freeresult($result);

		return $rows;
	}

	/**
	 * @param string $path
	 * @return array
	 */
	protected function request_ajax_json($path)
	{
		self::$client->request(
			'GET',
			self::$root_url . $path,
			[],
			[],
			['HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest']
		);
		$data = json_decode(self::get_content(), true);
		$this->assertIsArray($data);

		return $data;
	}

	/**
	 * @param int  $user_id
	 * @param bool $give
	 * @return array
	 */
	protected function request_profile_data($user_id, $give)
	{
		return $this->request_ajax_json(
			'app.php/thankslist/profile/' . (int) $user_id . '/' . ($give ? 'true' : 'false')
		);
	}

	/**
	 * @return int[]
	 */
	protected function get_thanks_notification_type_ids()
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

	/**
	 * @param string $type_name
	 * @return int
	 */
	protected function get_notification_type_id($type_name)
	{
		$sql = 'SELECT notification_type_id
			FROM ' . NOTIFICATION_TYPES_TABLE . "
			WHERE notification_type_name = '" . $this->db->sql_escape($type_name) . "'";
		$result = $this->db->sql_query($sql);
		$type_id = (int) $this->db->sql_fetchfield('notification_type_id');
		$this->db->sql_freeresult($result);

		return $type_id;
	}

	/**
	 * @param int $type_id
	 * @param int $post_id
	 * @param int $topic_id
	 * @param int $user_id
	 * @return void
	 */
	protected function insert_notification_email($type_id, $post_id, $topic_id, $user_id)
	{
		$this->db->sql_query('INSERT INTO phpbb_notification_emails ' . $this->db->sql_build_array('INSERT', [
			'notification_type_id'	=> (int) $type_id,
			'item_id'				=> (int) $post_id,
			'item_parent_id'		=> (int) $topic_id,
			'user_id'				=> (int) $user_id,
		]));
	}

	/**
	 * @param int $topic_id
	 * @return array
	 */
	protected function get_thanks_rows_by_topic($topic_id)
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

	/**
	 * @param int $post_id
	 * @return array
	 */
	protected function get_thanks_rows_by_post($post_id)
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

	/**
	 * @param string $name
	 * @return int
	 */
	protected function create_restricted_forum($name)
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

	/**
	 * @param int $forum_id
	 * @return void
	 */
	protected function delete_restricted_forum($forum_id)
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

	/**
	 * @param int $topic_id
	 * @param int $target_forum_id
	 * @return void
	 */
	protected function move_topic($topic_id, $target_forum_id)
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

	/**
	 * @param int   $source_topic_id
	 * @param int   $destination_topic_id
	 * @param array $post_ids
	 * @return void
	 */
	protected function merge_posts($source_topic_id, $destination_topic_id, array $post_ids)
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

	/**
	 * @param int    $user_id
	 * @param string $mode
	 * @return void
	 */
	protected function delete_user_via_acp($user_id, $mode)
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

	/**
	 * @param int    $post_id
	 * @param string $username
	 * @return void
	 */
	protected function change_poster_via_mcp($post_id, $username)
	{
		$crawler = self::request('GET', 'mcp.php?i=main&mode=post_details&f=2&p=' . (int) $post_id . '&sid=' . $this->sid);
		$form = $crawler->filter('form#mcp_chgposter')->selectButton('action[chgposter]')->form();
		$form['username'] = $username;
		$crawler = self::submit($form);

		$html = $crawler->filter('html')->text();
		$this->assertStringNotContainsString('Warning:', $html);
		$this->assertStringNotContainsString('Undefined array key', $html);
	}

	/**
	 * @param int    $forum_id
	 * @param string $action_posts
	 * @param int    $posts_to_id
	 * @return void
	 */
	protected function delete_forum_via_acp($forum_id, $action_posts, $posts_to_id = 0)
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

	/**
	 * @param int $topic_id
	 * @param int $post_id
	 * @return string
	 */
	protected function get_thanks_action_url($topic_id, $post_id)
	{
		$crawler = self::request('GET', "viewtopic.php?f=2&t={$topic_id}&sid={$this->sid}");
		$link = $crawler->filter('a[id="lnk_thanks_post' . (int) $post_id . '"]');
		$this->assertCount(1, $link, 'Expected a thanks action for post ' . (int) $post_id);

		return str_replace('./', '', html_entity_decode($link->attr('href')));
	}

	/**
	 * @param int|int[] $post_ids
	 * @return array
	 */
	protected function get_post_notifications($post_ids)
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

	/**
	 * Return user IDs listed in a notification's thankers data.
	 *
	 * @param array $row Notification row from get_post_notifications()
	 * @return int[]
	 */
	protected function get_notification_thanker_ids($row)
	{
		$thankers = $row['notification_data']['thankers'] ?? [];

		return array_map('intval', array_column($thankers, 'user_id'));
	}

	/**
	 * @param int $forum_id
	 * @return string
	 */
	protected function get_forum_name($forum_id)
	{
		$sql = 'SELECT forum_name
			FROM ' . FORUMS_TABLE . '
			WHERE forum_id = ' . (int) $forum_id;
		$result = $this->db->sql_query($sql);
		$forum_name = (string) $this->db->sql_fetchfield('forum_name');
		$this->db->sql_freeresult($result);

		return $forum_name;
	}

	/**
	 * @param string $mode
	 * @param string $title
	 * @return array|null
	 */
	protected function get_toplists_row($mode, $title)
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

	/**
	 * @param int    $forum_id
	 * @param int    $topic_id
	 * @param array  $user_ids
	 * @param array  $post_ids
	 * @return void
	 */
	protected function cleanup_test_data($forum_id, $topic_id, array $user_ids, array $post_ids)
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

	/**
	 * @param int    $author_id
	 * @param string $author_name
	 * @param int    $giver_id
	 * @param string $giver_name
	 * @param int    $topic_id
	 * @param string $title
	 * @param bool   $visible
	 * @param bool   $topic_visible
	 * @return void
	 */
	protected function assertVisibleThanksSurfaces($author_id, $author_name, $giver_id, $giver_name, $topic_id, $title, $visible, $topic_visible = true)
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

	/**
	 * @param string $title
	 * @return string|null
	 */
	protected function get_viewforum_topic_rating($title)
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

	/**
	 * @param string $forum_name
	 * @return string|null
	 */
	protected function get_index_forum_rating($forum_name)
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

	/**
	 * @param string $mode
	 * @return string
	 */
	protected function get_toplist_title($mode)
	{
		$crawler = self::request('GET', 'app.php/toplist?mode=' . $mode);

		return trim($crawler->filter('title')->text());
	}

	/**
	 * @param int  $user_id
	 * @param bool $give
	 * @return int
	 */
	protected function get_givens_result_count($user_id, $give)
	{
		$crawler = self::request('GET', 'app.php/thankslist/givens/' . (int) $user_id . '/' . ($give ? 'true' : 'false'));

		return $crawler->filter('div[class*="search post"]')->count();
	}

	/**
	 * @param string $username
	 * @return array|null
	 */
	protected function get_thankslist_counts($username)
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

	/**
	 * @param string $table
	 * @param string $column
	 * @return int
	 */
	protected function get_max_id($table, $column)
	{
		$sql = 'SELECT MAX(' . $column . ') AS max_id FROM ' . $table;
		$result = $this->db->sql_query($sql);
		$max_id = (int) $this->db->sql_fetchfield('max_id');
		$this->db->sql_freeresult($result);

		return $max_id;
	}

	/**
	 * @param int $forum_id
	 * @return string
	 */
	protected function get_forum_password($forum_id)
	{
		$sql = 'SELECT forum_password FROM ' . FORUMS_TABLE . ' WHERE forum_id = ' . (int) $forum_id;
		$result = $this->db->sql_query($sql);
		$password = (string) $this->db->sql_fetchfield('forum_password');
		$this->db->sql_freeresult($result);

		return $password;
	}

	/**
	 * @return array
	 */
	protected function save_rating_config()
	{
		$config = [];
		foreach (['thanks_post_reput_view', 'thanks_topic_reput_view', 'thanks_forum_reput_view'] as $name)
		{
			$config[$name] = $this->get_config_value($name);
		}

		return $config;
	}

	/**
	 * @return void
	 */
	protected function enable_ratings()
	{
		foreach (['thanks_post_reput_view', 'thanks_topic_reput_view', 'thanks_forum_reput_view'] as $name)
		{
			$this->set_config_value($name, 1);
		}
	}

	/**
	 * @param array $config
	 * @return void
	 */
	protected function restore_rating_config(array $config)
	{
		foreach ($config as $name => $value)
		{
			$this->set_config_value($name, $value);
		}
	}

	/**
	 * @param string   $title
	 * @param int|null $ch
	 * @return \Symfony\Component\DomCrawler\Crawler|null
	 */
	protected function get_toplist_post_row($title, $ch = null)
	{
		$url = 'app.php/toplist?mode=post';
		if ($ch !== null)
		{
			$url .= '&ch=' . (int) $ch;
		}

		$crawler = self::request('GET', $url);
		$html = $crawler->filter('html')->text();
		$this->assertStringNotContainsString('Warning:', $html);
		$this->assertStringNotContainsString('Undefined array key', $html);

		$rows = $crawler->filter('li.row');
		for ($i = 0, $count = $rows->count(); $i < $count; $i++)
		{
			$row = $rows->eq($i);
			if (strpos($row->text(), $title) !== false)
			{
				return $row;
			}
		}

		return null;
	}

	/**
	 * @return void
	 */
	protected function truncate_all_thanks()
	{
		$this->login();
		$this->admin_login();

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-gfksx-thanksforposts-acp-acp_thanks_truncate_module&mode=thanks");
		$form = $crawler->selectButton('Clear')->form();
		$crawler = self::submit($form);
		$form = $crawler->selectButton('Yes')->form();
		$crawler = self::submit($form);
		$this->assertContainsLang('TRUNCATE_THANKS_MSG', $crawler->filter('div[class="successbox"] > p')->text());

		$this->logout();
	}

	/**
	 * @param int  $topic_id
	 * @param bool $use_sid
	 * @return void
	 */
	protected function prime_rating_caches($topic_id, $use_sid)
	{
		$query_suffix = $use_sid ? '?sid=' . $this->sid : '';
		$param_suffix = $use_sid ? '&sid=' . $this->sid : '';

		$this->request_page_without_rating_errors('index.php' . $query_suffix);
		$this->request_page_without_rating_errors('viewforum.php?f=2' . $param_suffix);
		$this->request_page_without_rating_errors("viewtopic.php?f=2&t={$topic_id}" . $param_suffix);
	}

	/**
	 * @param string $url
	 * @return \Symfony\Component\DomCrawler\Crawler
	 */
	protected function request_page_without_rating_errors($url)
	{
		$crawler = self::request('GET', $url);
		$html = $crawler->filter('html')->text();

		$this->assertSame(200, self::$client->getResponse()->getStatus());
		$this->assertStringNotContainsString('DivisionByZeroError', $html);
		$this->assertStringNotContainsString('Fatal error:', $html);

		return $crawler;
	}

	/**
	 * @param \Symfony\Component\DomCrawler\Crawler $crawler
	 * @param int                                   $post_id
	 * @return float|null
	 */
	protected function get_post_reput_percent($crawler, $post_id)
	{
		$block = $crawler->filter('#div_post_reput' . (int) $post_id . ' .thanks-reput');
		if (!$block->count())
		{
			return null;
		}

		$style = (string) $block->first()->attr('style');
		if (!preg_match('/--thanks-reput-percent:\s*([0-9.]+)%/', $style, $matches))
		{
			return null;
		}

		return (float) $matches[1];
	}

	/**
	 * @param float|int $maximum
	 * @return void
	 */
	protected function assertRatingsAtMost($maximum)
	{
		preg_match_all('/--thanks-reput-percent:\s*([0-9.]+)%/', self::get_content(), $matches);
		$this->assertNotEmpty($matches[1], 'Expected at least one rendered rating.');
		foreach ($matches[1] as $percent)
		{
			$this->assertLessThanOrEqual((float) $maximum, (float) $percent);
		}
	}

	/**
	 * @param array $rows
	 * @return void
	 */
	protected function restore_thanks(array $rows)
	{
		$this->db->sql_query('DELETE FROM phpbb_thanks');
		foreach ($rows as $row)
		{
			$this->db->sql_query('INSERT INTO phpbb_thanks ' . $this->db->sql_build_array('INSERT', $row));
		}
	}

	/**
	 * Create the shared users, topic and thanks used by controller_test and
	 * thanking_test. Tests that rely on them can then run in any order or alone.
	 *
	 * @return void
	 */
	protected function ensure_thanks_fixture()
	{
		if (self::$thanks_fixture_seeded)
		{
			return;
		}

		$this->create_user('user1');
		$this->add_user_group('ADMINISTRATORS', ['user1']);

		$this->create_user('user2');
		$this->remove_user_group('NEWLY_REGISTERED', ['user2']);

		$this->login('user1');

		// Create 2 posts for user1
		$topic = $this->create_topic(2, 'Test Topic 1', 'This is a first test topic posted by user1.');
		$post = $this->create_post(2, $topic['topic_id'], 'Re: Test Topic 1', 'This is a first reply to the topic posted by user1.');

		// Create a thank by user1 for admin's post
		$crawler = self::request('GET', "viewtopic.php?f=2&t=1&sid={$this->sid}");
		$thanks_link = str_replace('./', '', html_entity_decode($crawler->filter('#lnk_thanks_post1')->attr('href')));
		self::request('GET', $thanks_link);

		$this->logout();

		$this->login('user2');

		// Create thanks for every user1's post from user2
		$crawler = self::request('GET', "viewtopic.php?f=2&t={$topic['topic_id']}&sid={$this->sid}");
		$thanks_link1 = str_replace('./', '', html_entity_decode($crawler->filter('#lnk_thanks_post' . ((int) $post['post_id'] - 1))->attr('href')));
		$thanks_link2 = str_replace('./', '', html_entity_decode($crawler->filter('#lnk_thanks_post' . $post['post_id'])->attr('href')));
		self::request('GET', $thanks_link1);
		self::request('GET', $thanks_link2);

		$this->logout();

		$this->login();

		// Create thanks for every user1's post from admin
		$crawler = self::request('GET', "viewtopic.php?f=2&t={$topic['topic_id']}&sid={$this->sid}");
		$thanks_link1 = str_replace('./', '', html_entity_decode($crawler->filter('#lnk_thanks_post' . ((int) $post['post_id'] - 1))->attr('href')));
		$thanks_link2 = str_replace('./', '', html_entity_decode($crawler->filter('#lnk_thanks_post' . $post['post_id'])->attr('href')));
		self::request('GET', $thanks_link1);
		self::request('GET', $thanks_link2);

		$this->logout();

		self::$thanks_fixture_seeded = true;
	}

	/**
	 * @param int $post_id
	 * @param int $topic_id
	 * @return void
	 */
	protected function cleanup_topic($post_id, $topic_id)
	{
		if ($post_id)
		{
			$this->db->sql_query('DELETE FROM phpbb_thanks WHERE post_id = ' . (int) $post_id);
		}
		if ($topic_id)
		{
			$this->db->sql_query('DELETE FROM phpbb_thanks WHERE topic_id = ' . (int) $topic_id);
			$this->db->sql_query('DELETE FROM ' . POSTS_TABLE . ' WHERE topic_id = ' . (int) $topic_id);
			$this->db->sql_query('DELETE FROM ' . TOPICS_TABLE . ' WHERE topic_id = ' . (int) $topic_id);
		}
	}

	/**
	 * @param int $user_id
	 * @return array
	 */
	protected function ensure_unthanked_post($user_id)
	{
		// Look for an existing post in forum 2 by another user that user1 has not thanked yet.
		$sql = 'SELECT p.post_id, p.topic_id, p.poster_id, p.forum_id
			FROM ' . POSTS_TABLE . ' p
			WHERE p.forum_id = 2
				AND p.poster_id <> ' . (int) $user_id . '
				AND NOT EXISTS (
					SELECT 1
					FROM phpbb_thanks t
					WHERE t.post_id = p.post_id
						AND t.user_id = ' . (int) $user_id . '
				)';
		$result = $this->db->sql_query_limit($sql, 1);
		$post = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		if ($post)
		{
			return $post;
		}

		// No existing post left to thank: create one as admin, then thank it as user1.
		$this->logout();
		$this->login();
		$topic = $this->create_topic(2, 'Thanks stats test ' . uniqid('', true), 'Thanks stats test body');
		$this->logout();
		$this->login('user1');

		$sql = 'SELECT p.post_id, p.topic_id, p.poster_id, p.forum_id
			FROM ' . POSTS_TABLE . ' p
			WHERE p.post_id = ' . (int) $topic['post_id'];
		$result = $this->db->sql_query($sql);
		$post = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		return $post;
	}

	/**
	 * @param int $forum_id
	 * @param int $topic_id
	 * @return string
	 */
	protected function get_thanks_link_hash($forum_id, $topic_id)
	{
		// The link hash is generated per user, so reuse it from a rendered thanks button.
		$crawler = self::request('GET', "viewtopic.php?f={$forum_id}&t={$topic_id}&sid={$this->sid}");
		$link = $crawler->filter('a[id^="lnk_thanks_post"]')->first();

		if (!$link->count())
		{
			return '';
		}

		$hash = $this->get_parameter_from_link(html_entity_decode($link->attr('href')), 'hash');

		return (string) $hash;
	}

	/**
	 * @param string $field
	 * @param int    $user_id
	 * @param int    $forum_id
	 * @return int
	 */
	protected function get_thanks_count($field, $user_id, $forum_id)
	{
		$sql = 'SELECT COUNT(*) AS thanks_count
			FROM phpbb_thanks
			WHERE ' . $field . ' = ' . (int) $user_id . '
				AND forum_id = ' . (int) $forum_id;
		$result = $this->db->sql_query($sql);
		$count = (int) $this->db->sql_fetchfield('thanks_count');
		$this->db->sql_freeresult($result);

		return $count;
	}

	/**
	 * @param array  $users
	 * @param string $sort_key
	 * @param string $sort_dir
	 * @return array
	 */
	protected function sort_stats_users(array $users, $sort_key, $sort_dir)
	{
		usort($users, function ($a, $b) use ($sort_key, $sort_dir) {
			$field = ($sort_key == 'f') ? 'givens' : 'received';
			if ($a[$field] != $b[$field])
			{
				return ($sort_dir == 'a' ? 1 : -1) * ($a[$field] <=> $b[$field]);
			}

			return $a['id'] <=> $b['id'];
		});

		return $users;
	}

	/**
	 * @param \Symfony\Component\DomCrawler\Crawler $crawler
	 * @return array
	 */
	protected function get_thankslist_usernames($crawler)
	{
		$usernames = [];
		$rows = $crawler->filter('table.table1 tbody tr');
		for ($i = 0, $count = $rows->count(); $i < $count; $i++)
		{
			$usernames[] = trim($rows->eq($i)->filter('td')->eq(0)->filter('a')->last()->text());
		}

		return $usernames;
	}

	/**
	 * @param \Symfony\Component\DomCrawler\Crawler $crawler
	 * @return array
	 */
	protected function get_givens_subjects($crawler)
	{
		$subjects = [];
		$results = $crawler->filter('div[class*="search post"] h3 a');
		for ($i = 0, $count = $results->count(); $i < $count; $i++)
		{
			$subjects[] = trim($results->eq($i)->text());
		}

		return $subjects;
	}

	/**
	 * @return array
	 */
	protected function get_thanks_indexes()
	{
		$table = 'phpbb_thanks';
		$layer = $this->db->get_sql_layer();
		$indexes = [];

		if ($layer === 'mysqli')
		{
			$sql = 'SHOW KEYS FROM ' . $table;
			$result = $this->db->sql_query($sql);
			while ($row = $this->db->sql_fetchrow($result))
			{
				$this->add_index_column($indexes, $row['Key_name'], $row['Column_name'], (int) $row['Seq_in_index']);
			}
			$this->db->sql_freeresult($result);
		}
		else if ($layer === 'postgres')
		{
			$sql = "SELECT i.relname AS index_name, a.attname AS column_name, k.ord AS seq
				FROM pg_class t
				JOIN pg_index ix ON t.oid = ix.indrelid
				JOIN pg_class i ON i.oid = ix.indexrelid
				JOIN LATERAL unnest(ix.indkey) WITH ORDINALITY AS k(attnum, ord) ON true
				JOIN pg_attribute a ON a.attrelid = t.oid AND a.attnum = k.attnum
				WHERE t.relname = '" . $this->db->sql_escape($table) . "'
					AND NOT ix.indisprimary
					AND NOT ix.indisunique
				ORDER BY i.relname, k.ord";
			$result = $this->db->sql_query($sql);
			while ($row = $this->db->sql_fetchrow($result))
			{
				$this->add_index_column($indexes, $row['index_name'], $row['column_name'], (int) $row['seq']);
			}
			$this->db->sql_freeresult($result);
		}
		else if ($layer === 'sqlite3')
		{
			$result = $this->db->sql_query("PRAGMA index_list('" . $table . "')");
			$index_names = [];
			while ($row = $this->db->sql_fetchrow($result))
			{
				if (!$row['unique'])
				{
					$index_names[] = $row['name'];
				}
			}
			$this->db->sql_freeresult($result);

			foreach ($index_names as $index_name)
			{
				$result = $this->db->sql_query("PRAGMA index_info('" . str_replace("'", "''", $index_name) . "')");
				while ($row = $this->db->sql_fetchrow($result))
				{
					$this->add_index_column($indexes, $index_name, $row['name'], (int) $row['seqno']);
				}
				$this->db->sql_freeresult($result);
			}
		}
		else if (in_array($layer, ['mssql', 'mssqlnative', 'mssql_odbc'], true))
		{
			$sql = "SELECT i.name AS index_name, c.name AS column_name, ic.key_ordinal AS seq
				FROM sys.indexes i
				JOIN sys.index_columns ic ON i.object_id = ic.object_id AND i.index_id = ic.index_id
				JOIN sys.columns c ON ic.object_id = c.object_id AND ic.column_id = c.column_id
				WHERE i.object_id = OBJECT_ID('" . $this->db->sql_escape($table) . "')
					AND i.is_primary_key = 0
					AND i.is_unique_constraint = 0
					AND i.is_unique = 0
				ORDER BY i.name, ic.key_ordinal";
			$result = $this->db->sql_query($sql);
			while ($row = $this->db->sql_fetchrow($result))
			{
				$this->add_index_column($indexes, $row['index_name'], $row['column_name'], (int) $row['seq']);
			}
			$this->db->sql_freeresult($result);
		}
		else
		{
			$this->markTestSkipped('Unsupported database layer: ' . $layer);
		}

		foreach ($indexes as $name => $columns)
		{
			ksort($columns);
			$indexes[$name] = array_values($columns);
		}
		ksort($indexes);

		return $indexes;
	}

	/**
	 * @param array  $indexes
	 * @param string $index_name
	 * @param string $column_name
	 * @param int    $seq
	 * @return void
	 */
	protected function add_index_column(array &$indexes, $index_name, $column_name, $seq)
	{
		$index_name = strtolower($index_name);
		$prefix = 'phpbb_thanks_';
		if (strpos($index_name, $prefix) === 0)
		{
			$index_name = substr($index_name, strlen($prefix));
		}

		if ($index_name === 'primary' || $index_name === 'pk_phpbb_thanks')
		{
			return;
		}

		$indexes[$index_name][$seq] = strtolower($column_name);
	}
}
