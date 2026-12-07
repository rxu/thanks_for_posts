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

$lang = array_merge($lang, [
	'ACL_U_VIEWTHANKSSTATS' => 'יכול לצפות בסטטיסטיקת תודות',
	'THANKS_STATS_ENABLE' => 'סטטיסטיקת תודות',
	'THANKS_STATS_ENABLE_EXPLAIN' => 'אם מופעל, משתמשים רשומים ואורחים יכולים לפתוח את עמוד סטטיסטיקת התודות הציבורי.',
	'THANKS_STATS' => 'סטטיסטיקת תודות',
	'THANKS_STATS_EXPLAIN' => 'מבט ציבורי על האופן שבו הקהילה מודה.',
	'THANKS_STATS_PERIOD' => 'תקופה',
	'THANKS_STATS_PERIOD_7' => '7 ימים',
	'THANKS_STATS_PERIOD_30' => '30 ימים',
	'THANKS_STATS_PERIOD_90' => '90 ימים',
	'THANKS_STATS_PERIOD_365' => 'שנה',
	'THANKS_STATS_PERIOD_ALL' => 'כל הזמן',
	'THANKS_STATS_BASIC_NOTICE' => 'התחברו כדי לראות את הסטטיסטיקה המלאה.',
	'THANKS_STATS_BASIC_NOTICE_LOGGED' => 'הסטטיסטיקה המלאה זמינה למשתמשים עם ההרשאה המתאימה.',
	'THANKS_STATS_TOTAL' => 'תודות בתקופה',
	'THANKS_STATS_TOTAL_ALL' => 'תודות בכל הזמנים',
	'THANKS_STATS_GIVERS' => 'משתמשים שהודו',
	'THANKS_STATS_RECEIVERS' => 'משתמשים שקיבלו תודות',
	'THANKS_STATS_PER_DAY' => 'ממוצע ליום',
	'THANKS_STATS_GROWTH' => 'בהשוואה לתקופה הקודמת',
	'THANKS_STATS_UNKNOWN_TIME' => '%d תודות ללא תאריך אינן מוצגות בציר הזמן.',
	'THANKS_STATS_RHYTHM' => 'מתי הקהילה מודה',
	'THANKS_STATS_NO_PERIOD_DATA' => 'אין תודות בתקופה זו.',
	'THANKS_STATS_TOP_RECEIVERS' => 'המקבלים המובילים',
	'THANKS_STATS_TOP_GIVERS' => 'הנותנים המובילים',
	'THANKS_STATS_UNIQUE_THANKERS' => 'מודים ייחודיים',
	'THANKS_STATS_UNIQUE_AUTHORS' => 'מחברים שונים',
	'THANKS_STATS_MUTUAL' => 'תודות הדדיות',
	'THANKS_STATS_MUTUAL_RATE' => 'שיעור הזוגות ההדדיים',
	'THANKS_STATS_MUTUAL_PARTNERS' => 'שותפים הדדיים',
	'THANKS_STATS_RETURNING' => 'קוראים חוזרים',
	'THANKS_STATS_RETURNING_COUNT' => 'חוזרים / סה"כ',
	'THANKS_STATS_RETURNING_RATE' => 'שיעור',
	'THANKS_STATS_RISING' => 'הצומחים הכי מהר',
	'THANKS_STATS_GROWTH_CURRENT' => 'עכשיו',
	'THANKS_STATS_GROWTH_PREVIOUS' => 'קודם',
	'THANKS_STATS_GROWTH_DELTA' => 'שינוי',
	'THANKS_STATS_NEWCOMERS' => 'המצטרפים הטובים ביותר',
	'THANKS_STATS_DISTRIBUTION' => 'התפלגות התודות שהתקבלו',
	'THANKS_STATS_MEDIAN' => 'חציון',
	'THANKS_STATS_P90' => 'אחוזון 90',
	'THANKS_STATS_TOP10' => 'חלק 10% המובילים',
	'THANKS_STATS_AVERAGE' => 'ממוצע למשתמש',
	'THANKS_STATS_BUCKET_1' => '1',
	'THANKS_STATS_BUCKET_2_5' => '2–5',
	'THANKS_STATS_BUCKET_6_10' => '6–10',
	'THANKS_STATS_BUCKET_11_25' => '11–25',
	'THANKS_STATS_BUCKET_26_50' => '26–50',
	'THANKS_STATS_BUCKET_51_100' => '51–100',
	'THANKS_STATS_BUCKET_100_PLUS' => '100+',
	'THANKS_STATS_CLUB_100' => '100+ תודות',
	'THANKS_STATS_CLUB_500' => '500+ תודות',
	'THANKS_STATS_CLUB_1000' => '1000+ תודות',
	'THANKS_STATS_RECORDS' => 'שיאי התקופה',
	'THANKS_STATS_BEST_DAY' => 'היום הפעיל ביותר',
	'THANKS_STATS_BEST_HOUR' => 'השעה הפעילה ביותר',
	'THANKS_STATS_BEST_POST' => 'ההודעה של התקופה',
	'THANKS_STATS_BEST_TOPIC' => 'הנושא של התקופה',
	'THANKS_STATS_FIRST_THANKS' => 'התודה הראשונה',
	'THANKS_STATS_LAST_THANKS' => 'התודה האחרונה',
	'THANKS_STATS_FORUMS' => 'תודות לפי פורום',
	'THANKS_STATS_FORUM_COUNT' => 'תודות',
	'THANKS_STATS_GIVERS_SHORT' => 'נתנו',
	'THANKS_STATS_RECEIVERS_SHORT' => 'קיבלו',
	'THANKS_STATS_FORUM_SHARE' => 'שיעור',
	'THANKS_STATS_UNKNOWN_FORUM' => 'פורום לא ידוע',
	'THANKS_STATS_PERSONAL' => 'התרומה שלי',
	'THANKS_STATS_MY_PERIOD' => 'בתקופה (התקבלו / ניתנו)',
	'THANKS_STATS_MY_TOTAL' => 'בכל הזמנים (התקבלו / ניתנו)',
	'THANKS_STATS_MY_RANK' => 'המיקום שלי',
	'THANKS_STATS_MY_PERCENTILE' => 'אחוזון',
	'THANKS_STATS_MY_MUTUAL' => 'שותפים הדדיים',
	'THANKS_STATS_MY_STREAK' => 'הרצף הטוב ביותר (ימים)',
	'THANKS_STATS_MY_TOP_POST' => 'ההודעה הטובה שלי',
	'THANKS_STATS_MY_TOP_FORUM' => 'הפורום האהוב עליי',
	'THANKS_STATS_MY_TOP_GIVER' => 'מי שהכי הרבה הודה לי',
	'THANKS_STATS_MY_TOP_AUTHOR' => 'למי שאני הכי הרבה מודה',
	'THANKS_STATS_NO_DATA' => 'עדיין אין תודות.',
	'THANKS_STATS_DISABLED' => 'סטטיסטיקת התודות מושבתת.',
]);
