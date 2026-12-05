/* global phpbb */
(function ($) {
	'use strict';

	var $modal = $('#thanks-modal');

	if (!$modal.length) {
		return;
	}

	var $body = $('body');
	var $users = $('#thanks-modal-users');
	var $empty = $('#thanks-modal-empty');
	var $more = $('#thanks-modal-more');
	var $footer = $('#thanks-modal-footer');
	var $clear = $('#thanks-modal-clear');
	var $total = $('#thanks-modal-total');
	var $title = $('#thanks-modal-title');
	var defaultTitle = $title.text();
	var currentUrl = '';
	var nextStart = 0;
	var loading = false;
	var lastTrigger = null;
	var restoreFocus = false;
	var xhr = null;

	function setLoading(isLoading) {
		loading = isLoading;
		$more.prop('disabled', isLoading);
	}

	function focusables() {
		return $modal.find('.thanks-modal-dialog')
			.find('a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])')
			.filter(':visible');
	}

	function trapFocus(event) {
		if (event.keyCode !== 9) {
			return;
		}

		var $items = focusables();

		if (!$items.length) {
			event.preventDefault();
			return;
		}

		var first = $items[0];
		var last = $items[$items.length - 1];

		if (event.shiftKey && document.activeElement === first) {
			event.preventDefault();
			last.focus();
		} else if (!event.shiftKey && document.activeElement === last) {
			event.preventDefault();
			first.focus();
		}
	}

	function load(first) {
		if (loading) {
			return;
		}

		setLoading(true);

		if (first) {
			$users.empty();
			$empty.prop('hidden', true);
			$more.prop('hidden', true);
			$footer.prop('hidden', true);
			$clear.prop('hidden', true);
			$total.text($modal.attr('data-l-loading') || '');
		}

		var data = first ? {} : {start: nextStart};

		xhr = $.ajax({
			url: currentUrl,
			data: data,
			dataType: 'json',
			cache: false,
			headers: {
				'X-Requested-With': 'XMLHttpRequest'
			}
		})
			.done(function (response) {
				if (response.html) {
					$users.append(response.html);
				}

				$total.text(response.total_label || '');
				nextStart = parseInt(response.next_start, 10) || 0;

				if (response.title) {
					$title.text(response.title);
				}

				if (parseInt(response.total, 10) === 0) {
					$empty.text(response.empty_label || $modal.attr('data-l-empty') || '').prop('hidden', false);
				} else {
					$empty.prop('hidden', true);
				}

				$more.prop('hidden', !response.has_more);
				$footer.prop('hidden', !response.has_more);

				if (response.can_clear && response.clear_url) {
					$clear.attr('href', response.clear_url).prop('hidden', false);
				} else {
					$clear.prop('hidden', true);
				}
			})
			.fail(function () {
				$total.text('');
				$empty.text($modal.attr('data-l-error') || '').prop('hidden', false);
				$more.prop('hidden', true);
				$footer.prop('hidden', true);
				$clear.prop('hidden', true);
			})
			.always(function () {
				setLoading(false);
				xhr = null;
			});
	}

	function open(trigger, keyboard) {
		if (xhr) {
			xhr.abort();
			xhr = null;
			setLoading(false);
		}

		lastTrigger = trigger;
		restoreFocus = !!keyboard;
		currentUrl = trigger.attr('href');
		nextStart = 0;

		if (!currentUrl) {
			return;
		}

		$modal.removeAttr('hidden').removeAttr('inert');
		$title.text(defaultTitle);
		$body.addClass('thanks-modal-open');
		$modal.find('.thanks-modal-close').trigger('focus');
		load(true);
	}

	function close() {
		if (xhr) {
			xhr.abort();
			xhr = null;
		}

		// Move focus out of the dialog before hiding it from the accessibility tree.
		var active = document.activeElement;

		if ($modal[0].contains(active)) {
			if (restoreFocus && lastTrigger) {
				lastTrigger.trigger('focus');
			} else if (active && active.blur) {
				active.blur();
			}
		}

		$modal.attr('hidden', 'hidden').attr('inert', 'inert');
		$body.removeClass('thanks-modal-open');
		$users.empty();
		$empty.prop('hidden', true);
		$more.prop('hidden', true);
		$footer.prop('hidden', true);
		$clear.prop('hidden', true);
		$total.text('');
		$title.text(defaultTitle);
		setLoading(false);

		lastTrigger = null;
		restoreFocus = false;
	}

	$(document).on('click', '[data-thanks-modal]', function (event) {
		if (event.which === 2 || event.ctrlKey || event.metaKey || event.shiftKey) {
			return;
		}

		event.preventDefault();
		open($(this), event.detail === 0);
	});

	$modal.on('click', '[data-thanks-modal-close]', function (event) {
		event.preventDefault();
		close();
	});

	$more.on('click', function () {
		load(false);
	});

	$(document).on('keydown.thanksModal', function (event) {
		if ($modal.prop('hidden') || $modal.is('[hidden]')) {
			return;
		}

		if (event.keyCode === 27) {
			event.preventDefault();
			close();
			return;
		}

		trapFocus(event);
	});
})(jQuery);
