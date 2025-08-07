/**
 * UpdateCustomerWarehouseAttribute.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\FreightShipping\Setup\Patch\Data;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Setup\Patch\PatchRevertableInterface;
use Magento\Eav\Setup\EavSetup;
use Magento\Framework\Setup\ModuleDataSetupInterface;

    /**
     * UpdateCustomerWarehouseAttribute class
     * @implements DataPatchInterface, PatchRevertableInterface
     */
class UpdateCustomerWarehouseAttribute implements DataPatchInterface, PatchRevertableInterface
{
    private $moduleDataSetup;
    private $eavSetupFactory;
    
        /**
         * __construct method
         *
         * @param ModuleDataSetupInterface $moduleDataSetup
         * @param EavSetup $eavSetupFactory
         * @return void
         */
public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        EavSetup $eavSetupFactory
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->eavSetupFactory = $eavSetupFactory;
    }
    
        /**
         * apply method
         * @return void
         */
public function apply()
    {
        $this->moduleDataSetup->getConnection()->startSetup();
        $this->eavSetupFactory->updateAttribute(
            \Magento\Customer\Model\Customer::ENTITY,
            'customer_warehouse',
            [
                'is_required' => false
            ]
        );
        $this->moduleDataSetup->getConnection()->endSetup();
    }
    
        /**
         * getDependencies method
         * @return void
         */
public static function getDependencies()
    {
        return [];
    }
    
        /**
         * revert method
         * @return void
         */
public function revert()
    {
        $this->moduleDataSetup->getConnection()->startSetup();
        $this->moduleDataSetup->getConnection()->endSetup();
    }
    
        /**
         * getAliases method
         * @return void
         */
public function getAliases()
    {
        return [];
    }
}