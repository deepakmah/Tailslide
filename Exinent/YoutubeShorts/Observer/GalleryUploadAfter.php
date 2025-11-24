<?php
/**
 * Exinent Youtube Shorts Extension
 * 
 * @category  Exinent
 * @package   Exinent_YoutubeShorts
 * @author    Exinent LLC
 * @copyright Copyright (c) 2024 Exinent LLC
 */

namespace Exinent\YoutubeShorts\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Exinent\YoutubeShorts\Helper\Data as YoutubeHelper;

class GalleryUploadAfter implements ObserverInterface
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
     * Process YouTube Shorts URLs after gallery upload
     *
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer)
    {
        $result = $observer->getEvent()->getResult();
        
        if (isset($result['video_url']) && $this->youtubeHelper->isYoutubeShortsUrl($result['video_url'])) {
            // Convert the URL for storage
            $regularUrl = $this->youtubeHelper->convertShortsToRegularUrl($result['video_url']);
            if ($regularUrl) {
                $result['video_url'] = $regularUrl;
                $result['video_provider'] = 'youtube';
                
                $videoId = $this->youtubeHelper->getVideoIdFromAnyYoutubeUrl($regularUrl);
                if ($videoId) {
                    $result['video_id'] = $videoId;
                }
            }
        }
    }
}
