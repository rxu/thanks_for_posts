/* global phpbb */

(function($) {  // Avoid conflicts with other libraries

'use strict';

phpbb.addAjaxCallback('handle_thanks', function(res) {

	var mode = res.mode;
	var postContentId = '#post_content' + res.post_id;
	var postReputId = '#div_post_reput' + res.post_id;
	var givenTitle = '<strong>' + res.l_given + res.l_colon + '</strong> ';
	var receivedTitle = '<strong>' + res.l_received + res.l_colon + '</strong> ';
	var thanksLinkId = '[id="lnk_thanks_post' + res.post_id + '"]';
	var thanksListId = '[id="list_thanks' + res.post_id + '"]';
	var userGiveId = '[data-user-give-id="' + res.from_id + '"]';
	var userReceiveId = '[data-user-receive-id="' + res.to_id + '"]';

	var l_thanks_received = res.l_thanks_received;
	var l_thanks_given = res.l_thanks_given;
	var l_thanks_info_give = res.l_thanks_info_give;
	var l_thanks_info_remove = res.l_thanks_info_remove;

	var u_received = '<a href="' + res.u_received + '">' + l_thanks_received + '</a>';
	var u_given = '<a href="' + res.u_given + '">' + l_thanks_given + '</a>';

	var thanksLink = $(thanksLinkId);
	var thanksList = $(thanksListId);
	var userGive = $(userGiveId);
	var userReceive = $(userReceiveId);

	$.notify.defaults({
		autoHideDelay: 2000
	});

	var thanksPill = thanksLink.closest('.thanks-pill');
	var isClassic = !thanksPill.length;
	var thanksIcon = thanksLink.find('.thanks-icon');
	var thanksBadge = $('.thanks-badge[data-post-id="' + res.post_id + '"]');
	var thanksLabel = thanksLink.find('.thanks-label');
	var unthankedIcon = thanksLink.attr('data-icon-unthanked') || 'fa-thumbs-o-up';
	var thankedIcon = thanksLink.attr('data-icon-thanked') || unthankedIcon;

	thanksLink.blur();
	thanksPill.toggleClass('is-thanked', mode == 'insert');

	if (isClassic)
	{
		thanksLink.toggleClass('is-thanked', mode == 'insert');
	}

	thanksIcon.removeClass(unthankedIcon + ' ' + thankedIcon).addClass(mode == 'insert' ? thankedIcon : unthankedIcon);
	thanksLabel.text(mode == 'insert' ? res.l_remove_thanks_short : res.l_thank_post_short);

	if (thanksBadge.length) {
		thanksBadge.text(res.post_thanks_count).attr('title', res.l_thanks_count);
	}

	thanksLink.each(function() {
		if (mode == 'insert') {
			this.href = this.href.replace(/([?&])thanks=/, '$1rthanks=');
		} else {
			this.href = this.href.replace(/([?&])rthanks=/, '$1thanks=');
		}
		this.title = this.title.replace((mode == 'insert') ? res.l_thank_post : res.l_remove_thanks, (mode == 'insert') ? res.l_remove_thanks : res.l_thank_post);
	})

	if (mode == 'insert') { // Handle thanks addition
		if (res.received_count == 1) { // Handle received thanks count in posts miniprofiles
			userReceive.html(receivedTitle + u_received);
		} else {
			$('a', userReceive).html(l_thanks_received);
		}

		if (res.given_count == 1) { // Handle given thanks count in posts miniprofiles
			userGive.html(givenTitle + u_given);
		} else {
			$('a', userGive).html(l_thanks_given);
		}

		if (!res.s_remove_thanks) { // Remove un-thank button if thanks removal is not allowed
			var readonlyClass = 'thanks-action is-readonly';

			if (isClassic)
			{
				readonlyClass += ' button button-icon-only thanks-classic-action';

				if (mode == 'insert')
				{
					readonlyClass += ' is-thanked';
				}
			}

			var readonly = $('<span/>', {
				'class': readonlyClass
			});

			readonly.append($('<i/>', {
				'class': 'icon fa fa-fw thanks-icon ' + thankedIcon,
				'aria-hidden': 'true'
			}));
			readonly.append($('<span/>', {
				'class': 'sr-only thanks-label'
			}).text(res.l_thank_post_short));

			thanksLink.replaceWith(readonly);
			thanksPill.addClass('is-readonly');
		}

		$.notify(l_thanks_info_give, "success");
	} else 	if (mode == 'delete') { // Handle thanks deletion
		if (res.received_count == 0) { // Handle received thanks count in posts miniprofiles
			userReceive.html('');
		} else {
			$('a', userReceive).html(l_thanks_received);
		}

		if (res.given_count == 0) { // Handle given thanks count in posts miniprofiles
			userGive.html('');
		} else {
			$('a', userGive).html(l_thanks_given);
		}

		$.notify(l_thanks_info_remove, "warn");
	}

	// Handle posts thanker lists and ratings. The list and the rating block
	// live in different containers in the pill layout, so replace them
	// separately to keep both in place.
	if (typeof res.html_thanks !== 'undefined')
	{
		thanksList.replaceWith(res.html_thanks);
	}
	else
	{
		thanksList.remove();
	}

	if (typeof res.html_reput !== 'undefined')
	{
		$(postReputId).replaceWith(res.html_reput);
	}
	else
	{
		$(postReputId).replaceWith(res.html);
	}

	// Refresh existing post ratings on the page if leader post rating changes
	if (!$.isEmptyObject(res.post_reput_html)) {
		$.each(res.post_reput_html, function(key, value) {
			var postReputId = '#div_post_reput' + key;
			$(postReputId).replaceWith(value);
		});
	}
});

})(jQuery); // Avoid conflicts with other libraries
