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
		$user->data = ['username' => 'Giver &#128512; &amp; &lt;tag&gt;'];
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
				];

				return $messages[$key] ?? $key;
			});

			$user_loader = $this->createMock(\phpbb\user_loader::class);
			$user_loader->method('get_username')->willReturn('Poster &#128512; &amp; Name');

			$notification = (new \ReflectionClass(\gfksx\thanksforposts\notification\thanks::class))
				->newInstanceWithoutConstructor();
			$notification->set_initial_data([
				'item_id'			=> 42,
				'notification_data'	=> serialize([
					'lang_act'		=> 'GIVE',
					'post_subject'	=> 'Topic &#128512; &amp; &#x1F600; &quot;quote&quot;',
					'poster_id'		=> 2,
				]),
			]);

			$reflection = new \ReflectionClass($notification);
			foreach ([
				'language'			=> $language,
				'user'				=> $user,
				'user_loader'		=> $user_loader,
				'phpbb_root_path'	=> './',
				'php_ext'			=> $phpEx,
			] as $property => $value)
			{
				$property_reflection = $reflection->getProperty($property);
				$property_reflection->setAccessible(true);
				$property_reflection->setValue($notification, $value);
			}

			$variables = $notification->get_email_template_variables();

			$this->assertSame('Thank 😀 & subject', $variables['THANKS_SUBG']);
			$this->assertSame('Giver 😀 & <tag>', $variables['USERNAME']);
			$this->assertSame('Topic 😀 & 😀 "quote"', $variables['POST_SUBJECT']);
			$this->assertSame('has thanked 😀 & you', $variables['POST_THANKS']);
			$this->assertSame('Poster 😀 & Name', $variables['POSTER_NAME']);
			$this->assertSame('http://board.example/viewtopic.php?p=42#p42', $variables['U_POST_THANKS']);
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
