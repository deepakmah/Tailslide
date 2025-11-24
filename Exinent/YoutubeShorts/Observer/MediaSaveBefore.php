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
use Magento\Framework\Exception\LocalizedException;

class MediaSaveBefore implements ObserverInterface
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
     * Process YouTube Shorts URLs before media save
     *
     * @param Observer $observer
     * @return void
     * @throws LocalizedException
     */
    public function execute(Observer $observer)
    {
        $product = $observer->getEvent()->getProduct();
        $mediaGalleryEntries = $product->getMediaGalleryEntries();

        if (!$mediaGalleryEntries) {
            return;
        }

        foreach ($mediaGalleryEntries as $entry) {
            if ($entry->getMediaType() === 'external-video' && $entry->getVideoUrl()) {
                $videoUrl = $entry->getVideoUrl();
                
                // Check if it's a YouTube Shorts URL and convert it
                if ($this->youtubeHelper->isYoutubeShortsUrl($videoUrl)) {
                    $regularUrl = $this->youtubeHelper->convertShortsToRegularUrl($videoUrl);
                    
                    if ($regularUrl) {
                        $entry->setVideoUrl($regularUrl);
                        
                        // Set additional video provider info
                        $videoId = $this->youtubeHelper->getVideoIdFromAnyYoutubeUrl($regularUrl);
                        if ($videoId) {
                            $entry->setVideoProvider('youtube');
                            $entry->setVideoMetadata(json_encode([
                                'video_id' => $videoId,
                                'original_url_type' => 'shorts',
                                'converted_from_shorts' => true
                            ]));
                        }
                    } else {
                        throw new LocalizedException(__('Invalid YouTube Shorts URL: %1', $videoUrl));
                    }
                }
            }
        }
    }
}
