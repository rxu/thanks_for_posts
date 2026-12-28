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

$lang = array_merge($lang, [
	'ACP_DELTHANKS'						=> 'תודות רשומות נמחקו',
	'ACP_POSTS'							=> 'סה"כ הודעות',
	'ACP_POSTSEND'						=> 'הודעות שנותרו עם תודות',
	'ACP_POSTSTHANKS'					=> 'סה"כ הודעות עם תודה',
	'ACP_THANKS'						=> 'תודה על הודעות',
	'ACP_THANKS_TRUNCATE'				=> 'נקה את רשימת התודות',
	'ACP_ALLTHANKS'						=> 'תודות שנכללו בספירה',
	'ACP_THANKSEND'						=> 'תודות שנותרו לספירה',
	'ACP_THANKS_REPUT_SETTINGS'			=> 'אפשרויות דירוג',
	'ACP_THANKS_REPUT_SETTINGS_EXPLAIN'	=> 'הגדר כאן את הגדרות ברירת המחדל לדירוג הודעות, נושאים ופורומים, בהתבסס על מערכת התודות. <br /> לפריט (הודעה, נושא או פורום) בעל מספר התודות הכולל הגדול ביותר יינתן דירוג של 100%.',
	'ACP_THANKS_SETTINGS'				=> 'הגדרות תודות',
	'ACP_THANKS_SETTINGS_EXPLAIN'		=> 'ניתן לשנות כאן את הגדרות ברירת המחדל של התודות על הודעות.',
	'ACP_THANKS_REFRESH'				=> 'עדכן מונים',
	'ACP_UPDATETHANKS'					=> 'התודות הרשומות עודכנו',
	'ACP_USERSEND'						=> 'משתמשים שנותרו שהודו',
	'ACP_USERSTHANKS'					=> 'סה"כ משתמשים שהודו',

	'GRAPHIC_OPTIONS'					=> 'אפשרויות גרפיקה',

	'THANKS_ICON'						=> 'סמל התודה',
	'THANKS_ICON_EXPLAIN'				=> 'בחר את סמל Font Awesome המשמש בכפתור התודה.',
	'THANKS_ICON_CUSTOM'				=> 'סמל מותאם אישית',
	'THANKS_ICON_CUSTOM_EXPLAIN'		=> 'אופציונלי. הזן מחלקת Font Awesome לשימוש במקום הסמל שנבחר.',
	'THANKS_ICON_CUSTOM_HINT'			=> 'לדוגמה: fa-heart',
	'THANKS_ICON_THANKED'				=> 'סמל לאחר נתינת תודה',
	'THANKS_ICON_THANKED_EXPLAIN'		=> 'אופציונלי. השאר ריק כדי להשתמש באותו סמל כמו סמל התודה הראשי.',
	'THANKS_ICON_THANKED_CUSTOM'		=> 'סמל מותאם אישית לאחר נתינת תודה',
	'THANKS_ICON_THANKED_CUSTOM_EXPLAIN'=> 'אופציונלי. הזן מחלקת Font Awesome לשימוש במקום סמל המצב "תודה ניתנה" שנבחר.',
	'THANKS_ICON_SAME'					=> 'זהה לסמל הראשי',
	'THANKS_ICON_COLOR'					=> 'צבע הסמל',
	'THANKS_ICON_COLOR_EXPLAIN'			=> 'צבע הסמל בפורמט HEX. השאר ריק כדי לרשת את צבע הסגנון הנוכחי.',
	'THANKS_ICON_COLOR_THANKED'			=> 'צבע הסמל לאחר נתינת תודה',
	'THANKS_ICON_COLOR_THANKED_EXPLAIN'	=> 'אופציונלי. השאר ריק כדי להשתמש בצבע הסמל הראשי.',
	'THANKS_ICON_COLOR_HEX'				=> 'HEX בלבד, לדוגמה #105289',
	'THANKS_ICON_COLOR_INVALID'			=> 'יש לציין את צבע הסמל בפורמט HEX: #RGB או #RRGGBB.',
	'THANKS_ICON_CLASS_INVALID'			=> 'מחלקת הסמל חייבת להיות מחלקה של Font Awesome, לדוגמה fa-heart.',
	'THANKS_ICON_OPTIONS'				=> 'מראה סמל התודה',
	'THANKS_ICON_THUMBS_UP_O'			=> 'אגודל למעלה (מתאר)',
	'THANKS_ICON_THUMBS_UP'				=> 'אגודל למעלה',
	'THANKS_ICON_THUMBS_DOWN_O'			=> 'אגודל למטה (מתאר)',
	'THANKS_ICON_THUMBS_DOWN'			=> 'אגודל למטה',
	'THANKS_ICON_HEART_O'				=> 'לב (מתאר)',
	'THANKS_ICON_HEART'					=> 'לב',
	'THANKS_ICON_STAR_O'				=> 'כוכב (מתאר)',
	'THANKS_ICON_STAR'					=> 'כוכב',
	'THANKS_ICON_CHECK'					=> 'סימון',
	'THANKS_ICON_CHECK_CIRCLE'			=> 'סימון בעיגול',
	'THANKS_ICON_PLUS'					=> 'פלוס',
	'THANKS_ICON_PLUS_CIRCLE'			=> 'פלוס בעיגול',
	'THANKS_ICON_SMILE_O'				=> 'חיוך',
	'THANKS_ICON_TROPHY'				=> 'גביע',
	'THANKS_ICON_HAND_UP'				=> 'יד מורמת',
	'THANKS_ICON_GIFT'					=> 'מתנה',
	'THANKS_SHOW_COUNT'					=> 'הצג מספר תודות',
	'THANKS_SHOW_COUNT_EXPLAIN'			=> 'הצג את מספר התודות לצד הסמל לכולם, כולל אורחים ומחבר ההודעה.',

	'LOG_CONFIG_THANKS'					=> 'הגדרות תוספת התודה על הודעות עודכנו',

	'REFRESH'							=> 'רענן',
	'REMOVE_THANKS'						=> 'הסרת תודה',
	'REMOVE_THANKS_EXPLAIN'				=> 'משתמשים יכולים להסיר תודה אם אפשרות זו מופעלת.',

	'THANKS_AJAX_ENABLE'				=> 'אפשר Ajax',
	'THANKS_AJAX_ENABLE_EXPLAIN'		=> 'אם האפשרות מופעלת, נתינת תודה והסרתה יתבצעו ללא טעינה מחדש של הדף.',
	'THANKS_COUNTERS_VIEW'				=> 'מוני תודות',
	'THANKS_COUNTERS_VIEW_EXPLAIN'		=> 'אם האפשרות מופעלת, בלוק המידע על המחבר יציג את מספר התודות שנתן או קיבל.',
	'THANKS_FORUM_REPUT_VIEW'			=> 'הצג דירוג פורומים',
	'THANKS_GLOBAL_POST'				=> 'תודה בהודעות גלובליות',
	'THANKS_GLOBAL_POST_EXPLAIN'		=> 'אם האפשרות מופעלת, ניתן לתת תודה בהודעות גלובליות.',
	'THANKS_FORUM_REPUT_VIEW_EXPLAIN'	=> 'אם האפשרות מופעלת, דירוג הפורום יוצג ברשימת הפורומים.',
	'THANKS_INFO_PAGE'					=> 'הודעות אינפורמטיביות',
	'THANKS_INFO_PAGE_EXPLAIN'			=> 'אם האפשרות מופעלת, הודעות אינפורמטיביות יוצגו לאחר נתינה או הסרה של תודה על הודעה.',
	'THANKS_NUMBER'						=> 'מספר התודות ברשימה המוצגת בפרופיל המשתמש',
	'THANKS_NUMBER_EXPLAIN'				=> 'ציין את מספר התודות המרבי שיוצג בעת הצגת פרופיל המשתמש. <br /> <strong> שים לב: תורגש איטיות אם ערך זה מוגדר מעל 250. </strong>',
	'THANKS_NUMBER_DIGITS'				=> 'מספר הספרות אחרי הנקודה העשרונית בדירוג',
	'THANKS_NUMBER_DIGITS_EXPLAIN'		=> 'ציין את מספר הספרות אחרי הנקודה העשרונית בערך הדירוג.',
	'THANKS_NUMBER_ROW_REPUT'			=> 'מספר השורות ברשימת הדירוג המובילים',
	'THANKS_NUMBER_ROW_REPUT_EXPLAIN'	=> 'ציין את מספר השורות להצגה ברשימת הדירוג המובילים של הודעות, נושאים ופורומים.',
	'THANKS_NUMBER_POST'				=> 'מספר התודות המוצגות בהודעה',
	'THANKS_NUMBER_POST_EXPLAIN'		=> 'המספר המרבי של התודות המוצגות בעת הצגת הודעה. <br /> <strong> שים לב: תורגש איטיות אם ערך זה מוגדר מעל 250. </strong>',
	'THANKS_ONLY_FIRST_POST'			=> 'רק עבור ההודעה הראשונה בנושא',
	'THANKS_ONLY_FIRST_POST_EXPLAIN'	=> 'אם האפשרות מופעלת, משתמשים יכולים להודות רק על ההודעה הראשונה בנושא.',
	'THANKS_POST_REPUT_VIEW'			=> 'הצג דירוג עבור הודעות',
	'THANKS_POST_REPUT_VIEW_EXPLAIN'	=> 'אם האפשרות מופעלת, דירוג ההודעות יוצג בעת הצגת הנושא.',
	'THANKS_POSTLIST_VIEW'				=> 'רשימת התודות בתוך הנושא',
	'THANKS_POSTLIST_VIEW_EXPLAIN'		=> 'אם האפשרות מופעלת, תוצג רשימת המשתמשים שהודו למחבר על הודעתו. <br/> שים לב: אפשרות זו יעילה רק אם מנהל המערכת איפשר את ההרשאה לתת תודה על הודעה בפורום זה.',
	'THANKS_POST_DISPLAY_OPTIONS'		=> 'תצוגת ההודעה',
	'THANKS_DISPLAY_STYLE'				=> 'תצוגת כפתור התודה והרשימה',
	'THANKS_DISPLAY_STYLE_EXPLAIN'		=> 'בחר את הכפתור הקלאסי עם רשימת התודות בתוך ההודעה, או את הכפתור עם המונה שפותח את הרשימה המלאה בחלון מודאלי.',
	'THANKS_DISPLAY_STYLE_PILL'			=> 'כפתור עם מונה',
	'THANKS_DISPLAY_STYLE_CLASSIC'		=> 'כפתור קלאסי ורשימה',
	'THANKS_LIST_MODAL'					=> 'פתח את רשימת התודות בחלון מודאלי',
	'THANKS_LIST_MODAL_EXPLAIN'			=> 'אם האפשרות מופעלת, ניתן לפתוח את רשימת התודות המלאה בחלון מודאלי. בתצוגה הקלאסית הרשימה נשארת מתחת להודעה והטקסט "... ועוד N" פותח את החלון המודאלי; בתצוגת הכפתור עם המונה, המונה פותח את החלון המודאלי. אם האפשרות כבויה, הרשימה מוצגת מתחת להודעה ואפשרות הניקוי נשארת ברשימה.',
	'THANKS_MODAL_PER_PAGE'				=> 'משתמשים בעמוד בחלון התודות המודאלי',
	'THANKS_MODAL_PER_PAGE_EXPLAIN'		=> 'מספר המשתמשים הנטענים בכל פעם בחלון המודאלי ובעמוד החלופי.',
	'THANKS_PROFILELIST_VIEW'			=> 'רשימת התודות בפרופיל המשתמש',
	'THANKS_PROFILELIST_VIEW_EXPLAIN'	=> 'אם האפשרות מופעלת, תוצג רשימה מלאה של תודות, הכוללת את מספר התודות וההודעות שבהן הודה המשתמש.',
	'THANKS_REFRESH'					=> 'עדכן מוני תודות',
	'THANKS_REFRESH_EXPLAIN'			=> 'כאן ניתן לעדכן את מוני התודות לאחר מחיקה המונית של הודעות, נושאים או משתמשים, פיצול או מיזוג נושאים, הגדרה או הסרה של הודעה גלובלית, הפעלה או השבתה של האפשרות ”רק עבור ההודעה הראשונה בנושא”, שינוי בעלי הודעות וכדומה. פעולה זו עשויה להימשך זמן מה.<br /><strong>שימו לב!<br /> - הרענון ימחק את כל התודות על הודעות של אורחים!<br /> - הרענון ימחק את כל התודות על הודעות גלובליות אם האפשרות ”תודה בהודעות גלובליות” כבויה!<br /> - הרענון ימחק את כל התודות על כל ההודעות למעט ההודעה הראשונה בנושא אם האפשרות ”רק עבור ההודעה הראשונה בנושא” מופעלת!</strong>',
	'THANKS_REFRESH_MSG'				=> 'פעולה זו עשויה להימשך מספר דקות. כל רשומות התודות השגויות יימחקו! <br /> הפעולה אינה הפיכה!',
	'THANKS_REFRESHED_MSG'				=> 'המונים עודכנו',
	'THANKS_REPUT_GRAPHIC'				=> 'תצוגה גרפית של הדירוג',
	'THANKS_REPUT_GRAPHIC_EXPLAIN'		=> 'אם האפשרות מופעלת, ערך הדירוג יוצג כפס התקדמות או ככוכבים.',
	'THANKS_REPUT_STYLE'				=> 'סגנון תצוגת הדירוג',
	'THANKS_REPUT_STYLE_EXPLAIN'		=> 'בחר כיצד יוצג הדירוג: פס התקדמות או שורה של סמלים.',
	'THANKS_REPUT_STYLE_BAR'			=> 'פס התקדמות',
	'THANKS_REPUT_STYLE_STARS'			=> 'כוכבים (סמלים)',
	'THANKS_REPUT_ICON'					=> 'סמל הדירוג',
	'THANKS_REPUT_ICON_EXPLAIN'			=> 'סמל Font Awesome המשמש בסגנון תצוגת הכוכבים.',
	'THANKS_REPUT_ICON_CUSTOM'			=> 'סמל דירוג מותאם אישית',
	'THANKS_REPUT_ICON_CUSTOM_EXPLAIN'	=> 'אופציונלי. מחלקת Font Awesome, לדוגמה fa-heart. מחליפה את הסמל שנבחר לעיל. חלה על סגנון תצוגת הכוכבים בלבד.',
	'THANKS_REPUT_HEIGHT'				=> 'גודל הדירוג הגרפי',
	'THANKS_REPUT_HEIGHT_EXPLAIN'		=> 'גובה פס ההתקדמות או גודל הכוכבים בפיקסלים.',
	'THANKS_REPUT_LEVEL'				=> 'רמות סקאלת הדירוג',
	'THANKS_REPUT_LEVEL_EXPLAIN'		=> 'עבור כוכבים: מספר הסמלים. עבור פס התקדמות: רוחב הפס מחושב כרמות × גודל.',
	'THANKS_REPUT_COLOR'				=> 'צבע מילוי הדירוג',
	'THANKS_REPUT_COLOR_EXPLAIN'		=> 'צבע החלק המלא של הפס או של הכוכבים הפעילים. השאר ריק כדי להשתמש בצבע ברירת המחדל.',
	'THANKS_REPUT_COLOR_BACK'			=> 'צבע רקע הדירוג',
	'THANKS_REPUT_COLOR_BACK_EXPLAIN'	=> 'צבע החלק הלא מלא של הפס או של הכוכבים הלא פעילים. השאר ריק כדי להשתמש בצבע ברירת המחדל.',
	'THANKS_REPUT_PREVIEW'				=> 'תצוגה מקדימה של הדירוג',
	'THANKS_REPUT_PREVIEW_EXPLAIN'		=> 'תצוגה מקדימה חיה של הסגנון, הסמל, הגודל והצבעים שנבחרו ב-60%.',
	'THANKS_TIME_VIEW'					=> 'זמן נתינת התודה',
	'THANKS_TIME_VIEW_EXPLAIN'			=> 'אם האפשרות מופעלת, ההודעה תציג את זמן נתינת התודה.',
	'THANKS_TOP_NUMBER'					=> 'מספר המשתמשים ברשימת המובילים',
	'THANKS_TOP_NUMBER_EXPLAIN'			=> 'ציין את מספר המשתמשים שיוצגו ברשימת המובילים בעמוד הראשי. 0 — השבתת הצגת רשימת המובילים.',
	'THANKS_TOPIC_REPUT_VIEW'			=> 'הצג דירוג נושאים',
	'THANKS_TOPIC_REPUT_VIEW_EXPLAIN'	=> 'אם האפשרות מופעלת, דירוג הנושא יוצג בעת הצגת הפורום.',
	'TRUNCATE'							=> 'נקה',
	'TRUNCATE_THANKS'					=> 'נקה את רשימת התודות',
	'TRUNCATE_THANKS_EXPLAIN'			=> 'הליך זה מנקה לחלוטין את כל מוני התודות (מסיר את כל התודות שהוענקו). <br /> פעולה זו אינה הפיכה!',
	'TRUNCATE_THANKS_MSG'				=> 'מוני התודות נוקו.',
	'REFRESH_THANKS'					=> 'עדכן מוני תודות',
	'REFRESH_THANKS_CONFIRM'			=> 'האם אתה בטוח שברצונך לרענן את מוני התודות?',
	'TRUNCATE_THANKS_CONFIRM'			=> 'האם אתה בטוח שברצונך לנקות את מוני התודות?',
	'TRUNCATE_NO_THANKS'				=> 'הפעולה בוטלה',
	'THANKS_REQUIRES_PHPBB'			=> 'תודות מחייב phpBB %1$s או חדש יותר.',
	'THANKS_PHPBB_VERSION_UNSUPPORTED'	=> 'תודות אינו תואם ל-phpBB %1$s או חדש יותר.',
]);
