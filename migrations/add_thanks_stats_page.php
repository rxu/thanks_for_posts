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

class add_thanks_stats_page extends \phpbb\db\migration\migration
{
	static public function depends_on()
	{
		return [
			'\gfksx\thanksforposts\migrations\fix_thanks_index',
			'\gfksx\thanksforposts\migrations\fix_m_thanks_permission',
			'\gfksx\thanksforposts\migrations\remove_unused_config',
		];
	}

	public function update_data()
	{
		return [
			['config.add', ['thanks_stats_enable', 1]],
			['permission.add', ['u_viewthanksstats', true]],
			['permission.permission_set', ['REGISTERED', 'u_viewthanksstats', 'group', true]],
			['permission.permission_set', ['GUESTS', 'u_viewthanksstats', 'group', true]],
			['permission.permission_set', ['ADMINISTRATORS', 'u_viewthanksstats', 'group', true]],
			['permission.permission_set', ['GLOBAL_MODERATORS', 'u_viewthanksstats', 'group', true]],
			['permission.permission_set', ['ROLE_USER_STANDARD', 'u_viewthanksstats', 'role', true]],
			['permission.permission_set', ['ROLE_USER_FULL', 'u_viewthanksstats', 'role', true]],
			['permission.permission_set', ['ROLE_USER_LIMITED', 'u_viewthanksstats', 'role', true]],
			['permission.permission_set', ['ROLE_USER_NOPM', 'u_viewthanksstats', 'role', true]],
			['permission.permission_set', ['ROLE_USER_NOAVATAR', 'u_viewthanksstats', 'role', true]],
		];
	}

	public function revert_data()
	{
		return [
			['config.remove', ['thanks_stats_enable']],
			['permission.remove', ['u_viewthanksstats']],
		];
	}
}
