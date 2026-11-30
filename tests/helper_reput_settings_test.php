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
class helper_reput_settings_test extends \phpbb_test_case
{
	/**
	 * Build a helper instance without running its constructor.
	 *
	 * @param array $config
	 * @return helper
	 */
	protected function get_helper(array $config)
	{
		$reflection = new \ReflectionClass(helper::class);
		$helper = $reflection->newInstanceWithoutConstructor();

		$property = new \ReflectionProperty(helper::class, 'config');
		$property->setAccessible(true);
		$property->setValue($helper, new \phpbb\config\config($config));

		return $helper;
	}

	public function test_reput_defaults()
	{
		$vars = $this->get_helper([])->get_reput_template_vars();

		$this->assertSame('bar', $vars['THANKS_REPUT_STYLE']);
		$this->assertSame('fa-star', $vars['THANKS_REPUT_ICON']);
		$this->assertSame(10, $vars['THANKS_REPUT_LEVEL']);
		$this->assertSame(15, $vars['THANKS_REPUT_HEIGHT']);
		$this->assertSame(150, $vars['THANKS_REPUT_WIDTH']);
		$this->assertSame('#e0a800', $vars['THANKS_REPUT_COLOR']);
		$this->assertSame('#d9d9d9', $vars['THANKS_REPUT_COLOR_BACK']);
		$this->assertSame(10, substr_count($vars['THANKS_REPUT_ICONS'], '<i '));
	}

	public function test_reput_stars_style_and_custom_icon()
	{
		$helper = $this->get_helper([
			'thanks_reput_style'		=> 'stars',
			'thanks_reput_icon'			=> 'fa-heart',
			'thanks_reput_icon_custom'	=> 'fa-trophy',
			'thanks_reput_level'		=> 5,
			'thanks_reput_height'		=> 20,
		]);

		$vars = $helper->get_reput_template_vars();

		$this->assertSame('stars', $vars['THANKS_REPUT_STYLE']);
		$this->assertSame('fa-trophy', $vars['THANKS_REPUT_ICON']);
		$this->assertSame(5, $vars['THANKS_REPUT_LEVEL']);
		$this->assertSame(100, $vars['THANKS_REPUT_WIDTH']);
		$this->assertSame(5, substr_count($vars['THANKS_REPUT_ICONS'], 'fa-trophy'));
	}

	public function test_invalid_reput_style_falls_back_to_bar()
	{
		$vars = $this->get_helper(['thanks_reput_style' => 'unknown'])->get_reput_template_vars();

		$this->assertSame('bar', $vars['THANKS_REPUT_STYLE']);
	}

	public function test_invalid_custom_reput_icon_falls_back_to_selected_icon()
	{
		$helper = $this->get_helper([
			'thanks_reput_icon'			=> 'fa-star',
			'thanks_reput_icon_custom'	=> 'not-an-icon',
		]);

		$this->assertSame('fa-star', $helper->get_reput_icon());
	}

	public function test_reput_colours_are_normalised()
	{
		$vars = $this->get_helper([
			'thanks_reput_color'		=> '#ABC',
			'thanks_reput_color_back'	=> '#123456',
		])->get_reput_template_vars();

		$this->assertSame('#aabbcc', $vars['THANKS_REPUT_COLOR']);
		$this->assertSame('#123456', $vars['THANKS_REPUT_COLOR_BACK']);
	}

	public function test_invalid_reput_colours_fall_back_to_defaults()
	{
		$vars = $this->get_helper([
			'thanks_reput_color'		=> 'gold',
			'thanks_reput_color_back'	=> '#12345',
		])->get_reput_template_vars();

		$this->assertSame('#e0a800', $vars['THANKS_REPUT_COLOR']);
		$this->assertSame('#d9d9d9', $vars['THANKS_REPUT_COLOR_BACK']);
	}
}
