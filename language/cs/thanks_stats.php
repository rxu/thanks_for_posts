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
	'ACL_U_VIEWTHANKSSTATS' => 'Může zobrazit statistiky poděkování',
	'THANKS_STATS_ENABLE' => 'Statistiky poděkování',
	'THANKS_STATS_ENABLE_EXPLAIN' => 'Pokud je povoleno, registrovaní uživatelé a hosté mohou otevřít veřejnou stránku statistik poděkování.',
	'THANKS_STATS' => 'Statistiky poděkování',
	'THANKS_STATS_EXPLAIN' => 'Veřejný pohled na to, jak komunita děkuje.',
	'THANKS_STATS_PERIOD' => 'Období',
	'THANKS_STATS_PERIOD_7' => '7 dní',
	'THANKS_STATS_PERIOD_30' => '30 dní',
	'THANKS_STATS_PERIOD_90' => '90 dní',
	'THANKS_STATS_PERIOD_365' => 'Rok',
	'THANKS_STATS_PERIOD_ALL' => 'Celou dobu',
	'THANKS_STATS_BASIC_NOTICE' => 'Přihlaste se pro zobrazení úplných statistik.',
	'THANKS_STATS_BASIC_NOTICE_LOGGED' => 'Úplné statistiky jsou dostupné uživatelům s příslušným oprávněním.',
	'THANKS_STATS_TOTAL' => 'Poděkování za období',
	'THANKS_STATS_TOTAL_ALL' => 'Poděkování za celou dobu',
	'THANKS_STATS_GIVERS' => 'Uživatelé, kteří děkovali',
	'THANKS_STATS_RECEIVERS' => 'Uživatelé, kteří obdrželi poděkování',
	'THANKS_STATS_PER_DAY' => 'Průměr za den',
	'THANKS_STATS_GROWTH' => 'oproti předchozímu období',
	'THANKS_STATS_UNKNOWN_TIME' => '%d poděkování bez data se v časové ose nezobrazuje.',
	'THANKS_STATS_RHYTHM' => 'Kdy komunita děkuje',
	'THANKS_STATS_NO_PERIOD_DATA' => 'V tomto období nejsou žádná poděkování.',
	'THANKS_STATS_TOP_RECEIVERS' => 'Nejvíce děkovaní',
	'THANKS_STATS_TOP_GIVERS' => 'Nejštědřejší',
	'THANKS_STATS_UNIQUE_THANKERS' => 'Unikátní děkující',
	'THANKS_STATS_UNIQUE_AUTHORS' => 'Různí autoři',
	'THANKS_STATS_MUTUAL' => 'Vzájemná poděkování',
	'THANKS_STATS_MUTUAL_RATE' => 'Podíl vzájemných párů',
	'THANKS_STATS_MUTUAL_PARTNERS' => 'Vzájemní partneři',
	'THANKS_STATS_RETURNING' => 'Vracející se čtenáři',
	'THANKS_STATS_RETURNING_COUNT' => 'Vracející se / celkem',
	'THANKS_STATS_RETURNING_RATE' => 'Podíl',
	'THANKS_STATS_RISING' => 'Nejrychleji rostoucí',
	'THANKS_STATS_GROWTH_CURRENT' => 'Nyní',
	'THANKS_STATS_GROWTH_PREVIOUS' => 'Dříve',
	'THANKS_STATS_GROWTH_DELTA' => 'Změna',
	'THANKS_STATS_NEWCOMERS' => 'Nejlepší nováčci',
	'THANKS_STATS_DISTRIBUTION' => 'Rozdělení obdržených poděkování',
	'THANKS_STATS_MEDIAN' => 'Medián',
	'THANKS_STATS_P90' => '90. percentil',
	'THANKS_STATS_TOP10' => 'Podíl nejlepších 10%',
	'THANKS_STATS_AVERAGE' => 'Průměr na uživatele',
	'THANKS_STATS_BUCKET_1' => '1',
	'THANKS_STATS_BUCKET_2_5' => '2–5',
	'THANKS_STATS_BUCKET_6_10' => '6–10',
	'THANKS_STATS_BUCKET_11_25' => '11–25',
	'THANKS_STATS_BUCKET_26_50' => '26–50',
	'THANKS_STATS_BUCKET_51_100' => '51–100',
	'THANKS_STATS_BUCKET_100_PLUS' => '100+',
	'THANKS_STATS_CLUB_100' => '100+ poděkování',
	'THANKS_STATS_CLUB_500' => '500+ poděkování',
	'THANKS_STATS_CLUB_1000' => '1000+ poděkování',
	'THANKS_STATS_RECORDS' => 'Rekordy období',
	'THANKS_STATS_BEST_DAY' => 'Nejaktivnější den',
	'THANKS_STATS_BEST_HOUR' => 'Nejaktivnější hodina',
	'THANKS_STATS_BEST_POST' => 'Příspěvek období',
	'THANKS_STATS_BEST_TOPIC' => 'Téma období',
	'THANKS_STATS_FIRST_THANKS' => 'První poděkování',
	'THANKS_STATS_LAST_THANKS' => 'Poslední poděkování',
	'THANKS_STATS_FORUMS' => 'Poděkování podle fóra',
	'THANKS_STATS_FORUM_COUNT' => 'Poděkování',
	'THANKS_STATS_GIVERS_SHORT' => 'Děkující',
	'THANKS_STATS_RECEIVERS_SHORT' => 'Obdrželi',
	'THANKS_STATS_FORUM_SHARE' => 'Podíl',
	'THANKS_STATS_UNKNOWN_FORUM' => 'Neznámé fórum',
	'THANKS_STATS_PERSONAL' => 'Můj příspěvek',
	'THANKS_STATS_MY_PERIOD' => 'Za období (obdrženo / dáno)',
	'THANKS_STATS_MY_TOTAL' => 'Za celou dobu (obdrženo / dáno)',
	'THANKS_STATS_MY_RANK' => 'Moje pozice',
	'THANKS_STATS_MY_PERCENTILE' => 'Percentil',
	'THANKS_STATS_MY_MUTUAL' => 'Vzájemní partneři',
	'THANKS_STATS_MY_STREAK' => 'Nejlepší série (dny)',
	'THANKS_STATS_MY_TOP_POST' => 'Můj nejlepší příspěvek',
	'THANKS_STATS_MY_TOP_FORUM' => 'Moje oblíbené fórum',
	'THANKS_STATS_MY_TOP_GIVER' => 'Nejčastěji mi děkuje',
	'THANKS_STATS_MY_TOP_AUTHOR' => 'Nejčastěji děkuji',
	'THANKS_STATS_NO_DATA' => 'Zatím žádná poděkování.',
	'THANKS_STATS_DISABLED' => 'Statistiky poděkování jsou vypnuty.',
]);
