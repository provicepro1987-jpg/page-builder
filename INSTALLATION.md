# Installation Guide - Provice Page Builder

## Quick Install (60 seconds)

### Method 1: Via WordPress Admin Dashboard

1. **Upload Plugin**
   - Go to `Plugins → Add New → Upload Plugin`
   - Download: https://github.com/provicepro1987-jpg/page-builder/releases
   - Choose the ZIP file
   - Click `Install Now`

2. **Activate**
   - Click `Activate Plugin`
   - Go to `Pages → Add New`
   - Look for "Provice Page Builder" button
   - You're ready to go! ✅

### Method 2: Via FTP/File Manager

1. **Download**
   ```bash
   git clone https://github.com/provicepro1987-jpg/page-builder.git
   ```

2. **Upload**
   - Connect to your server via FTP
   - Navigate to `/wp-content/plugins/`
   - Upload the `page-builder` folder

3. **Activate**
   - Go to WordPress Admin
   - Plugins → Installed Plugins
   - Click "Activate" for Provice Page Builder

### Method 3: Via Command Line

```bash
# SSH into your server
ssh user@yourserver.com

# Navigate to plugins directory
cd wp-content/plugins/

# Clone repository
git clone https://github.com/provicepro1987-jpg/page-builder.git

# Activate via WP-CLI
wp plugin activate provice-page-builder --allow-root
```

---

## Detailed Installation

### Prerequisites Check

```bash
# Check WordPress version
wp core version

# Check PHP version
php -v

# Check MySQL version
mysql -V
```

Must be:
- WordPress 5.0+
- PHP 7.2+
- MySQL 5.6+

### Step-by-Step Installation

#### Step 1: Download Plugin

```bash
# Option A: Git
git clone https://github.com/provicepro1987-jpg/page-builder.git

# Option B: Direct download
wget https://github.com/provicepro1987-jpg/page-builder/archive/refs/heads/main.zip
unzip main.zip
```

#### Step 2: Place in Plugins Directory

```bash
# Navigate to plugins
cd wp-content/plugins/

# If you downloaded ZIP
cp -r page-builder-main page-builder

# OR if you cloned
cp -r page-builder page-builder
```

#### Step 3: Set Permissions

```bash
# Set folder permissions
chmod 755 page-builder

# Set file permissions
chmod 644 page-builder/*.php

# Set folder permissions for subdirectories
chmod -R 755 page-builder/includes
chmod -R 755 page-builder/assets
```

#### Step 4: Activate Plugin

**Via WordPress Admin:**
1. Login to WordPress
2. Go to Plugins
3. Find "Provice Page Builder"
4. Click "Activate"

**Via WP-CLI:**
```bash
wp plugin activate provice-page-builder --allow-root
```

#### Step 5: Verify Installation

```bash
# Check if plugin is active
wp plugin is-active provice-page-builder --allow-root

# Output: Plugin is active (returns 0)
```

---

## Development Setup

### Build Assets from Source

```bash
# Navigate to plugin directory
cd wp-content/plugins/page-builder

# Install Node dependencies
npm install

# Build for development
npm run dev

# OR build for production
npm run build

# Watch for changes (development)
npm run watch
```

---

## Post-Installation Configuration

### Configuration File

Create `/wp-content/plugins/page-builder/config.php`:

```php
<?php

// Enable/Disable for specific post types
define('PROVICE_PB_ENABLE_PAGES', true);
define('PROVICE_PB_ENABLE_POSTS', false);
define('PROVICE_PB_ENABLE_CUSTOM_POST_TYPES', array());

// Debug mode
define('PROVICE_PB_DEBUG', false);

// Custom paths
define('PROVICE_PB_CUSTOM_WIDGETS_PATH', WP_CONTENT_DIR . '/my-widgets');
define('PROVICE_PB_CUSTOM_TEMPLATES_PATH', WP_CONTENT_DIR . '/my-templates');

// Performance
define('PROVICE_PB_CACHE_ENABLED', true);
define('PROVICE_PB_CACHE_TTL', 3600); // 1 hour
```

### WordPress Configuration

Add to `wp-config.php`:

```php
// Increase memory limit for page builder
define('WP_MEMORY_LIMIT', '256M');
define('WP_MEMORY_LIMIT_MAX', '512M');

// Enable REST API
define('REST_API_ENABLED', true);

// Disable plugin auto-updates (optional)
define('AUTOMATIC_UPDATER_DISABLED', false);
```

---

## Troubleshooting Installation

### Plugin Not Activating

**Check PHP Errors:**
```bash
# Check PHP error log
tail -f /var/log/php-errors.log

# Enable WordPress debug
# In wp-config.php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

**Check Requirements:**
```bash
# Verify PHP version
php -v
# Must be 7.2 or higher

# Verify extensions
php -m | grep -E 'json|curl|gd|mbstring'
```

### Permission Denied Errors

```bash
# Check current permissions
ls -la wp-content/plugins/page-builder/

# Fix permissions
chown -R www-data:www-data wp-content/plugins/page-builder
chmod -R 755 wp-content/plugins/page-builder

# Or for specific user
chown -R $USER:$USER wp-content/plugins/page-builder
```

### REST API Not Working

```bash
# Check if REST API is enabled
wp rest-api status --allow-root

# If disabled, enable it
wp option update rest_api_enabled true --allow-root

# Check .htaccess
cat .htaccess

# Regenerate .htaccess
wp rewrite flush --allow-root
```

### Database Issues

```bash
# Check database connection
wp db check --allow-root

# Repair database
wp db repair --allow-root

# Optimize database
wp db optimize --allow-root
```

---

## Verify Installation

### Checklist

- [ ] Plugin appears in WordPress admin
- [ ] Plugin shows as "Active"
- [ ] No errors in debug.log
- [ ] Builder button appears on Pages
- [ ] Can create new page with builder
- [ ] Widgets load in sidebar
- [ ] Elements can be dragged
- [ ] Changes save successfully

### Test Page

Create a test page to verify everything works:

```bash
# Create test page
wp post create \
  --post_type='page' \
  --post_title='Builder Test' \
  --post_status='publish' \
  --allow-root

# Output: Success: Created post 42
```

Then visit http://yoursite.com/?page_id=42 in your browser.

---

## Uninstall

### Remove Plugin

**Via WordPress Admin:**
1. Go to Plugins
2. Find Provice Page Builder
3. Click "Deactivate"
4. Click "Delete"

**Via Command Line:**
```bash
wp plugin deactivate provice-page-builder --allow-root
wp plugin delete provice-page-builder --allow-root
```

**Via FTP:**
1. Connect via FTP
2. Navigate to `/wp-content/plugins/`
3. Delete `page-builder` folder

### Clean Up Database

```bash
# Delete all page builder data
wp postmeta delete --meta_key=_provice_pb_data --allow-root

# Delete plugin options
wp option delete provice_pb_activated --allow-root
wp option delete provice_pb_settings --allow-root
```

---

## Support

If you encounter issues:

1. **Check Documentation:** https://github.com/provicepro1987-jpg/page-builder/wiki
2. **Report Issue:** https://github.com/provicepro1987-jpg/page-builder/issues
3. **Email Support:** provice.pro1987@gmail.com

---

**Installation Complete! 🎉**

Next: See [SETUP_GUIDE.md](SETUP_GUIDE.md) for getting started.
