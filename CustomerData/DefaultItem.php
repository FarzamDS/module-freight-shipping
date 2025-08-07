/**
 * DefaultItem.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\FreightShipping\CustomerData;
use Magento\Framework\App\ObjectManager;
use Magento\Catalog\Model\Product\Configuration\Item\ItemResolverInterface;
use DS\FreightShipping\Helper\Data;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Kensium\Invoice\Helper\Data as InvoiceData;
class DefaultItem extends \Magento\Checkout\CustomerData\DefaultItem
{
    protected $imageHelper;
    protected $msrpHelper;
    protected $urlBuilder;
    protected $configurationPool;
    protected $checkoutHelper;
    private $escaper;
    private $itemResolver;
    private $invoiceHelper;
    
        /**
         * __construct method
         *
         * @param \Magento\Catalog\Helper\Image $imageHelper
         * @param \Magento\Msrp\Helper\Data $msrpHelper
         * @param \Magento\Framework\UrlInterface $urlBuilder
         * @param \Magento\Catalog\Helper\Product\ConfigurationPool $configurationPool
         * @param \Magento\Checkout\Helper\Data $checkoutHelper
         * @param \Magento\Framework\Escaper $escaper = null
         * @param ItemResolverInterface $itemResolver = null
         * @param ScopeConfigInterface $scopeConfig
         * @param InvoiceData $invoiceHelper
         * @return void
         */
public function __construct(
        \Magento\Catalog\Helper\Image $imageHelper,
        \Magento\Msrp\Helper\Data $msrpHelper,
        \Magento\Framework\UrlInterface $urlBuilder,
        \Magento\Catalog\Helper\Product\ConfigurationPool $configurationPool,
        \Magento\Checkout\Helper\Data $checkoutHelper,
        \Magento\Framework\Escaper $escaper = null,
        ItemResolverInterface $itemResolver = null,
        ScopeConfigInterface $scopeConfig,
        InvoiceData $invoiceHelper
    ) {
        $this->configurationPool = $configurationPool; // Set variable value
        $this->imageHelper = $imageHelper;
        $this->msrpHelper = $msrpHelper;
        $this->urlBuilder = $urlBuilder;
        $this->checkoutHelper = $checkoutHelper;
        $this->escaper = $escaper ?: ObjectManager::getInstance()->get(\Magento\Framework\Escaper::class);
        $this->itemResolver = $itemResolver ?: ObjectManager::getInstance()->get(ItemResolverInterface::class);
        $this->scopeConfig = $scopeConfig;
        $this->invoiceHelper = $invoiceHelper;
    }
    
        /**
         * doGetItemData method
         * @return void
         */
