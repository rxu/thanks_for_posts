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
	public function test_invalidate_replaces_cache_epoch_with_unique_token()
	{
		$helper = $this->get_helper([], []);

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
		$first_helper = $this->get_helper([], [], 'p.forum_id <> 7');
		$second_helper = $this->get_helper([], [''], 'p.forum_id NOT IN (7, 8)');

		$method = new \ReflectionMethod(helper::class, 'get_thanks_max_cache_key');
		$method->setAccessible(true);

		$first_key = $method->invoke($first_helper, '_thanks_max_post_thanks');
		$second_key = $method->invoke($second_helper, '_thanks_max_post_thanks');

		$this->assertNotSame($first_key, $second_key);
	}
}
