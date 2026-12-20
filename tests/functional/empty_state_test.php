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
class empty_state_test extends thanksforposts_functional_test_case
{
	public function test_empty_thanks_pages_use_dedicated_language_key()
	{
		$this->get_db();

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
			$this->assertContainsLang('THANKS_LIST_EMPTY', $html);
			$this->assertNotContainsLang('NO_USER', $html);

			$admin_id = $this->get_user_id('admin');
			$crawler = self::request('GET', 'app.php/thankslist/profile/' . $admin_id . '/false');
			$html = $crawler->filter('html')->text();
			$this->assertContainsLang('THANKS_LIST_EMPTY', $html);
			$this->assertNotContainsLang('NO_USER', $html);

			$data = $this->request_profile_data($admin_id, false);
			$this->assertSame($this->lang('THANKS_LIST_EMPTY'), $data['empty_label']);

			// NO_USER is still used when the profile user does not exist.
			$crawler = self::request('GET', 'app.php/thankslist/profile/999999/false');
			$this->assertContainsLang('NO_USER', $crawler->filter('html')->text());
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
}
