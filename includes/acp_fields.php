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

namespace gfksx\thanksforposts\includes;

/**
 * Shared ACP field builders for the thanks and rating appearance settings.
 *
 * The markup lives in the adm/style/acp_thanks_*.html templates.
 */
trait acp_fields
{
	/**
	 * Font Awesome icons available for selection.
	 *
	 * @var array
	 */
	var $icon_choices = [
		'fa-thumbs-o-up'	=> 'THANKS_ICON_THUMBS_UP_O',
		'fa-thumbs-up'		=> 'THANKS_ICON_THUMBS_UP',
		'fa-thumbs-o-down'	=> 'THANKS_ICON_THUMBS_DOWN_O',
		'fa-thumbs-down'	=> 'THANKS_ICON_THUMBS_DOWN',
		'fa-heart-o'		=> 'THANKS_ICON_HEART_O',
		'fa-heart'			=> 'THANKS_ICON_HEART',
		'fa-star-o'			=> 'THANKS_ICON_STAR_O',
		'fa-star'			=> 'THANKS_ICON_STAR',
		'fa-check'			=> 'THANKS_ICON_CHECK',
		'fa-check-circle'	=> 'THANKS_ICON_CHECK_CIRCLE',
		'fa-plus'			=> 'THANKS_ICON_PLUS',
		'fa-plus-circle'	=> 'THANKS_ICON_PLUS_CIRCLE',
		'fa-smile-o'		=> 'THANKS_ICON_SMILE_O',
		'fa-trophy'			=> 'THANKS_ICON_TROPHY',
		'fa-hand-o-up'		=> 'THANKS_ICON_HAND_UP',
		'fa-gift'			=> 'THANKS_ICON_GIFT',
	];

	/** @var \phpbb\template\template */
	var $template;

	/**
	 * Build an icon selector with a live preview.
	 *
	 * @param string $value Current configuration value
	 * @param string $key Configuration key
	 * @param string $fallback Icon used when the value is empty or invalid
	 * @param bool $allow_empty Whether an empty (inherit) option is offered
	 * @param string $empty_label Label for the empty option
	 * @param array $extra Additional template variables
	 * @return string
	 */
	protected function render_icon_select($value, $key, $fallback, $allow_empty = false, $empty_label = '', array $extra = [])
	{
		$value = trim((string) $value);
		$preview = settings::sanitize_icon($value, $fallback);

		$this->assign_select_options($this->icon_choices, $value, $allow_empty ? $empty_label : null);

		return $this->render_field_template('acp_thanks_icon_field.html', array_merge([
			'THANKS_FIELD_KEY'				=> $key,
			'THANKS_FIELD_PREVIEW'			=> $preview,
			'S_THANKS_FIELD_COLOR'			=> false,
			'THANKS_FIELD_COLOR_KEY'		=> '',
			'THANKS_FIELD_COLOR_VALUE'		=> '',
			'THANKS_FIELD_COLOR_PICKER'		=> '',
			'THANKS_FIELD_COLOR_PICKER_ID'	=> '',
		], $extra));
	}

	/**
	 * Assign options for a select field.
	 *
	 * @param array $options Option value => language key pairs
	 * @param string $selected Currently selected value
	 * @param string|null $empty_label Label for an empty option, null to omit it
	 * @return void
	 */
	protected function assign_select_options(array $options, $selected, $empty_label = null)
	{
		$this->template->destroy_block_vars('thanks_field_options');

		if ($empty_label !== null)
		{
			$this->template->assign_block_vars('thanks_field_options', [
				'VALUE'			=> '',
				'LABEL'			=> $empty_label,
				'S_SELECTED'	=> ($selected === ''),
			]);
		}

		foreach ($options as $value => $label)
		{
			$this->template->assign_block_vars('thanks_field_options', [
				'VALUE'			=> $value,
				'LABEL'			=> $this->language->lang($label),
				'S_SELECTED'	=> ($value === $selected),
			]);
		}
	}

	/**
	 * Build a custom Font Awesome class field with a live preview.
	 *
	 * @param string $value Current configuration value
	 * @param string $key Configuration key
	 * @param string $fallback Icon used when the field is empty
	 * @param array $extra Additional template variables
	 * @return string
	 */
	protected function render_custom_icon_input($value, $key, $fallback, array $extra = [])
	{
		$value = trim((string) $value);
		$preview = ($value !== '') ? settings::sanitize_icon($value, $fallback) : $fallback;

		return $this->render_field_template('acp_thanks_icon_custom_field.html', array_merge([
			'THANKS_FIELD_KEY'				=> $key,
			'THANKS_FIELD_VALUE'			=> $this->escape($value),
			'THANKS_FIELD_PREVIEW'			=> $preview,
			'THANKS_FIELD_COLOR_PICKER'		=> '',
		], $extra));
	}

