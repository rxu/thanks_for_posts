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
}
