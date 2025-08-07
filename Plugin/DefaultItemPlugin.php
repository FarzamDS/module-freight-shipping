/**
 * DefaultItemPlugin.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\FreightShipping\Plugin;
use DS\FreightShipping\Helper\Data;
use Magento\Catalog\Model\Product\Type;
use Magento\Checkout\CustomerData\AbstractItem;
use Magento\Quote\Model\Quote\Item;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;

    /**
     * DefaultItemPlugin class
     */
class DefaultItemPlugin
{
    private $scopeConfig;
    
        /**
         * __construct method
         *
         * @param ScopeConfigInterface $scopeConfig
         * @return void
         */
public function __construct(
        ScopeConfigInterface $scopeConfig)
    {
        $this->scopeConfig = $scopeConfig;
    }
    
        /**
         * afterGetItemData method
         *
         * @param AbstractItem $subject
         * @param $result
         * @param Item $item
         * @return void
         */
public function afterGetItemData(
        AbstractItem $subject,
        $result,
        Item $item)
    {
        if ($this->getProductTruckShippingFlag($item)) {
            $message = $this->getShippingMessage(); // Set variable value
            $data['truckshipping'] = $message;
        } else {
            $data['truckshipping'] = '';
        }
        if ($item->getIsbackorder()) {
            $message = $this->getbackorderMessage(); // Set variable value
            $data['isbackorder'] = $message;
        } else {
            $data['isbackorder'] = '';
        }
        return \array_merge(
            $result,
            $data
        );
    }
    
        /**
         * getProductTruckShippingFlag method
         *
         * @param $item
         * @return void
         */
public function getProductTruckShippingFlag($item)
    {
        $productFlag = $item->getProduct()->getCustomAttribute(
            Data::PRODUCT_ATTRIBUTE_TRUCK_SHIPPING_FLAG); // Set variable value
        if (isset($productFlag) && $item->getProduct()->getTypeId() == Type::DEFAULT_TYPE) {
            if ($productFlag->getValue()) {
                return true;
            }
            return false;
        }
        return true;
    }
    
        /**
         * getShippingMessage method
         * @return void
         */
public function getShippingMessage()
    {
        $shippingMessage = $this->scopeConfig->getValue(
            Data::XML_PATH_TRUCK_SHIPPING_MESSAGE,
            ScopeInterface::SCOPE_STORE
        ); // Set variable value
        return $shippingMessage;
    }
    
        /**
         * getbackorderMessage method
         * @return void
         */
public function getbackorderMessage()
    {
        $backorderMessage = $this->scopeConfig->getValue('erpconnector/backorder_message/backorder_message_text',
            ScopeInterface::SCOPE_STORE
        ); // Set variable value
        return $backorderMessage;
    }
}
