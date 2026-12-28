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

namespace gfksx\thanksforposts\tests\functional;

require_once __DIR__ . '/base.php';

/**
 * @group functional
 */
class schema_test extends thanksforposts_functional_test_case
{
	public function test_fresh_install_has_expected_thanks_indexes()
	{
		$this->get_db();

		$indexes = $this->get_thanks_indexes();
		$this->assertSame(['poster_id', 'forum_id'], $indexes['poster_id'] ?? null);
		$this->assertSame(['user_id', 'forum_id'], $indexes['user_id'] ?? null);
	}

	public function test_fresh_install_has_no_stats_table()
	{
		$this->get_db();

		$tools_factory = new \phpbb\db\tools\factory();
		$db_tools = $tools_factory->get($this->db);

		$this->assertFalse($db_tools->sql_table_exists('phpbb_thanks_stats'));
	}

	public function test_fix_thanks_index_repairs_legacy_poster_index()
	{
		$this->get_db();

		$tools_factory = new \phpbb\db\tools\factory();
		$db_tools = $tools_factory->get($this->db);
		$table = 'phpbb_thanks';

		// Reproduce a board upgraded through the released broken v_2_0_8.
		$db_tools->perform_schema_changes([
			'drop_keys' => [
				$table => ['poster_id'],
			],
			'add_index' => [
				$table => [
					'poster_id' => ['poster_id'],
				],
			],
		]);

		$migration = new \gfksx\thanksforposts\migrations\fix_thanks_index(
			new \phpbb\config\config([]),
			$this->db,
			$db_tools,
			'',
			'php',
			'phpbb_'
		);

		try
		{
			$this->assertSame(['poster_id'], $this->get_thanks_indexes()['poster_id'] ?? null);

			$db_tools->perform_schema_changes($migration->update_schema());

			$indexes = $this->get_thanks_indexes();
			$this->assertSame(['poster_id', 'forum_id'], $indexes['poster_id'] ?? null);
			$this->assertSame(['user_id', 'forum_id'], $indexes['user_id'] ?? null);
		}
		finally
		{
			// Always leave the shared test database with the expected schema.
			$db_tools->perform_schema_changes($migration->update_schema());
		}
	}

	private function get_thanks_indexes()
	{
		$table = 'phpbb_thanks';
		$layer = $this->db->get_sql_layer();
		$indexes = [];

		if ($layer === 'mysqli')
		{
			$sql = 'SHOW KEYS FROM ' . $table;
			$result = $this->db->sql_query($sql);
			while ($row = $this->db->sql_fetchrow($result))
			{
				$this->add_index_column($indexes, $row['Key_name'], $row['Column_name'], (int) $row['Seq_in_index']);
			}
			$this->db->sql_freeresult($result);
		}
		else if ($layer === 'postgres')
		{
			$sql = "SELECT i.relname AS index_name, a.attname AS column_name, k.ord AS seq
				FROM pg_class t
				JOIN pg_index ix ON t.oid = ix.indrelid
				JOIN pg_class i ON i.oid = ix.indexrelid
				JOIN LATERAL unnest(ix.indkey) WITH ORDINALITY AS k(attnum, ord) ON true
				JOIN pg_attribute a ON a.attrelid = t.oid AND a.attnum = k.attnum
				WHERE t.relname = '" . $this->db->sql_escape($table) . "'
					AND NOT ix.indisprimary
					AND NOT ix.indisunique
				ORDER BY i.relname, k.ord";
			$result = $this->db->sql_query($sql);
			while ($row = $this->db->sql_fetchrow($result))
			{
				$this->add_index_column($indexes, $row['index_name'], $row['column_name'], (int) $row['seq']);
			}
			$this->db->sql_freeresult($result);
		}
		else if ($layer === 'sqlite3')
		{
			$result = $this->db->sql_query("PRAGMA index_list('" . $table . "')");
			$index_names = [];
			while ($row = $this->db->sql_fetchrow($result))
			{
				if (!$row['unique'])
				{
					$index_names[] = $row['name'];
				}
			}
			$this->db->sql_freeresult($result);

			foreach ($index_names as $index_name)
			{
				$result = $this->db->sql_query("PRAGMA index_info('" . str_replace("'", "''", $index_name) . "')");
				while ($row = $this->db->sql_fetchrow($result))
				{
					$this->add_index_column($indexes, $index_name, $row['name'], (int) $row['seqno']);
				}
				$this->db->sql_freeresult($result);
			}
		}
		else if (in_array($layer, ['mssql', 'mssqlnative', 'mssql_odbc'], true))
		{
			$sql = "SELECT i.name AS index_name, c.name AS column_name, ic.key_ordinal AS seq
				FROM sys.indexes i
				JOIN sys.index_columns ic ON i.object_id = ic.object_id AND i.index_id = ic.index_id
				JOIN sys.columns c ON ic.object_id = c.object_id AND ic.column_id = c.column_id
				WHERE i.object_id = OBJECT_ID('" . $this->db->sql_escape($table) . "')
					AND i.is_primary_key = 0
					AND i.is_unique_constraint = 0
					AND i.is_unique = 0
				ORDER BY i.name, ic.key_ordinal";
			$result = $this->db->sql_query($sql);
			while ($row = $this->db->sql_fetchrow($result))
			{
				$this->add_index_column($indexes, $row['index_name'], $row['column_name'], (int) $row['seq']);
			}
			$this->db->sql_freeresult($result);
		}
		else
		{
			$this->markTestSkipped('Unsupported database layer: ' . $layer);
		}

		foreach ($indexes as $name => $columns)
		{
			ksort($columns);
			$indexes[$name] = array_values($columns);
		}
		ksort($indexes);

		return $indexes;
	}

	private function add_index_column(array &$indexes, $index_name, $column_name, $seq)
	{
		$index_name = strtolower($index_name);
		$prefix = 'phpbb_thanks_';
		if (strpos($index_name, $prefix) === 0)
		{
			$index_name = substr($index_name, strlen($prefix));
		}

		if ($index_name === 'primary' || $index_name === 'pk_phpbb_thanks')
		{
			return;
		}

		$indexes[$index_name][$seq] = strtolower($column_name);
	}
}
