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

namespace gfksx\thanksforposts\core;

/**
 * Gathers the data for the public thanks statistics page.
 *
 * All-time user totals come from the materialized thanks_stats table, while
 * the selected period is read from the thanks table and aggregated in PHP.
 * This keeps the page portable across database backends and avoids adding
 * another aggregate table.
 */
class statistics
{
	/** Cache lifetime (in seconds) for the aggregate queries. */
	const CACHE_TTL = 600;

	/** Number of rows in the leader lists. */
	const TOP_LIMIT = 10;

	/** Number of rows in the compact "rising" and "newcomer" lists. */
	const SHORT_LIMIT = 5;

	/** Minimum bar height so that a non-zero value stays visible. */
	const MIN_BAR_HEIGHT = 4;

	/** @var \phpbb\config\config */
	protected $config;

	/** @var \phpbb\db\driver\driver_interface */
	protected $db;

	/** @var string THANKS_TABLE */
	protected $thanks_table;

	/** @var string THANKS_STATS_TABLE */
	protected $thanks_stats_table;

	/** @var string USERS_TABLE */
	protected $users_table;

	/** @var string POSTS_TABLE */
	protected $posts_table;

	/** @var string TOPICS_TABLE */
	protected $topics_table;

	/** @var string FORUMS_TABLE */
	protected $forums_table;

	/**
	 * Constructor
	 *
	 * @param \phpbb\config\config				$config				Config object
	 * @param \phpbb\db\driver\driver_interface	$db					DBAL object
	 * @param string							$thanks_table		THANKS_TABLE
	 * @param string							$thanks_stats_table	THANKS_STATS_TABLE
	 * @param string							$users_table		USERS_TABLE
	 * @param string							$posts_table		POSTS_TABLE
	 * @param string							$topics_table		TOPICS_TABLE
	 * @param string							$forums_table		FORUMS_TABLE
	 * @access public
	 */
	public function __construct(
		\phpbb\config\config $config,
		\phpbb\db\driver\driver_interface $db,
		$thanks_table, $thanks_stats_table, $users_table, $posts_table, $topics_table, $forums_table
	)
	{
		$this->config = $config;
		$this->db = $db;
		$this->thanks_table = $thanks_table;
		$this->thanks_stats_table = $thanks_stats_table;
		$this->users_table = $users_table;
		$this->posts_table = $posts_table;
		$this->topics_table = $topics_table;
		$this->forums_table = $forums_table;
	}

