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
	'ACL_U_VIEWTHANKSSTATS'			=> 'Может просматривать статистику благодарностей',

	'THANKS_STATS_ENABLE'			=> 'Статистика благодарностей',
	'THANKS_STATS_ENABLE_EXPLAIN'	=> 'Если включено, зарегистрированные пользователи и гости смогут открывать публичную страницу статистики благодарностей.',

	'THANKS_STATS'					=> 'Статистика благодарностей',
	'THANKS_STATS_EXPLAIN'			=> 'Публичный взгляд на то, как сообщество говорит спасибо.',
	'THANKS_STATS_PERIOD'			=> 'Период',
	'THANKS_STATS_PERIOD_7'			=> '7 дней',
	'THANKS_STATS_PERIOD_30'		=> '30 дней',
	'THANKS_STATS_PERIOD_90'		=> '90 дней',
	'THANKS_STATS_PERIOD_365'		=> 'Год',
	'THANKS_STATS_PERIOD_ALL'		=> 'Всё время',
	'THANKS_STATS_BASIC_NOTICE'		=> 'Войдите, чтобы увидеть полную статистику.',
	'THANKS_STATS_BASIC_NOTICE_LOGGED'	=> 'Полная статистика доступна пользователям с соответствующим правом.',
	'THANKS_STATS_TOTAL'			=> 'Благодарностей за период',
	'THANKS_STATS_TOTAL_ALL'		=> 'Благодарностей за всё время',
	'THANKS_STATS_GIVERS'			=> 'Поблагодарили',
	'THANKS_STATS_RECEIVERS'		=> 'Получили благодарности',
	'THANKS_STATS_PER_DAY'			=> 'В среднем в день',
	'THANKS_STATS_GROWTH'			=> 'к прошлому периоду',
	'THANKS_STATS_UNKNOWN_TIME'		=> '%d благодарностей без даты не показаны на графике.',
	'THANKS_STATS_RHYTHM'			=> 'Когда сообщество благодарит',
	'THANKS_STATS_NO_PERIOD_DATA'	=> 'За этот период благодарностей нет.',
	'THANKS_STATS_TOP_RECEIVERS'	=> 'Самые благодаримые',
	'THANKS_STATS_TOP_GIVERS'		=> 'Самые благодарные',
	'THANKS_STATS_UNIQUE_THANKERS'	=> 'Уникальных поблагодаривших',
	'THANKS_STATS_UNIQUE_AUTHORS'	=> 'Разных авторов',
	'THANKS_STATS_MUTUAL'			=> 'Взаимные благодарности',
	'THANKS_STATS_MUTUAL_RATE'		=> 'Доля взаимных пар',
	'THANKS_STATS_MUTUAL_PARTNERS'	=> 'Взаимных партнёров',
	'THANKS_STATS_RETURNING'		=> 'Возвращающиеся читатели',
	'THANKS_STATS_RETURNING_COUNT'	=> 'Повторных / всего',
	'THANKS_STATS_RETURNING_RATE'	=> 'Доля',
	'THANKS_STATS_RISING'			=> 'Самые быстрорастущие',
	'THANKS_STATS_GROWTH_CURRENT'	=> 'Сейчас',
	'THANKS_STATS_GROWTH_PREVIOUS'	=> 'Раньше',
	'THANKS_STATS_GROWTH_DELTA'		=> 'Изменение',
	'THANKS_STATS_NEWCOMERS'		=> 'Лучшие новички',
	'THANKS_STATS_DISTRIBUTION'		=> 'Распределение полученных благодарностей',
	'THANKS_STATS_MEDIAN'			=> 'Медиана',
	'THANKS_STATS_P90'				=> '90-й перцентиль',
	'THANKS_STATS_TOP10'			=> 'Доля топ-10%',
	'THANKS_STATS_AVERAGE'			=> 'В среднем на пользователя',
	'THANKS_STATS_BUCKET_1'			=> '1',
	'THANKS_STATS_BUCKET_2_5'		=> '2–5',
	'THANKS_STATS_BUCKET_6_10'		=> '6–10',
	'THANKS_STATS_BUCKET_11_25'		=> '11–25',
	'THANKS_STATS_BUCKET_26_50'		=> '26–50',
	'THANKS_STATS_BUCKET_51_100'	=> '51–100',
	'THANKS_STATS_BUCKET_100_PLUS'	=> '100+',
	'THANKS_STATS_CLUB_100'			=> '100+ благодарностей',
	'THANKS_STATS_CLUB_500'			=> '500+ благодарностей',
	'THANKS_STATS_CLUB_1000'		=> '1000+ благодарностей',
	'THANKS_STATS_RECORDS'			=> 'Рекорды периода',
	'THANKS_STATS_BEST_DAY'			=> 'Самый активный день',
	'THANKS_STATS_BEST_HOUR'		=> 'Самый активный час',
	'THANKS_STATS_BEST_POST'		=> 'Сообщение периода',
	'THANKS_STATS_BEST_TOPIC'		=> 'Тема периода',
	'THANKS_STATS_FIRST_THANKS'		=> 'Первая благодарность',
	'THANKS_STATS_LAST_THANKS'		=> 'Последняя благодарность',
	'THANKS_STATS_FORUMS'			=> 'Благодарности по форумам',
	'THANKS_STATS_FORUM_COUNT'		=> 'Благодарностей',
	'THANKS_STATS_GIVERS_SHORT'		=> 'Благодарили',
	'THANKS_STATS_RECEIVERS_SHORT'	=> 'Получали',
	'THANKS_STATS_FORUM_SHARE'		=> 'Доля',
	'THANKS_STATS_UNKNOWN_FORUM'	=> 'Неизвестный форум',
	'THANKS_STATS_PERSONAL'			=> 'Мой вклад',
	'THANKS_STATS_MY_PERIOD'		=> 'За период (получено / выдано)',
	'THANKS_STATS_MY_TOTAL'			=> 'За всё время (получено / выдано)',
	'THANKS_STATS_MY_RANK'			=> 'Моё место',
	'THANKS_STATS_MY_PERCENTILE'	=> 'Перцентиль',
	'THANKS_STATS_MY_MUTUAL'		=> 'Взаимных партнёров',
	'THANKS_STATS_MY_STREAK'		=> 'Лучшая серия (дней)',
	'THANKS_STATS_MY_TOP_POST'		=> 'Моё лучшее сообщение',
	'THANKS_STATS_MY_TOP_FORUM'		=> 'Мой любимый форум',
	'THANKS_STATS_MY_TOP_GIVER'		=> 'Чаще всех благодарит меня',
	'THANKS_STATS_MY_TOP_AUTHOR'	=> 'Я чаще всех благодарю',
	'THANKS_STATS_NO_DATA'			=> 'Благодарностей пока нет.',
	'THANKS_STATS_DISABLED'			=> 'Статистика благодарностей отключена.',
]);
