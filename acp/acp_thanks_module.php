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

namespace gfksx\thanksforposts\acp;

use gfksx\thanksforposts\includes\settings;

/**
* @package acp
*/
class acp_thanks_module
{
	use \gfksx\thanksforposts\includes\acp_fields;

	var $u_action;
	public $tpl_name;
	public $page_title;
	var $new_config = [];
	var $language;

	function main($id, $mode)
	{
		global $phpbb_container;

		/** @var \phpbb\config\config $config Config object */
		$config = $phpbb_container->get('config');

		/** @var \phpbb\language\language $language Language object */
		$language = $phpbb_container->get('language');
		$this->language = $language;

		/** @var \phpbb\request\request $request Request object */
		$request  = $phpbb_container->get('request');

		/** @var \phpbb\template\template $template Template object */
		$template = $phpbb_container->get('template');
		$this->template = $template;

		/** @var \phpbb\user $user User object */
		$user = $phpbb_container->get('user');

		$submit = $request->is_set_post('submit');

		$form_key = 'acp_thanks';
		add_form_key($form_key);

		/**
		 *	Validation types are:
		 *		string, int, bool,
		 *		script_path (absolute path in url - beginning with / and no trailing slash),
		 *		rpath (relative), rwpath (realtive, writable), path (relative path, but able to escape the root), wpath (writable)
		 */
		$display_vars = [
			'title'	=> 'ACP_THANKS_SETTINGS',
			'vars'	=> [
				'legend'					=> 'GENERAL_OPTIONS',
				'remove_thanks'				=> ['lang' => 'REMOVE_THANKS', 'validate' => 'bool', 'type' => 'radio:yes_no', 'explain' => true],
				'thanks_only_first_post'	=> ['lang' => 'THANKS_ONLY_FIRST_POST', 'validate' => 'bool', 'type' => 'radio:yes_no', 'explain' => true],
				'thanks_global_post'		=> ['lang' => 'THANKS_GLOBAL_POST', 'validate' => 'bool', 'type' => 'radio:yes_no', 'explain' => true],
				'thanks_info_page'			=> ['lang' => 'THANKS_INFO_PAGE', 'validate' => 'bool', 'type' => 'radio:yes_no', 'explain' => true],
				'thanks_counters_view'		=> ['lang' => 'THANKS_COUNTERS_VIEW', 'validate' => 'bool', 'type' => 'radio:yes_no', 'explain' => true],
				'thanks_profilelist_view'	=> ['lang' => 'THANKS_PROFILELIST_VIEW', 'validate' => 'bool', 'type' => 'radio:yes_no', 'explain' => true],
				'thanks_number'				=> ['lang' => 'THANKS_NUMBER', 'validate' => 'int:1',	'type' => 'text:4:4', 'explain' => true],
				'thanks_top_number'			=> ['lang' => 'THANKS_TOP_NUMBER', 'validate' => 'int:0', 'type' => 'text:4:6', 'explain' => true],
				'thanks_ajax_enabled'		=> ['lang' => 'THANKS_AJAX_ENABLE', 'validate' => 'bool', 'type' => 'radio:yes_no', 'explain' => true],
				'legend_post_display'		=> 'THANKS_POST_DISPLAY_OPTIONS',
				'thanks_postlist_view'		=> ['lang' => 'THANKS_POSTLIST_VIEW', 'validate' => 'bool', 'type' => 'radio:yes_no', 'explain' => true],
				'thanks_display_style'		=> ['lang' => 'THANKS_DISPLAY_STYLE', 'validate' => 'string', 'type' => 'custom', 'method' => 'build_display_style_field', 'explain' => true],
				'thanks_show_count'			=> ['lang' => 'THANKS_SHOW_COUNT', 'validate' => 'bool', 'type' => 'radio:yes_no', 'explain' => true],
				'thanks_list_modal'			=> ['lang' => 'THANKS_LIST_MODAL', 'validate' => 'bool', 'type' => 'radio:yes_no', 'explain' => true],
				'thanks_modal_per_page'		=> ['lang' => 'THANKS_MODAL_PER_PAGE', 'validate' => 'int:1:100', 'type' => 'text:4:4', 'explain' => true],
				'thanks_number_post'		=> ['lang' => 'THANKS_NUMBER_POST', 'validate' => 'int:1:250', 'type' => 'text:4:6', 'explain' => true],
				'thanks_time_view'			=> ['lang' => 'THANKS_TIME_VIEW', 'validate' => 'bool', 'type' => 'radio:yes_no', 'explain' => true],
				'legend_icon'				=> 'THANKS_ICON_OPTIONS',
				'thanks_icon'				=> ['lang' => 'THANKS_ICON', 'validate' => 'string', 'type' => 'custom', 'method' => 'build_icon_field', 'explain' => true],
				'thanks_icon_custom'		=> ['lang' => 'THANKS_ICON_CUSTOM', 'validate' => 'string', 'type' => 'custom', 'method' => 'build_custom_icon_field', 'explain' => true],
				'thanks_icon_thanked'		=> ['lang' => 'THANKS_ICON_THANKED', 'validate' => 'string', 'type' => 'custom', 'method' => 'build_icon_field', 'explain' => true],
				'thanks_icon_thanked_custom'=> ['lang' => 'THANKS_ICON_THANKED_CUSTOM', 'validate' => 'string', 'type' => 'custom', 'method' => 'build_custom_icon_field', 'explain' => true],
			]
		];

		if (isset($display_vars['lang']))
		{
			$language->add_lang($display_vars['lang']);
		}

		$this->new_config = $config;
		$cfg_array = ($request->is_set('config')) ? $request->variable('config', ['' => ''], true) : $this->new_config;
		$error = [];

		// We validate the complete config if whished
		validate_config_vars($display_vars['vars'], $cfg_array, $error);

		if (is_array($cfg_array))
		{
			$this->validate_icon_settings($cfg_array, $error);
			$this->validate_display_style($cfg_array);
		}

		if ($submit && !check_form_key($form_key))
		{
			$error[] = $language->lang('FORM_INVALID');
		}
		// Do not write values if there is an error
		if (sizeof($error))
		{
			$submit = false;
		}

		// We go through the display_vars to make sure no one is trying to set variables he/she is not allowed to...
		foreach ($display_vars['vars'] as $config_name => $null)
		{
			if (!isset($cfg_array[$config_name]) || strpos($config_name, 'legend') !== false)
			{
				continue;
			}

			$this->new_config[$config_name] = $config_value = $cfg_array[$config_name];

			if ($submit)
			{
				$config->set($config_name, $config_value);

			}
		}

		// Icon colours are edited inline in the icon fields, so they are not display rows.
		foreach (['thanks_icon_color', 'thanks_icon_color_thanked'] as $config_name)
		{
			if (!isset($cfg_array[$config_name]))
			{
				continue;
			}

			$this->new_config[$config_name] = $config_value = $cfg_array[$config_name];

			if ($submit)
			{
				$config->set($config_name, $config_value);
			}
		}

		if ($submit)
		{
			$phpbb_log = $phpbb_container->get('log');
			$phpbb_log->add('admin', $user->data['user_id'], $user->ip, 'LOG_CONFIG_' . strtoupper($mode));

			trigger_error($language->lang('CONFIG_UPDATED') . adm_back_link($this->u_action));
		}

		$this->tpl_name = 'acp_thanks';
		$this->page_title = $display_vars['title'];

		$template->assign_vars([
			'L_TITLE'			=> $language->lang($display_vars['title']),
			'L_TITLE_EXPLAIN'	=> $language->lang($display_vars['title'] . '_EXPLAIN'),

			'S_ERROR'			=> (bool) sizeof($error),
			'ERROR_MSG'			=> implode('<br />', $error),

			'U_ACTION'			=> $this->u_action,
			]
		);

		// Output relevant page
		foreach ($display_vars['vars'] as $config_key => $vars)
		{
			if (!is_array($vars) && strpos($config_key, 'legend') === false)
			{
				continue;
			}

			if (strpos($config_key, 'legend') !== false)
			{
				$template->assign_block_vars('options', [
					'S_LEGEND'		=> true,
					'LEGEND'		=> $language->lang($vars),
					]
				);

				continue;
			}
			$type = explode(':', $vars['type']);

			$l_explain = '';
			if ($vars['explain'] && isset($vars['lang_explain']))
			{
				$l_explain = $language->lang($vars['lang_explain']);
			}
			else if ($vars['explain'])
			{
				$l_explain = $language->lang($vars['lang'] . '_EXPLAIN');
			}

			$content = build_cfg_template($type, $config_key, $this->new_config, $config_key, $vars);

			if (empty($content))
			{
				continue;
			}

			$template->assign_block_vars('options', [
				'KEY'			=> $config_key,
				'TITLE'			=> $language->lang($vars['lang']),
				'S_EXPLAIN'		=> $vars['explain'],
				'TITLE_EXPLAIN'	=> $l_explain,
				'CONTENT'		=> $content,
				]
			);

			unset($display_vars['vars'][$config_key]);
		}
	}

