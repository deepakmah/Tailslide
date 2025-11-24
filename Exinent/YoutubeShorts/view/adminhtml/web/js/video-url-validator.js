/**
 * Exinent Youtube Shorts Extension
 * 
 * @category  Exinent
 * @package   Exinent_YoutubeShorts
 * @author    Exinent LLC
 * @copyright Copyright (c) 2024 Exinent LLC
 */

define([
    'jquery',
    'mage/translate'
], function ($, $t) {
    'use strict';

    return {
        /**
         * YouTube Shorts URL patterns
         */
        youtubeShortsPatterns: [
            /^https?:\/\/(?:www\.)?youtube\.com\/shorts\/([a-zA-Z0-9_-]+)(\?.*)?$/i,
            /^https?:\/\/youtu\.be\/shorts\/([a-zA-Z0-9_-]+)(\?.*)?$/i
        ],

        /**
         * Regular YouTube URL patterns
         */
        youtubeRegularPatterns: [
            /^https?:\/\/(?:www\.)?youtube\.com\/watch\?v=([a-zA-Z0-9_-]+)(&.*)?$/i,
            /^https?:\/\/youtu\.be\/([a-zA-Z0-9_-]+)(\?.*)?$/i
        ],

        /**
         * Check if URL is a YouTube Shorts URL
         *
         * @param {string} url
         * @returns {boolean}
         */
        isYoutubeShortsUrl: function (url) {
            if (!url) {
                return false;
            }

            return this.youtubeShortsPatterns.some(function (pattern) {
                return pattern.test(url);
            });
        },

        /**
         * Check if URL is any valid YouTube URL
         *
         * @param {string} url
         * @returns {boolean}
         */
        isValidYoutubeUrl: function (url) {
            if (!url) {
                return false;
            }

            // Check for shorts URL
            if (this.isYoutubeShortsUrl(url)) {
                return true;
            }

            // Check for regular YouTube URL
            return this.youtubeRegularPatterns.some(function (pattern) {
                return pattern.test(url);
            });
        },

        /**
         * Convert YouTube Shorts URL to regular YouTube URL
         *
         * @param {string} shortsUrl
         * @returns {string|null}
         */
        convertShortsToRegularUrl: function (shortsUrl) {
            var videoId = this.getVideoIdFromShortsUrl(shortsUrl);
            if (videoId) {
                return 'https://www.youtube.com/watch?v=' + videoId;
            }
            return null;
        },

        /**
         * Extract video ID from YouTube Shorts URL
         *
         * @param {string} url
         * @returns {string|null}
         */
        getVideoIdFromShortsUrl: function (url) {
            if (!url) {
                return null;
            }

            var videoId = null;
            this.youtubeShortsPatterns.some(function (pattern) {
                var matches = url.match(pattern);
                if (matches && matches[1]) {
                    videoId = matches[1];
                    return true;
                }
                return false;
            });

            return videoId;
        },

        /**
         * Validate video URL and show appropriate messages
         *
         * @param {string} url
         * @param {jQuery} messageContainer
         * @returns {boolean}
         */
        validateAndShowMessage: function (url, messageContainer) {
            var isValid = this.isValidYoutubeUrl(url);
            
            if (messageContainer) {
                messageContainer.empty();
                
                if (url && !isValid) {
                    messageContainer.append(
                        '<div class="message message-error">' +
                        $t('Please enter a valid YouTube URL or YouTube Shorts URL.') +
                        '</div>'
                    );
                } else if (this.isYoutubeShortsUrl(url)) {
                    messageContainer.append(
                        '<div class="message message-notice">' +
                        $t('YouTube Shorts URL detected. It will be automatically converted for compatibility.') +
                        '</div>'
                    );
                }
            }

            return isValid;
        },

        /**
         * Initialize video URL validation for form fields
         *
         * @param {string} fieldSelector
         * @param {string} messageContainerSelector
         */
        initValidation: function (fieldSelector, messageContainerSelector) {
            var self = this;
            
            $(document).on('blur change', fieldSelector, function () {
                var url = $(this).val();
                var messageContainer = $(messageContainerSelector);
                
                if (url) {
                    self.validateAndShowMessage(url, messageContainer);
                }
            });
        }
    };
});
