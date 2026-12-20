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
	static protected function setup_extensions()
	{
		return ['gfksx/thanksforposts'];
	}

	protected function setUp(): void
	{
		parent::setUp();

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
	 * @param string $username
	 * @return int
	 */
	protected function get_user_id($username)
	{
		$db = $this->get_db();
		$sql = 'SELECT user_id
			FROM ' . USERS_TABLE . "
			WHERE username_clean = '" . $db->sql_escape(strtolower($username)) . "'";
		$result = $db->sql_query($sql);
		$user_id = (int) $db->sql_fetchfield('user_id');
		$db->sql_freeresult($result);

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
	 * @param int $user_id
	 * @param int $forum_id
	 * @param int $received_count
	 * @param int $given_count
	 * @return void
	 */
	protected function insert_stats($user_id, $forum_id, $received_count, $given_count)
	{
		$db = $this->get_db();
		$sql = 'INSERT INTO phpbb_thanks_stats ' . $db->sql_build_array('INSERT', [
			'user_id'			=> (int) $user_id,
			'forum_id'			=> (int) $forum_id,
			'received_count'	=> (int) $received_count,
			'given_count'		=> (int) $given_count,
		]);
		$db->sql_query($sql);
	}

	/**
	 * @param int $user_id
	 * @param int $forum_id
	 * @return array
	 */
	protected function get_stats_row($user_id, $forum_id)
	{
		$db = $this->get_db();
		$sql = 'SELECT received_count, given_count
			FROM phpbb_thanks_stats
			WHERE user_id = ' . (int) $user_id . '
				AND forum_id = ' . (int) $forum_id;
		$result = $db->sql_query($sql);
		$row = $db->sql_fetchrow($result);
		$db->sql_freeresult($result);

		return $row ?: [
			'received_count'	=> 0,
			'given_count'		=> 0,
		];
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
}
