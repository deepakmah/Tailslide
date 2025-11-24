<?php
/**
 * Manual execution script for Product Status Logger
 * Usage: php app/code/Exinent/ProductStatus/Scripts/manual_run.php
 */

use Magento\Framework\App\Bootstrap;

// Try different bootstrap.php locations
$bootstrapPaths = [
    __DIR__ . '/../../../../../app/bootstrap.php',    // Standard Magento 2
    __DIR__ . '/../../../../../bootstrap.php',         // Some setups
    __DIR__ . '/../../../../bootstrap.php',            // Alternative structure
];

$bootstrapFound = false;
foreach ($bootstrapPaths as $path) {
    if (file_exists($path)) {
        require $path;
        $bootstrapFound = true;
        break;
    }
}

if (!$bootstrapFound) {
    die("❌ Error: Could not find bootstrap.php. Please check the path.\nTried paths:\n" . implode("\n", $bootstrapPaths) . "\n");
}

$bootstrap = Bootstrap::create(BP, $_SERVER);
$objectManager = $bootstrap->getObjectManager();

// Set area code
$state = $objectManager->get(\Magento\Framework\App\State::class);
try {
    $state->setAreaCode('adminhtml');
} catch (\Exception $e) {
    // Area already set
}

try {
    echo "🔄 Starting Product Status Logger manually...\n";
    
    // Get the cron job instance
    $productStatusLogger = $objectManager->get(\Exinent\ProductStatus\Cron\ProductStatusLogger::class);
    
    // Execute the cron job
    $productStatusLogger->execute();
    
    echo "✅ Product Status Logger completed successfully!\n";
    echo "📊 Check Admin Panel: Stores → Configuration → General → Product Status Log\n";
    echo "📝 Log File: var/log/product_status.log\n\n";
    
} catch (\Exception $e) {
    echo "❌ Error running Product Status Logger: " . $e->getMessage() . "\n";
    echo "📝 Stack trace:\n" . $e->getTraceAsString() . "\n";
}
