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

namespace gfksx\thanksforposts\tests;

require_once __DIR__ . '/base.php';

/**
 * @group unit
 */
class helper_notification_markread_test extends thanksforposts_test_case
{
	/**
	 * @param array $user_data
	 * @return \stdClass
	 */
	protected function create_user(array $user_data)
	{
		$user = new \stdClass();
		$user->data = array_merge([
			'user_id'		=> 2,
			'user_type'		=> USER_NORMAL,
			'is_bot'		=> false,
		], $user_data);

		return $user;
	}

	public function test_markread_skips_guests_bots_and_empty_lists()
	{
		$cases = [
			'guest'		=> [$this->create_user(['user_id' => ANONYMOUS]), [10, 11]],
			'bot'		=> [$this->create_user(['is_bot' => true]), [10, 11]],
			'ignored'	=> [$this->create_user(['user_type' => USER_IGNORE]), [10, 11]],
			'empty'		=> [$this->create_user([]), []],
		];

		foreach ($cases as $label => $case)
		{
			[$user, $item_ids] = $case;

			$notification_manager = $this->createMock(\phpbb\notification\manager::class);
			$notification_manager->expects($this->never())->method('mark_notifications');
			$notification_manager->expects($this->never())->method('mark_notifications_read');

			$helper = $this->create_helper();
			$this->set_helper_property($helper, 'user', $user);
			$this->set_helper_property($helper, 'notification_manager', $notification_manager);

			$helper->notification_markread($item_ids);
			$this->addToAssertionCount(1);
		}
	}

	public function test_markread_uses_mark_notifications_for_logged_in_user()
	{
		$notification_manager = $this->createMock(\phpbb\notification\manager::class);
		$notification_manager->expects($this->once())
			->method('mark_notifications')
			->with(
				[
					'gfksx.thanksforposts.notification.type.thanks',
					'gfksx.thanksforposts.notification.type.thanks_remove',
				],
				[10, 11],
				7
			);
		$notification_manager->expects($this->never())->method('mark_notifications_read');

		$helper = $this->create_helper();
		$this->set_helper_property($helper, 'user', $this->create_user(['user_id' => 7]));
		$this->set_helper_property($helper, 'notification_manager', $notification_manager);

		$helper->notification_markread(['10', 11, 0]);
	}
}
