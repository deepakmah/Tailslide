# Product Status Logger - Upgrade Instructions

## Issues Fixed

### ❌ Previous Issues:
1. **Cron job wasn't working** - Referenced non-existent class
2. **Table mismatch error** - LogGrid.php queried non-existent table  
3. **No historical data** - Only stored current state, not change history
4. **Data retention issue** - No cleanup mechanism for old data

### ✅ What's Fixed:
1. **Working Cron Job** - Runs every 10 minutes (instead of daily)
2. **Proper Historical Logging** - New `exinent_product_status_log` table stores all changes
3. **Data Retention** - Automatic cleanup keeps last 30 days of data
4. **Better Admin Interface** - Shows actual status changes with old/new values

## Installation Steps

### 1. Run Database Upgrades
```bash
php bin/magento setup:upgrade
php bin/magento setup:di:compile
php bin/magento cache:flush
```

### 2. Verify Cron Setup
Check that your cron job is registered:
```bash
php bin/magento cron:run --group=default
```

### 3. Manual Execution Options

**Option 1: Using Magento Cron (Recommended)**
```bash
php bin/magento cron:run --group=default
```

**Option 2: Direct Cron Job Execution**
```bash
php bin/magento setup:upgrade
php -c "
use Magento\Framework\App\Bootstrap;
\$bootstrap = Bootstrap::create(BP, \$_SERVER);
\$objectManager = \$bootstrap->getObjectManager();
\$state = \$objectManager->get(\Magento\Framework\App\State::class);
\$state->setAreaCode('adminhtml');
\$logger = \$objectManager->get(\Exinent\ProductStatus\Cron\ProductStatusLogger::class);
\$logger->execute();
"
```

**Option 3: Standalone Script (Like Your Old Method)**
```bash
php app/code/Exinent/ProductStatus/Scripts/manual_run.php
```

## New Database Tables

### `exinent_product_status_log` (NEW)
- Stores individual product status changes
- Tracks old status → new status transitions
- Includes change timestamps and types
- **This fixes your "only one day data" issue**

### `exinent_product_status_summary` (EXISTING)
- Daily summary of total enabled/disabled products
- Now cleaned up automatically (keeps 90 days)

### `exinent_product_status_state` (EXISTING)  
- Current state tracking for change detection

## Key Improvements

1. **Historical Data**: Now properly stores every status change
2. **Data Retention**: Automatically keeps 90 days of history
3. **Better Logging**: Tracks both individual changes and daily summaries
4. **Proper Cron**: Uses Magento 2 dependency injection
5. **Error Handling**: Includes try/catch and proper logging

## Admin Interface

Go to **Stores → Configuration → General → Product Status Log** to view:
- Daily summary reports (last 10 days)
- Individual status changes (last 10 changes)

## Migration from Old Manual Script

### Before (❌ OLD WAY):
```bash
php app/code/Exinent/ProductStatus/Scripts/log.php
```

### Now (✅ NEW WAYS):
```bash
# Option 1: Magento cron (best for production)
php bin/magento cron:run --group=default

# Option 2: Direct script (like before, but better)
php app/code/Exinent/ProductStatus/Scripts/manual_run.php
```

### Key Differences:
- **✅ Proper Magento 2 integration** (dependency injection, error handling)
- **✅ Historical data storage** (not just current state)
- **✅ Automatic data retention** (90-day cleanup)
- **✅ Better logging** to system.log

## Why It Only Showed One Day Before

The old code had these critical issues:
1. **Cron wasn't running** due to class reference error
2. **LogGrid queried wrong table** that didn't exist
3. **No historical tracking** - only current state
4. **Possible external cleanup** removing data

Now it will properly accumulate 30 days of detailed historical data with 10-minute precision!
