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

namespace gfksx\thanksforposts\includes;

/**
 * Shared validation and normalisation rules for icon, colour and style settings.
 *
 * The ACP field validation, the ACP field previews and the front-end helper
 * all use these methods so the accepted input stays in sync. The client-side
 * rules in adm/style/thanks_acp.js mirror the same patterns and limits.
 */
class settings
{
	/**
	 * Maximum length of a custom Font Awesome class.
	 */
	const ICON_MAX_LENGTH = 50;

	/**
	 * Whether the value is a valid Font Awesome 4 class.
	 *
	 * @param string $value
	 * @return bool
	 */
	public static function is_valid_icon($value)
	{
		$value = trim((string) $value);

		return $value !== ''
			&& strlen($value) <= self::ICON_MAX_LENGTH
			&& preg_match('/^fa-[a-z0-9-]+$/', $value);
	}

	/**
	 * Return a valid Font Awesome class or the supplied fallback.
	 *
	 * @param string $value
	 * @param string $fallback
	 * @return string
	 */
	public static function sanitize_icon($value, $fallback)
	{
		$value = trim((string) $value);

		return self::is_valid_icon($value) ? $value : $fallback;
	}

	/**
	 * Normalise a HEX colour to lowercase #rrggbb. Returns an empty string when invalid.
	 *
	 * @param string $value
	 * @return string
	 */
	public static function normalize_hex($value)
	{
		$value = trim((string) $value);

		if (preg_match('/^#([0-9a-fA-F]{3})$/', $value, $matches))
		{
			$parts = str_split($matches[1]);

			return '#' . strtolower($parts[0] . $parts[0] . $parts[1] . $parts[1] . $parts[2] . $parts[2]);
		}

		if (preg_match('/^#([0-9a-fA-F]{6})$/', $value, $matches))
		{
			return '#' . strtolower($matches[1]);
		}

		return '';
	}

	/**
	 * Return the value if it is one of the allowed choices, otherwise the default.
	 *
	 * @param string $value
	 * @param array  $allowed
	 * @param string $default
	 * @return string
	 */
	public static function normalize_choice($value, array $allowed, $default)
	{
		return in_array($value, $allowed, true) ? $value : $default;
	}
}
