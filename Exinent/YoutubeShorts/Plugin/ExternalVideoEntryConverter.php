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

use Magento\ProductVideo\Model\Product\Attribute\Media\ExternalVideoEntryConverter;
use Magento\Framework\Api\Data\VideoContentInterface;
use Exinent\YoutubeShorts\Helper\Data as YoutubeHelper;
use Magento\Framework\Exception\LocalizedException;

class ExternalVideoEntryConverterPlugin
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
     * Plugin to handle YouTube Shorts URLs before video entry conversion
     *
     * @param ExternalVideoEntryConverter $subject
     * @param VideoContentInterface $videoContent
     * @param array $rowData
     * @return array
     * @throws LocalizedException
     */
    public function beforeConvertTo(
        ExternalVideoEntryConverter $subject,
        VideoContentInterface $videoContent,
        array $rowData = []
    ) {
        $videoUrl = $videoContent->getVideoUrl();
        
        if ($this->youtubeHelper->isYoutubeShortsUrl($videoUrl)) {
            // Convert YouTube Shorts URL to regular YouTube URL
            $regularUrl = $this->youtubeHelper->convertShortsToRegularUrl($videoUrl);
            
            if ($regularUrl) {
                $videoContent->setVideoUrl($regularUrl);
            } else {
                throw new LocalizedException(__('Invalid YouTube Shorts URL provided.'));
            }
        }

        return [$videoContent, $rowData];
    }

    /**
     * Plugin to enhance video entry conversion result
     *
     * @param ExternalVideoEntryConverter $subject
     * @param array $result
     * @param VideoContentInterface $videoContent
     * @param array $rowData
     * @return array
     */
    public function afterConvertTo(
        ExternalVideoEntryConverter $subject,
        array $result,
        VideoContentInterface $videoContent,
        array $rowData = []
    ) {
        $videoUrl = $videoContent->getVideoUrl();
        
        // Add additional metadata for converted shorts
        if ($this->youtubeHelper->isValidYoutubeUrl($videoUrl)) {
            $videoId = $this->youtubeHelper->getVideoIdFromAnyYoutubeUrl($videoUrl);
            
            if ($videoId && !isset($result['video_id'])) {
                $result['video_id'] = $videoId;
            }
            
            // Enhanced thumbnail handling for YouTube videos
            if ($videoId && empty($result['media_type'])) {
                $result['media_type'] = 'external-video';
            }
        }

        return $result;
    }
}
