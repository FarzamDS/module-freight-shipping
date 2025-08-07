/**
 * CurrentProduct.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\FreightShipping\Registry;
use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Catalog\Api\Data\ProductInterfaceFactory;

    /**
     * CurrentProduct class
     */
class CurrentProduct
{
    private $product;
    private $productFactory;
    
        /**
         * __construct method
         *
         * @param ProductInterfaceFactory $productFactory
         * @return void
         */
public function __construct(
        ProductInterfaceFactory $productFactory
    ) {
        $this->productFactory = $productFactory;
    }
    
        /**
         * set method
         *
         * @param ProductInterface $product
         * @return void
         */
public function set(ProductInterface $product): void
    {
        $this->product = $product;
    }
    
        /**
         * get method
         * @return void
         */
public function get(): ProductInterface
    {
        return $this->product ?? $this->createNullProduct();
    }
    
        /**
         * createNullProduct method
         * @return void
         */
private function createNullProduct(): ProductInterface
    {
        return $this->productFactory->create();
    }
}
