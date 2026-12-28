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
class helper_reput_percent_test extends thanksforposts_test_case
{
	public function test_zero_max_never_divides_by_zero()
	{
		$helper = $this->create_helper(['thanks_number_digits' => 2]);

		$this->assertSame(100.0, $helper->get_reput_percent(5, 0));
		$this->assertSame(100.0, $helper->get_reput_percent(1, 0));
		$this->assertSame(0.0, $helper->get_reput_percent(0, 0));
	}

	public function test_max_lower_than_count_is_clamped_to_100_percent()
	{
		$helper = $this->create_helper(['thanks_number_digits' => 2]);

		$this->assertSame(100.0, $helper->get_reput_percent(10, 5));
		$this->assertSame(100.0, $helper->get_reput_percent(2, 1));
	}

	public function test_max_greater_than_count_is_scaled()
	{
		$helper = $this->create_helper(['thanks_number_digits' => 2]);

		$this->assertSame(50.0, $helper->get_reput_percent(5, 10));
		$this->assertSame(25.0, $helper->get_reput_percent(2, 8));
	}

	public function test_rounding_uses_configured_digits()
	{
		$helper = $this->create_helper(['thanks_number_digits' => 2]);
		$this->assertSame(33.33, $helper->get_reput_percent(1, 3));

		$helper = $this->create_helper(['thanks_number_digits' => 0]);
		$this->assertSame(33.0, $helper->get_reput_percent(1, 3));
	}
}
