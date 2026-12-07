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
	'ACL_U_VIEWTHANKSSTATS' => 'Saab vaadata tänude statistikat',
	'THANKS_STATS_ENABLE' => 'Tänude statistika',
	'THANKS_STATS_ENABLE_EXPLAIN' => 'Kui see on lubatud, saavad registreeritud kasutajad ja külalised avada avaliku tänude statistika lehe.',
	'THANKS_STATS' => 'Tänude statistika',
	'THANKS_STATS_EXPLAIN' => 'Avalik ülevaade sellest, kuidas kogukond tänab.',
	'THANKS_STATS_PERIOD' => 'Periood',
	'THANKS_STATS_PERIOD_7' => '7 päeva',
	'THANKS_STATS_PERIOD_30' => '30 päeva',
	'THANKS_STATS_PERIOD_90' => '90 päeva',
	'THANKS_STATS_PERIOD_365' => 'Aasta',
	'THANKS_STATS_PERIOD_ALL' => 'Kogu aeg',
	'THANKS_STATS_BASIC_NOTICE' => 'Täieliku statistika nägemiseks logige sisse.',
	'THANKS_STATS_BASIC_NOTICE_LOGGED' => 'Täielik statistika on saadaval vastava õigusega kasutajatele.',
	'THANKS_STATS_TOTAL' => 'Tänud perioodil',
	'THANKS_STATS_TOTAL_ALL' => 'Tänud kokku',
	'THANKS_STATS_GIVERS' => 'Kasutajad, kes tänasid',
	'THANKS_STATS_RECEIVERS' => 'Kasutajad, kes said tänu',
	'THANKS_STATS_PER_DAY' => 'Keskmiselt päevas',
	'THANKS_STATS_GROWTH' => 'võrreldes eelmise perioodiga',
	'THANKS_STATS_UNKNOWN_TIME' => '%d tänu ilma kuupäevata ei kuvata ajajoonel.',
	'THANKS_STATS_RHYTHM' => 'Millal kogukond tänab',
	'THANKS_STATS_NO_PERIOD_DATA' => 'Sellel perioodil tänusid ei ole.',
	'THANKS_STATS_TOP_RECEIVERS' => 'Kõige tänatumad',
	'THANKS_STATS_TOP_GIVERS' => 'Kõige heldemad',
	'THANKS_STATS_UNIQUE_THANKERS' => 'Unikaalsed tänajad',
	'THANKS_STATS_UNIQUE_AUTHORS' => 'Erinevad autorid',
	'THANKS_STATS_MUTUAL' => 'Vastastikused tänud',
	'THANKS_STATS_MUTUAL_RATE' => 'Vastastikuste paaride osakaal',
	'THANKS_STATS_MUTUAL_PARTNERS' => 'Vastastikused partnerid',
	'THANKS_STATS_RETURNING' => 'Naasvad lugejad',
	'THANKS_STATS_RETURNING_COUNT' => 'Naasvad / kokku',
	'THANKS_STATS_RETURNING_RATE' => 'Osakaal',
	'THANKS_STATS_RISING' => 'Kiireimini kasvavad',
	'THANKS_STATS_GROWTH_CURRENT' => 'Praegu',
	'THANKS_STATS_GROWTH_PREVIOUS' => 'Varem',
	'THANKS_STATS_GROWTH_DELTA' => 'Muutus',
	'THANKS_STATS_NEWCOMERS' => 'Parimad uustulnukad',
	'THANKS_STATS_DISTRIBUTION' => 'Saadud tänude jaotus',
	'THANKS_STATS_MEDIAN' => 'Mediaan',
	'THANKS_STATS_P90' => '90. protsentiil',
	'THANKS_STATS_TOP10' => 'Ülemise 10% osakaal',
	'THANKS_STATS_AVERAGE' => 'Keskmiselt kasutaja kohta',
	'THANKS_STATS_BUCKET_1' => '1',
	'THANKS_STATS_BUCKET_2_5' => '2–5',
	'THANKS_STATS_BUCKET_6_10' => '6–10',
	'THANKS_STATS_BUCKET_11_25' => '11–25',
	'THANKS_STATS_BUCKET_26_50' => '26–50',
	'THANKS_STATS_BUCKET_51_100' => '51–100',
	'THANKS_STATS_BUCKET_100_PLUS' => '100+',
	'THANKS_STATS_CLUB_100' => '100+ tänu',
	'THANKS_STATS_CLUB_500' => '500+ tänu',
	'THANKS_STATS_CLUB_1000' => '1000+ tänu',
	'THANKS_STATS_RECORDS' => 'Perioodi rekordid',
	'THANKS_STATS_BEST_DAY' => 'Kõige aktiivsem päev',
	'THANKS_STATS_BEST_HOUR' => 'Kõige aktiivsem tund',
	'THANKS_STATS_BEST_POST' => 'Perioodi postitus',
	'THANKS_STATS_BEST_TOPIC' => 'Perioodi teema',
	'THANKS_STATS_FIRST_THANKS' => 'Esimene tänu',
	'THANKS_STATS_LAST_THANKS' => 'Viimane tänu',
	'THANKS_STATS_FORUMS' => 'Tänud foorumite kaupa',
	'THANKS_STATS_FORUM_COUNT' => 'Tänusid',
	'THANKS_STATS_GIVERS_SHORT' => 'Tänajad',
	'THANKS_STATS_RECEIVERS_SHORT' => 'Saajad',
	'THANKS_STATS_FORUM_SHARE' => 'Osakaal',
	'THANKS_STATS_UNKNOWN_FORUM' => 'Tundmatu foorum',
	'THANKS_STATS_PERSONAL' => 'Minu panus',
	'THANKS_STATS_MY_PERIOD' => 'Perioodil (saadud / antud)',
	'THANKS_STATS_MY_TOTAL' => 'Kokku (saadud / antud)',
	'THANKS_STATS_MY_RANK' => 'Minu koht',
	'THANKS_STATS_MY_PERCENTILE' => 'Protsentiil',
	'THANKS_STATS_MY_MUTUAL' => 'Vastastikused partnerid',
	'THANKS_STATS_MY_STREAK' => 'Parim seeria (päevades)',
	'THANKS_STATS_MY_TOP_POST' => 'Minu parim postitus',
	'THANKS_STATS_MY_TOP_FORUM' => 'Minu lemmikfoorum',
	'THANKS_STATS_MY_TOP_GIVER' => 'Kõige sagedamini tänab mind',
	'THANKS_STATS_MY_TOP_AUTHOR' => 'Tänan kõige sagedamini',
	'THANKS_STATS_NO_DATA' => 'Tänusid veel ei ole.',
	'THANKS_STATS_DISABLED' => 'Tänude statistika on välja lülitatud.',
]);
