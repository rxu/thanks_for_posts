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

class v_3_0_0 extends \phpbb\db\migration\migration
{
	public function effectively_installed()
	{
		return isset($this->config['thanks_reput_style'])
			&& isset($this->config['thanks_reput_icon'])
			&& isset($this->config['thanks_reput_icon_custom'])
			&& isset($this->config['thanks_reput_color'])
			&& isset($this->config['thanks_reput_color_back']);
	}

	static public function depends_on()
	{
		return ['\gfksx\thanksforposts\migrations\add_thanks_modal'];
	}

	public function update_data()
	{
		return [
			['config.add', ['thanks_reput_style', 'bar']],
			['config.add', ['thanks_reput_icon', 'fa-star']],
			['config.add', ['thanks_reput_icon_custom', '']],
			['config.add', ['thanks_reput_color', '#e0a800']],
			['config.add', ['thanks_reput_color_back', '#d9d9d9']],

			// The rating is rendered with CSS now, image based settings are obsolete.
			['config.remove', ['thanks_reput_image']],
			['config.remove', ['thanks_reput_image_back']],
		];
	}

	public function revert_data()
	{
		return [
			['config.remove', ['thanks_reput_style']],
			['config.remove', ['thanks_reput_icon']],
			['config.remove', ['thanks_reput_icon_custom']],
			['config.remove', ['thanks_reput_color']],
			['config.remove', ['thanks_reput_color_back']],

			['config.add', ['thanks_reput_image', 'ext/gfksx/thanksforposts/images/rating/reput_star_gold.gif']],
			['config.add', ['thanks_reput_image_back', 'ext/gfksx/thanksforposts/images/rating/reput_star_back.gif']],
		];
	}
}
