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
class empty_state_test extends \phpbb_functional_test_case
{
	static protected function setup_extensions()
	{
		return ['gfksx/thanksforposts'];
	}

	public function test_empty_thanks_pages_use_dedicated_language_key()
	{
		$this->get_db();
		$this->add_lang_ext('gfksx/thanksforposts', 'thanks_mod');

		$saved_thanks = $this->fetch_all('phpbb_thanks');
		$saved_stats = $this->fetch_all('phpbb_thanks_stats');

		try
		{
			$this->db->sql_query('DELETE FROM phpbb_thanks');
			$this->db->sql_query('DELETE FROM phpbb_thanks_stats');
			$this->purge_cache();

			$this->login();

			$crawler = self::request('GET', 'app.php/thankslist');
			$html = $crawler->filter('html')->text();
			$this->assertStringContainsString($this->lang('THANKS_LIST_EMPTY'), $html);
			$this->assertStringNotContainsString($this->lang('NO_USER'), $html);

			$admin_id = $this->get_admin_id();
			$crawler = self::request('GET', 'app.php/thankslist/profile/' . $admin_id . '/false');
			$html = $crawler->filter('html')->text();
			$this->assertStringContainsString($this->lang('THANKS_LIST_EMPTY'), $html);
			$this->assertStringNotContainsString($this->lang('NO_USER'), $html);

			self::$client->request(
				'GET',
				self::$root_url . 'app.php/thankslist/profile/' . $admin_id . '/false',
				[],
				[],
				['HTTP_X_REQUESTED_WITH' => 'XMLHttpRequest']
			);
			$data = json_decode(self::get_content(), true);
			$this->assertIsArray($data);
			$this->assertSame($this->lang('THANKS_LIST_EMPTY'), $data['empty_label']);

			// NO_USER is still used when the profile user does not exist.
			$crawler = self::request('GET', 'app.php/thankslist/profile/999999/false');
			$this->assertStringContainsString($this->lang('NO_USER'), $crawler->filter('html')->text());
		}
		finally
		{
			$this->db->sql_query('DELETE FROM phpbb_thanks');
			$this->db->sql_query('DELETE FROM phpbb_thanks_stats');
			foreach ($saved_thanks as $row)
			{
				$this->db->sql_query('INSERT INTO phpbb_thanks ' . $this->db->sql_build_array('INSERT', $row));
			}
			foreach ($saved_stats as $row)
			{
				$this->db->sql_query('INSERT INTO phpbb_thanks_stats ' . $this->db->sql_build_array('INSERT', $row));
			}
			$this->purge_cache();
		}
	}

	private function fetch_all($table)
	{
		$result = $this->db->sql_query('SELECT * FROM ' . $table);
		$rows = $this->db->sql_fetchrowset($result);
		$this->db->sql_freeresult($result);

		return $rows;
	}

	private function get_admin_id()
	{
		$sql = 'SELECT user_id
			FROM ' . USERS_TABLE . "
			WHERE username_clean = 'admin'";
		$result = $this->db->sql_query($sql);
		$user_id = (int) $this->db->sql_fetchfield('user_id');
		$this->db->sql_freeresult($result);

		return $user_id;
	}
}
