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
	'ACP_DELTHANKS'						=> 'Видалено врахованих подяк',
	'ACP_POSTS'							=> 'Всього повідомлень',
	'ACP_POSTSEND'						=> 'Залишилося повідомлень з подяками',
	'ACP_POSTSTHANKS'					=> 'Було повідомлень з подяками',
	'ACP_THANKS'						=> 'Подяки',
	'ACP_THANKS_TRUNCATE'				=> 'Очищення списку подяк',
	'ACP_ALLTHANKS'						=> 'Було враховано подяк',
	'ACP_THANKSEND'						=> 'Залишилося враховано подяк',
	'ACP_THANKS_REPUT_SETTINGS'			=> 'Налаштування рейтинга',
	'ACP_THANKS_REPUT_SETTINGS_EXPLAIN'	=> 'Тут ви можете встановити значення налаштувань рейтингу для повідомлень, тем і форумів, заснованого на системі ДЯКУЮ. Об\'єкт (повідомлення, тема або форум), що має найбільшу сумарну кількість подяк, приймається за 100% рейтингу.',
	'ACP_THANKS_SETTINGS'				=> 'Налаштування конфігурації',
	'ACP_THANKS_SETTINGS_EXPLAIN'		=> 'Тут ви можете встановити значення налаштувань функцій подяк за повідомлення.',
	'ACP_THANKS_REFRESH'				=> 'Оновлення лічильників',
	'ACP_UPDATETHANKS'					=> 'Оновлено врахованих подяк',
	'ACP_USERSEND'						=> 'Залишилося подякувавших користувачів',
	'ACP_USERSTHANKS'					=> 'Було подякувавших користувачів',

	'GRAPHIC_OPTIONS'					=> 'Налаштування графіки',


	'LOG_CONFIG_THANKS'					=> 'Оновлена ​​конфігурація МОДа Дякую за повідомлення',
	'REFRESH'							=> 'Оновити',
	'REMOVE_THANKS'						=> 'Видалення подяк',
	'REMOVE_THANKS_EXPLAIN'				=> 'Якщо включено, користувач може скасувати видану подяку.',


	'THANKS_AJAX_ENABLE'				=> 'Enable Ajax',
	'THANKS_AJAX_ENABLE_EXPLAIN'		=> 'If enabled, thanking and removing thanks will be carried out without page reload.',
	'THANKS_COUNTERS_VIEW'				=> 'Лічильники подяк',
	'THANKS_COUNTERS_VIEW_EXPLAIN'		=> 'Якщо включено, в блоці інформації про автора буде відображатися кількість виданих/отриманих подяк.',
	'THANKS_FORUM_REPUT_VIEW'			=> 'Відображення рейтингу для форумів',
	'THANKS_FORUM_REPUT_VIEW_EXPLAIN'	=> 'Якщо включено, в списку форумів буде відображений рейтинг форума.',
	'THANKS_GLOBAL_POST'				=> 'Подяки у важливих темах',
	'THANKS_GLOBAL_POST_EXPLAIN'		=> 'Якщо включено, подяки дозволені у важливих темах.',
	'THANKS_INFO_PAGE'					=> 'Інформаційні повідомлення',
	'THANKS_INFO_PAGE_EXPLAIN'			=> 'Якщо включено, після видачі/скасування подяки виводиться інформаційне повідомлення.',
	'THANKS_NUMBER'						=> 'Число подяк в списках профілю',
	'THANKS_NUMBER_EXPLAIN'				=> 'Максимальне число подяк, що відображається в списках в профілі.<br /><strong>Увага! Встановлення значення більш 250 може уповільнити роботу конференції.</strong>',
	'THANKS_NUMBER_DIGITS'				=> 'Число десяткових розрядів для рейтингу',
	'THANKS_NUMBER_DIGITS_EXPLAIN'		=> 'Вкажіть число десяткових розрядів після коми для значення рейтингу.',
	'THANKS_NUMBER_ROW_REPUT'			=> 'Число рядків у топ листі для рейтингу',
	'THANKS_NUMBER_ROW_REPUT_EXPLAIN'	=> 'Вкажіть число рядків для виведення топ листа рейтингу повідомлень, тем і форумів.',
	'THANKS_NUMBER_POST'				=> 'Число подяк в списку в повідомленні',
	'THANKS_NUMBER_POST_EXPLAIN'		=> 'Максимальне число подяк, що відображається у списку в пості.<br /><strongУвага! Встановлення значення більш 250 може уповільнити роботу конференції.</strong>',
	'THANKS_ONLY_FIRST_POST'			=> 'Подяка тільки за перше повідомлення в темі',
	'THANKS_ONLY_FIRST_POST_EXPLAIN'	=> 'Якщо включено, користувач може оголосити подяку тільки за перше повідомлення в темі.',
	'THANKS_POST_REPUT_VIEW'			=> 'Відображення рейтингу для повідомлень',
	'THANKS_POST_REPUT_VIEW_EXPLAIN'	=> 'Якщо включено, при перегляді тем буде відображено значення рейтингу для повідомлень.',
	'THANKS_POSTLIST_VIEW'				=> 'Список подяк у повідомленні',
	'THANKS_POSTLIST_VIEW_EXPLAIN'		=> 'Якщо включено, в повідомленні буде відображатися список користувачів, подякував авторам за повідомлення.<br />Врахуйте, що дана опція буде ефективна, якщо у форумі дозволено право дякувати за повідомлення.',
	'THANKS_PROFILELIST_VIEW'			=> 'Списки подяк в профілі',
	'THANKS_PROFILELIST_VIEW_EXPLAIN'	=> 'Якщо включено, при перегляді профілю користувача будуть відображатися списки виданих та отриманих подяк.',
	'THANKS_REFRESH'					=> 'Оновлення лічильників подяк',
	'THANKS_REFRESH_EXPLAIN'			=> 'Оновлення лічильників подяк після масового видалення постів/тем /користувачів, об\'єднання/поділу тим, установки/зняття для теми опції важлива, включення/вимикання опції "Подяка тільки за перше повідомлення в темі", заміни автора поста і т.п. <br /><strong> Увага! <br /> - При оновленні будуть видалені всі подяки в гостьових постах! <br /> - При оновленні будуть видалені всі подяки у важливих темах , якщо опція `Подяки у важливих темах` відключена! <br /> - При оновленні будуть видалені всі подяки з усіх постів, крім перших в темах, якщо опція `Подяка тільки за перше повідомлення в темі` включена!</strong>',
	'THANKS_REFRESH_MSG'				=> 'Виконання оновлення може зайняти деякий час. Всі некоректні записи подяк будуть видалені! <br /> Дію не можна буде повернути назад!',
	'THANKS_REFRESHED_MSG'				=> 'Лічильники подяк оновлені',
	'THANKS_REPUT_GRAPHIC'				=> 'Графічне відображення рейтингу',
	'THANKS_REPUT_GRAPHIC_EXPLAIN'		=> 'Якщо включено, значення рейтингу буде відображатися графічно за допомогою зображень, зазначених нижче.',
	'THANKS_REPUT_HEIGHT'				=> 'Висота графіки',
	'THANKS_REPUT_HEIGHT_EXPLAIN'		=> 'Вкажіть висоту графічної шкали для рейтингу в пікселах.<br /> <strong>Увага! Для коректного відображення необхідно вказувати висоту, рівну висоті зазначених нижче зображень!</strong>',
	'THANKS_REPUT_LEVEL'				=> 'Кількість зображень в графічній шкалою',
	'THANKS_REPUT_LEVEL_EXPLAIN'		=> 'Максимальне число зображень, що відповідає 100% значенню рейтингу в графічній шкалою.',
	'THANKS_TIME_VIEW'					=> 'Час подяки',
	'THANKS_TIME_VIEW_EXPLAIN'			=> 'Якщо включено, в повідомленні буде відображатися час подяки.',
	'THANKS_TOP_NUMBER'					=> 'Число користувачів в топ листі',
	'THANKS_TOP_NUMBER_EXPLAIN'			=> 'Вкажіть число користувачів для виведення в топ-листі на головній сторінці. 0 - відключає висновок топ листа.',
	'THANKS_TOPIC_REPUT_VIEW'			=> 'Рейтинг для тем',
	'THANKS_TOPIC_REPUT_VIEW_EXPLAIN'	=> 'Якщо включено, у списку тем буде відображатися рейтинг для тем.',
	'TRUNCATE'							=> 'Очистити',
	'TRUNCATE_THANKS'					=> 'Повне очищення списку подяк',
	'TRUNCATE_THANKS_EXPLAIN'			=> 'Дана процедура повністю очищає всі лічильники подяк (видаляє всі видані подяки).<br /> Дію не можна буде повернути!',
	'TRUNCATE_THANKS_MSG'				=> 'Лічильники подяк очищені.',
	'REFRESH_THANKS_CONFIRM'			=> 'Ви дійсно хочете оновити лічильники подяк?',
	'TRUNCATE_THANKS_CONFIRM'			=> 'Ви дійсно хочете очистити лічильники подяк?',
	'TRUNCATE_NO_THANKS'				=> 'Дія скасована',
	'THANKS_ICON'						=> 'Іконка подяки',
	'THANKS_ICON_EXPLAIN'				=> 'Виберіть іконку Font Awesome для кнопки подяки.',
	'THANKS_ICON_CUSTOM'				=> 'Власна іконка',
	'THANKS_ICON_CUSTOM_EXPLAIN'		=> 'Необов\'язково. Введіть клас Font Awesome, який використовуватиметься замість вибраної іконки.',
	'THANKS_ICON_CUSTOM_HINT'			=> 'Наприклад: fa-heart',
	'THANKS_ICON_THANKED'				=> 'Іконка після подяки',
	'THANKS_ICON_THANKED_EXPLAIN'		=> 'Необов\'язково. Залиште порожнім, щоб використовувати ту саму іконку, що й основна іконка подяки.',
	'THANKS_ICON_THANKED_CUSTOM'		=> 'Власна іконка після подяки',
	'THANKS_ICON_THANKED_CUSTOM_EXPLAIN'=> 'Необов\'язково. Введіть клас Font Awesome, який використовуватиметься замість вибраної іконки подяки.',
	'THANKS_ICON_SAME'					=> 'Така сама, як основна іконка',
	'THANKS_ICON_COLOR'					=> 'Колір іконки',
	'THANKS_ICON_COLOR_EXPLAIN'			=> 'Колір іконки у форматі HEX. Залиште порожнім, щоб успадкувати колір поточного стилю.',
	'THANKS_ICON_COLOR_THANKED'			=> 'Колір іконки після подяки',
	'THANKS_ICON_COLOR_THANKED_EXPLAIN'	=> 'Необов\'язково. Залиште порожнім, щоб використовувати основний колір іконки.',
	'THANKS_ICON_COLOR_HEX'				=> 'Лише HEX, напр. #105289',
	'THANKS_ICON_COLOR_INVALID'			=> 'Колір іконки потрібно вказувати у форматі HEX: #RGB або #RRGGBB.',
	'THANKS_ICON_CLASS_INVALID'			=> 'Клас іконки має бути класом Font Awesome, наприклад fa-heart.',
	'THANKS_ICON_OPTIONS'				=> 'Вигляд іконки подяки',
	'THANKS_ICON_THUMBS_UP_O'			=> 'Палець вгору (контур)',
	'THANKS_ICON_THUMBS_UP'				=> 'Палець вгору',
	'THANKS_ICON_THUMBS_DOWN_O'			=> 'Палець вниз (контур)',
	'THANKS_ICON_THUMBS_DOWN'			=> 'Палець вниз',
	'THANKS_ICON_HEART_O'				=> 'Серце (контур)',
	'THANKS_ICON_HEART'					=> 'Серце',
	'THANKS_ICON_STAR_O'				=> 'Зірка (контур)',
	'THANKS_ICON_STAR'					=> 'Зірка',
	'THANKS_ICON_CHECK'					=> 'Позначка',
	'THANKS_ICON_CHECK_CIRCLE'			=> 'Позначка в колі',
	'THANKS_ICON_PLUS'					=> 'Плюс',
	'THANKS_ICON_PLUS_CIRCLE'			=> 'Плюс у колі',
	'THANKS_ICON_SMILE_O'				=> 'Усмішка',
	'THANKS_ICON_TROPHY'				=> 'Кубок',
	'THANKS_ICON_HAND_UP'				=> 'Піднята рука',
	'THANKS_ICON_GIFT'					=> 'Подарунок',
	'THANKS_SHOW_COUNT'					=> 'Показувати кількість подяк',
	'THANKS_SHOW_COUNT_EXPLAIN'			=> 'Показувати кількість подяк поруч з іконкою для всіх, включно з гостями та автором повідомлення.',
	'THANKS_POST_DISPLAY_OPTIONS'		=> 'Відображення повідомлення',
	'THANKS_DISPLAY_STYLE'				=> 'Відображення кнопки та списку подяк',
	'THANKS_DISPLAY_STYLE_EXPLAIN'		=> 'Виберіть класичну кнопку зі вбудованим списком подяк або «пігулку» з лічильником, яка відкриває повний список у модальному вікні.',
	'THANKS_DISPLAY_STYLE_PILL'			=> '«Пігулка» з лічильником',
	'THANKS_DISPLAY_STYLE_CLASSIC'		=> 'Класична кнопка та список',
	'THANKS_LIST_MODAL'					=> 'Відкривати список подяк у модальному вікні',
	'THANKS_LIST_MODAL_EXPLAIN'			=> 'Якщо ввімкнено, повний список подяк можна відкрити в модальному вікні. У класичному вигляді вбудований список залишається під повідомленням, а його текст «... і ще N» відкриває модальне вікно; у вигляді «пігулки» модальне вікно відкриває лічильник. Якщо вимкнено, список відображається під повідомленням, а можливість очищення залишається в списку.',
	'THANKS_MODAL_PER_PAGE'				=> 'Користувачів на сторінку в модальному вікні подяк',
	'THANKS_MODAL_PER_PAGE_EXPLAIN'		=> 'Кількість користувачів, що завантажуються одночасно в модальному вікні та на резервній сторінці.',
	'THANKS_REPUT_STYLE'				=> 'Стиль відображення рейтингу',
	'THANKS_REPUT_STYLE_EXPLAIN'		=> 'Виберіть, як відображати рейтинг: смуга прогресу або ряд іконок.',
	'THANKS_REPUT_STYLE_BAR'			=> 'Смуга прогресу',
	'THANKS_REPUT_STYLE_STARS'			=> 'Зірки (іконки)',
	'THANKS_REPUT_ICON'					=> 'Іконка рейтингу',
	'THANKS_REPUT_ICON_EXPLAIN'			=> 'Іконка Font Awesome, що використовується для стилю зірок.',
	'THANKS_REPUT_ICON_CUSTOM'			=> 'Власна іконка рейтингу',
	'THANKS_REPUT_ICON_CUSTOM_EXPLAIN'	=> 'Необов\'язково. Клас Font Awesome, наприклад fa-heart. Замінює вибрану вище іконку. Застосовується лише до стилю зірок.',
	'THANKS_REPUT_COLOR'				=> 'Колір заповнення рейтингу',
	'THANKS_REPUT_COLOR_EXPLAIN'		=> 'Колір заповненої частини смуги або активних зірок. Залиште порожнім, щоб використовувати стандартний колір.',
	'THANKS_REPUT_COLOR_BACK'			=> 'Колір фону рейтингу',
	'THANKS_REPUT_COLOR_BACK_EXPLAIN'	=> 'Колір незаповненої частини смуги або неактивних зірок. Залиште порожнім, щоб використовувати стандартний колір.',
	'THANKS_REPUT_PREVIEW'				=> 'Попередній перегляд рейтингу',
	'THANKS_REPUT_PREVIEW_EXPLAIN'		=> 'Попередній перегляд у реальному часі вибраного стилю, іконки, розміру та кольорів на 60 %.',
	'REFRESH_THANKS'					=> 'Оновити лічильники подяк',
	'THANKS_REQUIRES_PHPBB'			=> 'Для роботи «Подяки» потрібен phpBB %1$s або новіший.',
	'THANKS_PHPBB_VERSION_UNSUPPORTED'	=> '«Подяки» несумісні з phpBB %1$s або новішими.',
]);
