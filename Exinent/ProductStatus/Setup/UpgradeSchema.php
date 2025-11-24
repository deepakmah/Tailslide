<?php
namespace Exinent\ProductStatus\Setup;

use Magento\Framework\Setup\UpgradeSchemaInterface;
use Magento\Framework\Setup\SchemaSetupInterface;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\DB\Ddl\Table;

class UpgradeSchema implements UpgradeSchemaInterface
{
    public function upgrade(SchemaSetupInterface $setup, ModuleContextInterface $context)
    {
        $installer = $setup;
        $installer->startSetup();

        // Create the missing log table for historical tracking
        if (version_compare($context->getVersion(), '1.0.1', '<')) {
            $logTable = $installer->getTable('exinent_product_status_log');
            if (!$installer->tableExists($logTable)) {
                $table = $installer->getConnection()->newTable($logTable)
                    ->addColumn(
                        'log_id',
                        Table::TYPE_INTEGER,
                        null,
                        ['identity' => true, 'unsigned' => true, 'nullable' => false, 'primary' => true],
                        'Log ID'
                    )
                    ->addColumn(
                        'product_id',
                        Table::TYPE_INTEGER,
                        null,
                        ['unsigned' => true, 'nullable' => false],
                        'Product ID'
                    )
                    ->addColumn(
                        'old_status',
                        Table::TYPE_SMALLINT,
                        null,
                        ['nullable' => true],
                        'Previous Status (null for new products)'
                    )
                    ->addColumn(
                        'new_status',
                        Table::TYPE_SMALLINT,
                        null,
                        ['nullable' => false],
                        'New Status'
                    )
                    ->addColumn(
                        'status_changed_at',
                        Table::TYPE_TIMESTAMP,
                        null,
                        ['nullable' => false, 'default' => Table::TIMESTAMP_INIT],
                        'Status Change Time'
                    )
                    ->addColumn(
                        'change_type',
                        Table::TYPE_TEXT,
                        50,
                        ['nullable' => false, 'default' => 'status_change'],
                        'Type of Change (new_product, status_change)'
                    )
                    ->addIndex(
                        $installer->getIdxName('exinent_product_status_log', ['product_id']),
                        ['product_id']
                    )
                    ->addIndex(
                        $installer->getIdxName('exinent_product_status_log', ['status_changed_at']),
                        ['status_changed_at']
                    )
                    ->setComment('Exinent Product Status Change Log');
                $installer->getConnection()->createTable($table);
            }
        }

        $installer->endSetup();
    }
}
