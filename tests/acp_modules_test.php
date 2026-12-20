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

/**
 * @group unit
 */
class acp_modules_test extends \phpbb_test_case
{
	public function test_acp_modules_declare_template_properties()
	{
		$modules = [
			'acp_thanks_module',
			'acp_thanks_refresh_module',
			'acp_thanks_reput_module',
			'acp_thanks_truncate_module',
		];

		foreach ($modules as $module)
		{
			$class = '\\gfksx\\thanksforposts\\acp\\' . $module;
			$this->assertTrue(class_exists($class), 'ACP module class not found: ' . $class);

			$reflection = new \ReflectionClass($class);
			foreach (['tpl_name', 'page_title'] as $property)
			{
				$this->assertTrue($reflection->hasProperty($property), $class . ' must declare $' . $property);
				$property_reflection = $reflection->getProperty($property);
				$this->assertTrue($property_reflection->isPublic(), $class . '::$' . $property . ' must be public');
				$this->assertFalse($property_reflection->isStatic(), $class . '::$' . $property . ' must not be static');
			}
		}
	}

	public function test_acp_module_versions_match_extension_version()
	{
		$composer = json_decode(file_get_contents(__DIR__ . '/../composer.json'), true);
		$this->assertIsArray($composer);
		$this->assertArrayHasKey('version', $composer);

		$modules = [
			'acp_thanks_info',
			'acp_thanks_refresh_info',
			'acp_thanks_reput_info',
			'acp_thanks_truncate_info',
		];

		foreach ($modules as $module)
		{
			$class = '\\gfksx\\thanksforposts\\acp\\' . $module;
			$this->assertTrue(class_exists($class), 'ACP module info class not found: ' . $class);

			$module_data = (new $class())->module();
			$this->assertSame($composer['version'], $module_data['version'], $class . ' version must match composer.json');
		}
	}
}
