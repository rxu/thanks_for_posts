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
class helper_toplist_cache_test extends thanksforposts_test_case
{
	/**
	 * @param helper $helper
	 * @param int    $limit
	 * @return string
	 */
	protected function get_toplist_cache_key($helper, $limit = 5)
	{
		$method = new \ReflectionMethod(helper::class, 'get_thanks_toplist_cache_key');
		$method->setAccessible(true);

		return $method->invoke($helper, $limit);
	}

	public function test_toplist_uses_cached_rows_without_query()
	{
		$helper = $this->get_helper(['thanks_top_number' => 5], [], []);
		$this->set_helper_property($helper, 'users_table', 'phpbb_users');

		$db = $this->createMock(\phpbb\db\driver\driver_interface::class);
		$db->expects($this->never())->method('sql_query_limit');
		$this->set_helper_property($helper, 'db', $db);

		$user_loader = $this->createMock(\phpbb\user_loader::class);
		$user_loader->expects($this->once())->method('load_users')->with([7]);
		$user_loader->expects($this->once())->method('get_username')->with(7, 'full')->willReturn('user7');
		$this->set_helper_property($helper, 'user_loader', $user_loader);

		$this->cache_data[$this->get_toplist_cache_key($helper)] = [7 => 3];

		$this->assertSame([
			[
				'USERNAME'		=> 'user7',
				'THANKS_COUNT'	=> 3,
			],
		], $helper->get_toplist_index());
	}

	public function test_toplist_miss_queries_and_caches_rows()
	{
		$helper = $this->get_helper(['thanks_top_number' => 5], [], []);
		$this->set_helper_property($helper, 'users_table', 'phpbb_users');

		$rows = [
			['poster_id' => 5, 'tally' => 2],
			['poster_id' => 6, 'tally' => 1],
		];

		$db = $this->createMock(\phpbb\db\driver\driver_interface::class);
		$db->expects($this->once())
			->method('sql_query_limit')
			->with($this->stringContains('GROUP BY t.poster_id'), 5, 0)
			->willReturn('result');
		$db->method('sql_fetchrow')->willReturnCallback(function () use (&$rows) {
			return array_shift($rows);
		});
		$db->expects($this->once())->method('sql_freeresult')->with('result')->willReturn(true);
		$this->set_helper_property($helper, 'db', $db);

		$user_loader = $this->createMock(\phpbb\user_loader::class);
		$user_loader->expects($this->once())->method('load_users')->with([5, 6]);
		$user_loader->expects($this->exactly(2))
			->method('get_username')
			->willReturnCallback(function ($user_id) {
				return 'user' . $user_id;
			});
		$this->set_helper_property($helper, 'user_loader', $user_loader);

		$this->assertSame([
			[
				'USERNAME'		=> 'user5',
				'THANKS_COUNT'	=> 2,
			],
			[
				'USERNAME'		=> 'user6',
				'THANKS_COUNT'	=> 1,
			],
		], $helper->get_toplist_index());
		$this->assertSame(300, $this->last_put_ttl);
		$this->assertSame(
			[5 => 2, 6 => 1],
			$this->cache_data[$this->get_toplist_cache_key($helper)]
		);
	}

	public function test_toplist_returns_empty_when_disabled()
	{
		$helper = $this->get_helper(['thanks_top_number' => 0], [], []);

		$db = $this->createMock(\phpbb\db\driver\driver_interface::class);
		$db->expects($this->never())->method('sql_query_limit');
		$this->set_helper_property($helper, 'db', $db);

		$this->assertSame([], $helper->get_toplist_index());
		$this->assertSame([], $this->cache_data);
	}

	public function test_invalidate_updates_toplist_epoch_and_key()
	{
		$helper = $this->get_helper([], [], []);
		$initial_key = $this->get_toplist_cache_key($helper);

		$helper->invalidate_thanks_cache();
		$token = $this->cache_data['_thanks_toplist_epoch'];
		$this->assertIsString($token);
		$this->assertNotSame('', $token);
		$this->assertNotSame('0', $token);
		$this->assertGreaterThan(300, $this->last_put_ttl);

		$key_after = $this->get_toplist_cache_key($helper);
		$this->assertNotSame($initial_key, $key_after);
		$this->assertStringContainsString('_' . $token . '_', $key_after);

		unset($this->cache_data['_thanks_toplist_epoch']);
		$helper->invalidate_thanks_cache();
		$this->assertNotSame($token, $this->cache_data['_thanks_toplist_epoch']);
		$this->assertNotSame($key_after, $this->get_toplist_cache_key($helper));
	}

	public function test_toplist_cache_key_depends_on_visibility_and_limit()
	{
		$first_helper = $this->get_helper([], [], [], 'p.forum_id <> 7');
		$second_helper = $this->get_helper([], [], [''], 'p.forum_id NOT IN (7, 8)');

		$first_key = $this->get_toplist_cache_key($first_helper, 5);
		$this->assertNotSame($first_key, $this->get_toplist_cache_key($second_helper, 5));
		$this->assertNotSame($first_key, $this->get_toplist_cache_key($first_helper, 10));
	}
}
