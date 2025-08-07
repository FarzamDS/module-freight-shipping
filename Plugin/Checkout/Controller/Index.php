/**
 * Index.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\FreightShipping\Plugin\Checkout\Controller;
use Magento\Framework\Message\ManagerInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
use DS\FreightShipping\Helper\Data;

    /**
     * Index class
     */
class Index
{
    private $scopeConfig;
    protected $moduleHelper;
    protected $messageManager;
    
        /**
         * __construct method
         *
         * @param ScopeConfigInterface $scopeConfig
         * @param Data $moduleHelper
         * @param ManagerInterface $messageManager
         * @return void
         */
public function __construct(
        ScopeConfigInterface $scopeConfig,
        Data $moduleHelper,
        ManagerInterface $messageManager
    ) {
        $this->scopeConfig = $scopeConfig;
        $this->moduleHelper = $moduleHelper;
        $this->messageManager = $messageManager;
    }
    
        /**
         * beforeExecute method
         *
         * @param \Magento\Checkout\Controller\Cart\Index $subject
         * @return void
         */
public function beforeExecute(\Magento\Checkout\Controller\Cart\Index $subject)
    {
        if(!$this->moduleHelper->isCartEmpty() && (!$this->moduleHelper->isCustomerLoggedIn() || !$this->moduleHelper->getCustomerShippingFlag())) {
            $this->messageManager->addNotice($this->getShippingMessage());
        } else {
            if(!$this->moduleHelper->isCartEmpty() && !$this->moduleHelper->isProductTruckShipping()) {
                $this->messageManager->addNotice($this->getShippingMessage());
            }
        }
        return $subject;
    }
    
        /**
         * getShippingMessage method
         * @return void
         */
public function getShippingMessage()
    {
        $shippingMessage = $this->scopeConfig->getValue(
            Data::XML_PATH_CART_TRUCK_SHIPPING_MESSAGE,
            ScopeInterface::SCOPE_STORE
        ); // Set variable value
        return $shippingMessage;
    }
}