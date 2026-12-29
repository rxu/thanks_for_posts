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

require_once __DIR__ . '/base.php';

/**
 * @group unit
 */
class helper_delete_thanks_event_test extends thanksforposts_test_case
{
	/** @var array */
	protected $saved_globals = [];

	protected function setUp(): void
	{
		parent::setUp();

		foreach (['phpbb_dispatcher', 'user', 'phpbb_hook', 'phpbb_path_helper', '_SID', '_EXTRA_URL'] as $name)
		{
			$this->saved_globals[$name] = $GLOBALS[$name] ?? null;
		}
	}

	protected function tearDown(): void
	{
		foreach ($this->saved_globals as $name => $value)
		{
			$GLOBALS[$name] = $value;
		}

		parent::tearDown();
	}

	/**
	 * @param array $fields Request values for delete_thanks()
	 * @return array
	 */
	protected function create_helper_for_delete(array $fields)
	{
		$config = new \phpbb\config\config([
			'remove_thanks' => 1,
		]);

		$user = $this->createMock(\phpbb\user::class);
		$user->data = [
			'user_id'			=> 2,
			'user_type'			=> USER_NORMAL,
			'user_form_salt'	=> 'delete_thanks_test_salt',
		];

		$request = $this->createMock(\phpbb\request\request_interface::class);
		$request->method('variable')->willReturnCallback(function ($name, $default = '') use ($fields) {
			return array_key_exists($name, $fields) ? $fields[$name] : $default;
		});

		$auth = $this->createMock(\phpbb\auth\auth::class);
		$auth->method('acl_get')->willReturn(true);

		$language = $this->createMock(\phpbb\language\language::class);
		$language->method('lang')->willReturnCallback(function ($key) {
			return $key;
		});

		$db = $this->createMock(\phpbb\db\driver\driver_interface::class);
		$db->method('sql_build_query')->willReturn('SELECT');
		$db->method('sql_query')->willReturn('result');
		$db->method('sql_fetchrow')->willReturnCallback(function () {
			static $called = false;
			if ($called)
			{
				return false;
			}
			$called = true;

			return [
				'post_id'		=> 10,
				'poster_id'		=> 3,
				'topic_id'		=> 5,
				'forum_id'		=> 2,
				'post_subject'	=> 'Subject',
				'topic_type'	=> 0,
			];
		});
		$db->method('sql_freeresult')->willReturn(true);

		$dispatcher = $this->createMock(\phpbb\event\dispatcher_interface::class);

		$helper = $this->create_helper([
			'remove_thanks'	=> 1,
			'lang'			=> [],
		]);
		$this->set_helper_property($helper, 'config', $config);
		$this->set_helper_property($helper, 'db', $db);
		$this->set_helper_property($helper, 'request', $request);
		$this->set_helper_property($helper, 'user', $user);
		$this->set_helper_property($helper, 'auth', $auth);
		$this->set_helper_property($helper, 'language', $language);
		$this->set_helper_property($helper, 'phpbb_dispatcher', $dispatcher);
		$this->set_helper_property($helper, 'phpbb_root_path', 'phpBB/');
		$this->set_helper_property($helper, 'php_ext', 'php');
		$this->set_helper_property($helper, 'posts_table', 'phpbb_posts');
		$this->set_helper_property($helper, 'users_table', 'phpbb_users');

		$GLOBALS['user'] = $user;
		$GLOBALS['_SID'] = '';
		$GLOBALS['_EXTRA_URL'] = [];
		$GLOBALS['phpbb_hook'] = null;
		$GLOBALS['phpbb_path_helper'] = null;

		$append_sid_dispatcher = $this->createMock(\phpbb\event\dispatcher_interface::class);
		$append_sid_dispatcher->method('trigger_event')->willReturnCallback(function ($event, $vars) {
			return $vars;
		});
		$GLOBALS['phpbb_dispatcher'] = $append_sid_dispatcher;

		return [$helper, $db, $dispatcher];
	}

	protected function get_valid_hash()
	{
		return substr(hash_hmac('sha256', 'thanks_for_posts', 'delete_thanks_test_salt'), 0, 16);
	}

	public function test_delete_thanks_event_runs_after_validation_before_transaction()
	{
		list($helper, $db, $dispatcher) = $this->create_helper_for_delete([
			'to_id'		=> 3,
			'from_id'	=> 2,
			'hash'		=> $this->get_valid_hash(),
		]);

		$db->expects($this->never())->method('sql_transaction');

		$triggered = [];
		$dispatcher->method('trigger_event')->willReturnCallback(function ($event, $vars) use (&$triggered) {
			$triggered[] = [$event, $vars];
			throw new \RuntimeException('stop');
		});

		try
		{
			$helper->delete_thanks(10, 2, [10], 5);
			$this->fail('The event listener should have interrupted the deletion.');
		}
		catch (\RuntimeException $e)
		{
			$this->assertSame('stop', $e->getMessage());
		}

		$this->assertCount(1, $triggered);
		$this->assertSame('gfksx.thanksforposts.delete_thanks_before', $triggered[0][0]);
		$this->assertSame(10, $triggered[0][1]['post_id']);
		$this->assertSame(2, $triggered[0][1]['forum_id']);
	}

	public function test_delete_thanks_event_does_not_run_for_invalid_request()
	{
		list($helper, $db, $dispatcher) = $this->create_helper_for_delete([
			'to_id'		=> 999,
			'from_id'	=> 2,
			'hash'		=> $this->get_valid_hash(),
		]);

		$dispatcher->expects($this->never())->method('trigger_event');
		$db->expects($this->never())->method('sql_transaction');

		$this->setExpectedTriggerError(E_USER_NOTICE);
		$helper->delete_thanks(10, 2, [10], 5);
	}
}
