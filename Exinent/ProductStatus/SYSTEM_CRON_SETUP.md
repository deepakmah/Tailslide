# System Crontab Setup - Every 10 Minutes

## 🎯 **System Cron Approach (Recommended)**

Instead of using Magento's cron system, use your server's crontab directly.

### **✅ Benefits:**
- **More Reliable** - Independent of Magento cron issues
- **Direct Control** - No dependency on `bin/magento cron:run`
- **Better Performance** - Doesn't wait for other Magento crons
- **Easier Debugging** - Direct script execution

## 🔧 **Setup Instructions**

### **Linux/Unix/cPanel:**

1. **Open crontab:**
```bash
crontab -e
```

2. **Add this line:**
```bash
# Product Status Logger - Every 10 minutes
*/10 * * * * cd /path/to/your/magento && php app/code/Exinent/ProductStatus/Scripts/manual_run.php >/dev/null 2>&1
```

3. **Replace the path:**
```bash
# Example with your actual path:
*/10 * * * * cd /var/www/html/magento2 && php app/code/Exinent/ProductStatus/Scripts/manual_run.php >/dev/null 2>&1
```

### **Windows (Task Scheduler):**

1. **Open Task Scheduler** (`taskschd.msc`)

2. **Create Basic Task:**
   - Name: `Product Status Logger`
   - Trigger: `Daily`
   - Repeat: `Every 10 minutes`
   - Action: `Start a program`

3. **Program Settings:**
   - **Program:** `php.exe`
   - **Arguments:** `app/code/Exinent/ProductStatus/Scripts/manual_run.php`
   - **Start in:** `C:\path\to\your\magento\root`

### **cPanel Cron Jobs:**

1. **Go to:** cPanel → Advanced → Cron Jobs

2. **Add New Cron Job:**
   - **Minute:** `*/10`
   - **Hour:** `*`
   - **Day:** `*`
   - **Month:** `*`
   - **Weekday:** `*`
   - **Command:** 
   ```bash
   cd /home/username/public_html && php app/code/Exinent/ProductStatus/Scripts/manual_run.php
   ```

## 📋 **Cron Expression Examples:**

```bash
# Every 10 minutes
*/10 * * * *

# Every 5 minutes (more frequent)
*/5 * * * *

# Every 15 minutes
*/15 * * * *

# Every 30 minutes
*/30 * * * *

# Every hour
0 * * * *
```

## 🔍 **Verification:**

### **Check if cron is running:**
```bash
# Check system cron logs
tail -f /var/log/cron

# Check your Magento logs
tail -f /path/to/magento/var/log/system.log | grep "Product Status"
```

### **Test manually first:**
```bash
cd /path/to/your/magento
php app/code/Exinent/ProductStatus/Scripts/manual_run.php
```

## ✅ **Complete Setup Checklist:**

1. **✅ Install module updates:**
   ```bash
   php bin/magento setup:upgrade
   php bin/magento cache:flush
   ```

2. **✅ Test manual script:**
   ```bash
   php app/code/Exinent/ProductStatus/Scripts/manual_run.php
   ```

3. **✅ Add to system crontab:**
   ```bash
   */10 * * * * cd /path/to/magento && php app/code/Exinent/ProductStatus/Scripts/manual_run.php >/dev/null 2>&1
   ```

4. **✅ Verify it's working:**
   - Check logs after 10 minutes
   - Check admin panel for new data

## 🎯 **Final Crontab Entry:**

Replace `/path/to/magento` with your actual Magento root path:

```bash
# Product Status Logger - Every 10 minutes
*/10 * * * * cd /path/to/magento && php app/code/Exinent/ProductStatus/Scripts/manual_run.php >/dev/null 2>&1
```

**This approach is more reliable than Magento's internal cron system!** 🚀
