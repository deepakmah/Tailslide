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
use Magento\Framework\App\RequestInterface;
use Exinent\YoutubeShorts\Helper\Data as YoutubeHelper;

class ConvertShortsUrlObserver implements ObserverInterface
{
    /**
     * @var RequestInterface
     */
    protected $request;

    /**
     * @var YoutubeHelper
     */
    protected $youtubeHelper;

    /**
     * Constructor
     *
     * @param RequestInterface $request
     * @param YoutubeHelper $youtubeHelper
     */
    public function __construct(
        RequestInterface $request,
        YoutubeHelper $youtubeHelper
    ) {
        $this->request = $request;
        $this->youtubeHelper = $youtubeHelper;
    }

    /**
     * Convert YouTube Shorts URLs in request parameters
     *
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer)
    {
        $params = $this->request->getParams();
        $modified = false;

        // Check all parameters for video URLs
        foreach ($params as $key => $value) {
            if (is_string($value) && $this->youtubeHelper->isYoutubeShortsUrl($value)) {
                $convertedUrl = $this->youtubeHelper->convertShortsToRegularUrl($value);
                if ($convertedUrl) {
                    $this->request->setParam($key, $convertedUrl);
                    $modified = true;
                }
            } elseif (is_array($value)) {
                // Handle nested arrays (like form data)
                $convertedArray = $this->convertUrlsInArray($value);
                if ($convertedArray !== $value) {
                    $this->request->setParam($key, $convertedArray);
                    $modified = true;
                }
            }
        }

        // Handle POST data
        if ($this->request->isPost()) {
            $postData = $this->request->getPostValue();
            if (is_array($postData)) {
                $convertedPostData = $this->convertUrlsInArray($postData);
                if ($convertedPostData !== $postData) {
                    $this->request->setPostValue($convertedPostData);
                    $modified = true;
                }
            }
        }
    }

    /**
     * Recursively convert YouTube Shorts URLs in array
     *
     * @param array $data
     * @return array
     */
    protected function convertUrlsInArray($data)
    {
        if (!is_array($data)) {
            return $data;
        }

        foreach ($data as $key => $value) {
            if (is_string($value) && $this->youtubeHelper->isYoutubeShortsUrl($value)) {
                $convertedUrl = $this->youtubeHelper->convertShortsToRegularUrl($value);
                if ($convertedUrl) {
                    $data[$key] = $convertedUrl;
                }
            } elseif (is_array($value)) {
                $data[$key] = $this->convertUrlsInArray($value);
            }
        }

        return $data;
    }
}
