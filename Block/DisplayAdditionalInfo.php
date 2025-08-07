/**
 * DisplayAdditionalInfo.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\FreightShipping\Block;
use Magento\Catalog\Block\Product\View;
use Magento\Store\Model\ScopeInterface;
use DS\FreightShipping\Helper\Data;

    /**
     * DisplayAdditionalInfo class
     *
     * @extends View
     */
class DisplayAdditionalInfo extends View
{
    
        /**
         * getShippingMessage method
         * @return void
         */
public function getShippingMessage()
    {
        $shippingMessage = $this->_scopeConfig->getValue(
            Data::XML_PATH_TRUCK_SHIPPING_MESSAGE,
            ScopeInterface::SCOPE_STORE
        ); // Set variable value
        return $shippingMessage;
    }
    
        /**
         * getProductTruckShippingFlag method
         * @return void
         */
public function getProductTruckShippingFlag()
    {
        $productFlag = $this->getProduct()->getCustomAttribute(
            Data::PRODUCT_ATTRIBUTE_TRUCK_SHIPPING_FLAG); // Set variable value
        if (isset($productFlag)) {
            if ($productFlag->getValue()) {
                return true;
            }
            return false;
        }
        return true;
    }
    
        /**
         * getCustomerShippingFlag method
         * @return void
         */
public function getCustomerShippingFlag()
    {
        $shippingFlag = $this->customerSession->getVpTruckAvailable(); // Set variable value
        if ($shippingFlag && $this->customerSession->isLoggedIn()) {
            return true;
        }
        return false;
    }
}
