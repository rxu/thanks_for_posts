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
	'ACP_THANKS_MOD_VER'				=> 'גרסת התוספת: ',
	'ACP_THANKS_TRUNCATE'				=> 'נקה את רשימת התודות',
	'ACP_ALLTHANKS'						=> 'תודות שנכללו בספירה',
	'ACP_THANKSEND'						=> 'תודות שנותרו לספירה',
	'ACP_THANKS_REPUT'					=> 'אפשרויות דירוג',
	'ACP_THANKS_REPUT_SETTINGS'			=> 'אפשרויות דירוג',
	'ACP_THANKS_REPUT_SETTINGS_EXPLAIN'	=> 'הגדר כאן את הגדרות ברירת המחדל לדירוג הודעות, נושאים ופורומים, בהתבסס על מערכת התודות. <br /> לפריט (הודעה, נושא או פורום) בעל מספר התודות הכולל הגדול ביותר יינתן דירוג של 100%.',
	'ACP_THANKS_SETTINGS'				=> 'הגדרות תודות',
	'ACP_THANKS_SETTINGS_EXPLAIN'		=> 'ניתן לשנות כאן את הגדרות ברירת המחדל של התודות על הודעות.',
	'ACP_THANKS_REFRESH'				=> 'עדכן מונים',
	'ACP_UPDATETHANKS'					=> 'התודות הרשומות עודכנו',
	'ACP_USERSEND'						=> 'משתמשים שנותרו שהודו',
	'ACP_USERSTHANKS'					=> 'סה"כ משתמשים שהודו',

	'GRAPHIC_BLOCK_BACK'				=> 'ext/gfksx/thanksforposts/images/rating/reput_block_back.gif',
	'GRAPHIC_BLOCK_RED'					=> 'ext/gfksx/thanksforposts/images/rating/reput_block_red.gif',
	'GRAPHIC_DEFAULT'					=> 'תמונות',
	'GRAPHIC_OPTIONS'					=> 'אפשרויות גרפיקה',
	'GRAPHIC_STAR_BACK'					=> 'ext/gfksx/thanksforposts/images/rating/reput_star_back.gif',
	'GRAPHIC_STAR_BLUE'					=> 'ext/gfksx/thanksforposts/images/rating/reput_star_blue.gif',
	'GRAPHIC_STAR_GOLD'					=> 'ext/gfksx/thanksforposts/images/rating/reput_star_gold.gif',

	'IMG_THANKPOSTS'					=> 'להודות על ההודעה',
	'IMG_REMOVETHANKS'					=> 'בטל תודה',

	'LOG_CONFIG_THANKS'					=> 'הגדרות תוספת התודה על הודעות עודכנו',

	'REFRESH'							=> 'רענן',
	'REMOVE_THANKS'						=> 'הסרת תודה',
	'REMOVE_THANKS_EXPLAIN'				=> 'משתמשים יכולים להסיר תודה אם אפשרות זו מופעלת.',

	'STEPR'								=> ' - בוצע, שלב %s',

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
	'THANKS_NOTICE_ON'					=> 'התראות זמינות',
	'THANKS_NOTICE_ON_EXPLAIN'			=> 'אם האפשרות מופעלת, התראות זמינות והמשתמש יכול להגדיר את ההתראה דרך הפרופיל שלו.',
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
	'THANKS_PROFILELIST_VIEW'			=> 'רשימת התודות בפרופיל המשתמש',
	'THANKS_PROFILELIST_VIEW_EXPLAIN'	=> 'אם האפשרות מופעלת, תוצג רשימה מלאה של תודות, הכוללת את מספר התודות וההודעות שבהן הודה המשתמש.',
	'THANKS_REFRESH'					=> 'עדכן מוני תודות',
	'THANKS_REFRESH_EXPLAIN'			=> 'כאן ניתן לעדכן את מוני התודות לאחר מחיקה המונית של הודעות, נושאים או משתמשים, פיצול או מיזוג נושאים, הגדרה או הסרה של הודעה גלובלית, הפעלה או השבתה של האפשרות ”רק עבור ההודעה הראשונה בנושא”, שינוי בעלי הודעות וכדומה. פעולה זו עשויה להימשך זמן מה.<br /><strong>חשוב: לצורך פעולה תקינה, פונקציית רענון המונים מחייבת MySQL מגרסה 4.1 ומעלה!<br />שימו לב!<br /> - הרענון ימחק את כל התודות על הודעות של אורחים!<br /> - הרענון ימחק את כל התודות על הודעות גלובליות אם האפשרות ”תודה בהודעות גלובליות” כבויה!<br /> - הרענון ימחק את כל התודות על כל ההודעות למעט ההודעה הראשונה בנושא אם האפשרות ”רק עבור ההודעה הראשונה בנושא” מופעלת!</strong>',
	'THANKS_REFRESH_MSG'				=> 'פעולה זו עשויה להימשך מספר דקות. כל רשומות התודות השגויות יימחקו! <br /> הפעולה אינה הפיכה!',
	'THANKS_REFRESHED_MSG'				=> 'המונים עודכנו',
	'THANKS_REPUT_GRAPHIC'				=> 'תצוגה גרפית של הדירוג',
	'THANKS_REPUT_GRAPHIC_EXPLAIN'		=> 'אם האפשרות מופעלת, ערך הדירוג יוצג באופן גרפי, תוך שימוש בתמונות שלהלן.',
	'THANKS_REPUT_HEIGHT'				=> 'גובה גרפיקה',
	'THANKS_REPUT_HEIGHT_EXPLAIN'		=> 'ציין את גובה המחוון לדירוג בפיקסלים. <br /> <strong> שים לב! לצורך תצוגה תקינה יש לציין גובה השווה לגובה התמונה שלהלן! </strong>',
	'THANKS_REPUT_IMAGE'				=> 'התמונה הראשית עבור המחוון',
	'THANKS_REPUT_IMAGE_DEFAULT'		=> '<strong>תצוגת גרפיקה</strong>',
	'THANKS_REPUT_IMAGE_DEFAULT_EXPLAIN' => 'כאן ניתן לראות את התמונה עצמה ואת הנתיב אליה. גודל התמונה הוא 15×15 פיקסלים. <br /> ניתן לצייר תמונות משלך לרקע ולחזית. <strong>הגובה והרוחב של התמונה צריכים להיות זהים כדי להבטיח בנייה נכונה של הסקאלה הגרפית.</strong>',
	'THANKS_REPUT_IMAGE_EXPLAIN'		=> 'הנתיב — ביחס לתיקיית השורש של phpBB — לתמונת הסקאלה הגרפית.',
	'THANKS_REPUT_IMAGE_NOEXIST'		=> 'התמונה הראשית עבור הסקאלה הגרפית לא נמצאה.',
	'THANKS_REPUT_IMAGE_BACK'			=> 'תמונת הרקע עבור המחוון',
	'THANKS_REPUT_IMAGE_BACK_EXPLAIN'	=> 'הנתיב — ביחס לתיקיית השורש של phpBB — לתמונת הרקע של הסקאלה הגרפית.',
	'THANKS_REPUT_IMAGE_BACK_NOEXIST'	=> 'תמונת הרקע עבור הסקאלה הגרפית לא נמצאה.',
	'THANKS_REPUT_LEVEL'				=> 'מספר התמונות בסקאלה גרפית',
	'THANKS_REPUT_LEVEL_EXPLAIN'		=> 'המספר המרבי של תמונות המתאים ל-100% מערך סקאלת הדירוג בגרפיקה.',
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
	'REFRESH_THANKS_CONFIRM'			=> 'האם אתה בטוח שברצונך לרענן את מוני התודות?',
	'TRUNCATE_THANKS_CONFIRM'			=> 'האם אתה בטוח שברצונך לנקות את מוני התודות?',
	'TRUNCATE_NO_THANKS'				=> 'הפעולה בוטלה',
	'ALLOW_THANKS_PM_ON'				=> 'הודע לי בהודעה פרטית אם מישהו מודה על ההודעה שלי',
	'ALLOW_THANKS_EMAIL_ON'				=> 'הודע לי בדוא"ל אם מישהו מודה על ההודעה שלי',
]);
