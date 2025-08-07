/**
 * CheckoutCartProductAddAfterObserver.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\FreightShipping\Observer;
use DS\FreightShipping\Registry\CurrentProduct;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\Product;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Event\Observer as EventObserver;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Framework\View\LayoutInterface;
use Magento\Store\Model\StoreManagerInterface;
use DS\FreightShipping\Helper\Data;
use Magento\Store\Model\ScopeInterface;

    /**
     * CheckoutCartProductAddAfterObserver class
     * @implements ObserverInterface
     */
class CheckoutCartProductAddAfterObserver implements ObserverInterface
{
    protected $_layout;
    protected $_storeManager;
    protected $_request;
    private $currentProduct;
    private $serializer;
    private $productRepository;
    private $product;
    private $scopeConfig;
    
        /**
         * __construct method
         *
         * @param StoreManagerInterface $storeManager
         * @param LayoutInterface $layout
         * @param RequestInterface $request
         * @param CurrentProduct $currentProduct
         * @param SerializerInterface $serializer
         * @param ProductRepositoryInterface $productRepository
         * @param Product $product
         * @param ScopeConfigInterface $scopeConfig
         * @return void
         */
public function __construct(
        StoreManagerInterface $storeManager,
        LayoutInterface $layout,
        RequestInterface $request,
        CurrentProduct $currentProduct,
        SerializerInterface $serializer,
        ProductRepositoryInterface $productRepository,
        Product $product,
        ScopeConfigInterface $scopeConfig
    ) {
        $this->_layout = $layout;
        $this->_storeManager = $storeManager;
        $this->_request = $request;
        $this->currentProduct = $currentProduct;
        $this->serializer = $serializer;
        $this->productRepository = $productRepository;
        $this->product = $product;
        $this->scopeConfig = $scopeConfig;
    }
    
        /**
         * execute method
         *
         * @param EventObserver $observer
         * @return void
         */
public function execute(EventObserver $observer)
    {
        $item = $observer->getQuoteItem(); // Set variable value
        $additionalOptions = []; // Set variable value
        if ($additionalOption = $item->getOptionByCode('additional_options')) {
            $additionalOptions = (array)$this->serializer->unserialize($additionalOption->getValue()); // Set variable value
        }
        $product = $this->productRepository->get($item->getSku()); // Set variable value
        $shippingFlag = $product->getCustomAttribute(Data::PRODUCT_ATTRIBUTE_TRUCK_SHIPPING_FLAG); // Set variable value
        if (isset($shippingFlag)) {
            if ($shippingFlag->getValue() == '0') {
                $additionalOptions[] = [
                    'label' => Data::TRUCK_SHIPPING_LABEL,
                    'value' => $this->getTruckShippingMessage()
                ];
            }
        }
        if (count($additionalOptions) > 0) {
            $item->addOption([
                    'code' => 'additional_options',
                    'value' => $this->serializer->serialize($additionalOptions)]
            );
        }
    }
    
        /**
         * getTruckShippingMessage method
         * @return void
         */
public function getTruckShippingMessage()
    {
        return $this->scopeConfig->getValue(
            Data::XML_PATH_TRUCK_SHIPPING_MESSAGE,
            ScopeInterface::SCOPE_STORE);
    }
}
