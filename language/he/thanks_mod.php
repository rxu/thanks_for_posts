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
	'CLEAR_LIST_THANKS'			=> 'נקה את רשימת התודות',
	'CLEAR_LIST_THANKS_CONFIRM'	=> 'האם אתה בטוח שברצונך לנקות את רשימת התודות של המשתמש?',
	'CLEAR_LIST_THANKS_GIVE'	=> 'רשימת התודות שהמשתמש נתן נוקתה.',
	'CLEAR_LIST_THANKS_POST'	=> 'רשימת התודות בהודעה נוקתה.',
	'CLEAR_LIST_THANKS_RECEIVE'	=> 'רשימת התודות שהמשתמש קיבל נוקתה.',

	'DISABLE_REMOVE_THANKS'		=> 'הסרת תודות הושבתה על ידי מנהל המערכת',

	'GIVEN'						=> 'נתן&nbsp;תודה',
	'GLOBAL_INCORRECT_THANKS'	=> 'לא ניתן לתת תודה על הודעה גלובלית שאינה משויכת לפורום מסוים.',
	'GRATITUDES'				=> 'רשימת תודות',

	'INCORRECT_THANKS'			=> 'תודה לא תקינה',

	'JUMP_TO_FORUM'				=> 'עבור לפורום',
	'JUMP_TO_TOPIC'				=> 'עבור לנושא',

	'FOR_MESSAGE'				=> ' עבור ההודעה',
	'FURTHER_THANKS'     	    => [
		1 => ' ועוד משתמש אחד',
		2 => ' ועוד %d משתמשים',
	],

	'NO_VIEW_USERS_THANKS'		=> 'אין לך הרשאה לצפות ברשימת התודות.',

	'NOTIFICATION_THANKS_GIVE'	=> [
		1 => '%1$s <strong>הודה לך</strong> על ההודעה:',
		2 => '%1$s <strong>הודו לך</strong> על ההודעה:',
	],
	'NOTIFICATION_THANKS_REMOVE'=> [
		1 => '<strong>הוסרה תודה</strong> מאת %1$s עבור ההודעה:',
		2 => '<strong>הוסרו תודות</strong> מאת %1$s עבור ההודעה:',
	],
	'NOTIFICATION_TYPE_THANKS_GIVE'		=> 'מישהו מודה לך על הודעה',
	'NOTIFICATION_TYPE_THANKS_REMOVE'	=> 'מישהו הסיר תודה על ההודעה שלך',

	'RECEIVED'					=> 'קיבל&nbsp;תודה',
	'REMOVE_THANKS'				=> 'הסר את התודה שלך: ',
	'REMOVE_THANKS_SHORT'		=> 'הסר תודה',
	'REPUT'						=> 'דירוג',
	'REPUT_TOPLIST'				=> 'רשימת התודות המובילות — %d',
	'RATING_LOGIN_EXPLAIN'		=> 'אין לך הרשאה לצפות ברשימת הדירוג המובילים.',
	'RATING_NO_VIEW_TOPLIST'	=> 'אין לך הרשאה לצפות ברשימת הדירוג המובילים.',
	'RATING_VIEW_TOPLIST_NO'	=> 'רשימת הדירוג המובילים ריקה או הושבתה על ידי מנהל המערכת',
	'RATING_FORUM'				=> 'פורום',
	'RATING_POST'				=> 'הודעה',
	'RATING_TOP_FORUM'			=> 'דירוג פורומים',
	'RATING_TOP_POST'			=> 'דירוג הודעות',
	'RATING_TOP_TOPIC'			=> 'דירוג נושאים',
	'RATING_TOPIC'				=> 'נושא',

	'THANK'						=> 'זמן',
	'THANK_FROM'				=> 'מאת',
	'THANK_TEXT_1'				=> 'משתמשים אלו מודים למחבר ',
	'THANK_TEXT_2'				=> ' עבור ההודעה: ',
	'THANK_TEXT_2PL'			=> ' עבור ההודעה (סה"כ %d):',
	'THANK_POST'				=> 'תגיד תודה למחבר של ההודעה: ',
	'THANK_POST_SHORT'			=> 'תודה',
	'THANKS'					=> [
		1	=> '%d פעם',
		2	=> '%d פעמים',
	],
	'LOGIN_EXPLAIN_THANKS'		=> 'כדי לצפות ברשימת התודות עליך להיות רשום ומחובר.',
	'THANKS_MODAL_TITLE'		=> 'תודות',
	'THANKS_MODAL_VIEW'			=> 'הצג מי הודה',
	'THANKS_VIEW_ALL'			=> 'הצג הכל',
	'THANKS_MODAL_CLOSE'		=> 'סגור',
	'THANKS_MODAL_EMPTY'		=> 'עדיין לא הודה אף אחד על ההודעה הזו.',
	'THANKS_MODAL_ERROR'		=> 'לא ניתן היה לטעון את רשימת התודות.',
	'THANKS_MODAL_LOADING'		=> 'טוען…',
	'THANKS_MODAL_SHOW_MORE'	=> 'הצג עוד',
	'THANKS_POST_NOT_FOUND'		=> 'ההודעה המבוקשת אינה קיימת.',
	'THANKS_BACK'				=> 'חזור',
	'THANKS_INFO_GIVE'			=> 'זה עתה הודית על ההודעה.',
	'THANKS_INFO_REMOVE'		=> 'זה עתה הסרת את התודה שלך.',
	'THANKS_LIST'				=> 'הצג/סגור רשימה',
	'THANKS_LIST_EMPTY'		=> 'אין עדיין תודות להצגה.',
	'THANKS_PM_MES_GIVE'		=> 'הודה לך על ההודעה',
	'THANKS_PM_MES_REMOVE'		=> 'הסיר תודה על ההודעה',
	'THANKS_PM_SUBJECT_GIVE'	=> 'תודה על ההודעה',
	'THANKS_PM_SUBJECT_REMOVE'	=> 'הוסרה תודה מההודעה',
	'THANKS_USER'				=> 'רשימת תודות',
	'TOPLIST'					=> 'רשימת ההודעות המובילות',
]);