	/**
	 * Validate the icon and colour settings submitted by the administrator.
	 *
	 * @param array $cfg_array Submitted configuration values
	 * @param array $error Validation errors
	 * @return void
	 */
	protected function validate_icon_settings(&$cfg_array, &$error)
	{
		// A predefined icon must be one of the offered Font Awesome classes.
		foreach (['thanks_icon' => 'fa-thumbs-o-up', 'thanks_icon_thanked' => ''] as $key => $default)
		{
			$this->validate_icon_choice($cfg_array, $key, $default, $error);
		}

		// Custom icon classes are limited to Font Awesome 4 syntax.
		foreach (['thanks_icon_custom', 'thanks_icon_thanked_custom'] as $key)
		{
			$this->validate_custom_icon($cfg_array, $key, $error);
		}

		// Only HEX colours are accepted. Short values are expanded for storage.
		foreach (['thanks_icon_color', 'thanks_icon_color_thanked'] as $key)
		{
			$this->validate_color_setting($cfg_array, $key, $error);
		}
	}

	/**
	 * Normalise the thanks display style submitted by the administrator.
	 *
	 * @param array $cfg_array Submitted configuration values
	 * @return void
	 */
	protected function validate_display_style(&$cfg_array)
	{
		$value = isset($cfg_array['thanks_display_style']) ? (string) $cfg_array['thanks_display_style'] : 'pill';
		$cfg_array['thanks_display_style'] = settings::normalize_choice($value, ['pill', 'classic'], 'pill');
	}

