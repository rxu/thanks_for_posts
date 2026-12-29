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
class notification_email_test extends thanksforposts_test_case
{
	public function test_email_template_variables_decode_entities()
	{
		global $config, $user, $auth, $cache, $phpEx;

		$old_config = $config ?? null;
		$old_user = $user ?? null;
		$old_auth = $auth ?? null;
		$old_cache = $cache ?? null;

		$phpEx = 'php';
		$config = new \phpbb\config\config([
			'force_server_vars'	=> true,
			'server_protocol'	=> 'http://',
			'server_name'		=> 'board.example',
			'server_port'		=> 80,
			'script_path'		=> '',
			'cookie_secure'		=> 0,
			'allow_nocensors'	=> true,
		]);

		$user = $this->createMock(\phpbb\user::class);
		$user->data = ['username' => 'Moderator &#128512; &amp; &lt;mod&gt;'];
		$user->method('optionget')->willReturn(false);

		$auth = $this->createMock(\phpbb\auth\auth::class);
		$auth->method('acl_get')->willReturn(true);

		$cache = $this->createMock(\phpbb\cache\driver\driver_interface::class);

		try
		{
			$language = $this->createMock(\phpbb\language\language::class);
			$language->method('lang')->willReturnCallback(function ($key) {
				$messages = [
					'THANKS_PM_SUBJECT_GIVE'	=> 'Thank &#128512; &amp; subject',
					'THANKS_PM_MES_GIVE'		=> 'has thanked &#128512; &amp; you',
					'THANKS_PM_SUBJECT_REMOVE'	=> 'Removed &#128512; &amp; subject',
					'THANKS_PM_MES_REMOVE'		=> 'removed thanks &#128512; &amp; you',
				];

				return $messages[$key] ?? $key;
			});

			$user_loader = $this->createMock(\phpbb\user_loader::class);
			$user_loader->method('get_username')->willReturnCallback(function ($user_id) {
				$usernames = [
					2	=> 'Poster &#128512; &amp; Name',
					5	=> 'Giver &#128512; &amp; &lt;tag&gt;',
					7	=> 'Remover &#128512; &amp; &lt;tag&gt;',
				];

				return $usernames[(int) $user_id] ?? 'Guest';
			});
			$user_loader->method('get_user')->willReturnCallback(function ($user_id) {
				$user_ids = [2, 5, 7];

				return in_array((int) $user_id, $user_ids, true) ? ['user_id' => (int) $user_id] : false;
			});
			$user_loader->method('get_avatar')->willReturn('');

			$properties = [
				'language'			=> $language,
				'user'				=> $user,
				'user_loader'		=> $user_loader,
				'phpbb_root_path'	=> './',
				'php_ext'			=> $phpEx,
			];

			$notification = $this->create_notification_instance(\gfksx\thanksforposts\notification\thanks::class, [
				'item_id'			=> 42,
				'notification_data'	=> [
					'lang_act'		=> 'GIVE',
					'post_subject'	=> 'Topic &#128512; &amp; &#x1F600; &quot;quote&quot;',
					'poster_id'		=> 2,
					'thankers'		=> [['user_id' => 5]],
				],
			], $properties);

			$variables = $notification->get_email_template_variables();

			$this->assertSame('Thank 😀 & subject', $variables['THANKS_SUBG']);
			$this->assertSame('Giver 😀 & <tag>', $variables['USERNAME']);
			$this->assertSame('Topic 😀 & 😀 "quote"', $variables['POST_SUBJECT']);
			$this->assertSame('has thanked 😀 & you', $variables['POST_THANKS']);
			$this->assertSame('Poster 😀 & Name', $variables['POSTER_NAME']);
			$this->assertSame('http://board.example/viewtopic.php?p=42#p42', $variables['U_POST_THANKS']);

			$notification = $this->create_notification_instance(\gfksx\thanksforposts\notification\thanks_remove::class, [
				'item_id'			=> 42,
				'notification_data'	=> [
					'lang_act'		=> 'REMOVE',
					'post_subject'	=> 'Topic &#128512; &amp; &quot;quote&quot;',
					'poster_id'		=> 2,
					'thankers'		=> [['user_id' => 7]],
				],
			], $properties);

			$variables = $notification->get_email_template_variables();

			$this->assertSame('Removed 😀 & subject', $variables['THANKS_SUBG']);
			$this->assertSame('Remover 😀 & <tag>', $variables['USERNAME']);
			$this->assertSame('Topic 😀 & "quote"', $variables['POST_SUBJECT']);
			$this->assertSame('removed thanks 😀 & you', $variables['POST_THANKS']);
			$this->assertSame('Poster 😀 & Name', $variables['POSTER_NAME']);

			$notification = $this->create_notification_instance(\gfksx\thanksforposts\notification\thanks::class, [
				'item_id'			=> 42,
				'notification_data'	=> [
					'lang_act'		=> 'GIVE',
					'post_subject'	=> 'Topic',
					'poster_id'		=> 2,
				],
			], $properties);

			$variables = $notification->get_email_template_variables();

			$this->assertSame('Moderator 😀 & <mod>', $variables['USERNAME']);

			// Deleted thankers are skipped instead of being rendered as a guest.
			$notification = $this->create_notification_instance(\gfksx\thanksforposts\notification\thanks::class, [
				'item_id'			=> 42,
				'notification_data'	=> [
					'lang_act'		=> 'GIVE',
					'post_subject'	=> 'Topic',
					'poster_id'		=> 2,
					'thankers'		=> [['user_id' => 999]],
				],
			], $properties);

			$variables = $notification->get_email_template_variables();

			$this->assertSame('Moderator 😀 & <mod>', $variables['USERNAME']);
			$this->assertSame('', $notification->get_avatar());
		}
		finally
		{
			$config = $old_config;
			$user = $old_user;
			$auth = $old_auth;
			$cache = $old_cache;
		}
	}
}
