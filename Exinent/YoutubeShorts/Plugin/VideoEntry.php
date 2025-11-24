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

use Magento\ProductVideo\Model\Product\Attribute\Media\VideoEntry;
use Exinent\YoutubeShorts\Helper\Data as YoutubeHelper;

class VideoEntryPlugin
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
     * Plugin to process YouTube Shorts URLs before video entry processing
     *
     * @param VideoEntry $subject
     * @param array $data
     * @return array
     */
    public function beforeSetData(
        VideoEntry $subject,
        array $data
    ) {
        if (isset($data['video_url']) && $this->youtubeHelper->isYoutubeShortsUrl($data['video_url'])) {
            // Convert YouTube Shorts URL to regular YouTube URL
            $regularUrl = $this->youtubeHelper->convertShortsToRegularUrl($data['video_url']);
            
            if ($regularUrl) {
                $data['video_url'] = $regularUrl;
                $data['video_provider'] = 'youtube';
                
                // Store original URL for reference
                $data['original_video_url'] = $data['video_url'];
                $data['url_type'] = 'shorts';
                
                $videoId = $this->youtubeHelper->getVideoIdFromAnyYoutubeUrl($regularUrl);
                if ($videoId) {
                    $data['video_id'] = $videoId;
                }
            }
        }

        return [$data];
    }

    /**
     * Plugin to enhance video entry data after processing
     *
     * @param VideoEntry $subject
     * @param array $result
     * @return array
     */
    public function afterGetData(
        VideoEntry $subject,
        $result
    ) {
        // Add any additional processing for YouTube Shorts if needed
        if (isset($result['url_type']) && $result['url_type'] === 'shorts') {
            $result['is_shorts_video'] = true;
        }

        return $result;
    }
}
