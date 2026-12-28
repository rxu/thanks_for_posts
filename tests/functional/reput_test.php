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
class reput_test extends thanksforposts_functional_test_case
{
	public function test_zero_cached_maxima_do_not_break_ratings_after_clear()
	{
		$this->get_db();

		$prefix = 'rz' . substr(uniqid(), -6);
		$author_name = $prefix . 'a';
		$participant_name = $prefix . 'p';

		$this->create_registered_user($author_name);
		$this->create_registered_user($participant_name);

		$old_flood_interval = $this->get_config_value('flood_interval');
		$rating_config = $this->save_rating_config();
		$saved_thanks = $this->fetch_all('phpbb_thanks');

		$topic_id = $post_id = 0;

		try
		{
			$this->set_config_value('flood_interval', 0);
			$this->enable_ratings();

			$this->login($author_name);
			$topic = $this->create_topic(2, 'Zero max rating topic ' . uniqid('', true), 'Zero max rating body');
			$topic_id = (int) $topic['topic_id'];
			$post_id = (int) $topic['post_id'];
			$this->logout();

			$this->truncate_all_thanks();

			// Populate cached maxima with 0 for guest and participant visibility groups.
			$this->prime_rating_caches($topic_id, false);

			$this->login($participant_name);
			$this->prime_rating_caches($topic_id, true);
			$this->logout();

			// A moderator grants a thanks from a different visibility group.
			$this->login();
			$crawler = self::request('GET', "viewtopic.php?f=2&t={$topic_id}&sid={$this->sid}");
			$link = $crawler->filter('a[id="lnk_thanks_post' . $post_id . '"]');
			$this->assertCount(1, $link);
			self::request('GET', str_replace('./', '', html_entity_decode($link->attr('href'))));
			$this->logout();

			// Guest and participant pages must not divide by the stale zero maximum.
			$crawler = $this->request_page_without_rating_errors("viewtopic.php?f=2&t={$topic_id}");
			$this->assertSame(100.0, $this->get_post_reput_percent($crawler, $post_id));

			$crawler = $this->request_page_without_rating_errors("viewforum.php?f=2");
			$this->assertNotEmpty($crawler->filter('li.row'));

			$this->request_page_without_rating_errors('index.php');

			$this->login($participant_name);
			$crawler = $this->request_page_without_rating_errors("viewtopic.php?f=2&t={$topic_id}&sid={$this->sid}");
			$this->assertSame(100.0, $this->get_post_reput_percent($crawler, $post_id));
			$this->assertRatingsAtMost(100);

			$this->request_page_without_rating_errors("viewforum.php?f=2&sid={$this->sid}");
			$this->request_page_without_rating_errors("index.php?sid={$this->sid}");
			$this->request_page_without_rating_errors("app.php/toplist?sid={$this->sid}");
			$this->assertRatingsAtMost(100);
		}
		finally
		{
			$this->restore_rating_config($rating_config);
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->restore_thanks($saved_thanks);
			$this->cleanup_topic($post_id, $topic_id);
			$this->purge_cache();
		}
	}

