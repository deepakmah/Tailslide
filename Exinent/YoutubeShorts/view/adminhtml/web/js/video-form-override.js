/**
 * Exinent Youtube Shorts Extension - Form Override
 * 
 * @category  Exinent
 * @package   Exinent_YoutubeShorts
 * @author    Exinent LLC
 * @copyright Copyright (c) 2024 Exinent LLC
 */

define([
    'jquery',
    'Exinent_YoutubeShorts/js/video-url-validator',
    'domReady!'
], function ($, validator) {
    'use strict';

    var videoFormOverride = {
        init: function () {
            this.overrideVideoValidation();
            this.interceptFormSubmissions();
            this.interceptAjaxRequests();
        },

        overrideVideoValidation: function () {
            // Override the core video validation
            var originalValidateVideoUrl = window.validateVideoUrl;
            window.validateVideoUrl = function (url) {
                if (validator.isValidYoutubeUrl(url)) {
                    return true;
                }
                if (originalValidateVideoUrl) {
                    return originalValidateVideoUrl(url);
                }
                return true;
            };
        },

        interceptFormSubmissions: function () {
            var self = this;
            
            // Intercept "Get Video Information" button clicks
            $(document).on('click', '[data-action="get-video-information"], .get-video-information', function (e) {
                self.convertUrlsInForm($(this).closest('.admin__field-control, form'));
            });

            // Intercept form submissions
            $(document).on('submit', 'form', function (e) {
                self.convertUrlsInForm($(this));
            });
        },

        interceptAjaxRequests: function () {
            var self = this;
            var originalAjax = $.ajax;
            
            $.ajax = function (options) {
                // Convert shorts URLs in request data
                if (options.data) {
                    options.data = self.convertUrlsInData(options.data);
                }
                return originalAjax.call(this, options);
            };
        },

        convertUrlsInForm: function ($container) {
            $container.find('input[name*="video_url"], input[data-role="video-url"]').each(function () {
                var $field = $(this);
                var url = $field.val();
                
                if (url && validator.isYoutubeShortsUrl(url)) {
                    var convertedUrl = validator.convertShortsToRegularUrl(url);
                    if (convertedUrl) {
                        $field.val(convertedUrl);
                        console.log('Converted Shorts URL:', url, '->', convertedUrl);
                    }
                }
            });
        },

        convertUrlsInData: function (data) {
            if (typeof data === 'string') {
                try {
                    data = JSON.parse(data);
                } catch (e) {
                    return data;
                }
            }

            if (typeof data === 'object' && data !== null) {
                for (var key in data) {
                    if (key.indexOf('video_url') !== -1 && validator.isYoutubeShortsUrl(data[key])) {
                        var convertedUrl = validator.convertShortsToRegularUrl(data[key]);
                        if (convertedUrl) {
                            data[key] = convertedUrl;
                            console.log('Converted Shorts URL in AJAX:', data[key], '->', convertedUrl);
                        }
                    }
                }
            }

            return data;
        }
    };

    // Auto-initialize
    $(document).ready(function () {
        videoFormOverride.init();
    });

    return videoFormOverride;
});
