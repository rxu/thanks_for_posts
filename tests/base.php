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
 * Base class for unit tests that construct the extension helper without its constructor.
 */
abstract class thanksforposts_test_case extends \phpbb_test_case
{
	/** @var array Simulated cache contents */
	protected $cache_data = [];

	/** @var int TTL passed to the last cache put */
	protected $last_put_ttl = 0;

	/**
	 * Build a helper instance without running its constructor.
	 *
	 * @param array $config Config values to inject
	 * @return helper
	 */
	protected function create_helper(array $config = [])
	{
		$reflection = new \ReflectionClass(helper::class);
		$helper = $reflection->newInstanceWithoutConstructor();
		$this->set_helper_property($helper, 'config', new \phpbb\config\config($config));

		return $helper;
	}

	/**
	 * Build a helper instance with mocked cache and visibility dependencies.
	 *
	 * @param array  $config Rating config values
	 * @param array  $cache_data Initial cache contents
	 * @param string $visibility_sql Visibility SQL returned by the mock
	 * @return helper
	 */
	protected function get_helper(array $config, array $cache_data, $visibility_sql = 'p.post_visibility = 1')
	{
		$this->cache_data = $cache_data;
		$this->last_put_ttl = 0;

		$cache = $this->createMock(\phpbb\cache\driver\driver_interface::class);
		$cache->method('get')->willReturnCallback([$this, 'cache_get']);
		$cache->method('put')->willReturnCallback([$this, 'cache_put']);
		$cache->method('destroy')->willReturnCallback([$this, 'cache_destroy']);

		$content_visibility = $this->createMock(\phpbb\content_visibility::class);
		$content_visibility->method('get_global_visibility_sql')
			->willReturn($visibility_sql);

		$helper = $this->create_helper($config);
		$this->set_helper_property($helper, 'cache', $cache);
		$this->set_helper_property($helper, 'content_visibility', $content_visibility);
		$this->set_helper_property($helper, 'excluded_forum_ids', []);
		$this->set_helper_property($helper, 'thanks_table', 'phpbb_thanks');
		$this->set_helper_property($helper, 'posts_table', 'phpbb_posts');

		return $helper;
	}

	/**
	 * @param string $name
	 * @param int    $epoch
	 * @param string $visibility_sql
	 * @return string
	 */
	protected function max_cache_key($name, $epoch = 0, $visibility_sql = 'p.post_visibility = 1')
	{
		return $name . '_' . $epoch . '_' . md5($visibility_sql . '|' . $visibility_sql);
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
	 * @param mixed  $value
	 * @param int    $ttl
	 * @return bool
	 */
	public function cache_put($key, $value, $ttl = 0)
	{
		$this->cache_data[$key] = $value;
		$this->last_put_ttl = $ttl;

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

	/**
	 * Build a notification type instance without running its constructor.
	 *
	 * @param string $class      Notification type class
	 * @param array  $data       Initial notification row data
	 * @param array  $properties Protected property values to inject
	 * @return \phpbb\notification\type\base
	 */
	protected function create_notification_instance($class, array $data, array $properties = [])
	{
		$notification = (new \ReflectionClass($class))->newInstanceWithoutConstructor();
		if (isset($data['notification_data']) && is_array($data['notification_data']))
		{
			$data['notification_data'] = serialize($data['notification_data']);
		}
		$notification->set_initial_data($data);

		$reflection = new \ReflectionClass($notification);
		foreach ($properties as $property => $value)
		{
			$property_reflection = $reflection->getProperty($property);
			$property_reflection->setAccessible(true);
			$property_reflection->setValue($notification, $value);
		}

		return $notification;
	}
}
