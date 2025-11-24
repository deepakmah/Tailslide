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

use Magento\Catalog\Model\Product\Gallery\Processor;
use Magento\Catalog\Model\Product;
use Exinent\YoutubeShorts\Helper\Data as YoutubeHelper;
use Magento\Framework\Exception\LocalizedException;

class GalleryProcessorPlugin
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
     * Plugin to handle YouTube Shorts URLs in gallery processing
     *
     * @param Processor $subject
     * @param Product $product
     * @param array $mediaGalleryEntries
     * @return array
     * @throws LocalizedException
     */
    public function beforeAddMediaDataToProduct(
        Processor $subject,
        Product $product,
        array $mediaGalleryEntries
    ) {
        foreach ($mediaGalleryEntries as &$mediaGalleryEntry) {
            if (isset($mediaGalleryEntry['media_type']) && 
                $mediaGalleryEntry['media_type'] === 'external-video' &&
                isset($mediaGalleryEntry['video_url'])) {
                
                $videoUrl = $mediaGalleryEntry['video_url'];
                
                // Check if it's a YouTube Shorts URL and convert it
                if ($this->youtubeHelper->isYoutubeShortsUrl($videoUrl)) {
                    $regularUrl = $this->youtubeHelper->convertShortsToRegularUrl($videoUrl);
                    
                    if ($regularUrl) {
                        $mediaGalleryEntry['video_url'] = $regularUrl;
                        
                        // Extract video ID for additional processing
                        $videoId = $this->youtubeHelper->getVideoIdFromAnyYoutubeUrl($regularUrl);
                        if ($videoId) {
                            $mediaGalleryEntry['video_provider'] = 'youtube';
                            $mediaGalleryEntry['video_metadata'] = json_encode([
                                'video_id' => $videoId,
                                'original_url_type' => 'shorts',
                                'converted_from_shorts' => true
                            ]);
                        }
                    } else {
                        throw new LocalizedException(__('Invalid YouTube Shorts URL: %1', $videoUrl));
                    }
                }
            }
        }

        return [$product, $mediaGalleryEntries];
    }

    /**
     * Plugin to validate YouTube URLs after processing
     *
     * @param Processor $subject
     * @param mixed $result
     * @param Product $product
     * @param array $mediaGalleryEntries
     * @return mixed
     */
    public function afterAddMediaDataToProduct(
        Processor $subject,
        $result,
        Product $product,
        array $mediaGalleryEntries
    ) {
        // Additional validation can be added here if needed
        return $result;
    }
}
