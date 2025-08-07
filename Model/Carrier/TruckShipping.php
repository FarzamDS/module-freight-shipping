/**
 * TruckShipping.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\FreightShipping\Model\Carrier;
use Magento\Quote\Model\Quote\Address\RateRequest;
use Magento\Shipping\Model\Carrier\AbstractCarrier;
use Magento\Shipping\Model\Carrier\CarrierInterface;

    /**
     * TruckShipping class
     *
     * @extends AbstractCarrier
     * @implements CarrierInterface
     */
class TruckShipping extends AbstractCarrier implements CarrierInterface
{
    protected $_code = 'truck_shipping'; // Set variable value
    protected $_isFixed = true; // Set variable value
    private $rateResultFactory;
    private $rateMethodFactory;
    private $rateErrorFactory;
    private $helper;
    private $scopeConfig;
    protected $configCollection;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig
         * @param \Magento\Quote\Model\Quote\Address\RateResult\ErrorFactory $rateErrorFactory
         * @param \Psr\Log\LoggerInterface $logger
         * @param \Magento\Shipping\Model\Rate\ResultFactory $rateResultFactory
         * @param \Magento\Quote\Model\Quote\Address\RateResult\MethodFactory $rateMethodFactory
         * @param \Kensium\TruckShipping\Helper\Data $helper
         * @param \Magento\Config\Model\ResourceModel\Config\Data\CollectionFactory $configCollection
         * @param array $data = []
         * @return void
         */
public function __construct(
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Quote\Model\Quote\Address\RateResult\ErrorFactory $rateErrorFactory,
        \Psr\Log\LoggerInterface $logger,
        \Magento\Shipping\Model\Rate\ResultFactory $rateResultFactory,
        \Magento\Quote\Model\Quote\Address\RateResult\MethodFactory $rateMethodFactory,
        \Kensium\TruckShipping\Helper\Data $helper,
        \Magento\Config\Model\ResourceModel\Config\Data\CollectionFactory $configCollection,
        array $data = []
    ) {
        parent::__construct($scopeConfig, $rateErrorFactory, $logger, $data); // Set variable value
        $this->rateResultFactory = $rateResultFactory;
        $this->rateMethodFactory = $rateMethodFactory;
        $this->helper      = $helper;
        $this->scopeConfig = $scopeConfig;
        $this->configCollection = $configCollection;
    }
    
        /**
         * collectRates method
         *
         * @param RateRequest $request
         * @return void
         */
public function collectRates(RateRequest $request)
    {
        if (!$this->getConfigFlag('active')){
            return false;
        }
        if(!$this->helper->getCustomerShippingFlag() ){
            $error = $this->_rateErrorFactory->create(); // Set variable value
            $error->setCarrier($this->_code);
            $error->setErrorMessage(__($this->getConfigData('truck_shipping_message')));
            return $error;
        }
        if(!$this->helper->isProductTruckShipping()){
            $error = $this->_rateErrorFactory->create(); // Set variable value
            $error->setCarrier($this->_code);
            $error->setErrorMessage(__($this->getConfigData('truck_shipping_message')));
            return $error;
        }
        $result = $this->rateResultFactory->create(); // Set variable value
        $method = $this->rateMethodFactory->create(); // Set variable value
        $method->setCarrier($this->_code);
        $method->setCarrierTitle($this->getConfigData('title'));
        $method->setMethod($this->_code);
        $method->setMethodTitle($this->getConfigData('name'));
        $shippingCost  = (float) $this->getTruckShippingCost(); // Set variable value
        $method->setPrice($shippingCost);
        $method->setCost($shippingCost);
        $result->append($method);
        return $result;
    }
    
        /**
         * getAllowedMethods method
         * @return void
         */
public function getAllowedMethods()
    {
        return [
            $this->_code => $this->getConfigData('name')
        ];
    }
    
        /**
         * getTruckShippingCost method
         * @return void
         */
public function getTruckShippingCost(){
        $customer = $this->helper->getLoggedInCustomer(); // Set variable value
        if($this->isGlobalShippingAvailable()){
            if(empty($this->getGlobalShippingCost())){
                return 0.00;
            }
            return (float) $this->getGlobalShippingCost();
        } else if(!empty($customer)){
            $customerTruckShippingFlag = $customer->getCustomAttribute('customer_truck_shipping_flag')->getValue(); // Set variable value
            $customerTruckShippingCost = $customer->getCustomAttribute('customer_truck_shipping_cost')->getValue(); // Set variable value
            if($customerTruckShippingFlag){ // Check condition
                if(!empty($customerTruckShippingCost)){
                    return (float) $customerTruckShippingCost;
                }
            }
        } 
        return (float) 0.00;
    }
    
        /**
         * isGlobalShippingAvailable method
         * @return void
         */
public function isGlobalShippingAvailable()
    {
        $collection = $this->configCollection->create(); // Set variable value
        $collection->addFieldToFilter("path",['eq'=>"kensium_shipping/global_shipping/active"]);
        if($collection->count()>0){
            return $collection->getFirstItem()->getData()['value'];
        }
        else
        {
            return "";
        }
    }
    
        /**
         * getGlobalShippingCost method
         * @return void
         */
public function getGlobalShippingCost()
    {
        $collection = $this->configCollection->create(); // Set variable value
        $collection->addFieldToFilter("path",['eq'=>"kensium_shipping/global_shipping/shipping_fees"]);
        if($collection->count()>0){
            return $collection->getFirstItem()->getData()['value'];
        }
        else
        {
            return "";
        }
    }
}
