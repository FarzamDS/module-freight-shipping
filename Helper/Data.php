/**
 * Data.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\FreightShipping\Helper;
use Magento\Catalog\Model\Product\Type;
use Magento\Catalog\Model\ProductRepository;
use Magento\Checkout\Model\Session;
use Magento\Company\Api\Data\TeamInterfaceFactory;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Customer\Model\SessionFactory as CustomerSessionFactory;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Company\Api\CompanyManagementInterface;
use Magento\Company\Model\TeamFactory;

    /**
     * Data class
     *
     * @extends AbstractHelper
     */
class Data extends AbstractHelper
{
    const TRUCK_SHIPPING_LABEL = 'Truck Shipping';
    const CUSTOMER_ATTRIBUTE_TRUCK_SHIPPING_COST = 'customer_truck_shipping_cost';
    const XML_PATH_TRUCK_SHIPPING_MESSAGE = 'carriers/truck_shipping/truck_shipping_message';
    const XML_PATH_CART_TRUCK_SHIPPING_MESSAGE = 'carriers/truck_shipping/cart_truck_shipping_message';
    const PRODUCT_ATTRIBUTE_TRUCK_SHIPPING_FLAG = 'product_truck_shipping_flag';
    const CUSTOMER_ATTRIBUTE_TRUCK_SHIPPING_FLAG = 'customer_truck_shipping_flag';
    const CUSTOMER_ATTRIBUTE_WAREHOUSE = 'customer_warehouse';
    const BRANCH_TRUCK_SHIPPING_FLAG = 'branch_shipping/branch_shipping_status/customer_shipping';
    private $customerRepository;
    private $checkoutSession;
    private $customerSession;
    private $customerSessionFactory;
    private $productRepository;
    private $teamFactory;
    private $companyRepository;
    private $teamModelFactory;
    
        /**
         * __construct method
         *
         * @param Context $context
         * @param CustomerRepositoryInterface $customerRepository
         * @param Session $checkoutSession
         * @param CustomerSession $customerSession
         * @param CustomerSessionFactory $customerSessionFactory
         * @param ProductRepository $productRepository
         * @param TeamInterfaceFactory $teamFactory
         * @param CompanyManagementInterface $companyRepository
         * @param TeamFactory $teamModelFactory
         * @return void
         */
public function __construct(
        Context $context,
        CustomerRepositoryInterface $customerRepository,
        Session $checkoutSession,
        CustomerSession $customerSession,
        CustomerSessionFactory $customerSessionFactory,
        ProductRepository $productRepository,
        TeamInterfaceFactory $teamFactory,
        CompanyManagementInterface $companyRepository,
        TeamFactory $teamModelFactory
    ) {
        $this->customerRepository = $customerRepository;
        $this->checkoutSession = $checkoutSession;
        $this->customerSession = $customerSession;
        $this->customerSessionFactory = $customerSessionFactory;
        $this->productRepository = $productRepository;
        $this->teamFactory = $teamFactory;
        $this->companyRepository = $companyRepository;
        $this->teamModelFactory  = $teamModelFactory;
        parent::__construct($context);
    }
    
        /**
         * isProductTruckShipping method
         * @return void
         */
public function isProductTruckShipping()
    {
        $items = $this->checkoutSession->getQuote()->getAllItems(); // Set variable value
        foreach ($items as $item) { // Iterate through items
            $product = $this->productRepository->getById($item->getProductId()); // Set variable value
            $productFlag = $product->getCustomAttribute(self::PRODUCT_ATTRIBUTE_TRUCK_SHIPPING_FLAG); // Set variable value
            if ((!$productFlag || !$productFlag->getValue()) && $product->getTypeId() == Type::DEFAULT_TYPE) {
                return false;
            }
        }
        return true;
    }
    
        /**
         * getTruckShippingCost method
         * @return void
         */
public function getTruckShippingCost()
    {
        return $this->customerSession->getVpTruckShippingCost();
    }
    
        /**
         * getCustomerShippingFlag method
         * @return void
         */
public function getCustomerShippingFlag()
    {
        $shippingFlag = $this->customerSession->getVpTruckAvailable(); // Set variable value
        if ($shippingFlag && $this->isCustomerLoggedIn()) {
            return true;
        }
        return false;
    }
    
        /**
         * isCustomerLoggedIn method
         * @return void
         */
public function isCustomerLoggedIn()
    {
        $customer = $this->customerSessionFactory->create(); // Set variable value
        if ($customer->isLoggedIn()) {
            return true;
        }
        return false;
    }
    
        /**
         * isCartEmpty method
         * @return void
         */
public function isCartEmpty()
    {
        return count($this->checkoutSession->getQuote()->getAllItems()) > 0 ? false : true;
    }
    
        /**
         * getLoggedInCustomer method
         * @return void
         */
public function getLoggedInCustomer(){
        $customer = $this->customerRepository->getById($this->customerSession->getCustomerId()); // Set variable value
        if(empty($customer)){
            return null;
        } 
        return $customer;
    }
    
        /**
         * getCompanyByLoggedInCustomer method
         * @return void
         */
public function getCompanyByLoggedInCustomer(){
        $team = $this->teamFactory->create()->load($this->customerSession->getData('customer_erp_number'), 'parent_erp_number'); // Set variable value
        if(!empty($team)){
            return $team;
        }        
        return null;
    }
}