	/**
	 * Build the thanks button/list display style selector.
	 *
	 * @param string $value Current configuration value
	 * @param string $key Configuration key
	 * @return string
	 */
	public function build_display_style_field($value, $key)
	{
		$value = settings::normalize_choice($value, ['pill', 'classic'], 'pill');
		$options = [
			'pill'		=> 'THANKS_DISPLAY_STYLE_PILL',
			'classic'	=> 'THANKS_DISPLAY_STYLE_CLASSIC',
		];

		$this->assign_select_options($options, $value);

		return $this->render_field_template('acp_thanks_style_field.html', [
			'THANKS_FIELD_KEY' => $key,
		]);
	}

	/**
	 * Build the predefined icon selector and its live preview.
	 *
	 * @param string $value Current configuration value
	 * @param string $key Configuration key
	 * @return string
	 */
	public function build_icon_field($value, $key)
	{
		$is_thanked = ($key === 'thanks_icon_thanked');
		$value = trim((string) $value);
		$fallback = $is_thanked ? $this->get_resolved_icon(true) : 'fa-thumbs-o-up';

		if ($value === '' || !isset($this->icon_choices[$value]))
		{
			$value = $is_thanked ? '' : $fallback;
		}

		$color_key = $is_thanked ? 'thanks_icon_color_thanked' : 'thanks_icon_color';
		$color_value = (string) $this->get_config_value($color_key);
		$fallback_color = $is_thanked ? (string) $this->get_config_value('thanks_icon_color') : '';
		$picker_value = settings::normalize_hex($color_value) ?: settings::normalize_hex($fallback_color) ?: '#8f8f8f';

		return $this->render_icon_select($value, $key, $fallback, $is_thanked, $this->language->lang('THANKS_ICON_SAME'), [
			'S_THANKS_FIELD_COLOR'			=> true,
			'THANKS_FIELD_COLOR_KEY'		=> $color_key,
			'THANKS_FIELD_COLOR_VALUE'		=> $this->escape($color_value),
			'THANKS_FIELD_COLOR_PICKER'		=> $picker_value,
			'THANKS_FIELD_COLOR_PICKER_ID'	=> $color_key . '_picker',
			'THANKS_FIELD_COLOR_EXPLAIN'	=> $this->language->lang($is_thanked ? 'THANKS_ICON_COLOR_THANKED_EXPLAIN' : 'THANKS_ICON_COLOR_EXPLAIN'),
		]);
	}

	/**
	 * Build the custom Font Awesome class field and its live preview.
	 *
	 * @param string $value Current configuration value
	 * @param string $key Configuration key
	 * @return string
	 */
	public function build_custom_icon_field($value, $key)
	{
		$is_thanked = ($key === 'thanks_icon_thanked_custom');
		$fallback = $is_thanked ? $this->get_resolved_icon(true) : $this->get_resolved_icon(false);
		$color_key = $is_thanked ? 'thanks_icon_color_thanked' : 'thanks_icon_color';

		return $this->render_custom_icon_input($value, $key, $fallback, [
			'THANKS_FIELD_COLOR_PICKER' => $color_key . '_picker',
		]);
	}

	/**
	 * Resolve the icon used on the front end, taking custom overrides into account.
	 *
	 * @param bool $thanked Whether the thanked state is requested
	 * @return string
	 */
	protected function get_resolved_icon($thanked = false)
	{
		$main_custom = trim((string) $this->get_config_value('thanks_icon_custom'));
		$main_icon = settings::sanitize_icon($main_custom, '');

		if ($main_icon === '')
		{
			$main_icon = settings::sanitize_icon($this->get_config_value('thanks_icon'), 'fa-thumbs-o-up');
		}

		if (!$thanked)
		{
			return $main_icon;
		}

		$thanked_custom = trim((string) $this->get_config_value('thanks_icon_thanked_custom'));
		$thanked_icon = settings::sanitize_icon($thanked_custom, '');

		if ($thanked_icon === '')
		{
			$thanked_icon = settings::sanitize_icon($this->get_config_value('thanks_icon_thanked'), '');
		}

		return ($thanked_icon !== '') ? $thanked_icon : $main_icon;
	}
}
