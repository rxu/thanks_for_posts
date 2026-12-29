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
class helper_icon_settings_test extends thanksforposts_test_case
{
	public function test_icon_defaults()
	{
		$helper = $this->create_helper();

		$this->assertSame('fa-thumbs-o-up', $helper->get_thanks_icon(false));
		$this->assertSame('fa-thumbs-o-up', $helper->get_thanks_icon(true));
		$this->assertSame('', $helper->get_thanks_icon_color(false));
		$this->assertSame('', $helper->get_thanks_icon_color(true));
	}

	public function test_custom_icon_overrides_selected_icon()
	{
		$helper = $this->create_helper([
			'thanks_icon'			=> 'fa-thumbs-o-up',
			'thanks_icon_custom'	=> 'fa-heart',
		]);

		$this->assertSame('fa-heart', $helper->get_thanks_icon(false));
		$this->assertSame('fa-heart', $helper->get_thanks_icon(true));
	}

	public function test_invalid_custom_icon_falls_back_to_selected_icon()
	{
		$helper = $this->create_helper([
			'thanks_icon'			=> 'fa-star',
			'thanks_icon_custom'	=> 'not-an-icon',
		]);

		$this->assertSame('fa-star', $helper->get_thanks_icon(false));
	}

	public function test_too_long_custom_icon_falls_back_to_selected_icon()
	{
		$helper = $this->create_helper([
			'thanks_icon'			=> 'fa-star',
			'thanks_icon_custom'	=> 'fa-' . str_repeat('a', 48),
		]);

		$this->assertSame('fa-star', $helper->get_thanks_icon(false));
	}

	public function test_max_length_custom_icon_is_accepted()
	{
		$icon = 'fa-' . str_repeat('a', 47);
		$helper = $this->create_helper([
			'thanks_icon'			=> 'fa-star',
			'thanks_icon_custom'	=> $icon,
		]);

		$this->assertSame($icon, $helper->get_thanks_icon(false));
	}

	public function test_thanked_icon_can_be_configured_independently()
	{
		$helper = $this->create_helper([
			'thanks_icon'					=> 'fa-thumbs-o-up',
			'thanks_icon_thanked'			=> 'fa-thumbs-o-down',
			'thanks_icon_thanked_custom'	=> '',
		]);

		$this->assertSame('fa-thumbs-o-up', $helper->get_thanks_icon(false));
		$this->assertSame('fa-thumbs-o-down', $helper->get_thanks_icon(true));
	}

	public function test_empty_thanked_icon_uses_main_icon()
	{
		$helper = $this->create_helper([
			'thanks_icon'					=> 'fa-heart',
			'thanks_icon_thanked'			=> '',
			'thanks_icon_thanked_custom'	=> '',
		]);

		$this->assertSame('fa-heart', $helper->get_thanks_icon(true));
	}

	public function test_custom_thanked_icon_overrides_thanked_selection()
	{
		$helper = $this->create_helper([
			'thanks_icon'					=> 'fa-heart-o',
			'thanks_icon_thanked'			=> 'fa-heart',
			'thanks_icon_thanked_custom'	=> 'fa-star',
		]);

		$this->assertSame('fa-star', $helper->get_thanks_icon(true));
	}

	public function test_colours_are_normalised_and_fall_back_to_main()
	{
		$helper = $this->create_helper([
			'thanks_icon_color'			=> '#ABC',
			'thanks_icon_color_thanked'	=> '',
		]);

		$this->assertSame('#aabbcc', $helper->get_thanks_icon_color(false));
		$this->assertSame('#aabbcc', $helper->get_thanks_icon_color(true));
	}

	public function test_invalid_colours_are_ignored()
	{
		$helper = $this->create_helper([
			'thanks_icon_color'			=> 'red',
			'thanks_icon_color_thanked'	=> '#12345',
		]);

		$this->assertSame('', $helper->get_thanks_icon_color(false));
		$this->assertSame('', $helper->get_thanks_icon_color(true));
	}

	public function test_thanked_colour_can_be_configured_independently()
	{
		$helper = $this->create_helper([
			'thanks_icon_color'			=> '#105289',
			'thanks_icon_color_thanked'	=> '#FF0000',
		]);

		$this->assertSame('#105289', $helper->get_thanks_icon_color(false));
		$this->assertSame('#ff0000', $helper->get_thanks_icon_color(true));
	}
}
