<?php

namespace Exinent\HideShipping\Plugin;

use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Shipping\Model\Rate\Result as ShippingRateResult;
use Magento\Quote\Model\Quote\Address\RateResult\AbstractResult;

class Result
{
    protected $_checkoutSession;

    // Define category IDs for restricted products (Jets and Planes)
    private $restrictedCategoryIds = [404, 28, 179, 175];

    public function __construct(
        CheckoutSession $checkoutSession
    ) {
        $this->_checkoutSession = $checkoutSession;
    }

    public function afterGetAllRates(ShippingRateResult $subject, $result)
    {
  
      $quote = $this->_checkoutSession->getQuote();
        $hideShipperHQ = false;
        $totalCartWeight = 0;
        $hasRestrictedCategoryProduct = false;
        $defaultShippingMethod = null;

        foreach ($quote->getAllItems() as $item) {
            $categoryIds = $item->getProduct()->getCategoryIds(); // Get product's category IDs
            
            // Check if the product is in one of the restricted categories
            if (array_intersect($this->restrictedCategoryIds, $categoryIds)) {
                $hasRestrictedCategoryProduct = true; // Flag that a restricted category product is in the cart

                $itemWeight = (float) $item->getRowWeight(); // Get item weight
                $totalCartWeight += $itemWeight; // Add to total cart weight
            }
        }

        // Check if total cart weight exceeds 10.14, also hide ShipperHQ shipping methods
        if ($hasRestrictedCategoryProduct && $totalCartWeight >= 10.14) {
            $hideShipperHQ = true;
        }

        // Try to set the default shipping method to tablerate → bestway if it is available
        foreach ($result as $rate) {
            if ($rate instanceof AbstractResult) {
                $carrierCode = $rate->getCarrier();
                $methodCode = $rate->getMethod();

                // Check if the shipping method is 'tablerate' and 'bestway'
                if ($carrierCode === 'tablerate' && $methodCode === 'bestway') {
                    $defaultShippingMethod = $rate; // Set the default shipping method
                    break;
                }
            }
        }

        // If we found a valid default shipping method, set it
        if ($defaultShippingMethod) {
            $quote->getShippingAddress()->setShippingMethod($defaultShippingMethod->getCarrier() . '_' . $defaultShippingMethod->getMethod());
        }

        // Log the available shipping methods (for debugging)
        $shippingMethods = [];
        foreach ($result as $rate) {
            if ($rate instanceof AbstractResult) {
                $shippingMethods[] = $rate->getCarrier() . ' → ' . $rate->getMethod() . ' (' . $rate->getCarrierTitle() . ' - ' . $rate->getMethodTitle() . ')';
            }
        }

        // Log available shipping methods
        $writer = new \Zend_Log_Writer_Stream(BP . '/var/log/exinent.log');
        $logger = new \Zend_Log();
        $logger->addWriter($writer);
        $logger->info('Available Shipping Methods: ' . implode(", ", $shippingMethods));

        // Remove ShipperHQ shipping methods if condition is met
        if ($hideShipperHQ) {
            foreach ($result as $key => $rate) {
                if ($rate instanceof AbstractResult) {
                    $carrierCode = $rate->getCarrier();
                    if ($carrierCode === 'shqups' || $carrierCode === 'shqusps') {
                        unset($result[$key]);
                    }
                }
            }
        }

        return $result;
    }
}
