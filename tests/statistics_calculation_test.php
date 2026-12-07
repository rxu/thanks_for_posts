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

use gfksx\thanksforposts\core\statistics;

/**
 * @group unit
 */
class statistics_calculation_test extends \phpbb_test_case
{
	/**
	 * Build a statistics instance without running its constructor.
	 *
	 * @return statistics
	 */
	protected function get_statistics()
	{
		$reflection = new \ReflectionClass(statistics::class);
		return $reflection->newInstanceWithoutConstructor();
	}

	/**
	 * Call a protected method on the statistics object.
	 *
	 * @param statistics $statistics
	 * @param string     $method
	 * @param array      $arguments
	 * @return mixed
	 */
	protected function call(statistics $statistics, $method, array $arguments = [])
	{
		$reflection = new \ReflectionMethod(statistics::class, $method);
		$reflection->setAccessible(true);
		return $reflection->invokeArgs($statistics, $arguments);
	}

	public function test_normalize_period()
	{
		$statistics = $this->get_statistics();

		$this->assertSame('7', $this->call($statistics, 'normalize_period', ['7']));
		$this->assertSame('30', $this->call($statistics, 'normalize_period', ['30']));
		$this->assertSame('all', $this->call($statistics, 'normalize_period', ['all']));
		$this->assertSame('30', $this->call($statistics, 'normalize_period', ['999']));
	}

	public function test_height()
	{
		$statistics = $this->get_statistics();

		$this->assertSame(0, $this->call($statistics, 'height', [0, 10]));
		$this->assertSame(0, $this->call($statistics, 'height', [5, 0]));
		$this->assertSame(50, $this->call($statistics, 'height', [5, 10]));
		$this->assertSame(4, $this->call($statistics, 'height', [1, 1000]));
	}

	public function test_percentile()
	{
		$statistics = $this->get_statistics();

		$this->assertSame(0.0, $this->call($statistics, 'percentile', [[], 50]));
		$this->assertSame(2.5, $this->call($statistics, 'percentile', [[1, 2, 3, 4], 50]));
		$this->assertEqualsWithDelta(3.7, $this->call($statistics, 'percentile', [[1, 2, 3, 4], 90]), 0.0001);
	}

	public function test_distribution_buckets()
	{
		$statistics = $this->get_statistics();
		$rows = $this->call($statistics, 'build_distribution', [[1, 2, 5, 6, 10, 100, 101], 7]);

		$this->assertSame('1', $rows[0]['bucket']);
		$this->assertSame(1, $rows[0]['count']);
		$this->assertSame('2_5', $rows[1]['bucket']);
		$this->assertSame(2, $rows[1]['count']);
		$this->assertSame('6_10', $rows[2]['bucket']);
		$this->assertSame(2, $rows[2]['count']);
		$this->assertSame('100_plus', $rows[6]['bucket']);
		$this->assertSame(1, $rows[6]['count']);
	}

	public function test_streak()
	{
		$statistics = $this->get_statistics();

		$this->assertSame(0, $this->call($statistics, 'compute_streak', [[]]));
		$this->assertSame(1, $this->call($statistics, 'compute_streak', [['2026-01-01' => true]]));
		$this->assertSame(2, $this->call($statistics, 'compute_streak', [
			'2026-01-01' => true,
			'2026-01-02' => true,
			'2026-01-04' => true,
		]));
	}

	public function test_series_for_seven_days()
	{
		$statistics = $this->get_statistics();
		$now = strtotime('2026-01-07 12:00:00 UTC');
		$daily = [
			'2026-01-01' => 1,
			'2026-01-02' => 2,
			'2026-01-03' => 0,
			'2026-01-04' => 4,
			'2026-01-05' => 0,
			'2026-01-06' => 3,
			'2026-01-07' => 5,
		];

		$rows = $this->call($statistics, 'build_series', [
			$daily,
			'7',
			strtotime('2026-01-01 00:00:00 UTC'),
			$now,
			0,
			['first_time' => strtotime('2026-01-01 00:00:00 UTC')],
		]);

		$this->assertCount(7, $rows);
		$this->assertSame(1, $rows[0]['count']);
		$this->assertSame(5, $rows[6]['count']);
		$this->assertSame(100, $rows[6]['height']);
		$this->assertTrue($rows[6]['show_label']);
	}
}
