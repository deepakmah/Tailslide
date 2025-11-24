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

use Magento\ProductVideo\Helper\Media;
use Exinent\YoutubeShorts\Helper\Data as YoutubeHelper;

class MediaHelperPlugin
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
     * Plugin to extend video URL validation to support YouTube Shorts
     *
     * @param Media $subject
     * @param callable $proceed
     * @param string $videoUrl
     * @return mixed
     */
    public function aroundGetVideoProvider(
        Media $subject,
        callable $proceed,
        $videoUrl
    ) {
        // Check if it's a YouTube Shorts URL first
        if ($this->youtubeHelper->isYoutubeShortsUrl($videoUrl)) {
            return 'youtube';
        }

        // Fallback to original method
        return $proceed($videoUrl);
    }

    /**
     * Plugin to handle YouTube Shorts URLs for video information retrieval
     *
     * @param Media $subject
     * @param callable $proceed
     * @param string $videoUrl
     * @return array
     */
    public function aroundGetVideoInformation(
        Media $subject,
        callable $proceed,
        $videoUrl
    ) {
        // If it's a YouTube Shorts URL, convert it and get information
        if ($this->youtubeHelper->isYoutubeShortsUrl($videoUrl)) {
            $regularUrl = $this->youtubeHelper->convertShortsToRegularUrl($videoUrl);
            if ($regularUrl) {
                $result = $proceed($regularUrl);
                
                // Add additional metadata for shorts
                if (is_array($result)) {
                    $result['original_url'] = $videoUrl;
                    $result['url_type'] = 'shorts';
                    $result['converted_from_shorts'] = true;
                }
                
                return $result;
            }
        }

        // Fallback to original method
        return $proceed($videoUrl);
    }

    /**
     * Plugin to validate YouTube Shorts URLs
     *
     * @param Media $subject
     * @param bool $result
     * @param string $videoUrl
     * @return bool
     */
    public function afterIsVideoUrlValid(
        Media $subject,
        $result,
        $videoUrl
    ) {
        // If original validation failed, check if it's a valid YouTube Shorts URL
        if (!$result && $this->youtubeHelper->isYoutubeShortsUrl($videoUrl)) {
            $videoId = $this->youtubeHelper->getVideoIdFromShortsUrl($videoUrl);
            return !empty($videoId);
        }

        return $result;
    }
}