	/**
	 * Build a HEX colour picker with a manual text field and a swatch.
	 *
	 * @param string $value Current configuration value
	 * @param string $key Configuration key
	 * @param string $fallback Colour used when the value is empty
	 * @return string
	 */
	protected function render_color_input($value, $key, $fallback = '#8f8f8f')
	{
		$value = trim((string) $value);
		$picker_value = settings::normalize_hex($value) ?: settings::normalize_hex($fallback) ?: '#8f8f8f';

		return $this->render_field_template('acp_thanks_color_field.html', [
			'THANKS_FIELD_KEY'		=> $key,
			'THANKS_FIELD_VALUE'	=> $this->escape($value),
			'THANKS_FIELD_PICKER'	=> $picker_value,
		]);
	}

	/**
	 * Render an ACP field partial with the current template variables.
	 *
	 * @param string $filename Template file name
	 * @param array $vars Template variables
	 * @return string
	 */
	protected function render_field_template($filename, array $vars)
	{
		$this->template->assign_vars($vars);

		return $this->template->assign_display($filename);
	}

	/**
	 * Validate a predefined icon selection from the offered choices.
	 *
	 * @param array  $cfg_array Submitted configuration values
	 * @param string $key       Configuration key
	 * @param string $default   Value used when the field is empty
	 * @param array  $error     Validation errors
	 * @return void
	 */
	protected function validate_icon_choice(&$cfg_array, $key, $default, &$error)
	{
		if (!isset($cfg_array[$key]))
		{
			return;
		}

		$value = is_array($cfg_array[$key]) ? '' : trim((string) $cfg_array[$key]);
		$cfg_array[$key] = $value;

		if ($value === '')
		{
			$cfg_array[$key] = $default;
			return;
		}

		if (!isset($this->icon_choices[$value]))
		{
			$error[] = $this->language->lang('THANKS_ICON_CLASS_INVALID');
		}
	}

	/**
	 * Validate a custom Font Awesome icon class.
	 *
	 * @param array  $cfg_array Submitted configuration values
	 * @param string $key       Configuration key
	 * @param array  $error     Validation errors
	 * @return void
	 */
	protected function validate_custom_icon(&$cfg_array, $key, &$error)
	{
		if (!isset($cfg_array[$key]))
		{
			return;
		}

		$value = is_array($cfg_array[$key]) ? '' : trim((string) $cfg_array[$key]);
		$cfg_array[$key] = $value;

		if ($value !== '' && !settings::is_valid_icon($value))
		{
			$error[] = $this->language->lang('THANKS_ICON_CLASS_INVALID');
		}
	}

	/**
	 * Validate and normalise a HEX colour setting.
	 *
	 * @param array  $cfg_array Submitted configuration values
	 * @param string $key       Configuration key
	 * @param array  $error     Validation errors
	 * @return void
	 */
	protected function validate_color_setting(&$cfg_array, $key, &$error)
	{
		if (!isset($cfg_array[$key]))
		{
			return;
		}

		$value = is_array($cfg_array[$key]) ? '' : trim((string) $cfg_array[$key]);

		if ($value === '')
		{
			$cfg_array[$key] = '';
			return;
		}

		$normalized = settings::normalize_hex($value);

		if ($normalized === '')
		{
			$error[] = $this->language->lang('THANKS_ICON_COLOR_INVALID');
			return;
		}

		$cfg_array[$key] = $normalized;
	}

	/**
	 * Get a configuration value from the object currently being edited.
	 *
	 * @param string $key
	 * @return mixed
	 */
	protected function get_config_value($key)
	{
		if (is_array($this->new_config))
		{
			return $this->new_config[$key] ?? '';
		}

		return isset($this->new_config[$key]) ? $this->new_config[$key] : '';
	}

	/**
	 * Escape a value for use in an HTML attribute.
	 *
	 * @param string $value
	 * @return string
	 */
	protected function escape($value)
	{
		return utf8_htmlspecialchars((string) $value);
	}
}
