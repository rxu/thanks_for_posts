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
	'ACL_U_VIEWTHANKSSTATS' => 'Kann die Danksagungsstatistik sehen',
	'THANKS_STATS_ENABLE' => 'Danksagungsstatistik',
	'THANKS_STATS_ENABLE_EXPLAIN' => 'Wenn aktiviert, können registrierte Benutzer und Gäste die öffentliche Danksagungsstatistik öffnen.',
	'THANKS_STATS' => 'Danksagungsstatistik',
	'THANKS_STATS_EXPLAIN' => 'Ein öffentlicher Blick darauf, wie die Community Danke sagt.',
	'THANKS_STATS_PERIOD' => 'Zeitraum',
	'THANKS_STATS_PERIOD_7' => '7 Tage',
	'THANKS_STATS_PERIOD_30' => '30 Tage',
	'THANKS_STATS_PERIOD_90' => '90 Tage',
	'THANKS_STATS_PERIOD_365' => 'Jahr',
	'THANKS_STATS_PERIOD_ALL' => 'Gesamter Zeitraum',
	'THANKS_STATS_BASIC_NOTICE' => 'Melden Sie sich an, um die vollständige Statistik zu sehen.',
	'THANKS_STATS_BASIC_NOTICE_LOGGED' => 'Die vollständige Statistik ist für Benutzer mit der entsprechenden Berechtigung verfügbar.',
	'THANKS_STATS_TOTAL' => 'Danksagungen im Zeitraum',
	'THANKS_STATS_TOTAL_ALL' => 'Danksagungen insgesamt',
	'THANKS_STATS_GIVERS' => 'Benutzer, die sich bedankt haben',
	'THANKS_STATS_RECEIVERS' => 'Benutzer, die Danksagungen erhalten haben',
	'THANKS_STATS_PER_DAY' => 'Durchschnitt pro Tag',
	'THANKS_STATS_GROWTH' => 'zum vorherigen Zeitraum',
	'THANKS_STATS_UNKNOWN_TIME' => '%d Danksagungen ohne Datum werden in der Zeitleiste nicht angezeigt.',
	'THANKS_STATS_RHYTHM' => 'Wann die Community Danke sagt',
	'THANKS_STATS_NO_PERIOD_DATA' => 'In diesem Zeitraum gibt es keine Danksagungen.',
	'THANKS_STATS_TOP_RECEIVERS' => 'Meistbedankte',
	'THANKS_STATS_TOP_GIVERS' => 'Großzügigste',
	'THANKS_STATS_UNIQUE_THANKERS' => 'Einzigartige Danksagende',
	'THANKS_STATS_UNIQUE_AUTHORS' => 'Verschiedene Autoren',
	'THANKS_STATS_MUTUAL' => 'Gegenseitige Danksagungen',
	'THANKS_STATS_MUTUAL_RATE' => 'Anteil gegenseitiger Paare',
	'THANKS_STATS_MUTUAL_PARTNERS' => 'Gegenseitige Partner',
	'THANKS_STATS_RETURNING' => 'Wiederkehrende Leser',
	'THANKS_STATS_RETURNING_COUNT' => 'Wiederkehrend / gesamt',
	'THANKS_STATS_RETURNING_RATE' => 'Anteil',
	'THANKS_STATS_RISING' => 'Schnellst wachsend',
	'THANKS_STATS_GROWTH_CURRENT' => 'Jetzt',
	'THANKS_STATS_GROWTH_PREVIOUS' => 'Vorher',
	'THANKS_STATS_GROWTH_DELTA' => 'Änderung',
	'THANKS_STATS_NEWCOMERS' => 'Beste Neulinge',
	'THANKS_STATS_DISTRIBUTION' => 'Verteilung der erhaltenen Danksagungen',
	'THANKS_STATS_MEDIAN' => 'Median',
	'THANKS_STATS_P90' => '90. Perzentil',
	'THANKS_STATS_TOP10' => 'Anteil der oberen 10%',
	'THANKS_STATS_AVERAGE' => 'Durchschnitt pro Benutzer',
	'THANKS_STATS_BUCKET_1' => '1',
	'THANKS_STATS_BUCKET_2_5' => '2–5',
	'THANKS_STATS_BUCKET_6_10' => '6–10',
	'THANKS_STATS_BUCKET_11_25' => '11–25',
	'THANKS_STATS_BUCKET_26_50' => '26–50',
	'THANKS_STATS_BUCKET_51_100' => '51–100',
	'THANKS_STATS_BUCKET_100_PLUS' => '100+',
	'THANKS_STATS_CLUB_100' => '100+ Danksagungen',
	'THANKS_STATS_CLUB_500' => '500+ Danksagungen',
	'THANKS_STATS_CLUB_1000' => '1000+ Danksagungen',
	'THANKS_STATS_RECORDS' => 'Rekorde des Zeitraums',
	'THANKS_STATS_BEST_DAY' => 'Aktivster Tag',
	'THANKS_STATS_BEST_HOUR' => 'Aktivste Stunde',
	'THANKS_STATS_BEST_POST' => 'Beitrag des Zeitraums',
	'THANKS_STATS_BEST_TOPIC' => 'Thema des Zeitraums',
	'THANKS_STATS_FIRST_THANKS' => 'Erste Danksagung',
	'THANKS_STATS_LAST_THANKS' => 'Letzte Danksagung',
	'THANKS_STATS_FORUMS' => 'Danksagungen nach Forum',
	'THANKS_STATS_FORUM_COUNT' => 'Danksagungen',
	'THANKS_STATS_GIVERS_SHORT' => 'Danksagende',
	'THANKS_STATS_RECEIVERS_SHORT' => 'Empfänger',
	'THANKS_STATS_FORUM_SHARE' => 'Anteil',
	'THANKS_STATS_UNKNOWN_FORUM' => 'Unbekanntes Forum',
	'THANKS_STATS_PERSONAL' => 'Mein Beitrag',
	'THANKS_STATS_MY_PERIOD' => 'Im Zeitraum (erhalten / gegeben)',
	'THANKS_STATS_MY_TOTAL' => 'Insgesamt (erhalten / gegeben)',
	'THANKS_STATS_MY_RANK' => 'Meine Platzierung',
	'THANKS_STATS_MY_PERCENTILE' => 'Perzentil',
	'THANKS_STATS_MY_MUTUAL' => 'Gegenseitige Partner',
	'THANKS_STATS_MY_STREAK' => 'Beste Serie (Tage)',
	'THANKS_STATS_MY_TOP_POST' => 'Mein bester Beitrag',
	'THANKS_STATS_MY_TOP_FORUM' => 'Mein Lieblingsforum',
	'THANKS_STATS_MY_TOP_GIVER' => 'Bedankt sich am häufigsten bei mir',
	'THANKS_STATS_MY_TOP_AUTHOR' => 'Ich bedanke mich am häufigsten bei',
	'THANKS_STATS_NO_DATA' => 'Noch keine Danksagungen.',
	'THANKS_STATS_DISABLED' => 'Die Danksagungsstatistik ist deaktiviert.',
]);
