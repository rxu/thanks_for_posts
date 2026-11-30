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

class add_thanks_appearance extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return isset($this->config['thanks_icon'])
			&& isset($this->config['thanks_icon_custom'])
			&& isset($this->config['thanks_icon_thanked'])
			&& isset($this->config['thanks_icon_thanked_custom'])
			&& isset($this->config['thanks_icon_color'])
			&& isset($this->config['thanks_icon_color_thanked'])
			&& isset($this->config['thanks_show_count']);
	}

	static public function depends_on()
	{
		return ['\gfksx\thanksforposts\migrations\add_stats_table'];
	}

	public function update_data()
	{
		return [
			['config.add', ['thanks_icon', 'fa-thumbs-o-up']],
			['config.add', ['thanks_icon_custom', '']],
			['config.add', ['thanks_icon_thanked', '']],
			['config.add', ['thanks_icon_thanked_custom', '']],
			['config.add', ['thanks_icon_color', '']],
			['config.add', ['thanks_icon_color_thanked', '']],
			['config.add', ['thanks_show_count', 1]],
		];
	}

	public function revert_data()
	{
		return [
			['config.remove', ['thanks_icon']],
			['config.remove', ['thanks_icon_custom']],
			['config.remove', ['thanks_icon_thanked']],
			['config.remove', ['thanks_icon_thanked_custom']],
			['config.remove', ['thanks_icon_color']],
			['config.remove', ['thanks_icon_color_thanked']],
			['config.remove', ['thanks_show_count']],
		];
	}
}
