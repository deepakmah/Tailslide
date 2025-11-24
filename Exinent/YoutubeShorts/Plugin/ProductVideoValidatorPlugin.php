<?php
/**
 * Exinent Youtube Shorts Extension
 * 
 * @category  Exinent
 * @package   Exinent_YoutubeShorts
 * @author    Exinent LLC
 * @copyright Copyright (c) 2024 Exinent LLC
 */

namespace Exinent\YoutubeShorts\Plugin;

use Exinent\YoutubeShorts\Helper\Data as YoutubeHelper;

class ProductVideoValidatorPlugin
{
    /**
     * @var YoutubeHelper
     */
    protected $youtubeHelper;

    /**
     * Constructor
     *
     * @param YoutubeHelper $youtubeHelper
     */
    public function __construct(
        YoutubeHelper $youtubeHelper
    ) {
        $this->youtubeHelper = $youtubeHelper;
    }

    /**
     * Plugin to override video URL validation for YouTube Shorts
     *
     * @param mixed $subject
     * @param callable $proceed
     * @param string $url
     * @return bool
     */
    public function aroundIsValid($subject, callable $proceed, $url)
    {
        // First check if it's a YouTube Shorts URL
        if ($this->youtubeHelper->isYoutubeShortsUrl($url)) {
            return true;
        }

        // Then check if it's any valid YouTube URL
        if ($this->youtubeHelper->isValidYoutubeUrl($url)) {
            return true;
        }

        // Fallback to original validation
        return $proceed($url);
    }

    /**
     * Plugin to override getVideoProvider for YouTube Shorts
     *
     * @param mixed $subject
     * @param callable $proceed
     * @param string $url
     * @return string
     */
    public function aroundGetVideoProvider($subject, callable $proceed, $url)
    {
        // Check if it's a YouTube Shorts URL first
        if ($this->youtubeHelper->isYoutubeShortsUrl($url)) {
            return 'youtube';
        }

        // Check if it's any valid YouTube URL
        if ($this->youtubeHelper->isValidYoutubeUrl($url)) {
            return 'youtube';
        }

        // Fallback to original method
        return $proceed($url);
    }

    /**
     * Plugin to handle video information retrieval for YouTube Shorts
     *
     * @param mixed $subject
     * @param callable $proceed
     * @param string $url
     * @return array
     */
    public function aroundGetVideoInformation($subject, callable $proceed, $url)
    {
        // If it's a YouTube Shorts URL, convert it and get information
        if ($this->youtubeHelper->isYoutubeShortsUrl($url)) {
            $regularUrl = $this->youtubeHelper->convertShortsToRegularUrl($url);
            if ($regularUrl) {
                $result = $proceed($regularUrl);
                
                // Add additional metadata for shorts
                if (is_array($result)) {
                    $result['original_url'] = $url;
                    $result['url_type'] = 'shorts';
                    $result['converted_from_shorts'] = true;
                }
                
                return $result;
            }
        }

        // Fallback to original method
        return $proceed($url);
    }
}