	/**
	 * Build the statistics payload for the page.
	 *
	 * @param array|false	$ex_fid_ary	Forums the current user cannot read
	 * @param string		$period		'7', '30', '90', '365' or 'all'
	 * @param int			$user_id	Current user ID, 0 for guests
	 * @param bool			$full		Whether the full (non-guest) view is requested
	 * @return array
	 */
	public function get_data($ex_fid_ary, $period, $user_id = 0, $full = true)
	{
		$now = time();
		$period = $this->normalize_period($period);
		$ex_fid_ary = array_values(array_map('intval', (array) $ex_fid_ary));
		$period_days = ($period === 'all') ? 0 : (int) $period;
		$current_start = $period_days ? $now - $period_days * 86400 : 0;
		$previous_start = $period_days ? $current_start - $period_days * 86400 : 0;
		$timezone_offset = $this->get_timezone_offset($now);

		$totals = $this->get_totals($ex_fid_ary);
		$user_aggregates = $this->get_user_aggregates($ex_fid_ary);
		$visible_users = $this->get_visible_users($user_aggregates);
		$forum_aggregates = $this->get_forum_aggregates($ex_fid_ary);

		$current_givers = [];
		$current_receivers = [];
		$previous_receivers = [];
		$daily = [];
		$weekday = array_fill(0, 7, 0);
		$hour = array_fill(0, 24, 0);
		$period_receivers = [];
		$period_givers = [];
		$period_thankers = [];
		$period_authors = [];
		$post_counts = [];
		$topic_counts = [];
		$forum_counts = [];
		$pair_counts = [];
		$current_thanks = 0;
		$previous_thanks = 0;
		$me = $this->get_empty_personal();

		// Only the current and the previous period are needed. For "all time"
		// this is the whole thanks table, which is still small enough for the
		// in-PHP aggregation used below.
		$sql = 'SELECT user_id, poster_id, post_id, topic_id, forum_id, thanks_time
			FROM ' . $this->thanks_table . '
			WHERE ' . $this->get_forum_where($ex_fid_ary) . '
				AND thanks_time > 0';
		if ($previous_start)
		{
			$sql .= ' AND thanks_time >= ' . (int) $previous_start;
		}
		$result = $this->db->sql_query($sql);

		while ($row = $this->db->sql_fetchrow($result))
		{
			$ts = (int) $row['thanks_time'];
			$uid = (int) $row['user_id'];
			$pid = (int) $row['poster_id'];
			$post_id = (int) $row['post_id'];
			$topic_id = (int) $row['topic_id'];
			$forum_id = (int) $row['forum_id'];

			// Rows before the current period only contribute to the comparison
			// with the previous period.
			if ($previous_start && $ts < $current_start)
			{
				$previous_thanks++;
				$previous_receivers[$pid] = ($previous_receivers[$pid] ?? 0) + 1;
				continue;
			}

			$current_thanks++;
			$current_givers[$uid] = true;
			$current_receivers[$pid] = true;
			$period_receivers[$pid] = ($period_receivers[$pid] ?? 0) + 1;
			$period_givers[$uid] = ($period_givers[$uid] ?? 0) + 1;

			if (isset($visible_users[$uid]))
			{
				$period_thankers[$pid][$uid] = true;
			}
			if (isset($visible_users[$pid]))
			{
				$period_authors[$uid][$pid] = true;
			}

			$post_counts[$post_id] = ($post_counts[$post_id] ?? 0) + 1;
			$topic_counts[$topic_id] = ($topic_counts[$topic_id] ?? 0) + 1;

			if (!isset($forum_counts[$forum_id]))
			{
				$forum_counts[$forum_id] = ['thanks' => 0, 'givers' => [], 'receivers' => []];
			}
			$forum_counts[$forum_id]['thanks']++;
			if (isset($visible_users[$uid]))
			{
				$forum_counts[$forum_id]['givers'][$uid] = true;
			}
			if (isset($visible_users[$pid]))
			{
				$forum_counts[$forum_id]['receivers'][$pid] = true;
			}

			// Pair data powers the full-view reciprocity and returning-reader
			// blocks. It is intentionally not exposed as "who thanked whom".
			if ($full && $uid != $pid && isset($visible_users[$uid]) && isset($visible_users[$pid]))
			{
				if (!isset($pair_counts[$uid]))
				{
					$pair_counts[$uid] = [];
				}
				$pair_counts[$uid][$pid] = ($pair_counts[$uid][$pid] ?? 0) + 1;
			}

			$day_key = gmdate('Y-m-d', $ts + $timezone_offset);
			$daily[$day_key] = ($daily[$day_key] ?? 0) + 1;
			$weekday[(int) gmdate('N', $ts + $timezone_offset) - 1]++;
			$hour[(int) gmdate('G', $ts + $timezone_offset)]++;

			if ($user_id > 1)
			{
				$me['days'][$day_key] = true;

				if ($pid === $user_id)
				{
					$me['period_received']++;
					$me['posts'][$post_id] = ($me['posts'][$post_id] ?? 0) + 1;
					$me['forums_received'][$forum_id] = ($me['forums_received'][$forum_id] ?? 0) + 1;
					if (isset($visible_users[$uid]))
					{
						$me['givers'][$uid] = ($me['givers'][$uid] ?? 0) + 1;
					}
				}

				if ($uid === $user_id)
				{
					$me['period_given']++;
					$me['authors'][$pid] = ($me['authors'][$pid] ?? 0) + 1;
					$me['forums_given'][$forum_id] = ($me['forums_given'][$forum_id] ?? 0) + 1;
				}
			}
		}
		$this->db->sql_freeresult($result);

		$current = [
			'thanks'	=> $current_thanks,
			'givers'	=> count(array_intersect_key($current_givers, $visible_users)),
			'receivers'	=> count(array_intersect_key($current_receivers, $visible_users)),
		];
		$previous = [
			'thanks'	=> $previous_thanks,
		];

		$growth = null;
		if ($period !== 'all' && $previous_thanks > 0)
		{
			$growth = ($current_thanks - $previous_thanks) / $previous_thanks * 100;
		}

		$top_receivers = $this->get_top_receivers($period_receivers, $period_thankers, $visible_users);
		$top_givers = $this->get_top_givers($period_givers, $period_authors, $visible_users);

		$rising = [];
		if ($full && $period !== 'all')
		{
			foreach ($period_receivers as $user_id_key => $count)
			{
				if (!isset($visible_users[$user_id_key]))
				{
					continue;
				}

				$previous_count = $previous_receivers[$user_id_key] ?? 0;
				$rising[$user_id_key] = [
					'user_id'	=> (int) $user_id_key,
					'current'	=> (int) $count,
					'previous'	=> (int) $previous_count,
					'delta'		=> (int) $count - (int) $previous_count,
				];
			}

			uasort($rising, function ($a, $b)
			{
				if ($a['delta'] === $b['delta'])
				{
					return $b['current'] - $a['current'];
				}

				return $b['delta'] - $a['delta'];
			});
			$rising = array_slice($rising, 0, self::SHORT_LIMIT, true);
		}

		$newcomers = [];
		if ($full && $period !== 'all')
		{
			foreach ($period_receivers as $user_id_key => $count)
			{
				if (!isset($visible_users[$user_id_key]))
				{
					continue;
				}

				$user_regdate = (int) ($visible_users[$user_id_key]['user_regdate'] ?? 0);
				if ($user_regdate >= $current_start && $user_regdate > 0)
				{
					$newcomers[$user_id_key] = $count;
				}
			}

			arsort($newcomers);
			$newcomers = array_slice($newcomers, 0, self::SHORT_LIMIT, true);
			$newcomer_rows = [];
			foreach ($newcomers as $user_id_key => $count)
			{
				$newcomer_rows[] = [
					'user_id'	=> (int) $user_id_key,
					'count'		=> (int) $count,
				];
			}
			$newcomers = $newcomer_rows;
		}

		$mutual = [
			'rate'	=> 0.0,
			'pairs'	=> 0,
			'total'	=> 0,
			'users'	=> [],
		];
		if ($full)
		{
			$mutual_users = [];
			foreach ($pair_counts as $from_id => $targets)
			{
				if (!isset($visible_users[$from_id]))
				{
					continue;
				}

				foreach ($targets as $to_id => $count)
				{
					if (!isset($visible_users[$to_id]) || $from_id >= $to_id)
					{
						continue;
					}

					$mutual['total']++;
					if (isset($pair_counts[$to_id][$from_id]))
					{
						$mutual['pairs']++;
						$mutual_users[$from_id] = ($mutual_users[$from_id] ?? 0) + 1;
						$mutual_users[$to_id] = ($mutual_users[$to_id] ?? 0) + 1;
					}
				}
			}

			$mutual['rate'] = $mutual['total'] ? $mutual['pairs'] / $mutual['total'] * 100 : 0.0;
			arsort($mutual_users);
			foreach (array_slice($mutual_users, 0, self::SHORT_LIMIT, true) as $user_id_key => $partners)
			{
				$mutual['users'][] = [
					'user_id'	=> (int) $user_id_key,
					'partners'	=> (int) $partners,
				];
			}
		}

		$returning = [];
		if ($full)
		{
			foreach ($pair_counts as $author_id => $givers)
			{
				if (!isset($visible_users[$author_id]))
				{
					continue;
				}

				$total_givers = 0;
				$returning_givers = 0;
				foreach ($givers as $giver_id => $count)
				{
					if (!isset($visible_users[$giver_id]))
					{
						continue;
					}

					$total_givers++;
					if ($count >= 2)
					{
						$returning_givers++;
					}
				}

				if ($total_givers >= 5)
				{
					$returning[$author_id] = [
						'user_id'	=> (int) $author_id,
						'returning'	=> $returning_givers,
						'total'		=> $total_givers,
						'rate'		=> $total_givers ? $returning_givers / $total_givers * 100 : 0.0,
					];
				}
			}

			uasort($returning, function ($a, $b)
			{
				if ($a['returning'] === $b['returning'])
				{
					return $b['rate'] <=> $a['rate'];
				}

				return $b['returning'] - $a['returning'];
			});
			$returning = array_slice($returning, 0, self::SHORT_LIMIT, true);
		}

		$received_values = [];
		$total_received = 0;
		foreach ($visible_users as $row)
		{
			$received = (int) $row['received'];
			if ($received > 0)
			{
				$received_values[] = $received;
				$total_received += $received;
			}
		}
		sort($received_values);

		$receivers = count($received_values);
		$distribution = $this->build_distribution($received_values, $receivers);
		$median = $this->percentile($received_values, 50);
		$p90 = $this->percentile($received_values, 90);
		$p99 = $this->percentile($received_values, 99);

		$top_count = $receivers ? (int) ceil($receivers * 0.1) : 0;
		$top_sum = $top_count ? array_sum(array_slice($received_values, -$top_count)) : 0;
		$top10_share = $total_received ? $top_sum / $total_received * 100 : 0.0;

		$clubs = [];
		foreach ([100, 500, 1000] as $threshold)
		{
			$count = 0;
			foreach ($received_values as $value)
			{
				if ($value >= $threshold)
				{
					$count++;
				}
			}
			$clubs[] = [
				'threshold'	=> $threshold,
				'count'		=> $count,
			];
		}

		$series = $this->build_series($daily, $period, $current_start, $now, $timezone_offset, $totals);

		$weekday_max = max($weekday);
		$weekday_rows = [];
		for ($day = 0; $day < 7; $day++)
		{
			$weekday_rows[] = [
				'day'		=> $day,
				'count'		=> (int) $weekday[$day],
				'height'	=> $this->height($weekday[$day], $weekday_max),
			];
		}

		$records = $this->build_records($daily, $hour, $post_counts, $topic_counts);
		$records['first_time'] = (int) $totals['first_time'];
		$records['last_time'] = (int) $totals['last_time'];

		$forums = $this->build_forums($forum_aggregates);

		$personal = null;
		if ($full && $user_id > 1)
		{
			$personal = $this->build_personal(
				$user_id, $visible_users, $received_values, $receivers, $total_received,
				$me, $pair_counts
			);
		}

		$user_ids = [];
		foreach ([$top_receivers, $top_givers, $rising, $newcomers, $mutual['users'], $returning] as $rows)
		{
			foreach ($rows as $row)
			{
				if (!empty($row['user_id']))
				{
					$user_ids[(int) $row['user_id']] = true;
				}
			}
		}
		if (!empty($personal))
		{
			foreach (['top_giver', 'top_author'] as $key)
			{
				if (!empty($personal[$key]['user_id']))
				{
					$user_ids[(int) $personal[$key]['user_id']] = true;
				}
			}
		}
		$user_ids = array_keys($user_ids);
		sort($user_ids);

		return [
			'period'			=> $period,
			'period_days'		=> $period_days,
			'is_all'			=> ($period === 'all'),
			'unknown_time'		=> (int) $totals['unknown_time'],
			'total'				=> [
				'thanks'	=> (int) $totals['total_thanks'],
				'givers'	=> (int) $totals['total_givers'],
				'receivers'	=> (int) $totals['total_receivers'],
				'first_time'=> (int) $totals['first_time'],
				'last_time'	=> (int) $totals['last_time'],
			],
			'current'			=> $current,
			'previous'			=> $previous,
			'growth'			=> $growth,
			'series'			=> $series,
			'weekday'			=> $weekday_rows,
			'top_receivers'		=> $top_receivers,
			'top_givers'		=> $top_givers,
			'rising'			=> array_values($rising),
			'newcomers'			=> $newcomers,
			'mutual'			=> $mutual,
			'returning'			=> array_values($returning),
			'distribution'		=> $distribution,
			'stats'				=> [
				'median'		=> $median,
				'p90'			=> $p90,
				'p99'			=> $p99,
				'top10_share'	=> $top10_share,
				'average'		=> $receivers ? $total_received / $receivers : 0.0,
				'receivers'		=> $receivers,
				'total_received'=> $total_received,
			],
			'clubs'				=> $clubs,
			'records'			=> $records,
			'forums'			=> $forums,
			'personal'			=> $personal,
			'user_ids'			=> $user_ids,
		];
	}

