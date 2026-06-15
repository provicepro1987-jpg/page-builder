# Provice Page Builder - Complete Setup Guide

## 📋 Table of Contents

1. [System Requirements](#system-requirements)
2. [Installation](#installation)
3. [Initial Setup](#initial-setup)
4. [Getting Started](#getting-started)
5. [Troubleshooting](#troubleshooting)
6. [Advanced Configuration](#advanced-configuration)

---

## System Requirements

### Minimum Requirements
- **WordPress:** 5.0 or higher
- **PHP:** 7.2 or higher (7.4+ recommended)
- **MySQL:** 5.6 or higher
- **jQuery:** 1.12+
- **Browser:** Chrome 90+, Firefox 88+, Safari 14+, Edge 90+

### Recommended Requirements
- **WordPress:** 6.0 or higher
- **PHP:** 8.0 or higher
- **MySQL:** 8.0
- **Node.js:** 14+ (for development)
- **npm:** 6.0+

---

## Installation

### Option 1: Manual Installation

1. **Download the Plugin**
   ```bash
   git clone https://github.com/provicepro1987-jpg/page-builder.git
   cd page-builder
   ```

2. **Upload to WordPress**
   - Via FTP: Upload the `page-builder` folder to `/wp-content/plugins/`
   - Via WordPress Admin: Plugins → Add New → Upload Plugin

3. **Activate**
   - Go to **Plugins → Installed Plugins**
   - Find "Provice Page Builder"
   - Click **Activate**

### Option 2: Composer Installation

```bash
composer require provicepro1987-jpg/page-builder
```

### Option 3: Docker Setup

```bash
# Create docker-compose.yml
docker-compose up -d

# Install WordPress
docker-compose exec wordpress wp core install \
  --url=http://localhost \
  --title="My Site" \
  --admin_user=admin \
  --admin_password=password \
  --admin_email=admin@example.com
```

---

## Initial Setup

### Step 1: Verify Installation

1. Go to **WordPress Dashboard → Plugins**
2. Look for "Provice Page Builder" in the list
3. Verify it shows "Active" status
4. Check **Pages** - you should see the builder option

### Step 2: Check Plugin Settings

1. Navigate to **Settings → Provice Page Builder**
2. Configure basic options:
   - Enable builder for Pages ✓
   - Enable builder for Posts ✓
   - Enable builder for Custom Post Types ✓

### Step 3: Install Dependencies (Development)

```bash
cd /wp-content/plugins/page-builder
npm install
npm run build
```

### Step 4: Configure User Permissions

```php
// In your theme's functions.php or plugin file
add_filter('provice_pb_user_can_edit', function($can_edit) {
    return current_user_can('edit_pages');
});
```

---

## Getting Started

### Creating Your First Page

#### Step 1: Create a New Page
1. Go to **Pages → Add New**
2. Enter a title: "My First Page"
3. Click **Publish** (or save as draft)

#### Step 2: Open the Builder
1. Edit the page you just created
2. Look for the **"Provice Page Builder"** section
3. Click **"Edit with Page Builder"**

#### Step 3: Add Elements
1. **Drag widgets** from the left sidebar
2. **Drop them** in the canvas area
3. **Click elements** to edit their properties
4. Use the **right sidebar** to configure settings

#### Step 4: Use Templates
1. Click **"Templates"** button
2. Select a template (e.g., "Hero Section")
3. Customize the content
4. Click **"Save"**

### Keyboard Shortcuts

| Shortcut | Action |
|----------|--------|
| `Ctrl/Cmd + Z` | Undo |
| `Ctrl/Cmd + Y` | Redo |
| `Delete` | Delete selected element |
| `Ctrl/Cmd + S` | Save |
| `Ctrl/Cmd + D` | Duplicate element |
| `Escape` | Deselect element |

---

## Troubleshooting

### Common Issues

#### Issue: Builder not showing
**Solution:**
- Check user capabilities: `current_user_can('edit_pages')`
- Verify plugin is activated
- Clear browser cache
- Try a different browser

#### Issue: Widgets not dragging
**Solution:**
- Update jQuery to latest version
- Check browser console for errors (F12)
- Disable other plugins temporarily
- Try in incognito/private mode

#### Issue: Styles not applying
**Solution:**
- Run `npm run build` to rebuild assets
- Check if CSS file is loaded (F12 → Network tab)
- Verify file permissions (644 for files)
- Clear WordPress cache

#### Issue: Builder very slow
**Solution:**
- Disable unused plugins
- Reduce number of elements on page
- Optimize images (compress to < 1MB)
- Increase PHP memory limit to 256MB:
  ```php
  define('WP_MEMORY_LIMIT', '256M');
  ```

#### Issue: Can't save page
**Solution:**
- Check server error log: `/var/log/php-errors.log`
- Verify REST API is enabled
- Check file permissions on uploads folder
- Test with another browser

### Debug Mode

Enable debug logging:

```php
// In wp-config.php
define('PROVICE_PB_DEBUG', true);
```

View logs:
```bash
tail -f /wp-content/plugins/page-builder/logs/debug.log
```

---

## Advanced Configuration

### Custom Widget Registration

```php
add_filter('provice_pb_widgets', function($widgets) {
    $widgets[] = array(
        'id' => 'my_custom_widget',
        'name' => 'My Custom Widget',
        'icon' => 'dashicons-star-filled',
        'category' => 'custom',
        'defaults' => array(
            'text' => 'Default text',
        ),
        'controls' => array('text'),
    );
    return $widgets;
});
```

### Custom Template Registration

```php
add_filter('provice_pb_templates', function($templates) {
    $templates[] = array(
        'id' => 'my_template',
        'name' => 'My Template',
        'content' => array(
            // Template structure
        ),
    );
    return $templates;
});
```

### REST API Custom Endpoint

```php
add_action('rest_api_init', function() {
    register_rest_route('provice-pb/v1', '/custom', array(
        'methods' => 'GET',
        'callback' => function() {
            return array('data' => 'Your custom data');
        },
        'permission_callback' => function() {
            return current_user_can('edit_posts');
        },
    ));
});
```

### Modify Builder Settings

```php
add_filter('provice_pb_settings', function($settings) {
    $settings['max_elements_per_page'] = 500;
    $settings['enable_custom_css'] = true;
    $settings['enable_custom_js'] = true;
    return $settings;
});
```

### Custom Color Schemes

```php
add_filter('provice_pb_color_schemes', function($schemes) {
    $schemes['corporate'] = array(
        'primary' => '#1a237e',
        'secondary' => '#e91e63',
        'background' => '#fafafa',
        'text' => '#212121',
    );
    return $schemes;
});
```

---

## Performance Optimization

### Best Practices

1. **Optimize Images**
   - Use WebP format when possible
   - Compress images (< 1MB each)
   - Use lazy loading

2. **Cache Strategy**
   - Use W3 Total Cache or WP Super Cache
   - Enable browser caching
   - Minify CSS/JS

3. **Database Optimization**
   ```bash
   wp db optimize --allow-root
   ```

4. **CDN Integration**
   - Use Cloudflare or AWS CloudFront
   - Serve images from CDN
   - Cache assets globally

5. **Reduce HTTP Requests**
   - Combine CSS files
   - Use CSS sprites for icons
   - Lazy load below-the-fold content

---

## Security

### Secure Your Setup

1. **Update Regularly**
   ```bash
   wp plugin update provice-page-builder --allow-root
   ```

2. **Set Proper Permissions**
   ```bash
   chmod 755 /wp-content/plugins/page-builder
   chmod 644 /wp-content/plugins/page-builder/*.php
   ```

3. **Restrict Admin Access**
   ```php
   define('PROVICE_PB_ADMIN_ONLY', true);
   ```

4. **Enable Two-Factor Authentication**
   - Use Google Authenticator
   - Enable 2FA for WordPress admin

5. **Regular Backups**
   ```bash
   wp db export backup.sql --allow-root
   ```

---

## Support & Resources

- **Documentation:** https://github.com/provicepro1987-jpg/page-builder/wiki
- **Issues:** https://github.com/provicepro1987-jpg/page-builder/issues
- **Discussions:** https://github.com/provicepro1987-jpg/page-builder/discussions
- **Email:** provice.pro1987@gmail.com

---

## Next Steps

1. ✅ Explore available widgets
2. ✅ Create pages with templates
3. ✅ Customize color schemes
4. ✅ Add custom CSS
5. ✅ Integrate with WooCommerce
6. ✅ Extend with custom widgets

**Happy building! 🚀**
