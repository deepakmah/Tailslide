/**
 * Instant YouTube Shorts URL Converter
 * Converts URLs immediately as they're typed
 */

define([
    'jquery',
    'domReady!'
], function ($) {
    'use strict';

    var converter = {
        patterns: [
            /^https?:\/\/(?:www\.)?youtube\.com\/shorts\/([a-zA-Z0-9_-]+)(\?.*)?$/i,
            /^https?:\/\/youtu\.be\/shorts\/([a-zA-Z0-9_-]+)(\?.*)?$/i
        ],

        isShorts: function(url) {
            return this.patterns.some(function(pattern) {
                return pattern.test(url);
            });
        },

        convert: function(url) {
            var videoId = null;
            this.patterns.forEach(function(pattern) {
                var matches = url.match(pattern);
                if (matches && matches[1]) {
                    videoId = matches[1];
                }
            });
            
            return videoId ? 'https://www.youtube.com/watch?v=' + videoId : null;
        },

        processField: function($field) {
            var url = $field.val().trim();
            if (url && this.isShorts(url)) {
                var converted = this.convert(url);
                if (converted) {
                    $field.val(converted);
                    this.showMessage($field, converted);
                    console.log('🎬 Converted:', url, '→', converted);
                    return true;
                }
            }
            return false;
        },

        showMessage: function($field, convertedUrl) {
            var $container = $field.closest('.admin__field-control');
            var $msg = $container.find('.conversion-msg');
            
            if ($msg.length === 0) {
                $msg = $('<div class="conversion-msg"></div>');
                $field.after($msg);
            }
            
            $msg.html('<div style="margin-top:5px;padding:5px;background:#e8f5e8;border-left:3px solid #4caf50;font-size:11px;color:#2e7d32;">✅ Converted to: ' + convertedUrl + '</div>');
            
            setTimeout(function() {
                $msg.fadeOut();
            }, 3000);
        },

        init: function() {
            var self = this;
            
            // Convert immediately on input
            $(document).on('input paste', 'input[name*="video_url"]', function() {
                var $field = $(this);
                setTimeout(function() {
                    self.processField($field);
                }, 150);
            });

            // Convert before any clicks
            $(document).on('click', '*', function(e) {
                $('input[name*="video_url"]').each(function() {
                    self.processField($(this));
                });
            });

            console.log('🚀 Instant YouTube Shorts Converter ready!');
        }
    };

    // Auto-initialize
    $(document).ready(function() {
        converter.init();
    });

    return converter;
});
