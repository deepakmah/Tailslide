<?php
namespace Exinent\PriceIncrease\Plugin;

use Magento\Catalog\Model\Product;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Catalog\Pricing\Price\FinalPrice;

class CatalogFinalPricePlugin
{
    const XML_PATH_ENABLED    = 'exinent_priceincrease/general/enabled';
    const XML_PATH_PERCENTAGE = 'exinent_priceincrease/general/percentage';

    protected $scopeConfig;

    public function __construct(ScopeConfigInterface $scopeConfig)
    {
        $this->scopeConfig = $scopeConfig;
    }

    protected function isEnabled()
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ENABLED,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
    }

    protected function getPercentage()
    {
        $value = (float)$this->scopeConfig->getValue(
            self::XML_PATH_PERCENTAGE,
            \Magento\Store\Model\ScopeInterface::SCOPE_STORE
        );
        return $value > 0 ? $value : 0;
    }

    protected function applyIncrease(Product $product, $price)
    {
        if (!$this->isEnabled() || !$price) {
            return $price;
        }

        $percentage = $this->getPercentage();
        if ($percentage <= 0) return $price;

        $typeId = $product->getTypeId();

        if ($typeId === 'configurable' || ($typeId === 'simple' && $this->isChildOfConfigurable($product))) {
            return $price + ($price * ($percentage / 100));
        }

        return $price;
    }

    public function afterGetValue(FinalPrice $subject, $result)
    {
        $product = $subject->getProduct();
        
        // Skip if we're in admin area or if result is null/zero
        if ($this->isAdminArea() || !$result) {
            return $result;
        }
        
        return $this->applyIncrease($product, $result);
    }
    
    protected function isAdminArea()
    {
        try {
            $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
            $state = $objectManager->get(\Magento\Framework\App\State::class);
            return $state->getAreaCode() === \Magento\Framework\App\Area::AREA_ADMINHTML;
        } catch (\Exception $e) {
            return false;
        }
    }

    protected function isChildOfConfigurable(Product $product)
    {
        // Check if product has parent_id set (more efficient)
        if ($product->getData('parent_id')) {
            return true;
        }
        
        // Fallback to checking parent IDs if parent_id is not set
        try {
            $parentIds = $product->getTypeInstance()->getParentIdsByChild($product->getId());
            return !empty($parentIds);
        } catch (\Exception $e) {
            return false;
        }
    }
}
