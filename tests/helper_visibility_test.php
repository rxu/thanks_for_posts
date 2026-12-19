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
class helper_visibility_test extends \phpbb_test_case
{
	/**
	 * Build a helper instance without running its constructor.
	 *
	 * @return helper
	 */
	protected function get_helper()
	{
		$reflection = new \ReflectionClass(helper::class);

		return $reflection->newInstanceWithoutConstructor();
	}

	/**
	 * @param helper $helper
	 * @param string $property
	 * @param mixed  $value
	 * @return void
	 */
	protected function set_helper_property($helper, $property, $value)
	{
		$reflection = new \ReflectionProperty(helper::class, $property);
		$reflection->setAccessible(true);
		$reflection->setValue($helper, $value);
	}

	public function test_excluded_forum_ids_merges_unreadable_and_locked_forums()
	{
		$auth = $this->createMock(\phpbb\auth\auth::class);
		$auth->expects($this->once())
			->method('acl_getf')
			->with('!f_read', true)
			->willReturn([
				5	=> ['f_read' => false],
				6	=> ['f_read' => false],
			]);

		$rows = [
			['forum_id' => 5, 'access_forum_id' => null],
			['forum_id' => 7, 'access_forum_id' => null],
			['forum_id' => 8, 'access_forum_id' => 8],
		];

		$db = $this->createMock(\phpbb\db\driver\driver_interface::class);
		$db->expects($this->once())
			->method('sql_escape')
			->with('test-session')
			->willReturn('test-session');
		$db->expects($this->once())
			->method('sql_query')
			->with($this->callback(function ($sql) {
				return strpos($sql, 'fa.user_id = 2') !== false
					&& strpos($sql, "fa.session_id = 'test-session'") !== false;
			}))
			->willReturn('result');
		$db->method('sql_fetchrow')
			->willReturnCallback(function () use (&$rows) {
				return array_shift($rows);
			});
		$db->method('sql_freeresult')->willReturn(true);

		$user = new \stdClass();
		$user->data = ['user_id' => 2];
		$user->session_id = 'test-session';

		$helper = $this->get_helper();
		$this->set_helper_property($helper, 'auth', $auth);
		$this->set_helper_property($helper, 'db', $db);
		$this->set_helper_property($helper, 'user', $user);

		$expected = [5, 6, 7];
		$this->assertSame($expected, $helper->get_excluded_forum_ids());
		// The result is cached for the current request.
		$this->assertSame($expected, $helper->get_excluded_forum_ids());
	}

	public function test_can_view_post_rejects_excluded_forum()
	{
		$content_visibility = $this->createMock(\phpbb\content_visibility::class);
		$content_visibility->expects($this->never())->method('is_visible');

		$helper = $this->get_helper();
		$this->set_helper_property($helper, 'content_visibility', $content_visibility);
		$this->set_helper_property($helper, 'excluded_forum_ids', [7, 8]);

		$post = [
			'forum_id'			=> 7,
			'poster_id'			=> 2,
			'post_visibility'	=> 1,
		];

		$this->assertFalse($helper->can_view_post($post));
	}

	public function test_can_view_post_delegates_visibility_check()
	{
		$content_visibility = $this->createMock(\phpbb\content_visibility::class);
		$content_visibility->expects($this->once())
			->method('is_visible')
			->with('post', 5, $this->callback(function ($post) {
				return isset($post['post_visibility']) && (int) $post['post_visibility'] === 1;
			}))
			->willReturn(true);

		$helper = $this->get_helper();
		$this->set_helper_property($helper, 'content_visibility', $content_visibility);
		$this->set_helper_property($helper, 'excluded_forum_ids', [7, 8]);

		$post = [
			'forum_id'			=> 5,
			'poster_id'			=> 2,
			'post_visibility'	=> 1,
		];

		$this->assertTrue($helper->can_view_post($post));
	}

	public function test_can_view_post_rejects_incomplete_data()
	{
		$content_visibility = $this->createMock(\phpbb\content_visibility::class);
		$content_visibility->expects($this->never())->method('is_visible');

		$helper = $this->get_helper();
		$this->set_helper_property($helper, 'content_visibility', $content_visibility);
		$this->set_helper_property($helper, 'excluded_forum_ids', []);

		$this->assertFalse($helper->can_view_post([]));
		$this->assertFalse($helper->can_view_post(['forum_id' => 5, 'poster_id' => 2]));
	}

	public function test_visibility_sql_uses_excluded_forums_and_alias()
	{
		$content_visibility = $this->createMock(\phpbb\content_visibility::class);
		$content_visibility->expects($this->once())
			->method('get_global_visibility_sql')
			->with('post', [5, 9], 'p.')
			->willReturn('visibility sql');

		$helper = $this->get_helper();
		$this->set_helper_property($helper, 'content_visibility', $content_visibility);
		$this->set_helper_property($helper, 'excluded_forum_ids', [5, 9]);

		$this->assertSame('visibility sql', $helper->get_visibility_sql('post', 'p.'));
	}
}
