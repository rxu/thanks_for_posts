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

/**
* @package acp
*/
class acp_thanks_reput_module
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

		$form_key = 'acp_thanks_reput';
		add_form_key($form_key);

		/**
		 *	Validation types are:
		 *		string, int, bool,
		 *		script_path (absolute path in url - beginning with / and no trailing slash),
		 *		rpath (relative), rwpath (realtive, writable), path (relative path, but able to escape the root), wpath (writable)
		 */
		$display_vars = [
			'title'	=> 'ACP_THANKS_REPUT_SETTINGS',
			'vars'	=> [
				'legend'					=> 'GENERAL_OPTIONS',
				'thanks_post_reput_view'	=> ['lang' => 'THANKS_POST_REPUT_VIEW', 'validate' => 'bool', 'type' => 'radio:yes_no', 'explain' => true],
				'thanks_topic_reput_view'	=> ['lang' => 'THANKS_TOPIC_REPUT_VIEW', 'validate' => 'bool', 'type' => 'radio:yes_no', 'explain' => true],
				'thanks_forum_reput_view'	=> ['lang' => 'THANKS_FORUM_REPUT_VIEW', 'validate' => 'bool', 'type' => 'radio:yes_no', 'explain' => true],
				'thanks_number_digits'		=> ['lang' => 'THANKS_NUMBER_DIGITS', 'validate' => 'int:0', 'type' => 'text:4:4', 'explain' => true],
				'thanks_number_row_reput'	=> ['lang' => 'THANKS_NUMBER_ROW_REPUT', 'validate' => 'int:1', 'type' => 'text:4:6', 'explain' => true],
				'legend1'					=> 'GRAPHIC_OPTIONS',
				'thanks_reput_graphic'		=> ['lang' => 'THANKS_REPUT_GRAPHIC', 'validate' => 'bool', 'type' => 'radio:yes_no', 'explain' => true],
				'thanks_reput_style'		=> ['lang' => 'THANKS_REPUT_STYLE', 'validate' => 'string', 'type' => 'custom', 'method' => 'build_style_field', 'explain' => true],
				'thanks_reput_icon'			=> ['lang' => 'THANKS_REPUT_ICON', 'validate' => 'string', 'type' => 'custom', 'method' => 'build_reput_icon_field', 'explain' => true],
				'thanks_reput_icon_custom'	=> ['lang' => 'THANKS_REPUT_ICON_CUSTOM', 'validate' => 'string', 'type' => 'custom', 'method' => 'build_reput_custom_icon_field', 'explain' => true],
				'thanks_reput_height'		=> ['lang' => 'THANKS_REPUT_HEIGHT', 'validate' => 'int:1:25', 'type' => 'text:4:6', 'explain' => true, 'append' => ' ' . $language->lang('PIXEL')],
				'thanks_reput_level'		=> ['lang' => 'THANKS_REPUT_LEVEL', 'validate' => 'int:4:13', 'type' => 'text:4:4', 'explain' => true],
				'thanks_reput_color'		=> ['lang' => 'THANKS_REPUT_COLOR', 'validate' => 'string', 'type' => 'custom', 'method' => 'build_reput_color_field', 'explain' => true],
				'thanks_reput_color_back'	=> ['lang' => 'THANKS_REPUT_COLOR_BACK', 'validate' => 'string', 'type' => 'custom', 'method' => 'build_reput_color_field', 'explain' => true],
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
			$this->validate_reput_settings($cfg_array, $error);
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

		if ($submit)
		{
			$phpbb_log = $phpbb_container->get('log');
			$phpbb_log->add('admin', $user->data['user_id'], $user->ip, 'LOG_CONFIG_' . strtoupper($mode));

			trigger_error($language->lang('CONFIG_UPDATED') . adm_back_link($this->u_action));
		}

		$this->tpl_name = 'acp_thanks_reput';
		$this->page_title = $display_vars['title'];

		$template->assign_vars([
			'L_TITLE'					=> $language->lang($display_vars['title']),
			'L_TITLE_EXPLAIN'			=> $language->lang($display_vars['title'] . '_EXPLAIN'),
			'S_ERROR'					=> (bool) sizeof($error),
			'ERROR_MSG'					=> implode('<br />', $error),
			'U_ACTION'					=> $this->u_action
		]);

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
					'S_LEGEND'	=> true,
					'LEGEND'	=> $language->lang($vars),
				]);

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
			]);

			unset($display_vars['vars'][$config_key]);
		}
	}

	/**
	 * Validate the rating appearance settings submitted by the administrator.
	 *
	 * @param array $cfg_array Submitted configuration values
	 * @param array $error Validation errors
	 * @return void
	 */
	protected function validate_reput_settings(&$cfg_array, &$error)
	{
		$cfg_array['thanks_reput_style'] = $this->normalize_style(isset($cfg_array['thanks_reput_style']) ? $cfg_array['thanks_reput_style'] : 'bar');

		// A predefined icon must be one of the offered Font Awesome classes.
		if (isset($cfg_array['thanks_reput_icon']))
		{
			$value = is_array($cfg_array['thanks_reput_icon']) ? '' : trim((string) $cfg_array['thanks_reput_icon']);

			if ($value === '')
			{
				$cfg_array['thanks_reput_icon'] = 'fa-star';
			}
			else if (!isset($this->icon_choices[$value]))
			{
				$error[] = $this->language->lang('THANKS_ICON_CLASS_INVALID');
			}
			else
			{
				$cfg_array['thanks_reput_icon'] = $value;
			}
		}

		// Custom icon classes are limited to Font Awesome 4 syntax.
		if (isset($cfg_array['thanks_reput_icon_custom']))
		{
			$value = is_array($cfg_array['thanks_reput_icon_custom']) ? '' : trim((string) $cfg_array['thanks_reput_icon_custom']);

			if ($value !== '' && (strlen($value) > 50 || !preg_match('/^fa-[a-z0-9-]+$/', $value)))
			{
				$error[] = $this->language->lang('THANKS_ICON_CLASS_INVALID');
			}
			else
			{
				$cfg_array['thanks_reput_icon_custom'] = $value;
			}
		}

		// Only HEX colours are accepted. Short values are expanded for storage.
		foreach (['thanks_reput_color', 'thanks_reput_color_back'] as $key)
		{
			if (!isset($cfg_array[$key]))
			{
				continue;
			}

			$value = is_array($cfg_array[$key]) ? '' : trim((string) $cfg_array[$key]);

			if ($value === '')
			{
				$cfg_array[$key] = '';
				continue;
			}

			$normalized = $this->normalize_hex($value);

			if ($normalized === '')
			{
				$error[] = $this->language->lang('THANKS_ICON_COLOR_INVALID');
				continue;
			}

			$cfg_array[$key] = $normalized;
		}
	}

	/**
	 * Normalise the rating display style.
	 *
	 * @param string $value
	 * @return string
	 */
	protected function normalize_style($value)
	{
		return in_array($value, ['bar', 'stars'], true) ? $value : 'bar';
	}

	/**
	 * Resolve the icon used in the stars preview.
	 *
	 * @return string
	 */
	protected function get_preview_icon()
	{
		$custom = trim((string) $this->get_config_value('thanks_reput_icon_custom'));
		$icon = $this->sanitize_icon($custom, '');

		if ($icon === '')
		{
			$icon = $this->sanitize_icon($this->get_config_value('thanks_reput_icon'), 'fa-star');
		}

		return $icon;
	}

	/**
	 * Build the rating display style selector.
	 *
	 * @param string $value Current configuration value
	 * @param string $key Configuration key
	 * @return string
	 */
	public function build_style_field($value, $key)
	{
		$value = $this->normalize_style($value);
		$options = [
			'bar'	=> 'THANKS_REPUT_STYLE_BAR',
			'stars'	=> 'THANKS_REPUT_STYLE_STARS',
		];

		$this->assign_select_options($options, $value);

		return $this->render_field_template('acp_thanks_style_field.html', [
			'THANKS_FIELD_KEY' => $key,
		]);
	}

	/**
	 * Build the stars icon selector with a live preview.
	 *
	 * @param string $value Current configuration value
	 * @param string $key Configuration key
	 * @return string
	 */
	public function build_reput_icon_field($value, $key)
	{
		$fallback = 'fa-star';
		$value = trim((string) $value);

		if ($value === '' || !isset($this->icon_choices[$value]))
		{
			$value = $fallback;
		}

		return $this->render_icon_select($value, $key, $fallback, false, '', [
			'THANKS_FIELD_COLOR_PICKER' => 'thanks_reput_color_picker',
		]);
	}

	/**
	 * Build the custom stars icon class field with a live preview.
	 *
	 * @param string $value Current configuration value
	 * @param string $key Configuration key
	 * @return string
	 */
	public function build_reput_custom_icon_field($value, $key)
	{
		return $this->render_custom_icon_input($value, $key, $this->get_preview_icon(), [
			'THANKS_FIELD_COLOR_PICKER' => 'thanks_reput_color_picker',
		]);
	}

	/**
	 * Build a rating colour picker.
	 *
	 * @param string $value Current configuration value
	 * @param string $key Configuration key
	 * @return string
	 */
	public function build_reput_color_field($value, $key)
	{
		$fallback = ($key === 'thanks_reput_color_back') ? '#d9d9d9' : '#e0a800';

		return $this->render_color_input($value, $key, $fallback);
	}
}
