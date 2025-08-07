/**
 * Renderer.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\FreightShipping\Block\Cart\Item;
use Magento\Catalog\Pricing\Price\ConfiguredPriceInterface;
use Magento\Checkout\Block\Cart\Item\Renderer\Actions;
use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Framework\View\Element\Message\InterpretationStrategyInterface;
use Magento\Framework\View\Element\Template;
use Magento\Quote\Model\Quote\Item\AbstractItem;
use Magento\Framework\App\ObjectManager;
use Magento\Catalog\Model\Product\Configuration\Item\ItemResolverInterface;
use DS\FreightShipping\Helper\Data;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;

    /**
     * Renderer class
     *
     * @extends Template
     * @implements IdentityInterface
     */
class Renderer extends Template implements IdentityInterface
{
    protected $_checkoutSession;
    protected $_item;
    protected $_productUrl;
    protected $_strictQtyMode = true; // Set variable value
    protected $_ignoreProductUrl = false; // Set variable value
    protected $_productConfig = null; // Set variable value
    protected $_urlHelper;
    protected $messageManager;
    protected $imageBuilder;
    protected $priceCurrency;
    public $moduleManager;
    private $messageInterpretationStrategy;
    private $itemResolver;
    
        /**
         * __construct method
         *
         * @param \Magento\Framework\View\Element\Template\Context $context
         * @param \Magento\Catalog\Helper\Product\Configuration $productConfig
         * @param \Magento\Checkout\Model\Session $checkoutSession
         * @param \Magento\Catalog\Block\Product\ImageBuilder $imageBuilder
         * @param \Magento\Framework\Url\Helper\Data $urlHelper
         * @param \Magento\Framework\Message\ManagerInterface $messageManager
         * @param PriceCurrencyInterface $priceCurrency
         * @param \Magento\Framework\Module\Manager $moduleManager
         * @param InterpretationStrategyInterface $messageInterpretationStrategy
         * @param array $data
         * @param ItemResolverInterface $itemResolver
         * @param ScopeConfigInterface $scopeConfig
         * @param \Magento\Catalog\Model\Product $product
         * @return void
         */
public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Catalog\Helper\Product\Configuration $productConfig,
        \Magento\Checkout\Model\Session $checkoutSession,
        \Magento\Catalog\Block\Product\ImageBuilder $imageBuilder,
        \Magento\Framework\Url\Helper\Data $urlHelper,
        \Magento\Framework\Message\ManagerInterface $messageManager,
        PriceCurrencyInterface $priceCurrency,
        \Magento\Framework\Module\Manager $moduleManager,
        InterpretationStrategyInterface $messageInterpretationStrategy,
        array $data,
        ItemResolverInterface $itemResolver,
        ScopeConfigInterface $scopeConfig,
        \Magento\Catalog\Model\Product $product
    ) {
        $this->priceCurrency = $priceCurrency;
        $this->imageBuilder = $imageBuilder;
        $this->_urlHelper = $urlHelper;
        $this->_productConfig = $productConfig;
        $this->_checkoutSession = $checkoutSession;
        $this->messageManager = $messageManager;
        parent::__construct($context, $data);
        $this->_isScopePrivate = true;
        $this->moduleManager = $moduleManager;
        $this->messageInterpretationStrategy = $messageInterpretationStrategy;
        $this->itemResolver = $itemResolver ?: ObjectManager::getInstance()->get(ItemResolverInterface::class);
        $this->scopeConfig = $scopeConfig;
        $this->product = $product;
    }
    
        /**
         * setItem method
         *
         * @param AbstractItem $item
         * @return void
         */
public function setItem(AbstractItem $item)
    {
        $this->_item = $item;
        return $this;
    }
    
        /**
         * getItem method
         * @return void
         */
public function getItem()
    {
        return $this->_item;
    }
    
        /**
         * getProduct method
         * @return void
         */
public function getProduct()
    {
        return $this->getItem()->getProduct();
    }
    
        /**
         * getProductForThumbnail method
         * @return void
         */
public function getProductForThumbnail()
    {
        return $this->itemResolver->getFinalProduct($this->getItem());
    }
    
        /**
         * overrideProductUrl method
         *
         * @param $productUrl
         * @return void
         */
public function overrideProductUrl($productUrl)
    {
        $this->_productUrl = $productUrl;
        return $this;
    }
    
        /**
         * hasProductUrl method
         * @return void
         */