	/**
	 * Normalize the requested period.
	 *
	 * @param string $period
	 * @return string
	 */
	protected function normalize_period($period)
	{
		return in_array((string) $period, ['7', '30', '90', '365', 'all'], true) ? (string) $period : '30';
	}

	/**
	 * Fetch the global counters and the first/last thanks timestamps.
	 *
	 * @param array $ex_fid_ary
	 * @return array
	 */
	protected function get_totals($ex_fid_ary)
	{
		$sql = 'SELECT COUNT(*) AS total_thanks,
				COUNT(DISTINCT user_id) AS total_givers,
				COUNT(DISTINCT poster_id) AS total_receivers,
				SUM(CASE WHEN thanks_time = 0 THEN 1 ELSE 0 END) AS unknown_time,
				MIN(CASE WHEN thanks_time > 0 THEN thanks_time ELSE NULL END) AS first_time,
				MAX(thanks_time) AS last_time
			FROM ' . $this->thanks_table . '
			WHERE ' . $this->get_forum_where($ex_fid_ary);
		$result = $this->db->sql_query($sql, self::CACHE_TTL);
		$row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		return [
			'total_thanks'		=> (int) ($row['total_thanks'] ?? 0),
			'total_givers'		=> (int) ($row['total_givers'] ?? 0),
			'total_receivers'	=> (int) ($row['total_receivers'] ?? 0),
			'unknown_time'		=> (int) ($row['unknown_time'] ?? 0),
			'first_time'		=> (int) ($row['first_time'] ?? 0),
			'last_time'			=> (int) ($row['last_time'] ?? 0),
		];
	}

