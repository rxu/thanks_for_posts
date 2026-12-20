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

require_once __DIR__ . '/base.php';

/**
 * @group functional
 */
class acp_test extends thanksforposts_functional_test_case
{
	public function test_icon_colour_fields()
	{
		$this->login();
		$this->admin_login();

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
			$this->assertContainsLang('CONFIG_UPDATED', $crawler->filter('.successbox')->text());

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

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-gfksx-thanksforposts-acp-acp_thanks_refresh_module&mode=thanks");
		$this->assertContainsLang('WARNING', $crawler->filter('div[class="errorbox"] > h3')->text());
		$this->assertStringContainsString('This can take a few minutes to complete. All incorrect thanks entries will be deleted!', $crawler->filter('div[class="errorbox"] > p')->text());

		$form = $crawler->selectButton('Refresh')->form();
		$crawler = self::submit($form);
		$this->assertContainsLang('REFRESH_THANKS', $crawler->filter('fieldset > h1')->text());

		$form = $crawler->selectButton('Yes')->form();
		$crawler = self::submit($form);

		// Large boards rebuild the counters in multiple requests.
		$iterations = 0;
		while ($crawler->filter('input[name="rebuild_continue"]')->count() && $iterations++ < 100)
		{
			$form = $crawler->selectButton($this->lang('SUBMIT'))->form();
			$crawler = self::submit($form);
		}

		$this->assertContainsLang('NOTIFY', $crawler->filter('div[class="successbox"] > h3')->text());
		$this->assertContainsLang('THANKS_REFRESHED_MSG', $crawler->filter('div[class="successbox"] > p')->text());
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

		$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-gfksx-thanksforposts-acp-acp_thanks_truncate_module&mode=thanks");
		$this->assertContainsLang('WARNING', $crawler->filter('div[class="errorbox"] > h3')->text());
		$this->assertStringContainsString('This procedure completely clears all thanks counters (removes all issued thanks).', $crawler->filter('div[class="errorbox"] > p')->text());

		$form = $crawler->selectButton('Clear')->form();
		$crawler = self::submit($form);
		$this->assertContainsLang('ACP_THANKS_TRUNCATE', $crawler->filter('fieldset > h1')->text());

		$form = $crawler->selectButton('Yes')->form();
		$crawler = self::submit($form);
		$this->assertContainsLang('NOTIFY', $crawler->filter('div[class="successbox"] > h3')->text());
		$this->assertContainsLang('TRUNCATE_THANKS_MSG', $crawler->filter('div[class="successbox"] > p')->text());

		$this->assertSame(0, $this->count_rows('phpbb_thanks_stats', '1 = 1'));
	}

	public function test_clear_list_invalidates_cached_rating_maxima()
	{
		$this->get_db();

		$prefix = 'at' . substr(uniqid(), -6);
		$author_name = $prefix . 'a';
		$giver_ids = [];
		foreach ([$prefix . 'g1', $prefix . 'g2', $prefix . 'g3'] as $giver_name)
		{
			$giver_ids[] = $this->create_registered_user($giver_name);
		}

		$title = 'Truncate rating topic ' . uniqid('', true);
		$author_id = $this->create_registered_user($author_name, true);

		$rating_config = [];
		foreach (['thanks_post_reput_view', 'thanks_topic_reput_view', 'thanks_forum_reput_view'] as $name)
		{
			$rating_config[$name] = $this->get_config_value($name);
		}
		$old_topics_per_page = $this->get_config_value('topics_per_page');

		$post_id = $topic_id = 0;

		try
		{
			$this->login($author_name);
			$topic = $this->create_topic(2, $title, 'Truncate rating body');
			$this->logout();
			$post_id = (int) $topic['post_id'];
			$topic_id = (int) $topic['topic_id'];

			$this->insert_thanks($post_id, $topic_id, 2, $author_id, $giver_ids[0]);
			$this->insert_thanks($post_id, $topic_id, 2, $author_id, $giver_ids[1]);

			$this->set_config_value('topics_per_page', 100);
			foreach (array_keys($rating_config) as $name)
			{
				$this->set_config_value($name, 1);
			}
			$this->purge_cache();

			$this->login();
			$this->admin_login();

			// Populate the cached topic maximum: 2 of a maximum of 2 is 100%.
			$this->assertSame('100', $this->get_viewforum_topic_rating($title));

			$crawler = self::request('GET', "adm/index.php?sid={$this->sid}&i=-gfksx-thanksforposts-acp-acp_thanks_truncate_module&mode=thanks");
			$form = $crawler->selectButton('Clear')->form();
			$crawler = self::submit($form);
			$form = $crawler->selectButton('Yes')->form();
			$crawler = self::submit($form);
			$this->assertContainsLang('TRUNCATE_THANKS_MSG', $crawler->filter('div[class="successbox"] > p')->text());

			// Do not purge the cache here: the ACP action itself must invalidate
			// the cached maxima so 1 of 1 is rendered as 100%, not 50%.
			$this->insert_thanks($post_id, $topic_id, 2, $author_id, $giver_ids[2]);

			$this->assertSame('100', $this->get_viewforum_topic_rating($title));
		}
		finally
		{
			foreach ($rating_config as $name => $value)
			{
				$this->set_config_value($name, $value);
			}
			$this->set_config_value('topics_per_page', $old_topics_per_page);

			if ($post_id)
			{
				$this->db->sql_query('DELETE FROM phpbb_thanks WHERE post_id = ' . $post_id);
			}
			if ($topic_id)
			{
				$this->db->sql_query('DELETE FROM ' . POSTS_TABLE . ' WHERE topic_id = ' . $topic_id);
				$this->db->sql_query('DELETE FROM ' . TOPICS_TABLE . ' WHERE topic_id = ' . $topic_id);
			}
			$this->db->sql_query('DELETE FROM phpbb_thanks_stats
				WHERE ' . $this->db->sql_in_set('user_id', array_merge([$author_id], $giver_ids)));
			$this->purge_cache();
		}
	}

	private function get_viewforum_topic_rating($title)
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
}
