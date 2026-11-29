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

/**
 * @group unit
 */
class helper_max_thanks_test extends \phpbb_test_case
{
	/** @var array Simulated cache contents */
	protected $cache_data = [];

	/** @var array Thanks counts returned by the mocked DB layer */
	protected $counts = [];

	/** @var string Column/value pair requested by the last COUNT query */
	protected $count_key = '';

	/**
	 * Build a helper instance without running its constructor.
	 *
	 * Only the dependencies used by the maximum-cache methods are injected.
	 *
	 * @param array $config Rating config values
	 * @param array $counts Counts keyed by "column:value"
	 * @param array $cache_data Initial cache contents
	 * @return helper
	 */
	protected function get_helper(array $config, array $counts, array $cache_data)
	{
		$this->counts = $counts;
		$this->cache_data = $cache_data;
		$this->count_key = '';

		$cache = $this->createMock(\phpbb\cache\driver\driver_interface::class);
		$cache->method('get')->willReturnCallback([$this, 'cache_get']);
		$cache->method('put')->willReturnCallback([$this, 'cache_put']);
		$cache->method('destroy')->willReturnCallback([$this, 'cache_destroy']);

		$db = $this->createMock(\phpbb\db\driver\driver_interface::class);
		$db->method('sql_query')->willReturnCallback([$this, 'db_query']);
		$db->method('sql_fetchfield')->willReturnCallback([$this, 'db_fetchfield']);
		$db->method('sql_freeresult')->willReturn(true);

		$reflection = new \ReflectionClass(helper::class);
		$helper = $reflection->newInstanceWithoutConstructor();

		$this->set_helper_property($helper, 'config', new \phpbb\config\config($config));
		$this->set_helper_property($helper, 'db', $db);
		$this->set_helper_property($helper, 'cache', $cache);
		$this->set_helper_property($helper, 'thanks_table', 'phpbb_thanks');

		return $helper;
	}

	/**
	 * @param helper $helper
	 * @param string $property
	 * @param mixed $value
	 * @return void
	 */
	protected function set_helper_property($helper, $property, $value)
	{
		$reflection = new \ReflectionProperty(helper::class, $property);
		$reflection->setAccessible(true);
		$reflection->setValue($helper, $value);
	}

	/**
	 * @param helper $helper
	 * @param int $post_id
	 * @param int $topic_id
	 * @param int $forum_id
	 * @return void
	 */
	protected function bump_maxima($helper, $post_id = 10, $topic_id = 20, $forum_id = 30)
	{
		$method = new \ReflectionMethod(helper::class, 'bump_thanks_maxima');
		$method->setAccessible(true);
		$method->invoke($helper, $post_id, $topic_id, $forum_id);
	}

	/**
	 * Cache driver mock: get
	 *
	 * @param string $key
	 * @return mixed
	 */
	public function cache_get($key)
	{
		return array_key_exists($key, $this->cache_data) ? $this->cache_data[$key] : false;
	}

	/**
	 * Cache driver mock: put
	 *
	 * @param string $key
	 * @param mixed $value
	 * @param int $ttl
	 * @return bool
	 */
	public function cache_put($key, $value, $ttl = 0)
	{
		$this->cache_data[$key] = $value;

		return true;
	}

	/**
	 * Cache driver mock: destroy
	 *
	 * @param string $key
	 * @param string $table
	 * @return bool
	 */
	public function cache_destroy($key, $table = '')
	{
		unset($this->cache_data[$key]);

		return true;
	}

	/**
	 * DB mock: remember which column/value pair is being counted
	 *
	 * @param string $sql
	 * @return string
	 */
	public function db_query($sql)
	{
		if (preg_match('/WHERE (post_id|topic_id|forum_id) = (\d+)/', $sql, $matches))
		{
			$this->count_key = $matches[1] . ':' . (int) $matches[2];
		}

		return 'result';
	}

	/**
	 * DB mock: return the configured count
	 *
	 * @param string $field
	 * @return int
	 */
	public function db_fetchfield($field)
	{
		return isset($this->counts[$this->count_key]) ? (int) $this->counts[$this->count_key] : 0;
	}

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
				'_thanks_max_post_thanks'	=> 2,
				'_thanks_max_topic_thanks'	=> 5,
				'_thanks_max_forum_thanks'	=> 10,
			]
		);

		$this->bump_maxima($helper);

		$this->assertSame(3, $this->cache_data['_thanks_max_post_thanks']);
		$this->assertSame(6, $this->cache_data['_thanks_max_topic_thanks']);
		$this->assertSame(11, $this->cache_data['_thanks_max_forum_thanks']);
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
				'_thanks_max_post_thanks'	=> 10,
				'_thanks_max_topic_thanks'	=> 10,
				'_thanks_max_forum_thanks'	=> 10,
			]
		);

		$this->bump_maxima($helper);

		$this->assertSame(10, $this->cache_data['_thanks_max_post_thanks']);
		$this->assertSame(10, $this->cache_data['_thanks_max_topic_thanks']);
		$this->assertSame(10, $this->cache_data['_thanks_max_forum_thanks']);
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

		$this->assertArrayNotHasKey('_thanks_max_post_thanks', $this->cache_data);
		$this->assertArrayNotHasKey('_thanks_max_topic_thanks', $this->cache_data);
		$this->assertArrayNotHasKey('_thanks_max_forum_thanks', $this->cache_data);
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
				'_thanks_max_post_thanks'	=> 2,
				'_thanks_max_topic_thanks'	=> 5,
				'_thanks_max_forum_thanks'	=> 10,
			]
		);

		$this->bump_maxima($helper);

		$this->assertSame(2, $this->cache_data['_thanks_max_post_thanks']);
		$this->assertSame(5, $this->cache_data['_thanks_max_topic_thanks']);
		$this->assertSame(10, $this->cache_data['_thanks_max_forum_thanks']);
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
				'_thanks_max_post_thanks'	=> 2,
				'_thanks_max_topic_thanks'	=> 5,
				'_thanks_max_forum_thanks'	=> 10,
			]
		);

		$this->bump_maxima($helper, 10, 20, 0);

		$this->assertSame(3, $this->cache_data['_thanks_max_post_thanks']);
		$this->assertSame(6, $this->cache_data['_thanks_max_topic_thanks']);
		$this->assertSame(10, $this->cache_data['_thanks_max_forum_thanks']);
	}

	public function test_invalidate_clears_cached_maxima()
	{
		$helper = $this->get_helper(
			[],
			[],
			[
				'_thanks_max_post_thanks'	=> 2,
				'_thanks_max_topic_thanks'	=> 5,
				'_thanks_max_forum_thanks'	=> 10,
			]
		);

		$method = new \ReflectionMethod(helper::class, 'invalidate_thanks_cache');
		$method->setAccessible(true);
		$method->invoke($helper);

		$this->assertArrayNotHasKey('_thanks_max_post_thanks', $this->cache_data);
		$this->assertArrayNotHasKey('_thanks_max_topic_thanks', $this->cache_data);
		$this->assertArrayNotHasKey('_thanks_max_forum_thanks', $this->cache_data);
	}
}