	/**
	 * Fetch all-time counters per user from the materialized stats table.
	 *
	 * @param array $ex_fid_ary
	 * @return array
	 */
	protected function get_user_aggregates($ex_fid_ary)
	{
		$sql = 'SELECT s.user_id,
				SUM(s.received_count) AS received,
				SUM(s.given_count) AS given,
				SUM(CASE WHEN s.received_count > 0 THEN 1 ELSE 0 END) AS received_forums,
				SUM(CASE WHEN s.given_count > 0 THEN 1 ELSE 0 END) AS given_forums,
				u.user_posts, u.user_regdate, u.user_type
			FROM ' . $this->thanks_stats_table . ' s
			LEFT JOIN ' . $this->users_table . ' u ON u.user_id = s.user_id
			WHERE ' . $this->get_forum_where($ex_fid_ary, 's') . '
			GROUP BY s.user_id, u.user_posts, u.user_regdate, u.user_type
			HAVING SUM(s.received_count) > 0 OR SUM(s.given_count) > 0';
		$result = $this->db->sql_query($sql, self::CACHE_TTL);

		$rows = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$rows[(int) $row['user_id']] = $row;
		}
		$this->db->sql_freeresult($result);

		return $rows;
	}

	/**
	 * Keep only existing, active users for public leader lists.
	 *
	 * @param array $aggregates
	 * @return array
	 */
	protected function get_visible_users($aggregates)
	{
		$visible = [];
		foreach ($aggregates as $user_id => $row)
		{
			if ($user_id <= 1 || !isset($row['user_type']))
			{
				continue;
			}

			$user_type = (int) $row['user_type'];
			if ($user_type === USER_NORMAL || $user_type === USER_FOUNDER)
			{
				$visible[$user_id] = $row;
			}
		}

		return $visible;
	}

	/**
	 * Fetch all-time totals per forum from the materialized stats table.
	 *
	 * @param array $ex_fid_ary
	 * @return array
	 */
	protected function get_forum_aggregates($ex_fid_ary)
	{
		$sql = 'SELECT forum_id,
				SUM(received_count) AS received,
				SUM(given_count) AS given,
				SUM(CASE WHEN received_count > 0 THEN 1 ELSE 0 END) AS receivers,
				SUM(CASE WHEN given_count > 0 THEN 1 ELSE 0 END) AS givers
			FROM ' . $this->thanks_stats_table . '
			WHERE ' . $this->get_forum_where($ex_fid_ary) . '
			GROUP BY forum_id';
		$result = $this->db->sql_query($sql, self::CACHE_TTL);

		$rows = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$rows[(int) $row['forum_id']] = $row;
		}
		$this->db->sql_freeresult($result);

		return $rows;
	}

	/**
	 * Build the top receiver list for the selected period.
	 *
	 * @param array $counts
	 * @param array $thankers
	 * @param array $visible_users
	 * @return array
	 */
	protected function get_top_receivers($counts, $thankers, $visible_users)
	{
		arsort($counts);
		$rows = [];
		foreach ($counts as $user_id => $count)
		{
			if (count($rows) >= self::TOP_LIMIT)
			{
				break;
			}
			if (!isset($visible_users[$user_id]))
			{
				continue;
			}

			$rows[] = [
				'user_id'	=> (int) $user_id,
				'count'		=> (int) $count,
				'unique'	=> count($thankers[$user_id] ?? []),
			];
		}

		return $rows;
	}

	/**
	 * Build the top giver list for the selected period.
	 *
	 * @param array $counts
	 * @param array $authors
	 * @param array $visible_users
	 * @return array
	 */
	protected function get_top_givers($counts, $authors, $visible_users)
	{
		arsort($counts);
		$rows = [];
		foreach ($counts as $user_id => $count)
		{
			if (count($rows) >= self::TOP_LIMIT)
			{
				break;
			}
			if (!isset($visible_users[$user_id]))
			{
				continue;
			}

			$rows[] = [
				'user_id'	=> (int) $user_id,
				'count'		=> (int) $count,
				'unique'	=> count($authors[$user_id] ?? []),
			];
		}

		return $rows;
	}

	/**
	 * Build the delivered-thanks distribution buckets.
	 *
	 * @param array $values
	 * @param int $receivers
	 * @return array
	 */
	protected function build_distribution($values, $receivers)
	{
		$buckets = [
			'1'			=> [1, 1],
			'2_5'		=> [2, 5],
			'6_10'		=> [6, 10],
			'11_25'		=> [11, 25],
			'26_50'		=> [26, 50],
			'51_100'	=> [51, 100],
			'100_plus'	=> [101, PHP_INT_MAX],
		];
		$counts = array_fill_keys(array_keys($buckets), 0);

		foreach ($values as $value)
		{
			foreach ($buckets as $key => $range)
			{
				if ($value >= $range[0] && $value <= $range[1])
				{
					$counts[$key]++;
					break;
				}
			}
		}

		$max = $counts ? max($counts) : 0;
		$rows = [];
		foreach ($buckets as $key => $range)
		{
			$rows[] = [
				'bucket'	=> $key,
				'count'		=> (int) $counts[$key],
				'percent'	=> $receivers ? $counts[$key] / $receivers * 100 : 0.0,
				'height'	=> $this->height($counts[$key], $max),
			];
		}

		return $rows;
	}

	/**
	 * Build the timeline series for the selected period.
	 *
	 * @param array  $daily
	 * @param string $period
	 * @param int    $current_start
	 * @param int    $now
	 * @param int    $timezone_offset
	 * @param array  $totals
	 * @return array
	 */
	protected function build_series($daily, $period, $current_start, $now, $timezone_offset, $totals)
	{
		if (empty($daily))
		{
			return [];
		}

		if ($period === 'all')
		{
			$start_ts = !empty($totals['first_time']) ? (int) $totals['first_time'] : $now;
		}
		else
		{
			$start_ts = $current_start;
		}

		$start_day = gmdate('Y-m-d', $start_ts + $timezone_offset);
		$end_day = gmdate('Y-m-d', $now + $timezone_offset);
		$start = strtotime($start_day . ' 00:00:00 UTC');
		$end = strtotime($end_day . ' 00:00:00 UTC');

		if ($start === false || $end === false || $start > $end)
		{
			return [];
		}

		$buckets = [];
		$bucket_meta = [];

		if ($period === '7' || $period === '30')
		{
			for ($ts = $start; $ts <= $end; $ts += 86400)
			{
				$key = gmdate('Y-m-d', $ts);
				$buckets[$key] = $daily[$key] ?? 0;
				$bucket_meta[$key] = [
					'label'	=> gmdate('d.m', $ts),
					'title'	=> gmdate('d.m.Y', $ts),
				];
			}
		}
		else if ($period === '90')
		{
			$chunk_size = 7 * 86400;
			for ($ts = $start; $ts <= $end; $ts += 86400)
			{
				$chunk = (int) floor(($ts - $start) / $chunk_size);
				$key = (string) $chunk;
				if (!isset($buckets[$key]))
				{
					$buckets[$key] = 0;
					$bucket_meta[$key] = [
						'label'	=> gmdate('d.m', $start + $chunk * $chunk_size),
						'title'	=> gmdate('d.m.Y', $start + $chunk * $chunk_size),
					];
				}
				$buckets[$key] += $daily[gmdate('Y-m-d', $ts)] ?? 0;
			}
		}
		else if ($period === '365')
		{
			for ($ts = $start; $ts <= $end; $ts += 86400)
			{
				$key = gmdate('Y-m', $ts);
				if (!isset($buckets[$key]))
				{
					$buckets[$key] = 0;
					$bucket_meta[$key] = [
						'label'	=> gmdate('m.Y', $ts),
						'title'	=> gmdate('m.Y', $ts),
					];
				}
				$buckets[$key] += $daily[gmdate('Y-m-d', $ts)] ?? 0;
			}
		}
		else
		{
			for ($ts = $start; $ts <= $end; $ts += 86400)
			{
				$key = gmdate('Y', $ts);
				if (!isset($buckets[$key]))
				{
					$buckets[$key] = 0;
					$bucket_meta[$key] = [
						'label'	=> $key,
						'title'	=> $key,
					];
				}
				$buckets[$key] += $daily[gmdate('Y-m-d', $ts)] ?? 0;
			}
		}

		$max = $buckets ? max($buckets) : 0;
		$total = count($buckets);
		$rows = [];
		$index = 0;
		foreach ($buckets as $key => $count)
		{
			$rows[] = [
				'label'			=> $bucket_meta[$key]['label'],
				'title'			=> $bucket_meta[$key]['title'] . ': ' . $count,
				'count'			=> (int) $count,
				'height'		=> $this->height($count, $max),
				'show_label'	=> ($period === '7' || $period === '90' || $period === '365' || $period === 'all' || $index % 5 === 0 || $index === $total - 1),
			];
			$index++;
		}

		// The period boundaries are rolling timestamps, so a calendar bucket
		// at the start can be partial. Keep exactly the advertised number of
		// buckets so the chart labels match the selected period.
		if ($period === '7' || $period === '30')
		{
			$rows = array_slice($rows, -(int) $period);
		}
		else if ($period === '90')
		{
			$rows = array_slice($rows, -13);
		}
		else if ($period === '365')
		{
			$rows = array_slice($rows, -12);
		}

		$total = count($rows);
		foreach ($rows as $index => &$row)
		{
			$row['show_label'] = ($period === '7' || $period === '90' || $period === '365' || $period === 'all' || $index % 5 === 0 || $index === $total - 1);
		}
		unset($row);

		return $rows;
	}

	/**
	 * Build the period records.
	 *
	 * @param array $daily
	 * @param array $hour
	 * @param array $post_counts
	 * @param array $topic_counts
	 * @return array
	 */
	protected function build_records($daily, $hour, $post_counts, $topic_counts)
	{
		$records = [
			'best_day'		=> null,
			'best_hour'		=> null,
			'best_post'		=> null,
			'best_topic'	=> null,
		];

		if (!empty($daily))
		{
			$copy = $daily;
			arsort($copy);
			$key = key($copy);
			$records['best_day'] = [
				'date'	=> $key,
				'count'	=> (int) $copy[$key],
			];
		}

		if (!empty($hour))
		{
			$max = max($hour);
			if ($max > 0)
			{
				$records['best_hour'] = [
					'hour'	=> (int) array_search($max, $hour, true),
					'count'	=> (int) $max,
				];
			}
		}

		if (!empty($post_counts))
		{
			arsort($post_counts);
			foreach ($post_counts as $post_id => $count)
			{
				$post = $this->get_post_details($post_id);
				if ($post)
				{
					$records['best_post'] = [
						'post_id'	=> (int) $post_id,
						'subject'	=> $post['post_subject'],
						'count'		=> (int) $count,
					];
					break;
				}
			}
		}

		if (!empty($topic_counts))
		{
			arsort($topic_counts);
			foreach ($topic_counts as $topic_id => $count)
			{
				$topic = $this->get_topic_details($topic_id);
				if ($topic)
				{
					$records['best_topic'] = [
						'topic_id'	=> (int) $topic_id,
						'title'		=> $topic['topic_title'],
						'count'		=> (int) $count,
					];
					break;
				}
			}
		}

		return $records;
	}

	/**
	 * Build the forum table.
	 *
	 * @param array $aggregates
	 * @return array
	 */
	protected function build_forums($aggregates)
	{
		if (empty($aggregates))
		{
			return [];
		}

		$total_received = 0;
		foreach ($aggregates as $row)
		{
			$total_received += (int) $row['received'];
		}

		uasort($aggregates, function ($a, $b)
		{
			return (int) $b['received'] - (int) $a['received'];
		});

		$max = 0;
		foreach (array_slice($aggregates, 0, self::TOP_LIMIT, true) as $row)
		{
			$max = max($max, (int) $row['received']);
		}

		$rows = [];
		foreach (array_slice($aggregates, 0, self::TOP_LIMIT, true) as $forum_id => $row)
		{
			$received = (int) $row['received'];
			$rows[] = [
				'forum_id'	=> (int) $forum_id,
				'name'		=> $forum_id ? $this->get_forum_name($forum_id) : '',
				'count'		=> $received,
				'givers'	=> (int) $row['givers'],
				'receivers'	=> (int) $row['receivers'],
				'percent'	=> $total_received ? $received / $total_received * 100 : 0.0,
				'height'	=> $this->height($received, $max),
			];
		}

		return $rows;
	}

	/**
	 * Build the current user's card.
	 *
	 * @param int   $user_id
	 * @param array $visible_users
	 * @param array $received_values
	 * @param int   $receivers
	 * @param int   $total_received
	 * @param array $me
	 * @param array $pair_counts
	 * @return array
	 */
	protected function build_personal($user_id, $visible_users, $received_values, $receivers, $total_received, $me, $pair_counts)
	{
		$row = $visible_users[$user_id] ?? ['received' => 0, 'given' => 0, 'user_posts' => 0];
		$my_received = (int) $row['received'];
		$my_given = (int) $row['given'];

		$rank = 1;
		$better = 0;
		foreach ($received_values as $value)
		{
			if ($value > $my_received)
			{
				$rank++;
			}
			if ($value < $my_received)
			{
				$better++;
			}
		}

		$top_post = null;
		if (!empty($me['posts']))
		{
			arsort($me['posts']);
			$post_id = key($me['posts']);
			$post = $this->get_post_details($post_id);
			if ($post)
			{
				$top_post = [
					'post_id'	=> (int) $post_id,
					'subject'	=> $post['post_subject'],
					'count'		=> (int) current($me['posts']),
				];
			}
		}

		$top_forum = null;
		if (!empty($me['forums_received']))
		{
			arsort($me['forums_received']);
			$forum_id = key($me['forums_received']);
			$top_forum = [
				'forum_id'	=> (int) $forum_id,
				'name'		=> $forum_id ? $this->get_forum_name($forum_id) : '',
				'count'		=> (int) current($me['forums_received']),
			];
		}

		$top_giver = null;
		if (!empty($me['givers']))
		{
			arsort($me['givers']);
			$giver_id = key($me['givers']);
			$top_giver = [
				'user_id'	=> (int) $giver_id,
				'count'		=> (int) current($me['givers']),
			];
		}

		$top_author = null;
		if (!empty($me['authors']))
		{
			arsort($me['authors']);
			$author_id = key($me['authors']);
			$top_author = [
				'user_id'	=> (int) $author_id,
				'count'		=> (int) current($me['authors']),
			];
		}

		$mutual_count = 0;
		if (!empty($pair_counts[$user_id]))
		{
			foreach ($pair_counts[$user_id] as $partner_id => $count)
			{
				if (!empty($pair_counts[$partner_id][$user_id]))
				{
					$mutual_count++;
				}
			}
		}

		return [
			'user_id'			=> (int) $user_id,
			'received'			=> $my_received,
			'given'				=> $my_given,
			'period_received'	=> (int) $me['period_received'],
			'period_given'		=> (int) $me['period_given'],
			'rank'				=> $rank,
			'percentile'		=> $receivers ? $better / $receivers * 100 : 0.0,
			'receivers'			=> $receivers,
			'total_received'	=> $total_received,
			'top_post'			=> $top_post,
			'top_forum'			=> $top_forum,
			'top_giver'			=> $top_giver,
			'top_author'		=> $top_author,
			'mutual'			=> $mutual_count,
			'best_streak'		=> $this->compute_streak($me['days']),
		];
	}

	/**
	 * Compute the longest consecutive-day streak.
	 *
	 * @param array $days
	 * @return int
	 */
	protected function compute_streak($days)
	{
		if (empty($days))
		{
			return 0;
		}

		$keys = array_keys($days);
		sort($keys);

		$best = 1;
		$current = 1;
		$previous = strtotime($keys[0] . ' 00:00:00 UTC');

		for ($i = 1, $count = count($keys); $i < $count; $i++)
		{
			$ts = strtotime($keys[$i] . ' 00:00:00 UTC');
			if ($ts - $previous === 86400)
			{
				$current++;
			}
			else
			{
				$current = 1;
			}
			$best = max($best, $current);
			$previous = $ts;
		}

		return $best;
	}

	/**
	 * Fetch a post subject for a record row.
	 *
	 * @param int $post_id
	 * @return array|null
	 */
	protected function get_post_details($post_id)
	{
		$sql = 'SELECT post_id, post_subject, forum_id, topic_id
			FROM ' . $this->posts_table . '
			WHERE post_id = ' . (int) $post_id;
		$result = $this->db->sql_query_limit($sql, 1, 0, self::CACHE_TTL);
		$row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		if (!$row)
		{
			return null;
		}

		$row['post_subject'] = censor_text($row['post_subject']);
		return $row;
	}

	/**
	 * Fetch a topic title for a record row.
	 *
	 * @param int $topic_id
	 * @return array|null
	 */
	protected function get_topic_details($topic_id)
	{
		$sql = 'SELECT topic_id, topic_title, forum_id
			FROM ' . $this->topics_table . '
			WHERE topic_id = ' . (int) $topic_id;
		$result = $this->db->sql_query_limit($sql, 1, 0, self::CACHE_TTL);
		$row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		if (!$row)
		{
			return null;
		}

		$row['topic_title'] = censor_text($row['topic_title']);
		return $row;
	}

	/**
	 * Fetch a forum name.
	 *
	 * @param int $forum_id
	 * @return string
	 */
	protected function get_forum_name($forum_id)
	{
		$sql = 'SELECT forum_name
			FROM ' . $this->forums_table . '
			WHERE forum_id = ' . (int) $forum_id;
		$result = $this->db->sql_query_limit($sql, 1, 0, self::CACHE_TTL);
		$name = (string) $this->db->sql_fetchfield('forum_name');
		$this->db->sql_freeresult($result);

		return $name;
	}

	/**
	 * Build the forum condition, always keeping legacy forum_id = 0 rows.
	 *
	 * @param array  $ex_fid_ary
	 * @param string $alias
	 * @return string
	 */
	protected function get_forum_where($ex_fid_ary, $alias = '')
	{
		if (empty($ex_fid_ary))
		{
			return '1=1';
		}

		$column = $alias ? $alias . '.forum_id' : 'forum_id';
		return '(' . $this->db->sql_in_set($column, $ex_fid_ary, true) . ' OR ' . $column . ' = 0)';
	}

	/**
	 * Return the board timezone offset for the given timestamp.
	 *
	 * The offset is calculated once per request; a DST change inside a long
	 * period may shift a day bucket by an hour, which is acceptable for the
	 * public overview.
	 *
	 * @param int $timestamp
	 * @return int
	 */
	protected function get_timezone_offset($timestamp)
	{
		$timezone_name = !empty($this->config['board_timezone']) ? $this->config['board_timezone'] : 'UTC';

		try
		{
			$timezone = new \DateTimeZone($timezone_name);
		}
		catch (\Exception $e)
		{
			$timezone = new \DateTimeZone('UTC');
		}

		$date = new \DateTime('@' . (int) $timestamp);
		$date->setTimezone($timezone);

		return $date->getOffset();
	}

	/**
	 * Convert a raw value to a percentage bar height.
	 *
	 * @param int $value
	 * @param int $max
	 * @return int
	 */
	protected function height($value, $max)
	{
		if ($max <= 0 || $value <= 0)
		{
			return 0;
		}

		return max(self::MIN_BAR_HEIGHT, (int) round($value / $max * 100));
	}

	/**
	 * Linear-interpolated percentile for a sorted array.
	 *
	 * @param array $values Sorted ascending
	 * @param float $percent
	 * @return float
	 */
	protected function percentile($values, $percent)
	{
		$count = count($values);
		if (!$count)
		{
			return 0.0;
		}

		$index = ($count - 1) * ($percent / 100);
		$low = (int) floor($index);
		$high = (int) ceil($index);

		if ($low === $high)
		{
			return (float) $values[$low];
		}

		$weight = $index - $low;
		return (float) ($values[$low] * (1 - $weight) + $values[$high] * $weight);
	}

	/**
	 * Empty personal card structure.
	 *
	 * @return array
	 */
	protected function get_empty_personal()
	{
		return [
			'period_received'	=> 0,
			'period_given'		=> 0,
			'posts'				=> [],
			'forums_received'	=> [],
			'forums_given'		=> [],
			'givers'			=> [],
			'authors'			=> [],
			'days'				=> [],
		];
	}
}
