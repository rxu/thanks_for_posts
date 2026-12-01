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
	'ACP_DELTHANKS'						=> 'Deleted recorded thanks',
	'ACP_POSTS'							=> 'Total posts',
	'ACP_POSTSEND'						=> 'Remaining posts with thanks',
	'ACP_POSTSTHANKS'					=> 'Total posts with thanks',
	'ACP_THANKS'						=> 'Thanks for posts',
	'ACP_THANKS_MOD_VER'				=> 'Extension version: ',
	'ACP_THANKS_TRUNCATE'				=> 'Clear the list of thanks',
	'ACP_ALLTHANKS'						=> 'Thanks taken into account',
	'ACP_THANKSEND'						=> 'Thanks remaining to take into account',
	'ACP_THANKS_REPUT'					=> 'Rating Options',
	'ACP_THANKS_REPUT_SETTINGS'			=> 'Rating Options',
	'ACP_THANKS_REPUT_SETTINGS_EXPLAIN'	=> 'Set the default settings for the rating of posts, topics and forums, based on the thanks system here. <br /> Subject (post, topic or forum) which has the largest total number of thanks is given 100% rating.',
	'ACP_THANKS_SETTINGS'				=> 'Thanks Settings',
	'ACP_THANKS_SETTINGS_EXPLAIN'		=> 'Default Thanks for posts settings can be changed here.',
	'ACP_THANKS_REFRESH'				=> 'Update counters',
	'ACP_UPDATETHANKS'					=> 'Updated recorded thanks',
	'ACP_USERSEND'						=> 'Remaining users who thanked',
	'ACP_USERSTHANKS'					=> 'Total users who thanked',

	'GRAPHIC_OPTIONS'					=> 'Graphics Options',

	'IMG_THANKPOSTS'					=> 'To thank for the post',
	'IMG_REMOVETHANKS'					=> 'Cancel thanks',

	'THANKS_ICON'						=> 'Thanks icon',
	'THANKS_ICON_EXPLAIN'				=> 'Select the Font Awesome icon used for the thanks button.',
	'THANKS_ICON_CUSTOM'				=> 'Custom icon',
	'THANKS_ICON_CUSTOM_EXPLAIN'		=> 'Optional. Enter a Font Awesome class to use instead of the selected icon.',
	'THANKS_ICON_CUSTOM_HINT'			=> 'For example: fa-heart',
	'THANKS_ICON_THANKED'				=> 'Icon after thanking',
	'THANKS_ICON_THANKED_EXPLAIN'		=> 'Optional. Leave empty to use the same icon as the main thanks icon.',
	'THANKS_ICON_THANKED_CUSTOM'		=> 'Custom icon after thanking',
	'THANKS_ICON_THANKED_CUSTOM_EXPLAIN'=> 'Optional. Enter a Font Awesome class to use instead of the selected thanked icon.',
	'THANKS_ICON_SAME'					=> 'Same as the main icon',
	'THANKS_ICON_COLOR'					=> 'Icon colour',
	'THANKS_ICON_COLOR_EXPLAIN'			=> 'Icon colour in HEX format. Leave empty to inherit the colour of the current style.',
	'THANKS_ICON_COLOR_THANKED'			=> 'Icon colour after thanking',
	'THANKS_ICON_COLOR_THANKED_EXPLAIN'	=> 'Optional. Leave empty to use the main icon colour.',
	'THANKS_ICON_COLOR_HEX'				=> 'HEX only, e.g. #105289',
	'THANKS_ICON_COLOR_INVALID'			=> 'The icon colour must be specified in HEX format: #RGB or #RRGGBB.',
	'THANKS_ICON_CLASS_INVALID'			=> 'The icon class must be a Font Awesome class, for example fa-heart.',
	'THANKS_ICON_OPTIONS'				=> 'Thanks icon appearance',
	'THANKS_ICON_THUMBS_UP_O'			=> 'Thumbs up (outline)',
	'THANKS_ICON_THUMBS_UP'				=> 'Thumbs up',
	'THANKS_ICON_THUMBS_DOWN_O'			=> 'Thumbs down (outline)',
	'THANKS_ICON_THUMBS_DOWN'			=> 'Thumbs down',
	'THANKS_ICON_HEART_O'				=> 'Heart (outline)',
	'THANKS_ICON_HEART'					=> 'Heart',
	'THANKS_ICON_STAR_O'				=> 'Star (outline)',
	'THANKS_ICON_STAR'					=> 'Star',
	'THANKS_ICON_CHECK'					=> 'Check',
	'THANKS_ICON_CHECK_CIRCLE'			=> 'Check in a circle',
	'THANKS_ICON_PLUS'					=> 'Plus',
	'THANKS_ICON_PLUS_CIRCLE'			=> 'Plus in a circle',
	'THANKS_ICON_SMILE_O'				=> 'Smile',
	'THANKS_ICON_TROPHY'				=> 'Trophy',
	'THANKS_ICON_HAND_UP'				=> 'Hand up',
	'THANKS_ICON_GIFT'					=> 'Gift',
	'THANKS_SHOW_COUNT'					=> 'Show thanks count',
	'THANKS_SHOW_COUNT_EXPLAIN'			=> 'Display the number of thanks next to the icon for everyone, including guests and the post author.',

	'LOG_CONFIG_THANKS'					=> 'Updated configuration of Thanks for post Extension',

	'REFRESH'							=> 'Refresh',
	'REMOVE_THANKS'						=> 'Remove thanks',
	'REMOVE_THANKS_EXPLAIN'				=> 'Users can remove thanks if this option is enabled.',

	'STEPR'								=> ' - executed, step %s',

	'THANKS_AJAX_ENABLE'				=> 'Enable Ajax',
	'THANKS_AJAX_ENABLE_EXPLAIN'		=> 'If enabled, thanking and removing thanks will be carried out without page reload.',
	'THANKS_COUNTERS_VIEW'				=> 'Thanks Counters',
	'THANKS_COUNTERS_VIEW_EXPLAIN'		=> 'If enabled, the block information about the author will show the number of issued/received thanks.',
	'THANKS_FORUM_REPUT_VIEW'			=> 'Show forums rating',
	'THANKS_GLOBAL_POST'				=> 'Thanks in Global Announcements',
	'THANKS_GLOBAL_POST_EXPLAIN'		=> 'If enabled, Thanks in Global Announce enabled.',
	'THANKS_FORUM_REPUT_VIEW_EXPLAIN'	=> 'If enabled, forum rating will be displayed in the forums list.',
	'THANKS_INFO_PAGE'					=> 'Informative messages',
	'THANKS_INFO_PAGE_EXPLAIN'			=> 'If enabled, informative messages will be displayed after thanking/removing thanks for the post.',
	'THANKS_NOTICE_ON'					=> 'Notices are available',
	'THANKS_NOTICE_ON_EXPLAIN'			=> 'If enabled, notice are available and the user can configure the notification via your profile.',
	'THANKS_NUMBER'						=> 'Number of thanks from the list shown in profile',
	'THANKS_NUMBER_EXPLAIN'				=> 'Maximum number of thanks displayed when viewing a profile. <br /> <strong> Remember that slow down will be noticed if this value is set over 250. </strong>',
	'THANKS_NUMBER_DIGITS'				=> 'The number of decimal places for rating',
	'THANKS_NUMBER_DIGITS_EXPLAIN'		=> 'Specify the number of decimal places for the rating value.',
	'THANKS_NUMBER_ROW_REPUT'			=> 'The number of rows in the toplist for rating',
	'THANKS_NUMBER_ROW_REPUT_EXPLAIN'	=> 'Specify the number of rows to display in posts, topics and forums rating toplist.',
	'THANKS_NUMBER_POST'				=> 'Number of thanks listed in a post',
	'THANKS_NUMBER_POST_EXPLAIN'		=> 'Maximum number of thanks displayed when viewing a post. <br /> <strong> Remember that slow down will be noticed if this value is set over 250. </strong>',
	'THANKS_ONLY_FIRST_POST'			=> 'Only for the first post in the topic',
	'THANKS_ONLY_FIRST_POST_EXPLAIN'	=> 'If enabled, users can thank only for the first post in the topic.',
	'THANKS_POST_REPUT_VIEW'			=> 'Show rating for posts',
	'THANKS_POST_REPUT_VIEW_EXPLAIN'	=> 'If enabled, posts rating will be displayed when viewing a topic.',
	'THANKS_POSTLIST_VIEW'				=> 'List thanks in post',
	'THANKS_POSTLIST_VIEW_EXPLAIN'		=> 'If enabled, a list of users who thanked the author for the post will be displayed. <br/> Note that this option will only be effective if the administrator has enabled the permission to give thanks for the post in that forum.',
	'THANKS_POST_DISPLAY_OPTIONS'		=> 'Post display',
	'THANKS_DISPLAY_STYLE'				=> 'Thanks button and list display',
	'THANKS_DISPLAY_STYLE_EXPLAIN'		=> 'Choose the classic button with an inline thanks list, or the pill with the count opening the full list in a modal window.',
	'THANKS_DISPLAY_STYLE_PILL'			=> 'Pill with count',
	'THANKS_DISPLAY_STYLE_CLASSIC'		=> 'Classic button and list',
	'THANKS_LIST_MODAL'					=> 'Open the thanks list in a modal window',
	'THANKS_LIST_MODAL_EXPLAIN'			=> 'If enabled, the full thanks list can be opened in a modal window. In the classic display the inline list stays under the post and its “... and N more” text opens the modal; in the pill display the count opens the modal. If disabled, the list is displayed under the post and the clear option remains in the list.',
	'THANKS_MODAL_PER_PAGE'				=> 'Users per page in the thanks modal',
	'THANKS_MODAL_PER_PAGE_EXPLAIN'		=> 'Number of users loaded at a time in the modal window and on the fallback page.',
	'THANKS_PROFILELIST_VIEW'			=> 'List thanks in profile',
	'THANKS_PROFILELIST_VIEW_EXPLAIN'	=> 'If enabled, a complete list of thanks including number of thanks and which posts a user has been thanked for will be displayed.',
	'THANKS_REFRESH'					=> 'Update thanks counters',
	'THANKS_REFRESH_EXPLAIN'			=> 'Here you can update thanks counters after a mass removal of posts/topics/users, splitting/merging of topics, setting/removing Global Announcement, enabling/disabling option ’Only for the first post in the topic’, changing posts owners and etc. This may take some time.<br /><strong>Important: To work correctly, the refresh counters function needs MySQL version 4.1 or later!<br />Attention!<br /> - Refreshing will erase all thanks for the guest posts!<br /> - Refreshing will erase all thanks for the Global Announcements, if the option ’Thanks in Global Announcements’ is OFF!<br /> - Refreshing will erase all thanks for all posts except the first post in the topic, if the option ’Only for the first post in the topic’ is ON!</strong>',
	'THANKS_REFRESH_MSG'				=> 'This can take a few minutes to complete. All incorrect thanks entries will be deleted! <br /> Action is not reversible!',
	'THANKS_REFRESHED_MSG'				=> 'Counters updated',
	'THANKS_REPUT_GRAPHIC'				=> 'Graphic display of the rating',
	'THANKS_REPUT_GRAPHIC_EXPLAIN'		=> 'If enabled, the rating value will be displayed as a progress bar or as stars.',
	'THANKS_REPUT_STYLE'				=> 'Rating display style',
	'THANKS_REPUT_STYLE_EXPLAIN'		=> 'Choose how the rating is displayed: a progress bar or a row of icons.',
	'THANKS_REPUT_STYLE_BAR'			=> 'Progress bar',
	'THANKS_REPUT_STYLE_STARS'			=> 'Stars (icons)',
	'THANKS_REPUT_ICON'					=> 'Rating icon',
	'THANKS_REPUT_ICON_EXPLAIN'			=> 'Font Awesome icon used for the stars display style.',
	'THANKS_REPUT_ICON_CUSTOM'			=> 'Custom rating icon',
	'THANKS_REPUT_ICON_CUSTOM_EXPLAIN'	=> 'Optional. A Font Awesome class, for example fa-heart. Overrides the icon selected above. Applies to the stars display style only.',
	'THANKS_REPUT_HEIGHT'				=> 'Rating graphic size',
	'THANKS_REPUT_HEIGHT_EXPLAIN'		=> 'Height of the progress bar or size of the stars in pixels.',
	'THANKS_REPUT_LEVEL'				=> 'Rating scale levels',
	'THANKS_REPUT_LEVEL_EXPLAIN'		=> 'For stars: the number of icons. For the progress bar: the bar width is calculated as levels × size.',
	'THANKS_REPUT_COLOR'				=> 'Rating fill colour',
	'THANKS_REPUT_COLOR_EXPLAIN'		=> 'Colour of the filled part of the bar or of the active stars. Leave empty to use the default colour.',
	'THANKS_REPUT_COLOR_BACK'			=> 'Rating background colour',
	'THANKS_REPUT_COLOR_BACK_EXPLAIN'	=> 'Colour of the unfilled part of the bar or of the inactive stars. Leave empty to use the default colour.',
	'THANKS_REPUT_PREVIEW'				=> 'Rating preview',
	'THANKS_REPUT_PREVIEW_EXPLAIN'		=> 'A live preview of the selected style, icon, size and colours at 60%.',
	'THANKS_TIME_VIEW'					=> 'Thanks time',
	'THANKS_TIME_VIEW_EXPLAIN'			=> 'If enabled, the post will display the thanks time.',
	'THANKS_TOP_NUMBER'					=> 'Number of users in top list',
	'THANKS_TOP_NUMBER_EXPLAIN'			=> 'Specify the number of users to show in the toplist on index. 0 - off displaying toplist.',
	'THANKS_TOPIC_REPUT_VIEW'			=> 'Show topic rating',
	'THANKS_TOPIC_REPUT_VIEW_EXPLAIN'	=> 'If enabled, topic rating will be displayed when viewing a forum.',
	'TRUNCATE'							=> 'Clear',
	'TRUNCATE_THANKS'					=> 'Clear the list of thanks',
	'TRUNCATE_THANKS_EXPLAIN'			=> 'This procedure completely clears all thanks counters (removes all issued thanks). <br /> This action is not reversible!',
	'TRUNCATE_THANKS_MSG'				=> 'Thanks counters cleared.',
	'REFRESH_THANKS_CONFIRM'			=> 'Do you really want to refresh the Thanks counters?',
	'TRUNCATE_THANKS_CONFIRM'			=> 'Do you really want to clear the Thanks counters?',
	'TRUNCATE_NO_THANKS'				=> 'Operation canceled',
	'ALLOW_THANKS_PM_ON'				=> 'Notify me PM if someone thanks my post',
	'ALLOW_THANKS_EMAIL_ON'				=> 'Notify me e-mail if someone thanks my post',
]);
