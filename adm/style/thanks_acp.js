/**
 * Thanks For Posts - ACP live previews for the icon, colour and rating fields.
 */
(function () {
	'use strict';

	function byId(id)
	{
		return document.getElementById(id);
	}

	function normalizeHex(value)
	{
		value = (value || '').trim();

		if (/^#[0-9a-fA-F]{3}$/.test(value))
		{
			return ('#' + value[1] + value[1] + value[2] + value[2] + value[3] + value[3]).toLowerCase();
		}

		if (/^#[0-9a-fA-F]{6}$/.test(value))
		{
			return value.toLowerCase();
		}

		return '';
	}

	function isIcon(value)
	{
		value = (value || '').trim();

		return value.length > 0 && value.length <= 50 && /^fa-[a-z0-9-]+$/.test(value);
	}

	function setClass(id, className)
	{
		var element = byId(id);

		if (element)
		{
			element.className = className;
		}
	}

	function setColor(id, color)
	{
		var element = byId(id);

		if (element)
		{
			element.style.color = color;
		}
	}

	// Thanks button fields (acp_thanks.html)

	var mainSelect = byId('thanks_icon');
	var mainCustom = byId('thanks_icon_custom');
	var thankedSelect = byId('thanks_icon_thanked');
	var thankedCustom = byId('thanks_icon_thanked_custom');
	var mainColorInput = byId('thanks_icon_color');
	var thankedColorInput = byId('thanks_icon_color_thanked');

	function mainIcon()
	{
		if (mainCustom && isIcon(mainCustom.value))
		{
			return mainCustom.value.trim();
		}

		if (mainSelect && isIcon(mainSelect.value))
		{
			return mainSelect.value;
		}

		return 'fa-thumbs-o-up';
	}

	function thankedSelectIcon()
	{
		if (thankedSelect && isIcon(thankedSelect.value))
		{
			return thankedSelect.value;
		}

		return mainIcon();
	}

	function thankedIcon()
	{
		if (thankedCustom && isIcon(thankedCustom.value))
		{
			return thankedCustom.value.trim();
		}

		return thankedSelectIcon();
	}

	function mainPreviewColor()
	{
		return normalizeHex(mainColorInput ? mainColorInput.value : '') || '#8f8f8f';
	}

	function thankedPreviewColor()
	{
		return normalizeHex(thankedColorInput ? thankedColorInput.value : '') || normalizeHex(mainColorInput ? mainColorInput.value : '') || '#8f8f8f';
	}

	function refreshThanksIcons()
	{
		setClass('thanks_icon_preview', 'icon fa fa-fw ' + ((mainSelect && isIcon(mainSelect.value)) ? mainSelect.value : 'fa-thumbs-o-up'));
		setClass('thanks_icon_custom_preview', 'icon fa fa-fw ' + mainIcon());
		setClass('thanks_icon_thanked_preview', 'icon fa fa-fw ' + thankedSelectIcon());
		setClass('thanks_icon_thanked_custom_preview', 'icon fa fa-fw ' + thankedIcon());
	}

	function refreshThanksColors()
	{
		setColor('thanks_icon_preview', mainPreviewColor());
		setColor('thanks_icon_custom_preview', mainPreviewColor());
		setColor('thanks_icon_thanked_preview', thankedPreviewColor());
		setColor('thanks_icon_thanked_custom_preview', thankedPreviewColor());

		if (refreshThankedSwatch)
		{
			refreshThankedSwatch();
		}
	}

	// Rating fields (acp_thanks_reput.html)

	var styleSelect = byId('thanks_reput_style');
	var ratingIconSelect = byId('thanks_reput_icon');
	var ratingIconCustom = byId('thanks_reput_icon_custom');
	var ratingHeight = byId('thanks_reput_height');
	var ratingLevel = byId('thanks_reput_level');
	var ratingColorInput = byId('thanks_reput_color');
	var ratingColorBackInput = byId('thanks_reput_color_back');
	var ratingPreview = byId('thanks_reput_preview');
	var ratingPreviewValue = byId('thanks_reput_preview_value');

	function ratingIcon()
	{
		if (ratingIconCustom && isIcon(ratingIconCustom.value))
		{
			return ratingIconCustom.value.trim();
		}

		if (ratingIconSelect && isIcon(ratingIconSelect.value))
		{
			return ratingIconSelect.value;
		}

		return 'fa-star';
	}

	function ratingColor(input, fallback)
	{
		return normalizeHex(input ? input.value : '') || fallback;
	}

	function refreshRatingIconPreview()
	{
		var color = ratingColor(ratingColorInput, '#e0a800');

		setClass('thanks_reput_icon_preview', 'icon fa fa-fw ' + ((ratingIconSelect && isIcon(ratingIconSelect.value)) ? ratingIconSelect.value : 'fa-star'));
		setClass('thanks_reput_icon_custom_preview', 'icon fa fa-fw ' + ratingIcon());
		setColor('thanks_reput_icon_preview', color);
		setColor('thanks_reput_icon_custom_preview', color);
	}

	function renderRatingPreview()
	{
		if (!ratingPreview)
		{
			return;
		}

		var style = styleSelect ? styleSelect.value : 'bar';
		var size = Math.max(1, parseInt(ratingHeight ? ratingHeight.value : '15', 10) || 15);
		var level = Math.max(1, parseInt(ratingLevel ? ratingLevel.value : '10', 10) || 10);
		var width = size * level;
		var color = ratingColor(ratingColorInput, '#e0a800');
		var colorBack = ratingColor(ratingColorBackInput, '#d9d9d9');
		var icon = ratingIcon();

		ratingPreview.className = 'thanks-reput is-' + (style === 'stars' ? 'stars' : 'bar');
		ratingPreview.style.cssText = '--thanks-reput-percent: 60%; --thanks-reput-size: ' + size + 'px; --thanks-reput-width: ' + width + 'px; --thanks-reput-color: ' + color + '; --thanks-reput-color-back: ' + colorBack + ';';

		if (style === 'stars')
		{
			var icons = '';

			for (var i = 0; i < level; i++)
			{
				icons += '<i class="icon fa fa-fw ' + icon + '" aria-hidden="true"></i>';
			}

			ratingPreview.innerHTML = '<span class="thanks-reput-row thanks-reput-back">' + icons + '</span><span class="thanks-reput-clip"><span class="thanks-reput-row">' + icons + '</span></span>';
		}
		else
		{
			ratingPreview.innerHTML = '<span class="thanks-reput-fill"></span>';
		}

		if (ratingPreviewValue)
		{
			ratingPreviewValue.textContent = '60%';
		}
	}

	function refreshRatingAll()
	{
		refreshRatingIconPreview();
		renderRatingPreview();
	}

	// Colour fields

	var refreshThankedSwatch = null;

	function bindColor(textId, pickerId, swatchId, options)
	{
		options = options || {};

		var text = byId(textId);
		var picker = byId(pickerId);
		var swatch = byId(swatchId);
		var fallback = options.fallbackId ? byId(options.fallbackId) : null;
		var defaultColor = options.defaultColor || '#8f8f8f';

		if (!text || !picker)
		{
			return function () {};
		}

		function fallbackColor()
		{
			return (fallback ? (normalizeHex(fallback.value) || defaultColor) : defaultColor);
		}

		function apply(value)
		{
			var hex = normalizeHex(value) || fallbackColor();

			picker.value = hex;

			if (swatch)
			{
				swatch.style.backgroundColor = hex;
			}
		}

		text.addEventListener('input', function () {
			apply(text.value);

			if (options.onChange)
			{
				options.onChange();
			}
		});

		text.addEventListener('change', function () {
			var hex = normalizeHex(text.value);

			if (hex)
			{
				text.value = hex;
			}

			apply(text.value);

			if (options.onChange)
			{
				options.onChange();
			}
		});

		picker.addEventListener('input', function () {
			text.value = picker.value;
			apply(picker.value);

			if (options.onChange)
			{
				options.onChange();
			}
		});

		apply(text.value);

		return function () {
			apply(text.value);
		};
	}

	if (mainColorInput || thankedColorInput)
	{
		bindColor('thanks_icon_color', 'thanks_icon_color_picker', null, {
			defaultColor: '#8f8f8f',
			onChange: refreshThanksColors
		});

		refreshThankedSwatch = bindColor('thanks_icon_color_thanked', 'thanks_icon_color_thanked_picker', null, {
			fallbackId: 'thanks_icon_color',
			defaultColor: '#8f8f8f',
			onChange: refreshThanksColors
		});
	}

	if (ratingColorInput || ratingColorBackInput)
	{
		bindColor('thanks_reput_color', 'thanks_reput_color_picker', 'thanks_reput_color_swatch', {
			defaultColor: '#e0a800',
			onChange: refreshRatingAll
		});

		bindColor('thanks_reput_color_back', 'thanks_reput_color_back_picker', 'thanks_reput_color_back_swatch', {
			defaultColor: '#d9d9d9',
			onChange: renderRatingPreview
		});
	}

	[mainSelect, mainCustom, thankedSelect, thankedCustom].forEach(function (element) {
		if (element)
		{
			element.addEventListener('input', refreshThanksIcons);
			element.addEventListener('change', refreshThanksIcons);
		}
	});

	[styleSelect, ratingIconSelect, ratingIconCustom, ratingHeight, ratingLevel].forEach(function (element) {
		if (element)
		{
			element.addEventListener('input', refreshRatingAll);
			element.addEventListener('change', refreshRatingAll);
		}
	});

	if (mainSelect || thankedSelect)
	{
		refreshThanksIcons();
		refreshThanksColors();
	}

	if (styleSelect || ratingPreview || ratingIconSelect)
	{
		refreshRatingAll();
	}
})();
