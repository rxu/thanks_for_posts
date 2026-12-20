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
}
