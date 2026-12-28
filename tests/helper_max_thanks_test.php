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

namespace gfksx\thanksforposts\tests;

use gfksx\thanksforposts\core\helper;

require_once __DIR__ . '/base.php';

/**
 * @group unit
 */
class helper_max_thanks_test extends thanksforposts_test_case
{
	public function test_bump_raises_cached_maxima()
	{
		$helper = $this->get_helper(
			[
				'thanks_post_reput_view'	=> 1,
				'thanks_topic_reput_view'	=> 1,
				'thanks_forum_reput_view'	=> 1,
			],
			[
				'post_id:10'	=> 3,
				'topic_id:20'	=> 6,
				'forum_id:30'	=> 11,
			],
			[
				$this->max_cache_key('_thanks_max_post_thanks')	=> 2,
				$this->max_cache_key('_thanks_max_topic_thanks')	=> 5,
				$this->max_cache_key('_thanks_max_forum_thanks')	=> 10,
			]
		);

		$this->bump_maxima($helper);

		$this->assertSame(3, $this->cache_data[$this->max_cache_key('_thanks_max_post_thanks')]);
		$this->assertSame(6, $this->cache_data[$this->max_cache_key('_thanks_max_topic_thanks')]);
		$this->assertSame(11, $this->cache_data[$this->max_cache_key('_thanks_max_forum_thanks')]);
	}

	public function test_bump_keeps_cached_maxima_when_not_exceeded()
	{
		$helper = $this->get_helper(
			[
				'thanks_post_reput_view'	=> 1,
				'thanks_topic_reput_view'	=> 1,
				'thanks_forum_reput_view'	=> 1,
			],
			[
				'post_id:10'	=> 3,
				'topic_id:20'	=> 4,
				'forum_id:30'	=> 5,
			],
			[
				$this->max_cache_key('_thanks_max_post_thanks')	=> 10,
				$this->max_cache_key('_thanks_max_topic_thanks')	=> 10,
				$this->max_cache_key('_thanks_max_forum_thanks')	=> 10,
			]
		);

		$this->bump_maxima($helper);

		$this->assertSame(10, $this->cache_data[$this->max_cache_key('_thanks_max_post_thanks')]);
		$this->assertSame(10, $this->cache_data[$this->max_cache_key('_thanks_max_topic_thanks')]);
		$this->assertSame(10, $this->cache_data[$this->max_cache_key('_thanks_max_forum_thanks')]);
	}

	public function test_bump_does_not_store_values_on_cache_miss()
	{
		$helper = $this->get_helper(
			[
				'thanks_post_reput_view'	=> 1,
				'thanks_topic_reput_view'	=> 1,
				'thanks_forum_reput_view'	=> 1,
			],
			[
				'post_id:10'	=> 3,
				'topic_id:20'	=> 6,
				'forum_id:30'	=> 11,
			],
			[]
		);

		$this->bump_maxima($helper);

		$this->assertArrayNotHasKey($this->max_cache_key('_thanks_max_post_thanks'), $this->cache_data);
		$this->assertArrayNotHasKey($this->max_cache_key('_thanks_max_topic_thanks'), $this->cache_data);
		$this->assertArrayNotHasKey($this->max_cache_key('_thanks_max_forum_thanks'), $this->cache_data);
	}

	public function test_bump_skips_disabled_ratings()
	{
		$helper = $this->get_helper(
			[
				'thanks_post_reput_view'	=> 0,
				'thanks_topic_reput_view'	=> 0,
				'thanks_forum_reput_view'	=> 0,
			],
			[
				'post_id:10'	=> 3,
				'topic_id:20'	=> 6,
				'forum_id:30'	=> 11,
			],
			[
				$this->max_cache_key('_thanks_max_post_thanks')	=> 2,
				$this->max_cache_key('_thanks_max_topic_thanks')	=> 5,
				$this->max_cache_key('_thanks_max_forum_thanks')	=> 10,
			]
		);

		$this->bump_maxima($helper);

		$this->assertSame(2, $this->cache_data[$this->max_cache_key('_thanks_max_post_thanks')]);
		$this->assertSame(5, $this->cache_data[$this->max_cache_key('_thanks_max_topic_thanks')]);
		$this->assertSame(10, $this->cache_data[$this->max_cache_key('_thanks_max_forum_thanks')]);
	}

	public function test_bump_skips_global_forum()
	{
		$helper = $this->get_helper(
			[
				'thanks_post_reput_view'	=> 1,
				'thanks_topic_reput_view'	=> 1,
				'thanks_forum_reput_view'	=> 1,
			],
			[
				'post_id:10'	=> 3,
				'topic_id:20'	=> 6,
				'forum_id:0'	=> 100,
			],
			[
				$this->max_cache_key('_thanks_max_post_thanks')	=> 2,
				$this->max_cache_key('_thanks_max_topic_thanks')	=> 5,
				$this->max_cache_key('_thanks_max_forum_thanks')	=> 10,
			]
		);

		$this->bump_maxima($helper, 10, 20, 0);

		$this->assertSame(3, $this->cache_data[$this->max_cache_key('_thanks_max_post_thanks')]);
		$this->assertSame(6, $this->cache_data[$this->max_cache_key('_thanks_max_topic_thanks')]);
		$this->assertSame(10, $this->cache_data[$this->max_cache_key('_thanks_max_forum_thanks')]);
	}

	public function test_invalidate_replaces_cache_epoch_with_unique_token()
	{
		$helper = $this->get_helper([], [], []);

		$invalidate = new \ReflectionMethod(helper::class, 'invalidate_thanks_cache');
		$invalidate->setAccessible(true);
		$get_key = new \ReflectionMethod(helper::class, 'get_thanks_max_cache_key');
		$get_key->setAccessible(true);

		$initial_key = $get_key->invoke($helper, '_thanks_max_post_thanks');

		$invalidate->invoke($helper);
		$first_token = $this->cache_data['_thanks_max_epoch'];
		$this->assertIsString($first_token);
		$this->assertNotSame('', $first_token);
		$this->assertNotSame('0', $first_token);
		$this->assertGreaterThan(300, $this->last_put_ttl);

		$first_key = $get_key->invoke($helper, '_thanks_max_post_thanks');
		$this->assertNotSame($initial_key, $first_key);
		$this->assertStringContainsString('_' . $first_token . '_', $first_key);

		// Even if the epoch entry expires or is evicted between invalidations,
		// the next invalidation must not reuse an old token.
		unset($this->cache_data['_thanks_max_epoch']);
		$invalidate->invoke($helper);
		$second_token = $this->cache_data['_thanks_max_epoch'];
		$this->assertIsString($second_token);
		$this->assertNotSame('', $second_token);
		$this->assertNotSame($first_token, $second_token);
		$this->assertNotSame($first_key, $get_key->invoke($helper, '_thanks_max_post_thanks'));
	}

	public function test_max_cache_keys_depend_on_visibility()
	{
		$first_helper = $this->get_helper([], [], [], 'p.forum_id <> 7');
		$second_helper = $this->get_helper([], [], [''], 'p.forum_id NOT IN (7, 8)');

		$method = new \ReflectionMethod(helper::class, 'get_thanks_max_cache_key');
		$method->setAccessible(true);

		$first_key = $method->invoke($first_helper, '_thanks_max_post_thanks');
		$second_key = $method->invoke($second_helper, '_thanks_max_post_thanks');

		$this->assertNotSame($first_key, $second_key);
	}
}
