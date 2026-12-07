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
	'ACL_U_VIEWTHANKSSTATS' => 'Peut voir les statistiques des remerciements',
	'THANKS_STATS_ENABLE' => 'Statistiques des remerciements',
	'THANKS_STATS_ENABLE_EXPLAIN' => 'Si activé, les utilisateurs inscrits et les invités peuvent ouvrir la page publique des statistiques des remerciements.',
	'THANKS_STATS' => 'Statistiques des remerciements',
	'THANKS_STATS_EXPLAIN' => 'Un aperçu public de la manière dont la communauté remercie.',
	'THANKS_STATS_PERIOD' => 'Période',
	'THANKS_STATS_PERIOD_7' => '7 jours',
	'THANKS_STATS_PERIOD_30' => '30 jours',
	'THANKS_STATS_PERIOD_90' => '90 jours',
	'THANKS_STATS_PERIOD_365' => 'Année',
	'THANKS_STATS_PERIOD_ALL' => 'Tout le temps',
	'THANKS_STATS_BASIC_NOTICE' => 'Connectez-vous pour voir les statistiques complètes.',
	'THANKS_STATS_BASIC_NOTICE_LOGGED' => 'Les statistiques complètes sont disponibles pour les utilisateurs disposant de l\'autorisation appropriée.',
	'THANKS_STATS_TOTAL' => 'Remerciements de la période',
	'THANKS_STATS_TOTAL_ALL' => 'Remerciements depuis toujours',
	'THANKS_STATS_GIVERS' => 'Utilisateurs ayant remercié',
	'THANKS_STATS_RECEIVERS' => 'Utilisateurs ayant reçu des remerciements',
	'THANKS_STATS_PER_DAY' => 'Moyenne par jour',
	'THANKS_STATS_GROWTH' => 'par rapport à la période précédente',
	'THANKS_STATS_UNKNOWN_TIME' => '%d remerciements sans date ne sont pas affichés dans la chronologie.',
	'THANKS_STATS_RHYTHM' => 'Quand la communauté remercie',
	'THANKS_STATS_NO_PERIOD_DATA' => 'Aucun remerciement sur cette période.',
	'THANKS_STATS_TOP_RECEIVERS' => 'Les plus remerciés',
	'THANKS_STATS_TOP_GIVERS' => 'Les plus généreux',
	'THANKS_STATS_UNIQUE_THANKERS' => 'Personnes ayant remercié',
	'THANKS_STATS_UNIQUE_AUTHORS' => 'Auteurs différents',
	'THANKS_STATS_MUTUAL' => 'Remerciements mutuels',
	'THANKS_STATS_MUTUAL_RATE' => 'Part des paires mutuelles',
	'THANKS_STATS_MUTUAL_PARTNERS' => 'Partenaires mutuels',
	'THANKS_STATS_RETURNING' => 'Lecteurs fidèles',
	'THANKS_STATS_RETURNING_COUNT' => 'Fidèles / total',
	'THANKS_STATS_RETURNING_RATE' => 'Part',
	'THANKS_STATS_RISING' => 'Croissance la plus rapide',
	'THANKS_STATS_GROWTH_CURRENT' => 'Maintenant',
	'THANKS_STATS_GROWTH_PREVIOUS' => 'Avant',
	'THANKS_STATS_GROWTH_DELTA' => 'Variation',
	'THANKS_STATS_NEWCOMERS' => 'Meilleurs nouveaux',
	'THANKS_STATS_DISTRIBUTION' => 'Répartition des remerciements reçus',
	'THANKS_STATS_MEDIAN' => 'Médiane',
	'THANKS_STATS_P90' => '90e percentile',
	'THANKS_STATS_TOP10' => 'Part du top 10%',
	'THANKS_STATS_AVERAGE' => 'Moyenne par utilisateur',
	'THANKS_STATS_BUCKET_1' => '1',
	'THANKS_STATS_BUCKET_2_5' => '2–5',
	'THANKS_STATS_BUCKET_6_10' => '6–10',
	'THANKS_STATS_BUCKET_11_25' => '11–25',
	'THANKS_STATS_BUCKET_26_50' => '26–50',
	'THANKS_STATS_BUCKET_51_100' => '51–100',
	'THANKS_STATS_BUCKET_100_PLUS' => '100+',
	'THANKS_STATS_CLUB_100' => '100+ remerciements',
	'THANKS_STATS_CLUB_500' => '500+ remerciements',
	'THANKS_STATS_CLUB_1000' => '1000+ remerciements',
	'THANKS_STATS_RECORDS' => 'Records de la période',
	'THANKS_STATS_BEST_DAY' => 'Jour le plus actif',
	'THANKS_STATS_BEST_HOUR' => 'Heure la plus active',
	'THANKS_STATS_BEST_POST' => 'Message de la période',
	'THANKS_STATS_BEST_TOPIC' => 'Sujet de la période',
	'THANKS_STATS_FIRST_THANKS' => 'Premier remerciement',
	'THANKS_STATS_LAST_THANKS' => 'Dernier remerciement',
	'THANKS_STATS_FORUMS' => 'Remerciements par forum',
	'THANKS_STATS_FORUM_COUNT' => 'Remerciements',
	'THANKS_STATS_GIVERS_SHORT' => 'Ont remercié',
	'THANKS_STATS_RECEIVERS_SHORT' => 'Ont reçu',
	'THANKS_STATS_FORUM_SHARE' => 'Part',
	'THANKS_STATS_UNKNOWN_FORUM' => 'Forum inconnu',
	'THANKS_STATS_PERSONAL' => 'Ma contribution',
	'THANKS_STATS_MY_PERIOD' => 'Sur la période (reçus / donnés)',
	'THANKS_STATS_MY_TOTAL' => 'Depuis toujours (reçus / donnés)',
	'THANKS_STATS_MY_RANK' => 'Ma position',
	'THANKS_STATS_MY_PERCENTILE' => 'Percentile',
	'THANKS_STATS_MY_MUTUAL' => 'Partenaires mutuels',
	'THANKS_STATS_MY_STREAK' => 'Meilleure série (jours)',
	'THANKS_STATS_MY_TOP_POST' => 'Mon meilleur message',
	'THANKS_STATS_MY_TOP_FORUM' => 'Mon forum préféré',
	'THANKS_STATS_MY_TOP_GIVER' => 'Qui me remercie le plus souvent',
	'THANKS_STATS_MY_TOP_AUTHOR' => 'Que je remercie le plus souvent',
	'THANKS_STATS_NO_DATA' => 'Aucun remerciement pour le moment.',
	'THANKS_STATS_DISABLED' => 'Les statistiques des remerciements sont désactivées.',
]);