public function hasProductUrl()
    {
        if ($this->_ignoreProductUrl) { // Check condition
            return false;
        }
        if ($this->_productUrl || $this->getItem()->getRedirectUrl()) {
            return true;
        }
        $product = $this->getProduct(); // Set variable value
        $option = $this->getItem()->getOptionByCode('product_type'); // Set variable value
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
public function getProductUrl()
    {
        if ($this->_productUrl !== null) { // Check condition
            return $this->_productUrl;
        }
        if ($this->getItem()->getRedirectUrl()) {
            return $this->getItem()->getRedirectUrl();
        }
        $product = $this->getProduct(); // Set variable value
        $option = $this->getItem()->getOptionByCode('product_type'); // Set variable value
        if ($option) { // Check condition
            $product = $option->getProduct(); // Set variable value
        }
        return $product->getUrlModel()->getUrl($product);
    }
    
        /**
         * getProductName method
         * @return void
         */
public function getProductName()
    {
        if ($this->hasProductName()) {
            return $this->getData('product_name');
        }
        return $this->getProduct()->getName();
    }
    
        /**
         * getProductOptions method
         * @return void
         */
public function getProductOptions()
    {
        $helper = $this->_productConfig; // Set variable value
        return $helper->getCustomOptions($this->getItem());
    }
    
        /**
         * getOptionList method
         * @return void
         */
public function getOptionList()
    {
        return $this->getProductOptions();
    }
    
        /**
         * getQty method
         * @return void
         */
public function getQty()
    {
        if (!$this->_strictQtyMode && (string)$this->getItem()->getQty() == '') {
            return '';
        }
        return $this->getItem()->getQty() * 1;
    }
    
        /**
         * getCheckoutSession method
         * @return void
         */
public function getCheckoutSession()
    {
        return $this->_checkoutSession;
    }
    
        /**
         * getMessages method
         * @return void
         */
public function getMessages()
    {
        $messages = []; // Set variable value
        $quoteItem = $this->getItem(); // Set variable value
        $baseMessages = $quoteItem->getMessage(false); // Set variable value
        if ($baseMessages) { // Check condition
            foreach ($baseMessages as $message) { // Iterate through items
                $messages[] = ['text' => $message, 'type' => $quoteItem->getHasError() ? 'error' : 'notice'];
            }
        }
        $collection = $this->messageManager->getMessages(true, 'quote_item' . $quoteItem->getId()); // Set variable value
        if ($collection) { // Check condition
            $additionalMessages = $collection->getItems(); // Set variable value
            foreach ($additionalMessages as $message) { // Iterate through items
                $messages[] = [
                    'text' => $this->messageInterpretationStrategy->interpret($message),
                    'type' => $message->getType()
                ];
            }
        }
        $this->messageManager->getMessages(true, 'quote_item' . $quoteItem->getId())->clear();
        return $messages;
    }
    
        /**
         * getFormatedOptionValue method
         *
         * @param $optionValue
         * @return void
         */
public function getFormatedOptionValue($optionValue)
    {
        $helper = $this->_productConfig; // Set variable value
        $params = [
            'max_length' => 55,
            'cut_replacer' => ' <a href="#" class="dots tooltip toggle" onclick="return false">...</a>'
        ]; // Set variable value
        return $helper->getFormattedOptionValue($optionValue, $params);
    }
    
        /**
         * isProductVisible method
         * @return void
         */
public function isProductVisible()
    {
        return $this->getProduct()->isVisibleInSiteVisibility();
    }
    
        /**
         * getProductAdditionalInformationBlock method
         * @return void
         */
public function getProductAdditionalInformationBlock()
    {
        return $this->getLayout()->getBlock('additional.product.info');
    }
    
        /**
         * setQtyMode method
         *
         * @param $strict
         * @return void
         */
public function setQtyMode($strict)
    {
        $this->_strictQtyMode = $strict;
        return $this;
    }
    
        /**
         * setIgnoreProductUrl method
         *
         * @param $ignore = true
         * @return void
         */
public function setIgnoreProductUrl($ignore = true)
    {
        $this->_ignoreProductUrl = $ignore; // Set variable value
        return $this;
    }
    
        /**
         * getIdentities method
         * @return void
         */
public function getIdentities()
    {
        $identities = []; // Set variable value
        if ($this->getItem()) {
            $identities = $this->getProduct()->getIdentities(); // Set variable value
        }
        return $identities;
    }
    
        /**
         * getProductPriceHtml method
         *
         * @param \Magento\Catalog\Model\Product $product
         * @return void
         */
public function getProductPriceHtml(\Magento\Catalog\Model\Product $product)
    {
        $priceRender = $this->getPriceRender(); // Set variable value
        $priceRender->setItem($this->getItem());
        $price = ''; // Set variable value
        if ($priceRender) { // Check condition
            $price = $priceRender->render(
                ConfiguredPriceInterface::CONFIGURED_PRICE_CODE,
                $product,
                [
                    'include_container' => true,
                    'display_minimal_price' => true,
                    'zone' => \Magento\Framework\Pricing\Render::ZONE_ITEM_LIST
                ]
            ); // Set variable value
        }
        return $price;
    }
    
        /**
         * getPriceRender method
         * @return void
         */
protected function getPriceRender()
    {
        return $this->getLayout()->getBlock('product.price.render.default');
    }
    
        /**
         * convertPrice method
         *
         * @param $amount
         * @param $format = false
         * @return void
         */
public function convertPrice($amount, $format = false)
    {
        return $format
            ? $this->priceCurrency->convertAndFormat($amount)
            : $this->priceCurrency->convert($amount); // Set variable value
    }
    
        /**
         * getUnitPriceHtml method
         *
         * @param AbstractItem $item
         * @return void
         */
public function getUnitPriceHtml(AbstractItem $item)
    {
        $block = $this->getLayout()->getBlock('checkout.item.price.unit'); // Set variable value
        $block->setItem($item);
        return $block->toHtml();
    }
    
        /**
         * getRowTotalHtml method
         *
         * @param AbstractItem $item
         * @return void
         */
public function getRowTotalHtml(AbstractItem $item)
    {
        $block = $this->getLayout()->getBlock('checkout.item.price.row'); // Set variable value
        $block->setItem($item);
        return $block->toHtml();
    }
    
        /**
         * getSidebarItemPriceHtml method
         *
         * @param AbstractItem $item
         * @return void
         */
public function getSidebarItemPriceHtml(AbstractItem $item)
    {
        $block = $this->getLayout()->getBlock('checkout.cart.item.price.sidebar'); // Set variable value
        $block->setItem($item);
        return $block->toHtml();
    }
    
        /**
         * getUnitPriceExclTaxHtml method
         *
         * @param AbstractItem $item
         * @return void
         */
public function getUnitPriceExclTaxHtml(AbstractItem $item)
    {
        $block = $this->getLayout()->getBlock('checkout.onepage.review.item.price.unit.excl'); // Set variable value
        $block->setItem($item);
        return $block->toHtml();
    }
    
        /**
         * getUnitPriceInclTaxHtml method
         *
         * @param AbstractItem $item
         * @return void
         */
public function getUnitPriceInclTaxHtml(AbstractItem $item)
    {
        $block = $this->getLayout()->getBlock('checkout.onepage.review.item.price.unit.incl'); // Set variable value
        $block->setItem($item);
        return $block->toHtml();
    }
    
        /**
         * getRowTotalExclTaxHtml method
         *
         * @param AbstractItem $item
         * @return void
         */
public function getRowTotalExclTaxHtml(AbstractItem $item)
    {
        $block = $this->getLayout()->getBlock('checkout.onepage.review.item.price.rowtotal.excl'); // Set variable value
        $block->setItem($item);
        return $block->toHtml();
    }
    
        /**
         * getRowTotalInclTaxHtml method
         *
         * @param AbstractItem $item
         * @return void
         */
public function getRowTotalInclTaxHtml(AbstractItem $item)
    {
        $block = $this->getLayout()->getBlock('checkout.onepage.review.item.price.rowtotal.incl'); // Set variable value
        $block->setItem($item);
        return $block->toHtml();
    }
    
        /**
         * getActions method
         *
         * @param AbstractItem $item
         * @return void
         */
public function getActions(AbstractItem $item)
    {
        $block = $this->getChildBlock('actions'); // Set variable value
        if ($block instanceof Actions) { // Check condition
            $block->setItem($item);
            return $block->toHtml();
        } else {
            return '';
        }
    }
    
        /**
         * getImage method
         *
         * @param $product
         * @param $imageId
         * @param $attributes = []
         * @return void
         */
public function getImage($product, $imageId, $attributes = [])
    {
        return $this->imageBuilder->create($product, $imageId, $attributes); // Set variable value
    }
    
        /**
         * getProductTruckShippingFlag method
         *
         * @param $item
         * @return void
         */
public function getProductTruckShippingFlag($item)
    {
        $productFlag = $item->getProductTruckShippingFlag(); // Set variable value
        if ($productFlag == '0') { // Check condition
            return true; // Set variable value
        }
        return false;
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
}
