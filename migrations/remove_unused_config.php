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
 * Remove the leftover setting that is not used anywhere.
 *
 * v_1_3_4 added thanks_global_announce, but the global announcement setting
 * is actually stored in thanks_global_post.
 */
class remove_unused_config extends \phpbb\db\migration\migration
{
	static public function depends_on()
	{
		return ['\gfksx\thanksforposts\migrations\add_thanks_display_style'];
	}

	public function update_data()
	{
		return [
			['config.remove', ['thanks_global_announce']],
		];
	}

	public function revert_data()
	{
		return [
			['config.update', ['thanks_global_announce', 1]],
		];
	}
}
