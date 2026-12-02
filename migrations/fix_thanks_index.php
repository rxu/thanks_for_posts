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

/**
 * Recreate the poster index with the forum column.
 *
 * v_2_0_8 lost the first entry of its drop_keys array because both entries
 * used the same array key, so boards that were upgraded before that bug was
 * fixed still have a single-column poster_id index.
 */
class fix_thanks_index extends \phpbb\db\migration\migration
{
	static public function depends_on()
	{
		return ['\gfksx\thanksforposts\migrations\add_thanks_display_style'];
	}

	public function update_schema()
	{
		return [
			'drop_keys' => [
				$this->table_prefix . 'thanks' => ['poster_id'],
			],
			'add_index' => [
				$this->table_prefix . 'thanks' => [
					'poster_id'	=> ['poster_id', 'forum_id'],
				],
			],
		];
	}

	public function revert_schema()
	{
		return [
			'drop_keys' => [
				$this->table_prefix . 'thanks' => ['poster_id'],
			],
			'add_index' => [
				$this->table_prefix . 'thanks' => [
					'poster_id'	=> ['poster_id'],
				],
			],
		];
	}
}
