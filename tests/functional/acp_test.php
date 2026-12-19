<?php
/**
 *
 * Thanks for posts extension. An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2018, rxu, www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace gfksx\thanksforposts\tests\functional;

/**
 * @group functional
 */
class acp_test extends \phpbb_functional_test_case
{
	static protected function setup_extensions()
	{
		return array('gfksx/thanksforposts');
	}

	public function test_icon_colour_fields()
	{
		$this->login();
		$this->admin_login();

		$this->add_lang_ext('gfksx/thanksforposts', 'info_acp_thanks');

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-gfksx-thanksforposts-acp-acp_thanks_module&mode=thanks");

		// The palette is opened from the icon preview, so colour inputs must not be submitted on their own.
		$this->assertCount(2, $crawler->filter('span.thanks-icon-field input[type="color"]'));
		$this->assertCount(0, $crawler->filter('input[type="color"][name]'));

		$main_color = $crawler->filter('#thanks_icon_color');
		$this->assertCount(1, $main_color);
		$this->assertSame('config[thanks_icon_color]', $main_color->attr('name'));

		$thanked_color = $crawler->filter('#thanks_icon_color_thanked');
		$this->assertCount(1, $thanked_color);
		$this->assertSame('config[thanks_icon_color_thanked]', $thanked_color->attr('name'));

		$form = $crawler->selectButton('Submit')->form();
		$values = $form->getValues();
		$values['config[thanks_icon_color]'] = '#105289';
		$values['config[thanks_icon_color_thanked]'] = '#AABBCC';
		$form->setValues($values);

		try
		{
			$crawler = self::submit($form);
			$this->assertStringContainsString($this->lang('CONFIG_UPDATED'), $crawler->filter('.successbox')->text());

			// The colours are saved even though they have no rows of their own in the form.
			$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-gfksx-thanksforposts-acp-acp_thanks_module&mode=thanks");
			$this->assertSame('#105289', $crawler->filter('#thanks_icon_color')->attr('value'));
			$this->assertSame('#aabbcc', $crawler->filter('#thanks_icon_color_thanked')->attr('value'));
		}
		finally
		{
			$this->get_db();
			$this->db->sql_query("UPDATE " . CONFIG_TABLE . " SET config_value = '' WHERE config_name IN ('thanks_icon_color', 'thanks_icon_color_thanked')");
			$this->purge_cache();
		}
	}

	public function test_update_counters_module()
	{
		$this->login();
		$this->admin_login();

		$this->add_lang_ext('gfksx/thanksforposts', 'info_acp_thanks');

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-gfksx-thanksforposts-acp-acp_thanks_refresh_module&mode=thanks");
		$this->assertStringContainsString($this->lang('WARNING'), $crawler->filter('div[class="errorbox"] > h3')->text());
		$this->assertStringContainsString('This can take a few minutes to complete. All incorrect thanks entries will be deleted!', $crawler->filter('div[class="errorbox"] > p')->text());

		$form = $crawler->selectButton('Refresh')->form();
		$crawler = self::submit($form);
		$this->assertStringContainsString($this->lang('REFRESH_THANKS'), $crawler->filter('fieldset > h1')->text());

		$form = $crawler->selectButton('Yes')->form();
		$crawler = self::submit($form);

		// Large boards rebuild the counters in multiple requests.
		$iterations = 0;
		while ($crawler->filter('input[name="rebuild_continue"]')->count() && $iterations++ < 100)
		{
			$form = $crawler->selectButton($this->lang('SUBMIT'))->form();
			$crawler = self::submit($form);
		}

		$this->assertStringContainsString($this->lang('NOTIFY'), $crawler->filter('div[class="successbox"] > h3')->text());
		$this->assertStringContainsString($this->lang('THANKS_REFRESHED_MSG'), $crawler->filter('div[class="successbox"] > p')->text());
	}

	public function test_all_acp_module_pages_render_without_deprecations()
	{
		$this->login();
		$this->admin_login();

		$modules = [
			'acp_thanks_module',
			'acp_thanks_refresh_module',
			'acp_thanks_reput_module',
			'acp_thanks_truncate_module',
		];

		foreach ($modules as $module)
		{
			$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-gfksx-thanksforposts-acp-{$module}&mode=thanks");
			$html = $crawler->filter('html')->text();

			$this->assertSame(200, self::$client->getResponse()->getStatus(), $module . ' should return HTTP 200');
			$this->assertGreaterThan(0, $crawler->filter('form')->count(), $module . ' should render a form');
			$this->assertStringNotContainsString('Deprecated:', $html, $module . ' should not emit deprecation notices');
			$this->assertStringNotContainsString('Warning:', $html, $module . ' should not emit warnings');
			$this->assertStringNotContainsString('Fatal error:', $html, $module . ' should not emit fatal errors');
		}
	}

	public function test_clear_list_of_thanks_module()
	{
		$this->login();
		$this->admin_login();

		$this->add_lang_ext('gfksx/thanksforposts', 'info_acp_thanks');

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-gfksx-thanksforposts-acp-acp_thanks_truncate_module&mode=thanks");
		$this->assertStringContainsString($this->lang('WARNING'), $crawler->filter('div[class="errorbox"] > h3')->text());
		$this->assertStringContainsString('This procedure completely clears all thanks counters (removes all issued thanks).', $crawler->filter('div[class="errorbox"] > p')->text());

		$form = $crawler->selectButton('Clear')->form();
		$crawler = self::submit($form);
		$this->assertStringContainsString($this->lang('ACP_THANKS_TRUNCATE'), $crawler->filter('fieldset > h1')->text());

		$form = $crawler->selectButton('Yes')->form();
		$crawler = self::submit($form);
		$this->assertStringContainsString($this->lang('NOTIFY'), $crawler->filter('div[class="successbox"] > h3')->text());
		$this->assertStringContainsString($this->lang('TRUNCATE_THANKS_MSG'), $crawler->filter('div[class="successbox"] > p')->text());

		$this->get_db();
		$result = $this->db->sql_query('SELECT COUNT(*) AS stats_count FROM phpbb_thanks_stats');
		$this->assertSame(0, (int) $this->db->sql_fetchfield('stats_count'));
		$this->db->sql_freeresult($result);
	}
}
