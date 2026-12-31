# Setup Patch Scripts (Database Changes)

A setup patch is a PHP class in your module that changes the database once. It replaces the old `InstallSchema`, `UpgradeSchema`, `InstallData` and `UpgradeData` scripts.

To change code in `vendor/`, see [Create and Apply a Patch](create-and-apply-patch.md).

## Which One to Use

| Task | Use |
|---|---|
| Add or change a table or column | `etc/db_schema.xml` (recommended) |
| Change the schema in a way `db_schema.xml` cannot, such as adding a trigger | Schema patch in `Setup/Patch/Schema/` |
| Add or change data, such as attributes, CMS pages or settings | Data patch in `Setup/Patch/Data/` |

## Data Patch Example

This adds a product attribute.

`app/code/Conceptive/Catalog/Setup/Patch/Data/AddMaterialNoteAttribute.php`

```php
<?php
namespace Conceptive\Catalog\Setup\Patch\Data;

use Magento\Catalog\Model\Product;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

class AddMaterialNoteAttribute implements DataPatchInterface
{
    private $moduleDataSetup;
    private $eavSetupFactory;

    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        EavSetupFactory $eavSetupFactory
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->eavSetupFactory = $eavSetupFactory;
    }

    public function apply()
    {
        $eavSetup = $this->eavSetupFactory->create(['setup' => $this->moduleDataSetup]);

        $eavSetup->addAttribute(Product::ENTITY, 'material_note', [
            'type' => 'varchar',
            'label' => 'Material Note',
            'input' => 'text',
            'required' => false,
            'user_defined' => true,
            'group' => 'General',
        ]);

        return $this;
    }

    public static function getDependencies()
    {
        return [];
    }

    public function getAliases()
    {
        return [];
    }
}
```

## Schema Patch Example

This adds a column to the `customer_entity` table. It shows how a schema patch looks; for a simple column like this, `db_schema.xml` is the better choice.

`app/code/Conceptive/Customer/Setup/Patch/Schema/AddCustomColumn.php`

```php
<?php
namespace Conceptive\Customer\Setup\Patch\Schema;

use Magento\Framework\DB\Ddl\Table;
use Magento\Framework\Setup\Patch\SchemaPatchInterface;
use Magento\Framework\Setup\SchemaSetupInterface;

class AddCustomColumn implements SchemaPatchInterface
{
    private $schemaSetup;

    public function __construct(SchemaSetupInterface $schemaSetup)
    {
        $this->schemaSetup = $schemaSetup;
    }

    public function apply()
    {
        $this->schemaSetup->startSetup();

        $this->schemaSetup->getConnection()->addColumn(
            $this->schemaSetup->getTable('customer_entity'),
            'custom_column',
            [
                'type' => Table::TYPE_TEXT,
                'length' => 255,
                'nullable' => true,
                'comment' => 'Custom Column',
            ]
        );

        $this->schemaSetup->endSetup();

        return $this;
    }

    public static function getDependencies()
    {
        return [];
    }

    public function getAliases()
    {
        return [];
    }
}
```

## Methods

| Method | Purpose |
|---|---|
| `apply()` | Makes the change |
| `getDependencies()` | Patch classes that must run before this one |
| `getAliases()` | Old class names, if you renamed the patch |

## Run the Patch

```sh
bin/magento setup:upgrade
```

Magento saves the class name in the `patch_list` table and does not run that patch again. To run it again while developing, delete its row from `patch_list` and run `setup:upgrade` again:

```sql
DELETE FROM patch_list WHERE patch_name = 'Conceptive\\Catalog\\Setup\\Patch\\Data\\AddMaterialNoteAttribute';
```
