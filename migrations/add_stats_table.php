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

namespace gfksx\thanksforposts\migrations;

class add_stats_table extends \phpbb\db\migration\migration
{
	const BATCH_SIZE = 1000;

	static public function depends_on()
	{
		return ['\gfksx\thanksforposts\migrations\v_2_0_8'];
	}

	public function update_schema()
	{
		// A previous population run may have been interrupted after the table
		// was created. In that case the data step below is run again.
		if ($this->db_tools->sql_table_exists($this->table_prefix . 'thanks_stats'))
		{
			return [];
		}

		return [
			'add_tables' => [
				$this->table_prefix . 'thanks_stats' => [
					'COLUMNS' => [
						'user_id'			=> ['UINT', 0],
						'forum_id'			=> ['UINT', 0],
						'received_count'	=> ['UINT', 0],
						'given_count'		=> ['UINT', 0],
					],
					'PRIMARY_KEY' => ['user_id', 'forum_id'],
				],
			],
		];
	}

	public function revert_schema()
	{
		return [
			'drop_tables' => [
				$this->table_prefix . 'thanks_stats',
			],
		];
	}

	public function update_data()
	{
		return [
			['custom', [[$this, 'populate_thanks_stats']]],
		];
	}

	/**
	 * Populate one batch of the aggregate counters table.
	 *
	 * This is a phpBB multi-step data process: returning an array from this
	 * method keeps the same migration step active and passes the returned
	 * value back on the next migrator run. The updater can therefore finish
	 * one batch per request instead of holding a single request open for the
	 * whole thanks table.
	 *
	 * Each batch covers a non-overlapping range of user IDs, so every stats
	 * row is produced exactly once and no DB-specific upsert is required.
	 *
	 * A thanks row contributes to the receiver (poster_id) in one batch and to
	 * the giver (user_id) in another batch. If both users fall into the same
	 * range, the outer GROUP BY combines both counters into one row.
	 *
	 * @param mixed $state State returned by the previous call, 0 on first run.
	 * @return array|bool Array to continue with the next batch, true when done.
	 */
	public function populate_thanks_stats($state = 0)
	{
		$thanks_table = $this->table_prefix . 'thanks';
		$thanks_stats_table = $this->table_prefix . 'thanks_stats';

		if (!is_array($state))
		{
			// First run: clear the table and remember the highest user ID.
			$this->db->sql_query('DELETE FROM ' . $thanks_stats_table);

			$max_user_id = 0;

			$sql = 'SELECT MAX(poster_id) AS max_user_id
				FROM ' . $thanks_table;
			$result = $this->db->sql_query($sql);
			$max_user_id = max($max_user_id, (int) $this->db->sql_fetchfield('max_user_id'));
			$this->db->sql_freeresult($result);

			$sql = 'SELECT MAX(user_id) AS max_user_id
				FROM ' . $thanks_table;
			$result = $this->db->sql_query($sql);
			$max_user_id = max($max_user_id, (int) $this->db->sql_fetchfield('max_user_id'));
			$this->db->sql_freeresult($result);

			$state = [
				'start'			=> 0,
				'max_user_id'	=> $max_user_id,
			];
		}

		$start = max(0, (int) $state['start']);
		$max_user_id = max(0, (int) $state['max_user_id']);

		if ($start > $max_user_id)
		{
			return true;
		}

		$end = min($start + self::BATCH_SIZE - 1, $max_user_id);

		$sql = 'INSERT INTO ' . $thanks_stats_table . ' (user_id, forum_id, received_count, given_count)
			SELECT user_id, forum_id, SUM(received_count), SUM(given_count)
			FROM (
				SELECT poster_id AS user_id, forum_id, COUNT(*) AS received_count, 0 AS given_count
				FROM ' . $thanks_table . '
				WHERE poster_id BETWEEN ' . (int) $start . ' AND ' . (int) $end . '
				GROUP BY poster_id, forum_id
				UNION ALL
				SELECT user_id, forum_id, 0 AS received_count, COUNT(*) AS given_count
				FROM ' . $thanks_table . '
				WHERE user_id BETWEEN ' . (int) $start . ' AND ' . (int) $end . '
				GROUP BY user_id, forum_id
			) thanks_stats_data
			GROUP BY user_id, forum_id';

		$this->db->sql_transaction('begin');

		// Make a batch retry-safe if the request is interrupted after the
		// insert commit but before the migrator stores the next state.
		$sql_delete = 'DELETE FROM ' . $thanks_stats_table . '
			WHERE user_id BETWEEN ' . (int) $start . ' AND ' . (int) $end;
		$this->db->sql_query($sql_delete);
		$this->db->sql_query($sql);

		$this->db->sql_transaction('commit');

		if ($end >= $max_user_id)
		{
			return true;
		}

		return [
			'start'			=> $end + 1,
			'max_user_id'	=> $max_user_id,
		];
	}
}
