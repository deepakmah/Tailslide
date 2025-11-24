# Product Status Logger - Log Files Location

## 📝 **Where Data is Saved**

### **🗄️ Database Storage (Primary):**
- **`exinent_product_status_log`** - Individual status changes
- **`exinent_product_status_summary`** - Daily summaries  
- **`exinent_product_status_state`** - Current state tracking

### **📄 Log Files:**

**1. Custom Product Status Log:**
```
📂 var/log/product_status.log
```
- Contains detailed run information
- Shows enabled/disabled counts
- Lists changed product IDs
- Same format as your original script

**2. System Log:** ❌ DISABLED
- System logging has been removed per your request

**3. Debug Log (if enabled):**
```
📂 var/log/debug.log
```
- Detailed debugging information
- Only if debug mode is enabled

## 📊 **Log File Examples:**

### **var/log/product_status.log**
```
[2024-01-15 10:00:01] Total Enabled: 1250, Total Disabled: 45
Changed Enabled IDs: 123,456,789
Changed Disabled IDs: 321,654

[2024-01-15 10:10:01] Total Enabled: 1249, Total Disabled: 46
Changed Enabled IDs: 
Changed Disabled IDs: 987

[2024-01-15 10:20:01] Total Enabled: 1249, Total Disabled: 46

```

### **System Log - DISABLED**
System logging has been removed per your request. Only custom log file is used.

## 🔍 **How to Check Logs:**

### **View Custom Log:**
```bash
# View entire file
cat var/log/product_status.log

# View last 20 lines
tail -20 var/log/product_status.log

# Watch in real-time
tail -f var/log/product_status.log
```

### **System Log - DISABLED**
System logging has been disabled. Use only the custom log file above.

### **Check Database Data:**
```sql
-- Recent status changes
SELECT * FROM exinent_product_status_log 
ORDER BY status_changed_at DESC 
LIMIT 10;

-- Daily summaries
SELECT * FROM exinent_product_status_summary 
ORDER BY cron_run_at DESC 
LIMIT 10;
```

## 📂 **Complete Data Storage:**

1. **📄 Custom Log File** - Easy to read text format
2. **🗄️ Database Tables** - Structured data for admin panel
3. **🖥️ Admin Panel** - Visual interface in backend

**All data is saved in multiple places for maximum reliability!** 🎯

## 🧹 **Log File Maintenance:**

The log files will grow over time. You can clean them:

```bash
# Archive old log (optional)
mv var/log/product_status.log var/log/product_status_$(date +%Y%m%d).log

# Or truncate (clear) the log
> var/log/product_status.log
```

**Database cleanup is automatic (30 days retention).**
