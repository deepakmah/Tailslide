<?php
namespace Exinent\ProductStatus\Cron;

use Magento\Framework\App\ResourceConnection;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;

class ProductStatusLogger
{
    protected $resourceConnection;
    protected $productCollectionFactory;
    protected $timezone;
    public function __construct(
        ResourceConnection $resourceConnection,
        \Magento\Catalog\Model\ResourceModel\Product\CollectionFactory $productCollectionFactory,
        TimezoneInterface $timezone
    ) {
        $this->resourceConnection = $resourceConnection;
        $this->productCollectionFactory = $productCollectionFactory;
        $this->timezone = $timezone;
    }

    public function execute()
    {
        try {
            $connection = $this->resourceConnection->getConnection();
            
            // Get all products with status
            $productCollection = $this->productCollectionFactory->create();
            $productCollection->addAttributeToSelect('status');
            
            // Table names
            $summaryTable = $this->resourceConnection->getTableName('exinent_product_status_summary');
            $stateTable = $this->resourceConnection->getTableName('exinent_product_status_state');
            $logTable = $this->resourceConnection->getTableName('exinent_product_status_log');
            
            // Current time in store timezone
            $cronTime = $this->timezone->date()->format('Y-m-d H:i:s');
            
            $totalEnabled = 0;
            $totalDisabled = 0;
            $changedEnabledIds = [];
            $changedDisabledIds = [];
            
            // Fetch previous states
            $oldStates = $connection->fetchPairs("SELECT product_id, status FROM {$stateTable}");
            
            foreach ($productCollection as $product) {
                $productId = $product->getId();
                $currentStatus = ((int)$product->getStatus() === Status::STATUS_ENABLED) ? 1 : 0;
                
                if ($currentStatus) {
                    $totalEnabled++;
                } else {
                    $totalDisabled++;
                }
                
                // Check for status changes
                if (!isset($oldStates[$productId])) {
                    // New product - insert into state table
                    $connection->insert($stateTable, [
                        'product_id' => $productId,
                        'status' => $currentStatus,
                        'status_changed_at' => $cronTime
                    ]);
                    
                    // Log the new product
                    $connection->insert($logTable, [
                        'product_id' => $productId,
                        'old_status' => null,
                        'new_status' => $currentStatus,
                        'status_changed_at' => $cronTime,
                        'change_type' => 'new_product'
                    ]);
                    
                } elseif ((int)$oldStates[$productId] !== $currentStatus) {
                    // Status changed - track it
                    $oldStatus = (int)$oldStates[$productId];
                    
                    if ($currentStatus) {
                        $changedEnabledIds[] = $productId;
                    } else {
                        $changedDisabledIds[] = $productId;
                    }
                    
                    // Update state table
                    $connection->update(
                        $stateTable,
                        ['status' => $currentStatus, 'status_changed_at' => $cronTime],
                        ['product_id = ?' => $productId]
                    );
                    
                    // Insert into log table for historical tracking
                    $connection->insert($logTable, [
                        'product_id' => $productId,
                        'old_status' => $oldStatus,
                        'new_status' => $currentStatus,
                        'status_changed_at' => $cronTime,
                        'change_type' => 'status_change'
                    ]);
                }
            }
            
            // Insert summary record (daily summary)
            $connection->insert($summaryTable, [
                'total_enabled' => $totalEnabled,
                'total_disabled' => $totalDisabled,
                'cron_run_at' => $cronTime,
                'enabled_product_ids' => implode(',', $changedEnabledIds),
                'disabled_product_ids' => implode(',', $changedDisabledIds)
            ]);
            
            // Clean old data (keep last 30 days for frequent runs)
            // Note: Running every 10 minutes creates ~4,320 summary records per month
            $cleanupDate = $this->timezone->date()->modify('-30 days')->format('Y-m-d H:i:s');
            $connection->delete($logTable, "status_changed_at < '{$cleanupDate}'");
            $connection->delete($summaryTable, "cron_run_at < '{$cleanupDate}'");
            
            // Write to custom log file (like original script)
            $logFile = BP . '/var/log/product_status.log';
            $logText = "[{$cronTime}] Total Enabled: {$totalEnabled}, Total Disabled: {$totalDisabled}\n";
            if (!empty($changedEnabledIds) || !empty($changedDisabledIds)) {
                $logText .= "Changed Enabled IDs: " . implode(',', $changedEnabledIds) . "\n";
                $logText .= "Changed Disabled IDs: " . implode(',', $changedDisabledIds) . "\n";
            }
            $logText .= "\n";
            file_put_contents($logFile, $logText, FILE_APPEND | LOCK_EX);
            
            
        } catch (\Exception $e) {
            
            // Log error to custom file too
            $errorLogFile = BP . '/var/log/product_status.log';
            $errorText = "[" . date('Y-m-d H:i:s') . "] ERROR: " . $e->getMessage() . "\n\n";
            file_put_contents($errorLogFile, $errorText, FILE_APPEND | LOCK_EX);
            
            throw $e;
        }
    }
}
