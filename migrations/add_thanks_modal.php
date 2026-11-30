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

class add_thanks_modal extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return isset($this->config['thanks_list_modal'])
			&& isset($this->config['thanks_modal_per_page']);
	}

	static public function depends_on()
	{
		return ['\gfksx\thanksforposts\migrations\add_thanks_appearance'];
	}

	public function update_data()
	{
		return [
			['config.add', ['thanks_list_modal', 1]],
			['config.add', ['thanks_modal_per_page', 30]],
		];
	}

	public function revert_data()
	{
		return [
			['config.remove', ['thanks_list_modal']],
			['config.remove', ['thanks_modal_per_page']],
		];
	}
}
