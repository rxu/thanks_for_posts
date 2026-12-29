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

/**
 * @group unit
 */
class language_keys_test extends \phpbb_test_case
{
	public function test_phpbb_version_unsupported_key_exists_in_all_languages()
	{
		$language_dir = realpath(__DIR__ . '/../language');
		$this->assertNotFalse($language_dir);

		foreach (glob($language_dir . '/*', GLOB_ONLYDIR) as $directory)
		{
			$language_code = basename($directory);
			$file = $directory . '/info_acp_thanks.php';
			$this->assertFileExists($file, 'Missing info_acp_thanks.php for language ' . $language_code);

			$lang = [];
			include $file;

			$this->assertArrayHasKey('THANKS_PHPBB_VERSION_UNSUPPORTED', $lang, 'Missing THANKS_PHPBB_VERSION_UNSUPPORTED for language ' . $language_code);
			$this->assertIsString($lang['THANKS_PHPBB_VERSION_UNSUPPORTED']);
			$this->assertNotSame('', trim($lang['THANKS_PHPBB_VERSION_UNSUPPORTED']));
		}
	}

	public function test_thanks_list_empty_key_exists_in_all_languages()
	{
		$language_dir = realpath(__DIR__ . '/../language');
		$this->assertNotFalse($language_dir);

		$directories = glob($language_dir . '/*', GLOB_ONLYDIR);
		$this->assertNotEmpty($directories);

		foreach ($directories as $directory)
		{
			$language_code = basename($directory);
			$file = $directory . '/thanks_mod.php';
			$this->assertFileExists($file, 'Missing thanks_mod.php for language ' . $language_code);

			$lang = [];
			include $file;

			$this->assertArrayHasKey('THANKS_LIST_EMPTY', $lang, 'Missing THANKS_LIST_EMPTY for language ' . $language_code);
			$this->assertIsString($lang['THANKS_LIST_EMPTY']);
			$this->assertNotSame('', trim($lang['THANKS_LIST_EMPTY']), 'Empty THANKS_LIST_EMPTY for language ' . $language_code);
		}
	}

	public function test_rating_and_refresh_keys_are_translated_without_stale_markers()
	{
		$language_dir = realpath(__DIR__ . '/../language');
		$this->assertNotFalse($language_dir);

		$en_file = $language_dir . '/en/info_acp_thanks.php';
		$this->assertFileExists($en_file);
		$lang = [];
		include $en_file;
		$en_lang = $lang;

		$rating_keys = [
			'THANKS_REPUT_GRAPHIC_EXPLAIN',
			'THANKS_REPUT_HEIGHT',
			'THANKS_REPUT_HEIGHT_EXPLAIN',
			'THANKS_REPUT_LEVEL',
			'THANKS_REPUT_LEVEL_EXPLAIN',
		];
		$refresh_keys = [
			'THANKS_REFRESH_EXPLAIN',
			'THANKS_REFRESH_MSG',
		];
		$stale_markers = '/\bimages?\b|\bизображ|\bзображен|\bobr[aá]zk|\bobraz|\bbilled|\bimagem|\bimagen|\bimmagine|\bBild|\bslik|\bкартин|100\s*%/iu';

		foreach (glob($language_dir . '/*', GLOB_ONLYDIR) as $directory)
		{
			$language_code = basename($directory);
			$file = $directory . '/info_acp_thanks.php';
			$this->assertFileExists($file, 'Missing info_acp_thanks.php for language ' . $language_code);

			$lang = [];
			include $file;

			foreach (array_merge($rating_keys, $refresh_keys) as $key)
			{
				$this->assertArrayHasKey($key, $lang, 'Missing ' . $key . ' for language ' . $language_code);
				$this->assertIsString($lang[$key], $key . ' must be a string for language ' . $language_code);
				$this->assertNotSame('', trim($lang[$key]), 'Empty ' . $key . ' for language ' . $language_code);
			}

			foreach ($rating_keys as $key)
			{
				$this->assertSame(0, preg_match($stale_markers, $lang[$key]), 'Stale rating description in ' . $key . ' for language ' . $language_code);

				if ($language_code !== 'en')
				{
					$this->assertNotSame($en_lang[$key], $lang[$key], 'Untranslated ' . $key . ' for language ' . $language_code);
				}
			}

			$this->assertStringContainsString('<strong', $lang['THANKS_REFRESH_EXPLAIN'], 'Missing warning in THANKS_REFRESH_EXPLAIN for language ' . $language_code);
			$this->assertStringContainsString('<br', $lang['THANKS_REFRESH_EXPLAIN'], 'Missing line breaks in THANKS_REFRESH_EXPLAIN for language ' . $language_code);
			$this->assertStringContainsString('<br', $lang['THANKS_REFRESH_MSG'], 'Missing line breaks in THANKS_REFRESH_MSG for language ' . $language_code);
		}
	}
}
