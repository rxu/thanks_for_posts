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
	'ACP_DELTHANKS'						=> 'Удалено учтённых благодарностей',
	'ACP_POSTS'							=> 'Всего сообщений',
	'ACP_POSTSEND'						=> 'Осталось сообщений с благодарностями',
	'ACP_POSTSTHANKS'					=> 'Было сообщений с благодарностями',
	'ACP_THANKS'						=> 'Благодарности',
	'ACP_THANKS_MOD_VER'				=> 'Версия МОДа: ',
	'ACP_THANKS_TRUNCATE'				=> 'Очистка списка благодарностей',
	'ACP_ALLTHANKS'						=> 'Было учтено благодарностей',
	'ACP_THANKSEND'						=> 'Осталось учтено благодарностей',
	'ACP_THANKS_REPUT'					=> 'Опции рейтинга',
	'ACP_THANKS_REPUT_SETTINGS'			=> 'Опции рейтинга',
	'ACP_THANKS_REPUT_SETTINGS_EXPLAIN'	=> 'Здесь вы можете установить значения настроек рейтинга для сообщений, тем и форумов, основанного на системе СПАСИБО. Объект (сообщение, тема или форум), имеющий наибольшее суммарное число благодарностей, принимается за 100% рейтинга.',
	'ACP_THANKS_SETTINGS'				=> 'Опции конфигурации',
	'ACP_THANKS_SETTINGS_EXPLAIN'		=> 'Здесь вы можете установить значения настроек функций благодарностей за сообщения.',
	'ACP_THANKS_REFRESH'				=> 'Обновление счётчиков',
	'ACP_UPDATETHANKS'					=> 'Обновлено учтённых благодарностей',
	'ACP_USERSEND'						=> 'Осталось благодаривших пользователей',
	'ACP_USERSTHANKS'					=> 'Было благодаривших пользователей',

	'GRAPHIC_OPTIONS'					=> 'Параметры графики',

	'IMG_THANKPOSTS'					=> 'Поблагодарить за сообщение',
	'IMG_REMOVETHANKS'					=> 'Удалить благодарность',

	'THANKS_ICON'						=> 'Иконка благодарности',
	'THANKS_ICON_EXPLAIN'				=> 'Выберите иконку Font Awesome для кнопки благодарности.',
	'THANKS_ICON_CUSTOM'				=> 'Своя иконка',
	'THANKS_ICON_CUSTOM_EXPLAIN'		=> 'Необязательно. Укажите класс Font Awesome, если хотите использовать иконку, которой нет в списке.',
	'THANKS_ICON_CUSTOM_HINT'			=> 'Например: fa-heart',
	'THANKS_ICON_THANKED'				=> 'Иконка после благодарности',
	'THANKS_ICON_THANKED_EXPLAIN'		=> 'Необязательно. Оставьте пустым, чтобы использовать основную иконку.',
	'THANKS_ICON_THANKED_CUSTOM'		=> 'Своя иконка после благодарности',
	'THANKS_ICON_THANKED_CUSTOM_EXPLAIN'=> 'Необязательно. Укажите класс Font Awesome, если хотите использовать свою иконку для состояния «уже поблагодарил».',
	'THANKS_ICON_SAME'					=> 'Как основная иконка',
	'THANKS_ICON_COLOR'					=> 'Цвет иконки',
	'THANKS_ICON_COLOR_EXPLAIN'			=> 'Цвет иконки в формате HEX. Оставьте пустым, чтобы наследовать цвет текущего стиля.',
	'THANKS_ICON_COLOR_THANKED'			=> 'Цвет иконки после благодарности',
	'THANKS_ICON_COLOR_THANKED_EXPLAIN'	=> 'Необязательно. Оставьте пустым, чтобы использовать основной цвет иконки.',
	'THANKS_ICON_COLOR_HEX'				=> 'Только HEX, например #105289',
	'THANKS_ICON_COLOR_INVALID'			=> 'Цвет иконки должен быть указан в формате HEX: #RGB или #RRGGBB.',
	'THANKS_ICON_CLASS_INVALID'			=> 'Класс иконки должен быть классом Font Awesome, например fa-heart.',
	'THANKS_ICON_OPTIONS'				=> 'Оформление иконки благодарности',
	'THANKS_ICON_THUMBS_UP_O'			=> 'Большой палец вверх (контур)',
	'THANKS_ICON_THUMBS_UP'				=> 'Большой палец вверх',
	'THANKS_ICON_THUMBS_DOWN_O'			=> 'Большой палец вниз (контур)',
	'THANKS_ICON_THUMBS_DOWN'			=> 'Большой палец вниз',
	'THANKS_ICON_HEART_O'				=> 'Сердце (контур)',
	'THANKS_ICON_HEART'					=> 'Сердце',
	'THANKS_ICON_STAR_O'				=> 'Звезда (контур)',
	'THANKS_ICON_STAR'					=> 'Звезда',
	'THANKS_ICON_CHECK'					=> 'Галочка',
	'THANKS_ICON_CHECK_CIRCLE'			=> 'Галочка в круге',
	'THANKS_ICON_PLUS'					=> 'Плюс',
	'THANKS_ICON_PLUS_CIRCLE'			=> 'Плюс в круге',
	'THANKS_ICON_SMILE_O'				=> 'Смайлик',
	'THANKS_ICON_TROPHY'				=> 'Кубок',
	'THANKS_ICON_HAND_UP'				=> 'Поднятая рука',
	'THANKS_ICON_GIFT'					=> 'Подарок',
	'THANKS_SHOW_COUNT'					=> 'Показывать количество благодарностей',
	'THANKS_SHOW_COUNT_EXPLAIN'			=> 'Показывать число благодарностей рядом с иконкой для всех, включая гостей и автора сообщения.',

	'LOG_CONFIG_THANKS'					=> 'Обновлена конфигурация МОДа Спасибо за сообщение',
	'REFRESH'							=> 'Обновить',
	'REMOVE_THANKS'						=> 'Удаление благодарностей',
	'REMOVE_THANKS_EXPLAIN'				=> 'Если включено, пользователь может отменить выданную благодарность.',

	'STEPR'								=> ' - выполнение, шаг %s',

	'THANKS_AJAX_ENABLE'				=> 'Использовать Ajax',
	'THANKS_AJAX_ENABLE_EXPLAIN'		=> 'Если включено, отправка и удаление благодарностей будет осуществляться без перезагрузки страницы.',
	'THANKS_COUNTERS_VIEW'				=> 'Счётчики благодарностей',
	'THANKS_COUNTERS_VIEW_EXPLAIN'		=> 'Если включено, в блоке информации об авторе будет отображаться количество выданных/полученных благодарностей.',
	'THANKS_FORUM_REPUT_VIEW'			=> 'Отображение рейтинга для форумов',
	'THANKS_FORUM_REPUT_VIEW_EXPLAIN'	=> 'Если включено, в списке форумов будет отображен рейтинг форума.',
	'THANKS_GLOBAL_POST'				=> 'Благодарности в важных темах',
	'THANKS_GLOBAL_POST_EXPLAIN'		=> 'Если включено, благодарности разрешены в важных темах.',
	'THANKS_INFO_PAGE'					=> 'Информационные сообщения',
	'THANKS_INFO_PAGE_EXPLAIN'			=> 'Если включено, после выдачи/отмены благодарности выводится информационное сообщение.',
	'THANKS_NOTICE_ON'					=> 'Уведомления доступны',
	'THANKS_NOTICE_ON_EXPLAIN'			=> 'Если включено, уведомления доступны и пользователь может настраивать уведомления в личном разделе.',
	'THANKS_NUMBER'						=> 'Число благодарностей в списках профиля',
	'THANKS_NUMBER_EXPLAIN'				=> 'Максимальное число благодарностей, отображаемое в списках в профиле.<br /><strong>Внимание! Установление значения более 250 может замедлить работу конференции.</strong>',
	'THANKS_NUMBER_DIGITS'				=> 'Число десятичных разрядов для рейтинга',
	'THANKS_NUMBER_DIGITS_EXPLAIN'		=> 'Укажите число десятичных разрядов после запятой для значения рейтинга.',
	'THANKS_NUMBER_ROW_REPUT'			=> 'Число строк в топлисте для рейтинга',
	'THANKS_NUMBER_ROW_REPUT_EXPLAIN'	=> 'Укажите число строк для вывода топлиста рейтинга сообщений, тем и форумов.',
	'THANKS_NUMBER_POST'				=> 'Число благодарностей в списке в сообщении',
	'THANKS_NUMBER_POST_EXPLAIN'		=> 'Максимальное число благодарностей, отображаемое в списке в посте.<br /><strong>Внимание! Установление значения более 250 может замедлить работу конференции.</strong>',
	'THANKS_ONLY_FIRST_POST'			=> 'Благодарность только за первое сообщение в теме',
	'THANKS_ONLY_FIRST_POST_EXPLAIN'	=> 'Если включено, пользователь может объявить благодарность только за первое сообщение в теме.',
	'THANKS_POST_REPUT_VIEW'			=> 'Отображение рейтинга для сообщений',
	'THANKS_POST_REPUT_VIEW_EXPLAIN'	=> 'Если включено, при просмотре тем будет отображено значение рейтинга для сообщений.',
	'THANKS_POSTLIST_VIEW'				=> 'Список благодарностей в сообщении',
	'THANKS_POSTLIST_VIEW_EXPLAIN'		=> 'Если включено, в сообщении будет отображаться список пользователей, поблагодаривших автора за сообщение.<br />Учтите, что данная опция будет эффективна, если в форуме разрешено право благодарить за сообщения.',
	'THANKS_POST_DISPLAY_OPTIONS'		=> 'Отображение в сообщениях',
	'THANKS_DISPLAY_STYLE'				=> 'Вид кнопки и списка благодарностей',
	'THANKS_DISPLAY_STYLE_EXPLAIN'		=> 'Выберите классическую кнопку со списком под сообщением или пилюлю, счётчик которой открывает полный список в модальном окне.',
	'THANKS_DISPLAY_STYLE_PILL'			=> 'Пилюля со счётчиком',
	'THANKS_DISPLAY_STYLE_CLASSIC'		=> 'Классическая кнопка и список',
	'THANKS_LIST_MODAL'					=> 'Открывать список благодарностей в модальном окне',
	'THANKS_LIST_MODAL_EXPLAIN'			=> 'Если включено, полный список благодарностей можно открыть в модальном окне. В классическом виде список остаётся под сообщением, а текст «… и ещё N» открывает модальное окно; в виде пилюли модальное окно открывает счётчик. Если выключено, список отображается под сообщением, а опция очистки остаётся в списке.',
	'THANKS_MODAL_PER_PAGE'				=> 'Пользователей на страницу в модальном окне',
	'THANKS_MODAL_PER_PAGE_EXPLAIN'		=> 'Количество пользователей, загружаемых за один раз в модальном окне и на резервной странице.',
	'THANKS_PROFILELIST_VIEW'			=> 'Списки благодарностей в профиле',
	'THANKS_PROFILELIST_VIEW_EXPLAIN'	=> 'Если включено, при просмотре профиля пользователя будут отображаться списки выданных и полученных благодарностей.',
	'THANKS_REFRESH'					=> 'Обновление счётчиков благодарностей',
	'THANKS_REFRESH_EXPLAIN'			=> 'Обновление счётчиков благодарностей после массового удаления постов/тем/пользователей, объединения/разделения тем, установки/снятия для темы опции важная, включения/выключения опции "Благодарность только за первое сообщение в теме", замены автора поста и т.п. <br /><strong>Важно: Для корректной работы функции обновления счётчиков требуется MySQL версии 4.1 или выше!<br />Внимание!<br /> - При обновлении будут удалены все благодарности в гостевых постах!<br /> - При обновлении будут удалены все благодарности в важных темах, если опция `Благодарности в важных темах` отключена!<br /> - При обновлении будут удалены все благодарности из всех постов, кроме первых в темах, если опция `Благодарность только за первое сообщение в теме` включена!</strong>',
	'THANKS_REFRESH_MSG'				=> 'Выполнение обновления может занять некоторое время. Все некорректные записи благодарностей будут удалены! <br /> Действие не обратимо!',
	'THANKS_REFRESHED_MSG'				=> 'Счётчики благодарностей обновлены',
	'THANKS_REPUT_GRAPHIC'				=> 'Графическое отображение рейтинга',
	'THANKS_REPUT_GRAPHIC_EXPLAIN'		=> 'Если включено, значение рейтинга будет отображаться в виде прогресс-бара или звёзд.',
	'THANKS_REPUT_STYLE'				=> 'Стиль отображения рейтинга',
	'THANKS_REPUT_STYLE_EXPLAIN'		=> 'Выберите, как отображать рейтинг: прогресс-бар или ряд иконок.',
	'THANKS_REPUT_STYLE_BAR'			=> 'Прогресс-бар',
	'THANKS_REPUT_STYLE_STARS'			=> 'Звёзды (иконки)',
	'THANKS_REPUT_ICON'					=> 'Иконка рейтинга',
	'THANKS_REPUT_ICON_EXPLAIN'			=> 'Иконка Font Awesome, используемая в режиме звёзд.',
	'THANKS_REPUT_ICON_CUSTOM'			=> 'Своя иконка рейтинга',
	'THANKS_REPUT_ICON_CUSTOM_EXPLAIN'	=> 'Необязательно. Класс Font Awesome, например fa-heart. Заменяет иконку, выбранную выше. Действует только в режиме звёзд.',
	'THANKS_REPUT_HEIGHT'				=> 'Размер графики рейтинга',
	'THANKS_REPUT_HEIGHT_EXPLAIN'		=> 'Высота прогресс-бара или размер звёзд в пикселях.',
	'THANKS_REPUT_LEVEL'				=> 'Уровни шкалы рейтинга',
	'THANKS_REPUT_LEVEL_EXPLAIN'		=> 'Для звёзд: количество иконок. Для прогресс-бара: ширина рассчитывается как количество уровней × размер.',
	'THANKS_REPUT_COLOR'				=> 'Цвет заполнения рейтинга',
	'THANKS_REPUT_COLOR_EXPLAIN'		=> 'Цвет заполненной части бара или активных звёзд. Оставьте пустым, чтобы использовать цвет по умолчанию.',
	'THANKS_REPUT_COLOR_BACK'			=> 'Цвет фона рейтинга',
	'THANKS_REPUT_COLOR_BACK_EXPLAIN'	=> 'Цвет незаполненной части бара или неактивных звёзд. Оставьте пустым, чтобы использовать цвет по умолчанию.',
	'THANKS_REPUT_PREVIEW'				=> 'Предпросмотр рейтинга',
	'THANKS_REPUT_PREVIEW_EXPLAIN'		=> 'Живой предпросмотр выбранного стиля, иконки, размера и цветов при значении 60%.',
	'THANKS_TIME_VIEW'					=> 'Время благодарности',
	'THANKS_TIME_VIEW_EXPLAIN'			=> 'Если включено, в сообщении будет отображаться время благодарности.',
	'THANKS_TOP_NUMBER'					=> 'Число пользователей в топлисте',
	'THANKS_TOP_NUMBER_EXPLAIN'			=> 'Укажите число пользователей для вывода в топлисте на главной странице. 0 - отключает вывод топлиста.',
	'THANKS_TOPIC_REPUT_VIEW'			=> 'Рейтинг для тем',
	'THANKS_TOPIC_REPUT_VIEW_EXPLAIN'	=> 'Если включено, в списке тем будет отображаться рейтинг для тем.',
	'TRUNCATE'							=> 'Очистить',
	'TRUNCATE_THANKS'					=> 'Полная очистка списка благодарностей',
	'TRUNCATE_THANKS_EXPLAIN'			=> 'Данная процедура полностью очищает все счётчики благодарностей (удаляет все выданные благодарности).<br /> Действие не обратимо!',
	'TRUNCATE_THANKS_MSG'				=> 'Счётчики благодарностей очищены.',
	'REFRESH_THANKS_CONFIRM'			=> 'Вы действительно хотите обновить счётчики благодарностей?',
	'TRUNCATE_THANKS_CONFIRM'			=> 'Вы действительно хотите очистить счётчики благодарностей?',
	'TRUNCATE_NO_THANKS'				=> 'Действие отменено',
	'ALLOW_THANKS_PM_ON'				=> 'Получать уведомления о благодарностях в ЛС',
	'ALLOW_THANKS_EMAIL_ON'				=> 'Получать уведомления о благодарностях по Email',
]);
