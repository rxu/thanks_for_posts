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
	'ACL_U_VIEWTHANKSSTATS'			=> 'Can view thanks statistics',

	'THANKS_STATS_ENABLE'			=> 'Thanks statistics',
	'THANKS_STATS_ENABLE_EXPLAIN'	=> 'If enabled, registered users and guests can open the public thanks statistics page.',

	'THANKS_STATS'					=> 'Thanks statistics',
	'THANKS_STATS_EXPLAIN'			=> 'A public look at how the community says thanks.',
	'THANKS_STATS_PERIOD'			=> 'Period',
	'THANKS_STATS_PERIOD_7'			=> '7 days',
	'THANKS_STATS_PERIOD_30'		=> '30 days',
	'THANKS_STATS_PERIOD_90'		=> '90 days',
	'THANKS_STATS_PERIOD_365'		=> 'Year',
	'THANKS_STATS_PERIOD_ALL'		=> 'All time',
	'THANKS_STATS_BASIC_NOTICE'		=> 'Sign in to see the full statistics.',
	'THANKS_STATS_BASIC_NOTICE_LOGGED'	=> 'Full statistics are available to users with the appropriate permission.',
	'THANKS_STATS_TOTAL'			=> 'Thanks for the period',
	'THANKS_STATS_TOTAL_ALL'		=> 'Thanks all time',
	'THANKS_STATS_GIVERS'			=> 'Users who thanked',
	'THANKS_STATS_RECEIVERS'		=> 'Users who received thanks',
	'THANKS_STATS_PER_DAY'			=> 'Average per day',
	'THANKS_STATS_GROWTH'			=> 'vs previous period',
	'THANKS_STATS_UNKNOWN_TIME'		=> '%d thanks without a date are not shown in the timeline.',
	'THANKS_STATS_RHYTHM'			=> 'When the community thanks',
	'THANKS_STATS_NO_PERIOD_DATA'	=> 'No thanks in this period.',
	'THANKS_STATS_TOP_RECEIVERS'	=> 'Most thanked',
	'THANKS_STATS_TOP_GIVERS'		=> 'Most generous',
	'THANKS_STATS_UNIQUE_THANKERS'	=> 'Unique thankers',
	'THANKS_STATS_UNIQUE_AUTHORS'	=> 'Different authors',
	'THANKS_STATS_MUTUAL'			=> 'Mutual thanks',
	'THANKS_STATS_MUTUAL_RATE'		=> 'Share of mutual pairs',
	'THANKS_STATS_MUTUAL_PARTNERS'	=> 'Mutual partners',
	'THANKS_STATS_RETURNING'		=> 'Returning readers',
	'THANKS_STATS_RETURNING_COUNT'	=> 'Returning / total',
	'THANKS_STATS_RETURNING_RATE'	=> 'Share',
	'THANKS_STATS_RISING'			=> 'Fastest growing',
	'THANKS_STATS_GROWTH_CURRENT'	=> 'Now',
	'THANKS_STATS_GROWTH_PREVIOUS'	=> 'Before',
	'THANKS_STATS_GROWTH_DELTA'		=> 'Change',
	'THANKS_STATS_NEWCOMERS'		=> 'Best newcomers',
	'THANKS_STATS_DISTRIBUTION'		=> 'Distribution of received thanks',
	'THANKS_STATS_MEDIAN'			=> 'Median',
	'THANKS_STATS_P90'				=> '90th percentile',
	'THANKS_STATS_TOP10'			=> 'Top 10% share',
	'THANKS_STATS_AVERAGE'			=> 'Average per user',
	'THANKS_STATS_BUCKET_1'			=> '1',
	'THANKS_STATS_BUCKET_2_5'		=> '2–5',
	'THANKS_STATS_BUCKET_6_10'		=> '6–10',
	'THANKS_STATS_BUCKET_11_25'		=> '11–25',
	'THANKS_STATS_BUCKET_26_50'		=> '26–50',
	'THANKS_STATS_BUCKET_51_100'	=> '51–100',
	'THANKS_STATS_BUCKET_100_PLUS'	=> '100+',
	'THANKS_STATS_CLUB_100'			=> '100+ thanks',
	'THANKS_STATS_CLUB_500'			=> '500+ thanks',
	'THANKS_STATS_CLUB_1000'		=> '1000+ thanks',
	'THANKS_STATS_RECORDS'			=> 'Records of the period',
	'THANKS_STATS_BEST_DAY'			=> 'Most active day',
	'THANKS_STATS_BEST_HOUR'		=> 'Most active hour',
	'THANKS_STATS_BEST_POST'		=> 'Post of the period',
	'THANKS_STATS_BEST_TOPIC'		=> 'Topic of the period',
	'THANKS_STATS_FIRST_THANKS'		=> 'First thanks',
	'THANKS_STATS_LAST_THANKS'		=> 'Last thanks',
	'THANKS_STATS_FORUMS'			=> 'Thanks by forum',
	'THANKS_STATS_FORUM_COUNT'		=> 'Thanks',
	'THANKS_STATS_GIVERS_SHORT'		=> 'Givers',
	'THANKS_STATS_RECEIVERS_SHORT'	=> 'Receivers',
	'THANKS_STATS_FORUM_SHARE'		=> 'Share',
	'THANKS_STATS_UNKNOWN_FORUM'	=> 'Unknown forum',
	'THANKS_STATS_PERSONAL'			=> 'My contribution',
	'THANKS_STATS_MY_PERIOD'		=> 'For the period (received / given)',
	'THANKS_STATS_MY_TOTAL'			=> 'All time (received / given)',
	'THANKS_STATS_MY_RANK'			=> 'My place',
	'THANKS_STATS_MY_PERCENTILE'	=> 'Percentile',
	'THANKS_STATS_MY_MUTUAL'		=> 'Mutual partners',
	'THANKS_STATS_MY_STREAK'		=> 'Best streak (days)',
	'THANKS_STATS_MY_TOP_POST'		=> 'My best post',
	'THANKS_STATS_MY_TOP_FORUM'		=> 'My favourite forum',
	'THANKS_STATS_MY_TOP_GIVER'		=> 'Most often thanks me',
	'THANKS_STATS_MY_TOP_AUTHOR'	=> 'I thank most often',
	'THANKS_STATS_NO_DATA'			=> 'No thanks yet.',
	'THANKS_STATS_DISABLED'			=> 'Thanks statistics are disabled.',
]);
