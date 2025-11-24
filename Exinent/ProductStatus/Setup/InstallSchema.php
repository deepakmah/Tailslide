<?php
namespace Exinent\ProductStatus\Setup;

use Magento\Framework\Setup\InstallSchemaInterface;
use Magento\Framework\Setup\SchemaSetupInterface;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\DB\Ddl\Table;

class InstallSchema implements InstallSchemaInterface
{
    public function install(SchemaSetupInterface $setup, ModuleContextInterface $context)
    {
        $installer = $setup;
        $installer->startSetup();

        // Summary table
        $summaryTable = $installer->getTable('exinent_product_status_summary');
        if (!$installer->tableExists($summaryTable)) {
            $table = $installer->getConnection()->newTable($summaryTable)
                ->addColumn(
                    'id',
                    Table::TYPE_INTEGER,
                    null,
                    ['identity' => true, 'unsigned' => true, 'nullable' => false, 'primary' => true],
                    'ID'
                )
                ->addColumn(
                    'total_enabled',
                    Table::TYPE_INTEGER,
                    null,
                    ['nullable' => false, 'default' => 0],
                    'Total Enabled Products'
                )
                ->addColumn(
                    'total_disabled',
                    Table::TYPE_INTEGER,
                    null,
                    ['nullable' => false, 'default' => 0],
                    'Total Disabled Products'
                )
                ->addColumn(
                    'enabled_product_ids',
                    Table::TYPE_TEXT,
                    '2M',
                    ['nullable' => true],
                    'Enabled Product IDs'
                )
                ->addColumn(
                    'disabled_product_ids',
                    Table::TYPE_TEXT,
                    '2M',
                    ['nullable' => true],
                    'Disabled Product IDs'
                )
                ->addColumn(
                    'cron_run_at',
                    Table::TYPE_TIMESTAMP,
                    null,
                    ['nullable' => false, 'default' => Table::TIMESTAMP_INIT],
                    'Cron Run Time'
                )
                ->setComment('Exinent Product Status Summary');
            $installer->getConnection()->createTable($table);
        }

        // State table to track individual product status
        $stateTable = $installer->getTable('exinent_product_status_state');
        if (!$installer->tableExists($stateTable)) {
            $table = $installer->getConnection()->newTable($stateTable)
                ->addColumn(
                    'product_id',
                    Table::TYPE_INTEGER,
                    null,
                    ['unsigned' => true, 'nullable' => false, 'primary' => true],
                    'Product ID'
                )
                ->addColumn(
                    'status',
                    Table::TYPE_SMALLINT,
                    null,
                    ['nullable' => false, 'default' => 0],
                    'Current Status'
                )
                ->addColumn(
                    'status_changed_at',
                    Table::TYPE_TIMESTAMP,
                    null,
                    ['nullable' => false, 'default' => Table::TIMESTAMP_INIT],
                    'Last Status Change Time'
                )
                ->setComment('Exinent Product Status State');
            $installer->getConnection()->createTable($table);
        }

        $installer->endSetup();
    }
}
