<?php
/**
 * Exinent Youtube Shorts Extension
 * 
 * @category  Exinent
 * @package   Exinent_YoutubeShorts
 * @author    Exinent LLC
 * @copyright Copyright (c) 2024 Exinent LLC
 */

namespace Exinent\YoutubeShorts\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;

class Data extends AbstractHelper
{
    /**
     * YouTube Shorts URL patterns
     */
    const YOUTUBE_SHORTS_PATTERNS = [
        '#^https?://(?:www\.)?youtube\.com/shorts/([a-zA-Z0-9_-]+)(?:\?.*)?$#i',
        '#^https?://youtu\.be/shorts/([a-zA-Z0-9_-]+)(?:\?.*)?$#i'
    ];

    /**
     * Regular YouTube URL patterns
     */
    const YOUTUBE_REGULAR_PATTERNS = [
        '#^https?://(?:www\.)?youtube\.com/watch\?v=([a-zA-Z0-9_-]+)(?:&.*)?$#i',
        '#^https?://youtu\.be/([a-zA-Z0-9_-]+)(?:\?.*)?$#i'
    ];

    /**
     * Check if URL is a YouTube Shorts URL
     *
     * @param string $url
     * @return bool
     */
    public function isYoutubeShortsUrl($url)
    {
        if (empty($url)) {
            return false;
        }

        foreach (self::YOUTUBE_SHORTS_PATTERNS as $pattern) {
            if (preg_match($pattern, $url)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Extract video ID from YouTube Shorts URL
     *
     * @param string $url
     * @return string|null
     */
    public function getVideoIdFromShortsUrl($url)
    {
        if (empty($url)) {
            return null;
        }

        foreach (self::YOUTUBE_SHORTS_PATTERNS as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return isset($matches[1]) ? $matches[1] : null;
            }
        }

        return null;
    }

    /**
     * Convert YouTube Shorts URL to regular YouTube URL
     *
     * @param string $shortsUrl
     * @return string|null
     */
    public function convertShortsToRegularUrl($shortsUrl)
    {
        $videoId = $this->getVideoIdFromShortsUrl($shortsUrl);
        if ($videoId) {
            return 'https://www.youtube.com/watch?v=' . $videoId;
        }

        return null;
    }

    /**
     * Check if URL is any valid YouTube URL (regular or shorts)
     *
     * @param string $url
     * @return bool
     */
    public function isValidYoutubeUrl($url)
    {
        if (empty($url)) {
            return false;
        }

        // Check for shorts URL
        if ($this->isYoutubeShortsUrl($url)) {
            return true;
        }

        // Check for regular YouTube URL
        foreach (self::YOUTUBE_REGULAR_PATTERNS as $pattern) {
            if (preg_match($pattern, $url)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get YouTube video ID from any YouTube URL format
     *
     * @param string $url
     * @return string|null
     */
    public function getVideoIdFromAnyYoutubeUrl($url)
    {
        if (empty($url)) {
            return null;
        }

        // Try shorts URL first
        $videoId = $this->getVideoIdFromShortsUrl($url);
        if ($videoId) {
            return $videoId;
        }

        // Try regular YouTube URLs
        foreach (self::YOUTUBE_REGULAR_PATTERNS as $pattern) {
            if (preg_match($pattern, $url, $matches)) {
                return isset($matches[1]) ? $matches[1] : null;
            }
        }

        return null;
    }

    /**
     * Get YouTube thumbnail URL from video ID
     *
     * @param string $videoId
     * @param string $quality
     * @return string
     */
    public function getYoutubeThumbnailUrl($videoId, $quality = 'maxresdefault')
    {
        return "https://img.youtube.com/vi/{$videoId}/{$quality}.jpg";
    }
}
