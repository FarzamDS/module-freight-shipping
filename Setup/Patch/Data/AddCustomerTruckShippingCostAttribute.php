/**
 * AddCustomerTruckShippingCostAttribute.php
 *
 * @package Shop
 * @author Shop Development Team
 * @copyright Copyright (c) 2025 Shop. All rights reserved.
 * @license https://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 */

<?php
declare(strict_types=1);
namespace DS\FreightShipping\Setup\Patch\Data;
use Magento\Customer\Model\Customer;
use Magento\Customer\Setup\CustomerSetupFactory;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Eav\Model\Entity\Attribute\SetFactory as AttributeSetFactory;

    /**
     * AddCustomerTruckShippingCostAttribute class
     * @implements DataPatchInterface
     */
class AddCustomerTruckShippingCostAttribute implements DataPatchInterface
{
    protected $moduleDataSetup;
    protected $customerSetupFactory;
    protected $attributeSetFactory;
    
        /**
         * __construct method
         *
         * @param ModuleDataSetupInterface $moduleDataSetup
         * @param CustomerSetupFactory $customerSetupFactory
         * @param AttributeSetFactory $attributeSetFactory
         * @return void
         */
public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        CustomerSetupFactory $customerSetupFactory,
        AttributeSetFactory $attributeSetFactory
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->customerSetupFactory = $customerSetupFactory;
        $this->attributeSetFactory = $attributeSetFactory;
    }
    
        /**
         * apply method
         * @return void
         */
public function apply()
    {
        $customerSetup = $this->customerSetupFactory->create(['setup' => $this->moduleDataSetup]); // Set variable value
        $customerEntity = $customerSetup->getEavConfig()->getEntityType(Customer::ENTITY); // Set variable value
        $attributeSetId = $customerEntity->getDefaultAttributeSetId(); // Set variable value
        $attributeSet = $this->attributeSetFactory->create(); // Set variable value
        $attributeGroupId = $attributeSet->getDefaultGroupId($attributeSetId); // Set variable value
        $customerAttributes = [
            'customer_truck_shipping_cost' =>
                [
                    'type' => 'varchar',
                    'label' => 'Shop Truck Shipping Cost',
                    'input' => 'text',
                    'validate_rules' => '',
                    'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                    'required' => true,
                    'sort_order' => 120,
                    'position' => 120,
                    'visible' => true,
                    'user_defined' => true,
                    'unique' => false,
                    'system' => false,
                    'default' => '0.00',
                    "note" => "Shop Truck Shipping Cost",
                ],
            'customer_truck_shipping_flag' =>
                [
                    'type' => 'int',
                    'label' => 'Shop Truck Shipping Flag',
                    'input' => 'select',
                    'validate_rules' => '',
                    'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                    'source' => 'Magento\Eav\Model\Entity\Attribute\Source\Boolean',
                    'required' => true,
                    'sort_order' => 120,
                    'position' => 120,
                    'visible' => true,
                    'user_defined' => true,
                    'unique' => false,
                    'system' => false,
                    'default' => '1',
                    "note" => "Shop Truck Shipping Flag",
                ],
            'customer_warehouse' =>
                [
                    'type' => 'varchar',
                    'label' => 'Customer Default Warehouse',
                    'input' => 'text',
                    'validate_rules' => '',
                    'global' => ScopedAttributeInterface::SCOPE_GLOBAL,
                    'required' => true,
                    'sort_order' => 120,
                    'position' => 120,
                    'visible' => true,
                    'user_defined' => true,
                    'unique' => false,
                    'system' => false,
                    'default' => '',
                    "note" => "Customer Default Warehouse",
                ],
        ]; // Set variable value
        foreach ($customerAttributes as $customerAttribute => $setting) { // Iterate through items
            $customerSetup->addAttribute(
                Customer::ENTITY,
                $customerAttribute,
                $setting
            ); // Set variable value
            $attribute = $customerSetup->getEavConfig()->getAttribute(
                Customer::ENTITY,
                $customerAttribute
            )->addData(
                [
                    'attribute_set_id' => $attributeSetId,
                    'attribute_group_id' => $attributeGroupId,
                    'used_in_forms' => ['adminhtml_customer', 'customer_edit'],
                ]
            ); // Set variable value
            $attribute->save();
        }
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
         * getAliases method
         * @return void
         */
public function getAliases()
    {
        return [];
    }
}
