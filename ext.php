<?php
/**
 *
 * Thanks For Posts.
 * Adds the ability to thank the author and to use per posts/topics/forum rating system based on the count of thanks.
 * An extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2020, rxu, https://www.phpbbguru.net
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace gfksx\thanksforposts;

/**
 * Extension class for custom enable/disable/purge actions
 *
 * NOTE TO EXTENSION DEVELOPERS:
 * Normally it is not necessary to define any functions inside the ext class below.
 * The ext class may contain special (un)installation commands in the methods
 * enable_step(), disable_step() and purge_step(). As it is, these methods are defined
 * in phpbb_extension_base, which this class extends, but you can overwrite them to
 * give special instructions for those cases. This extension must do this because it uses
 * the notifications system, which requires the methods enable_notifications(),
 * disable_notifications() and purge_notifications() be run to properly manage the
 * notifications created by it when enabling, disabling or deleting this extension.
 */
class ext extends \phpbb\extension\base
{
	/**
	 * Check whether the extension can be enabled.
	 *
	 * @return bool|array True if enableable, otherwise a list of error messages
	 */
	public function is_enableable()
	{
		$supports_min_version = phpbb_version_compare(PHPBB_VERSION, '3.3.11', '>=');
		$supports_max_version = phpbb_version_compare(PHPBB_VERSION, '4.0.0', '<');

		if (!$supports_min_version || !$supports_max_version)
		{
			$language = $this->container->get('language');
			$language->add_lang('info_acp_thanks', 'gfksx/thanksforposts');

			if (!$supports_min_version)
			{
				return [$language->lang('THANKS_REQUIRES_PHPBB', '3.3.11')];
			}

			return [$language->lang('THANKS_PHPBB_VERSION_UNSUPPORTED', '4.0.0')];
		}

		return true;
	}

	/**
	 * Overwrite enable_step to enable notifications
	 * before any included migrations are installed.
	 *
	 * @param mixed $old_state State returned by previous call of this method
	 * @return mixed Returns false after last step, otherwise temporary state
	 */
	function enable_step($old_state)
	{
		switch ($old_state)
		{
			case '': // Empty means nothing has run yet

				// Enable notifications
				$phpbb_notifications = $this->container->get('notification_manager');
				$phpbb_notifications->enable_notifications('gfksx.thanksforposts.notification.type.thanks');
				$phpbb_notifications->enable_notifications('gfksx.thanksforposts.notification.type.thanks_remove');
				return 'notifications';

			default:

				// Run parent enable step method
				return parent::enable_step($old_state);
		}
	}

	/**
	 * Overwrite disable_step to disable notifications
	 * before the extension is disabled.
	 *
	 * @param mixed $old_state State returned by previous call of this method
	 * @return mixed Returns false after last step, otherwise temporary state
	 */
	function disable_step($old_state)
	{
		switch ($old_state)
		{
			case '': // Empty means nothing has run yet

				// Disable notifications
				$phpbb_notifications = $this->container->get('notification_manager');
				$phpbb_notifications->disable_notifications('gfksx.thanksforposts.notification.type.thanks');
				$phpbb_notifications->disable_notifications('gfksx.thanksforposts.notification.type.thanks_remove');
				return 'notifications';

			default:

				// Run parent disable step method
				return parent::disable_step($old_state);
		}
	}

	/**
	 * Overwrite purge_step to purge notifications before
	 * any included and installed migrations are reverted.
	 *
	 * @param mixed $old_state State returned by previous call of this method
	 * @return mixed Returns false after last step, otherwise temporary state
	 */
	function purge_step($old_state)
	{
		switch ($old_state)
		{
			case '': // Empty means nothing has run yet

				// Purge notifications
				$phpbb_notifications = $this->container->get('notification_manager');
				$phpbb_notifications->purge_notifications('gfksx.thanksforposts.notification.type.thanks');
				$phpbb_notifications->purge_notifications('gfksx.thanksforposts.notification.type.thanks_remove');
				return 'notifications';

			default:

				// Run parent purge step method
				return parent::purge_step($old_state);
		}
	}
}
