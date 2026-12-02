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
 * Make the moderator permission local as well as global.
 *
 * v_1_3_1 registered m_thanks as a global-only option, while it is assigned
 * through the full moderator role for single forums. Registering it again as
 * a local option makes phpBB set both the is_global and is_local flags, like
 * the core m_* permissions.
 */
class fix_m_thanks_permission extends \phpbb\db\migration\migration
{
	static public function depends_on()
	{
		return ['\gfksx\thanksforposts\migrations\add_thanks_display_style'];
	}

	public function update_data()
	{
		return [
			// The first call is a no-op when the global option already exists.
			['permission.add', ['m_thanks', true]],
			['permission.add', ['m_thanks', false]],
		];
	}
}
