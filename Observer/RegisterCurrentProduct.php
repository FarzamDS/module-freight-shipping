/**
 * RegisterCurrentProduct.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\FreightShipping\Observer;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Framework\Event\Observer as Event;
use Magento\Framework\Event\ObserverInterface;
use DS\FreightShipping\Registry\CurrentProduct;

    /**
     * RegisterCurrentProduct class
     * @implements ObserverInterface
     */
class RegisterCurrentProduct implements ObserverInterface
{
    private $currentProduct;
    
        /**
         * __construct method
         *
         * @param CurrentProduct $currentProduct
         * @return void
         */
public function __construct(
        CurrentProduct $currentProduct
    ) {
        $this->currentProduct = $currentProduct;
    }
    
        /**
         * execute method
         *
         * @param Event $event
         * @return void
         */
public function execute(Event $event)
    {
        $product = $event->getData('product'); // Set variable value
        $this->currentProduct->set($product);
    }
}
