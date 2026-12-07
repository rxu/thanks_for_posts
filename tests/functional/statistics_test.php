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
class statistics_test extends \phpbb_functional_test_case
{
	static protected function setup_extensions()
	{
		return ['gfksx/thanksforposts'];
	}

	public function test_statistics_page()
	{
		$this->add_lang_ext('gfksx/thanksforposts', 'thanks_stats');
		$this->login();

		$crawler = self::request('GET', 'app.php/thanksstats');
		$this->assertStringContainsString($this->lang('THANKS_STATS'), $crawler->filter('h2')->text());

		$crawler = self::request('GET', 'app.php/thanksstats?period=7');
		$this->assertStringContainsString($this->lang('THANKS_STATS'), $crawler->filter('h2')->text());
	}
}