	public function test_stale_maximum_never_shows_more_than_100_percent()
	{
		$this->get_db();

		$prefix = 'rh' . substr(uniqid(), -6);
		$author_name = $prefix . 'a';
		$participant_name = $prefix . 'p';

		$this->create_registered_user($author_name);
		$this->create_registered_user($participant_name);

		$old_flood_interval = $this->get_config_value('flood_interval');
		$rating_config = $this->save_rating_config();
		$saved_thanks = $this->fetch_all('phpbb_thanks');

		$topic_id = $post_id = 0;

		try
		{
			$this->set_config_value('flood_interval', 0);
			$this->enable_ratings();

			$this->login($author_name);
			$topic = $this->create_topic(2, 'Stale max rating topic ' . uniqid('', true), 'Stale max rating body');
			$topic_id = (int) $topic['topic_id'];
			$post_id = (int) $topic['post_id'];
			$this->logout();

			$this->truncate_all_thanks();

			// Guest caches a zero maximum; participant caches a maximum of 1
			// after thanking the post.
			$this->prime_rating_caches($topic_id, false);

			$this->login($participant_name);
			$this->prime_rating_caches($topic_id, true);
			$crawler = self::request('GET', "viewtopic.php?f=2&t={$topic_id}&sid={$this->sid}");
			$link = $crawler->filter('a[id="lnk_thanks_post' . $post_id . '"]');
			$this->assertCount(1, $link);
			self::request('GET', str_replace('./', '', html_entity_decode($link->attr('href'))));

			$crawler = $this->request_page_without_rating_errors("viewtopic.php?f=2&t={$topic_id}&sid={$this->sid}");
			$this->assertSame(100.0, $this->get_post_reput_percent($crawler, $post_id));
			$this->logout();

			// The second thanks is added by a moderator group, so the participant
			// visibility group keeps the stale maximum of 1.
			$this->login();
			$crawler = self::request('GET', "viewtopic.php?f=2&t={$topic_id}&sid={$this->sid}");
			$link = $crawler->filter('a[id="lnk_thanks_post' . $post_id . '"]');
			$this->assertCount(1, $link);
			self::request('GET', str_replace('./', '', html_entity_decode($link->attr('href'))));
			$this->logout();

			$crawler = $this->request_page_without_rating_errors("viewtopic.php?f=2&t={$topic_id}");
			$this->assertSame(100.0, $this->get_post_reput_percent($crawler, $post_id));
			$this->assertRatingsAtMost(100);
			$this->assertStringNotContainsString('200%', $crawler->filter('html')->text());

			$this->login($participant_name);
			$crawler = $this->request_page_without_rating_errors("viewtopic.php?f=2&t={$topic_id}&sid={$this->sid}");
			$this->assertSame(100.0, $this->get_post_reput_percent($crawler, $post_id));
			$this->assertRatingsAtMost(100);
			$this->assertStringNotContainsString('200%', $crawler->filter('html')->text());

			$crawler = $this->request_page_without_rating_errors("app.php/toplist?sid={$this->sid}");
			$this->assertRatingsAtMost(100);
		}
		finally
		{
			$this->restore_rating_config($rating_config);
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->restore_thanks($saved_thanks);
			$this->cleanup_topic($post_id, $topic_id);
			$this->purge_cache();
		}
	}

	public function test_toplist_post_applies_return_chars_and_formats_bbcode()
	{
		$this->get_db();

		$prefix = 'rc' . substr(uniqid(), -6);
		$author_name = $prefix . 'a';
		$giver_name = $prefix . 'g';
		$author_id = $this->create_registered_user($author_name);
		$giver_id = $this->create_registered_user($giver_name);

		$old_flood_interval = $this->get_config_value('flood_interval');
		$rating_config = $this->save_rating_config();
		$topic_id = $post_id = 0;
		$title = 'Toplist return chars ' . uniqid('', true);
		$tail = $prefix . 'tailend';
		$message = '[url=http://example.com/' . $prefix . ']' . $prefix . 'link[/url] :) '
			. str_repeat('longword ', 80) . $tail;

		try
		{
			$this->set_config_value('flood_interval', 0);
			$this->enable_ratings();

			$this->login($author_name);
			$topic = $this->create_topic(2, $title, $message);
			$topic_id = (int) $topic['topic_id'];
			$post_id = (int) $topic['post_id'];
			$this->logout();

			$this->insert_thanks($post_id, $topic_id, 2, $author_id, $giver_id);
			$this->purge_cache();

			$this->login();
			$row = $this->get_toplist_post_row($title, -1);
			$this->assertNotNull($row);
			$this->assertStringContainsString('http://example.com/' . $prefix, $row->html());
			$this->assertGreaterThan(0, $row->filter('img.smilies')->count());
			$this->assertStringContainsString($tail, $row->text());

			$row = $this->get_toplist_post_row($title, 0);
			$this->assertNotNull($row);
			$this->assertStringContainsString($tail, $row->text());

			foreach ([300, null] as $ch)
			{
				$row = $this->get_toplist_post_row($title, $ch);
				$this->assertNotNull($row);
				$text = $row->text();
				$this->assertStringContainsString($prefix . 'link', $text);
				$this->assertStringContainsString('...', $text);
				$this->assertStringNotContainsString($tail, $text);
			}
		}
		finally
		{
			$this->restore_rating_config($rating_config);
			$this->set_config_value('flood_interval', $old_flood_interval);
			$this->cleanup_topic($post_id, $topic_id);
			$this->purge_cache();
		}
	}
}
