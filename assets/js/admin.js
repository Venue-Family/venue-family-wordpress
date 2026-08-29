/**
 * Venue Family — WordPress Admin Scripts
 */
jQuery(document).ready(function ($) {
    'use strict';

    // Initialize Color Picker
    if ($.fn.wpColorPicker) {
        $('.vf-color-field').wpColorPicker();
    }

    var $feedback = $('#vf-ajax-feedback');

    function showFeedback(message, isSuccess) {
        $feedback
            .removeClass('notice-info notice-success notice-error')
            .addClass(isSuccess ? 'notice-success' : 'notice-error')
            .find('p')
            .text(message);
        $feedback.slideDown(200);
    }

    // Test Connection Button
    $('#vf-test-connection-btn').on('click', function (e) {
        e.preventDefault();
        var $btn = $(this);
        var originalHtml = $btn.html();

        $btn.prop('disabled', true).text(vfAdminData.strings.testing);

        $.post(vfAdminData.ajaxUrl, {
            action: 'vf_test_connection',
            nonce: vfAdminData.nonce
        })
            .done(function (response) {
                if (response.success && response.data) {
                    showFeedback(response.data.message, true);
                } else {
                    var msg = (response.data && response.data.message) ? response.data.message : 'Connection failed.';
                    showFeedback(msg, false);
                }
            })
            .fail(function (xhr) {
                showFeedback('Server error testing connection: HTTP ' + xhr.status, false);
            })
            .always(function () {
                $btn.prop('disabled', false).html(originalHtml);
            });
    });

    // Flush Cache Button
    $('#vf-flush-cache-btn').on('click', function (e) {
        e.preventDefault();
        var $btn = $(this);
        var originalHtml = $btn.html();

        $btn.prop('disabled', true).text(vfAdminData.strings.flushing);

        $.post(vfAdminData.ajaxUrl, {
            action: 'vf_flush_cache',
            nonce: vfAdminData.nonce
        })
            .done(function (response) {
                if (response.success && response.data) {
                    showFeedback(response.data.message, true);
                } else {
                    showFeedback('Failed to flush cache.', false);
                }
            })
            .fail(function (xhr) {
                showFeedback('Server error flushing cache: HTTP ' + xhr.status, false);
            })
            .always(function () {
                $btn.prop('disabled', false).html(originalHtml);
            });
    });
});