protected function doGetItemData()
    {
        $imageHelper = $this->imageHelper->init($this->getProductForThumbnail(), 'mini_cart_product_thumbnail'); // Set variable value
        $productName = $this->escaper->escapeHtml($this->item->getProduct()->getName()); // Set variable value
        if($this->item->getProduct()->getCustomAttribute('product_truck_shipping_flag')){
            $truckshipping = $this->item->getProduct()->getCustomAttribute('product_truck_shipping_flag')->getValue(); // Set variable value
        }else{
            $truckshipping = '0'; // Set variable value
        }
        $virtualProductSkus = explode(",", $this->invoiceHelper->getVirtualProductId()); // Set variable value
        if (in_array($this->item->getProduct()->getSku(), $virtualProductSkus)) {
            $truckshipping ='1'; // Set variable value
        }
        if($truckshipping == '0'){ // Check condition
            $data = [
                'options' => $this->getOptionList(),
                'qty' => $this->item->getQty() * 1,
                'item_id' => $this->item->getId(),
                'configure_url' => $this->getConfigureUrl(),
                'is_visible_in_site_visibility' => $this->item->getProduct()->isVisibleInSiteVisibility(),
                'product_id' => $this->item->getProduct()->getId(),
                'product_name' => $productName,
                'product_sku' => $this->item->getProduct()->getSku(),
                'product_url' => $this->getProductUrl(),
                'product_has_url' => $this->hasProductUrl(),
                'product_price' => $this->checkoutHelper->formatPrice($this->item->getCalculationPrice()),
                'product_price_value' => $this->item->getCalculationPrice(),
                'product_truck_shipping_flag' => $this->getShippingMessage(),
                'product_image' => [
                    'src' => $imageHelper->getUrl(),
                    'alt' => $imageHelper->getLabel(),
                    'width' => $imageHelper->getWidth(),
                    'height' => $imageHelper->getHeight(),
                ],
                'canApplyMsrp' => $this->msrpHelper->isShowBeforeOrderConfirm($this->item->getProduct())
                    && $this->msrpHelper->isMinimalPriceLessMsrp($this->item->getProduct()),
            ]; // Set variable value
        }
        else{
            $data = [
                'options' => $this->getOptionList(),
                'qty' => $this->item->getQty() * 1,
                'item_id' => $this->item->getId(),
                'configure_url' => $this->getConfigureUrl(),
                'is_visible_in_site_visibility' => $this->item->getProduct()->isVisibleInSiteVisibility(),
                'product_id' => $this->item->getProduct()->getId(),
                'product_name' => $productName,
                'product_sku' => $this->item->getProduct()->getSku(),
                'product_url' => $this->getProductUrl(),
                'product_has_url' => $this->hasProductUrl(),
                'product_price' => $this->checkoutHelper->formatPrice($this->item->getCalculationPrice()),
                'product_price_value' => $this->item->getCalculationPrice(),
                'product_truck_shipping_flag' =>'',
                'product_image' => [
                    'src' => $imageHelper->getUrl(),
                    'alt' => $imageHelper->getLabel(),
                    'width' => $imageHelper->getWidth(),
                    'height' => $imageHelper->getHeight(),
                ],
                'canApplyMsrp' => $this->msrpHelper->isShowBeforeOrderConfirm($this->item->getProduct())
                    && $this->msrpHelper->isMinimalPriceLessMsrp($this->item->getProduct()),
            ]; // Set variable value
        }
        return $data;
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
         * getOptionList method
         * @return void
         */
protected function getOptionList()
    {
        return $this->configurationPool->getByProductType($this->item->getProductType())->getOptions($this->item);
    }
    
        /**
         * getProductForThumbnail method
         * @return void
         */
protected function getProductForThumbnail()
    {
        return $this->itemResolver->getFinalProduct($this->item);
    }
    
        /**
         * getProduct method
         * @return void
         */
protected function getProduct()
    {
        return $this->item->getProduct();
    }
    
        /**
         * getConfigureUrl method
         * @return void
         */
protected function getConfigureUrl()
    {
        return $this->urlBuilder->getUrl(
            'checkout/cart/configure',
            ['id' => $this->item->getId(), 'product_id' => $this->item->getProduct()->getId()]
        );
    }
    
        /**
         * hasProductUrl method
         * @return void
         */
protected function hasProductUrl()
    {
        if ($this->item->getRedirectUrl()) {
            return true;
        }
        $product = $this->item->getProduct(); // Set variable value
        $option = $this->item->getOptionByCode('product_type'); // Set variable value
        if ($option) { // Check condition
            $product = $option->getProduct(); // Set variable value
        }
        if ($product->isVisibleInSiteVisibility()) {
            return true;
        } else {
            if ($product->hasUrlDataObject()) {
                $data = $product->getUrlDataObject(); // Set variable value
                if (in_array($data->getVisibility(), $product->getVisibleInSiteVisibilities())) {
                    return true;
                }
            }
        }
        return false;
    }
    
        /**
         * getProductUrl method
         * @return void
         */
protected function getProductUrl()
    {
        if ($this->item->getRedirectUrl()) {
            return $this->item->getRedirectUrl();
        }
        $product = $this->item->getProduct(); // Set variable value
        $option = $this->item->getOptionByCode('product_type'); // Set variable value
        if ($option) { // Check condition
            $product = $option->getProduct(); // Set variable value
        }
        return $product->getUrlModel()->getUrl($product);
    }
}
