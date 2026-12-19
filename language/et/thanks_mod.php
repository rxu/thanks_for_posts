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

/**
* DO NOT CHANGE
*/
if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

// DEVELOPERS PLEASE NOTE
//
// All language files should use UTF-8 as their encoding and the files must not contain a BOM.
//
// Placeholders can now contain order information, e.g. instead of
// 'Page %s of %s' you can (and should) write 'Page %1$s of %2$s', this allows
// translators to re-order the output of data while ensuring it remains correct
//
// You do not need this where single placeholders are used, e.g. 'Message %d' is fine
// equally where a string contains only two placeholders which are used to wrap text
// in a url you again do not need to specify an order e.g., 'Click %sHERE%s' is fine
//
// Some characters you may want to copy&paste:
// ’ » “ ” …
//

$lang = array_merge($lang, [
	'CLEAR_LIST_THANKS'			=> 'Tühjenda tänude nimekiri',
	'CLEAR_LIST_THANKS_CONFIRM'	=> 'Kas oled kindel, et soovid kasutaja tänude nimekirja tühjendada?',
	'CLEAR_LIST_THANKS_GIVE'	=> 'Kasutaja antud tänude nimekiri on tühjendatud.',
	'CLEAR_LIST_THANKS_POST'	=> 'Postituse tänude nimekiri on tühjendatud.',
	'CLEAR_LIST_THANKS_RECEIVE'	=> 'Kasutaja saadud tänude nimekiri on tühjendatud.',

	'DISABLE_REMOVE_THANKS'		=> 'Tänude eemaldamine on administraatori poolt keelatud',

	'GIVEN'						=> 'Tänanud',
	'GLOBAL_INCORRECT_THANKS'	=> 'Sa ei saa tänada globaalse teadaande eest, mis ei ole seotud ühegi foorumiga.',
	'GRATITUDES'				=> 'Tänude nimekiri',

	'INCORRECT_THANKS'			=> 'Vigane tänu',

	'JUMP_TO_FORUM'				=> 'Mine foorumisse',
	'JUMP_TO_TOPIC'				=> 'Mine teemasse',

	'FOR_MESSAGE'				=> ' postituse eest',
	'FURTHER_THANKS'     	    => [
		1 => ' ja veel üks kasutaja',
		2 => ' ja veel %d kasutajat',
	],

	'NO_VIEW_USERS_THANKS'		=> 'Sul puudub õigus tänude nimekirja vaadata.',

	'NOTIFICATION_THANKS_GIVE'	=> [
		1 => '%1$s <strong>tänas</strong> sind selle postituse eest:',
		2 => '%1$s <strong>tänasid</strong> sind selle postituse eest:',
	],
	'NOTIFICATION_THANKS_REMOVE'=> [
		1 => '%1$s <strong>eemaldas tänu</strong> postituse eest:',
		2 => '%1$s <strong>eemaldasid tänud</strong> postituse eest:',
	],
	'NOTIFICATION_TYPE_THANKS_GIVE'		=> 'Keegi tänab sind postituse eest',
	'NOTIFICATION_TYPE_THANKS_REMOVE'	=> 'Keegi eemaldas tänu sinu postituse eest',

	'RECEIVED'					=> 'Tänatud',
	'REMOVE_THANKS'				=> 'Võta oma tänu tagasi: ',
	'REMOVE_THANKS_SHORT'		=> 'Võta tänu tagasi',
	'REPUT'						=> 'Reiting',
	'REPUT_TOPLIST'				=> 'Tänude edetabel — %d',
	'RATING_LOGIN_EXPLAIN'		=> 'Sul puudub õigus edetabelit vaadata.',
	'RATING_NO_VIEW_TOPLIST'	=> 'Sul puudub õigus edetabelit vaadata.',
	'RATING_VIEW_TOPLIST_NO'	=> 'Edetabel on tühi või administraatori poolt välja lülitatud',
	'RATING_FORUM'				=> 'Foorum',
	'RATING_POST'				=> 'Postitus',
	'RATING_TOP_FORUM'			=> 'Foorumite reiting',
	'RATING_TOP_POST'			=> 'Postituste reiting',
	'RATING_TOP_TOPIC'			=> 'Teemade reiting',
	'RATING_TOPIC'				=> 'Teema',

	'THANK'						=> 'kord',
	'THANK_FROM'				=> 'alates',
	'THANK_TEXT_1'				=> 'Postituse autorile ',
	'THANK_TEXT_2'				=> ' avaldasid tänu:',
	'THANK_TEXT_2PL'			=> ' avaldasid tänu (kokku %d):',
	'THANK_POST'				=> 'Täna postituse autorit: ',
	'THANK_POST_SHORT'			=> 'Tänan',
	'THANKS'					=> [
		1	=> '%d kord',
		2	=> '%d korda',
	],
	'LOGIN_EXPLAIN_THANKS'		=> 'Tänude nimekirja vaatamiseks pead olema registreeritud ja sisse logitud.',
	'THANKS_MODAL_TITLE'		=> 'Tänud',
	'THANKS_MODAL_VIEW'			=> 'Kuva, kes tänas',
	'THANKS_VIEW_ALL'			=> 'Kuva kõik',
	'THANKS_MODAL_CLOSE'		=> 'Sulge',
	'THANKS_MODAL_EMPTY'		=> 'Keegi pole seda postitust veel tänanud.',
	'THANKS_MODAL_ERROR'		=> 'Tänude nimekirja ei õnnestunud laadida.',
	'THANKS_MODAL_LOADING'		=> 'Laadimine…',
	'THANKS_MODAL_SHOW_MORE'	=> 'Kuva rohkem',
	'THANKS_POST_NOT_FOUND'		=> 'Soovitud postitust ei ole olemas.',
	'THANKS_BACK'				=> 'Tagasi',
	'THANKS_INFO_GIVE'			=> 'Sa just tänasid postituse eest.',
	'THANKS_INFO_REMOVE'		=> 'Sa just võtsid oma tänu tagasi.',
	'THANKS_LIST'				=> 'Kuva/peida nimekiri',
	'THANKS_LIST_EMPTY'		=> 'Näitamiseks pole veel tänusid.',
	'THANKS_PM_MES_GIVE'		=> 'tänas sind postituse eest',
	'THANKS_PM_MES_REMOVE'		=> 'eemaldas tänu postituse eest',
	'THANKS_PM_SUBJECT_GIVE'	=> 'Tänu postituse eest',
	'THANKS_PM_SUBJECT_REMOVE'	=> 'Tänu postituse eest on eemaldatud',
	'THANKS_USER'				=> 'Tänude nimekiri',
	'TOPLIST'					=> 'Postituste edetabel',
]);
