# Provice Page Builder - Developer Guide

## 📖 Table of Contents

1. [Getting Started](#getting-started)
2. [Architecture](#architecture)
3. [Creating Custom Widgets](#creating-custom-widgets)
4. [Creating Custom Templates](#creating-custom-templates)
5. [REST API](#rest-api)
6. [Hooks & Filters](#hooks--filters)
7. [Extending the Builder](#extending-the-builder)
8. [Best Practices](#best-practices)
9. [Debugging](#debugging)

---

## Getting Started

### Development Environment Setup

```bash
# Clone repository
git clone https://github.com/provicepro1987-jpg/page-builder.git
cd page-builder

# Install dependencies
npm install

# Start development server
npm run dev

# Or watch for changes
npm run watch
```

### Project Structure

```
page-builder/
├── provice-page-builder.php          # Main plugin file
├── includes/                         # PHP classes
│   ├── class-provice-page-builder.php
│   ├── class-rest-api.php
│   ├── class-widgets.php
│   ├── class-templates.php
│   ├── class-advanced-widgets.php
│   ├── class-extended-templates.php
│   └── class-features.php
├── assets/
│   ├── js/
│   │   ├── builder.js               # Main builder interface
│   │   └── frontend.js              # Frontend functionality
│   └── css/
│       ├── builder.css              # Admin styles
│       └── frontend.css             # Frontend styles
├── tests/                           # Unit tests
├── docs/                            # Documentation
└── config.php                       # Configuration
```

---

## Architecture

### Data Flow

```
User Action
    ↓
Builder UI (React)
    ↓
JavaScript Handler
    ↓
REST API Endpoint
    ↓
PHP Handler
    ↓
Database (Post Meta)
    ↓
Frontend Render
```

### Plugin Lifecycle

1. **Initialization** - `plugins_loaded` hook
2. **Setup** - Admin menus and meta boxes
3. **Enqueue** - Scripts and styles
4. **Build** - User creates pages
5. **Save** - Data stored in post meta
6. **Frontend** - Render on website

---

## Creating Custom Widgets

### Basic Widget Structure

```php
<?php

// File: includes/class-custom-widgets.php

class Provice_PB_Custom_Widgets {
    
    public static function register_widgets() {
        add_filter('provice_pb_widgets', function($widgets) {
            $widgets[] = self::get_my_widget();
            return $widgets;
        });
    }

    public static function get_my_widget() {
        return array(
            'id' => 'my_widget',
            'name' => 'My Custom Widget',
            'icon' => 'dashicons-star-filled',
            'category' => 'custom',
            'description' => 'A custom widget for special content',
            'defaults' => array(
                'title' => 'Widget Title',
                'content' => 'Widget content',
                'color' => '#007bff',
            ),
            'controls' => array(
                'title',
                'content',
                'color',
            ),
        );
    }
}

// Initialize
add_action('init', array('Provice_PB_Custom_Widgets', 'register_widgets'));
```

### Advanced Widget with Custom Handler

```php
<?php

class Provice_PB_Advanced_Custom_Widget {
    
    public static function register() {
        add_filter('provice_pb_widgets', array(__CLASS__, 'add_widget'));
        add_action('rest_api_init', array(__CLASS__, 'register_routes'));
    }

    public static function add_widget($widgets) {
        $widgets[] = array(
            'id' => 'advanced_widget',
            'name' => 'Advanced Widget',
            'icon' => 'dashicons-admin-generic',
            'category' => 'advanced',
            'defaults' => array(
                'items' => array(),
                'columns' => 3,
            ),
            'controls' => array('items', 'columns'),
        );
        return $widgets;
    }

    public static function register_routes() {
        register_rest_route('provice-pb/v1', '/advanced-widget/data', array(
            'methods' => 'GET',
            'callback' => array(__CLASS__, 'get_data'),
            'permission_callback' => function() {
                return current_user_can('edit_posts');
            },
        ));
    }

    public static function get_data($request) {
        $items = array(
            array('name' => 'Item 1', 'value' => 100),
            array('name' => 'Item 2', 'value' => 200),
            array('name' => 'Item 3', 'value' => 300),
        );
        return rest_ensure_response($items);
    }
}

add_action('init', array('Provice_PB_Advanced_Custom_Widget', 'register'));
```

### Frontend Widget Rendering

```php
<?php

// File: includes/class-widget-renderer.php

class Provice_PB_Widget_Renderer {
    
    public static function render_widget($widget) {
        switch ($widget['type']) {
            case 'my_widget':
                return self::render_my_widget($widget);
            default:
                return '';
        }
    }

    private static function render_my_widget($widget) {
        $title = isset($widget['props']['title']) ? $widget['props']['title'] : '';
        $content = isset($widget['props']['content']) ? $widget['props']['content'] : '';
        $color = isset($widget['props']['color']) ? $widget['props']['color'] : '#007bff';
        
        return sprintf(
            '<div class="ppb-my-widget" style="color: %s;"><h3>%s</h3><p>%s</p></div>',
            esc_attr($color),
            esc_html($title),
            wp_kses_post($content)
        );
    }
}
```

---

## Creating Custom Templates

### Basic Template

```php
<?php

// File: includes/class-custom-templates.php

class Provice_PB_Custom_Templates {
    
    public static function register_templates() {
        add_filter('provice_pb_templates', function($templates) {
            $templates[] = self::get_my_template();
            return $templates;
        });
    }

    public static function get_my_template() {
        return array(
            'id' => 'my_template',
            'name' => 'My Custom Template',
            'category' => 'custom',
            'description' => 'A custom template',
            'preview' => PROVICE_PB_URL . 'assets/templates/my-template.png',
            'content' => array(
                array(
                    'type' => 'section',
                    'props' => array(
                        'bg_color' => '#ffffff',
                        'padding' => '40 20',
                    ),
                    'children' => array(
                        array(
                            'type' => 'heading',
                            'props' => array(
                                'text' => 'Template Title',
                                'level' => 'h1',
                                'alignment' => 'center',
                            ),
                        ),
                        array(
                            'type' => 'paragraph',
                            'props' => array(
                                'text' => 'Template description',
                                'alignment' => 'center',
                            ),
                        ),
                    ),
                ),
            ),
        );
    }
}

add_action('init', array('Provice_PB_Custom_Templates', 'register_templates'));
```

---

## REST API

### Creating Custom Endpoints

```php
<?php

add_action('rest_api_init', function() {
    // GET endpoint
    register_rest_route('provice-pb/v1', '/custom-data', array(
        'methods' => 'GET',
        'callback' => function($request) {
            return rest_ensure_response(array(
                'status' => 'success',
                'data' => array('item' => 'value'),
            ));
        },
        'permission_callback' => function() {
            return current_user_can('edit_posts');
        },
    ));

    // POST endpoint
    register_rest_route('provice-pb/v1', '/custom-data', array(
        'methods' => 'POST',
        'callback' => function($request) {
            $params = $request->get_json_params();
            
            // Process data
            $result = array(
                'status' => 'success',
                'received' => $params,
            );
            
            return rest_ensure_response($result);
        },
        'permission_callback' => function() {
            return current_user_can('edit_posts');
        },
    ));
});
```

### Using Custom Endpoints in JavaScript

```javascript
// Fetch from custom endpoint
fetch('/wp-json/provice-pb/v1/custom-data', {
    method: 'GET',
    headers: {
        'X-WP-Nonce': ProvidePBBuilder.nonce,
    },
})
.then(response => response.json())
.then(data => {
    console.log('Data received:', data);
})
.catch(error => {
    console.error('Error:', error);
});
```

---

## Hooks & Filters

### Action Hooks

```php
// Before builder loads
do_action('provice_pb_builder_load', $post_id);

// After page is saved
do_action('provice_pb_page_saved', $post_id, $data);

// Before page data is saved
do_action('provice_pb_before_save', $post_id, $data);

// After page data is saved
do_action('provice_pb_after_save', $post_id, $data);

// When element is added
do_action('provice_pb_element_added', $element_id, $post_id);

// When element is deleted
do_action('provice_pb_element_deleted', $element_id, $post_id);

// When element is updated
do_action('provice_pb_element_updated', $element_id, $post_id, $props);
```

### Filter Hooks

```php
// Filter widgets list
apply_filters('provice_pb_widgets', $widgets);

// Filter templates list
apply_filters('provice_pb_templates', $templates);

// Filter page data before render
apply_filters('provice_pb_frontend_data', $data, $post_id);

// Filter element before render
apply_filters('provice_pb_render_element', $element, $post_id);

// Filter settings
apply_filters('provice_pb_settings', $settings);

// Filter color schemes
apply_filters('provice_pb_color_schemes', $schemes);

// Filter animations
apply_filters('provice_pb_animations', $animations);
```

### Using Hooks

```php
<?php

// Add custom action
add_action('provice_pb_page_saved', function($post_id, $data) {
    // Do something after page is saved
    error_log('Page ' . $post_id . ' was saved');
}, 10, 2);

// Add custom filter
add_filter('provice_pb_widgets', function($widgets) {
    // Add custom widget
    $widgets[] = array(
        'id' => 'my_widget',
        'name' => 'My Widget',
        // ...
    );
    return $widgets;
});
```

---

## Extending the Builder

### Custom Control Types

```javascript
// In assets/js/builder.js

const CustomControls = {
    color_picker: {
        render: function(value, onChange) {
            return `<input type="color" value="${value}" onchange="${onChange}">`;
        },
    },
    icon_picker: {
        render: function(value, onChange) {
            return `<select onchange="${onChange}"><option>${value}</option></select>`;
        },
    },
};
```

### Extending Editor Panel

```php
<?php

add_filter('provice_pb_editor_panels', function($panels) {
    $panels['custom'] = array(
        'title' => 'Custom Panel',
        'icon' => 'dashicons-admin-generic',
        'priority' => 50,
    );
    return $panels;
});
```

### Custom Toolbar Items

```php
<?php

add_filter('provice_pb_toolbar_items', function($items) {
    $items[] = array(
        'id' => 'custom_tool',
        'label' => 'Custom Tool',
        'icon' => 'dashicons-star-filled',
        'callback' => 'my_custom_tool_callback',
    );
    return $items;
});

function my_custom_tool_callback() {
    // Handle custom tool
}
```

---

## Best Practices

### Security

```php
<?php

// Always verify nonce
check_admin_referer('provice_pb_nonce', '_wpnonce');

// Always check capabilities
if (!current_user_can('edit_posts')) {
    wp_die('Unauthorized');
}

// Sanitize input
$title = sanitize_text_field($_POST['title']);

// Escape output
echo esc_html($title);

// Use prepared statements for database queries
$wpdb->get_results(
    $wpdb->prepare(
        "SELECT * FROM $wpdb->postmeta WHERE post_id = %d AND meta_key = %s",
        $post_id,
        '_provice_pb_data'
    )
);
```

### Performance

```php
<?php

// Use caching
$widgets = wp_cache_get('provice_pb_widgets');
if (false === $widgets) {
    $widgets = provice_pb_get_widgets();
    wp_cache_set('provice_pb_widgets', $widgets, '', 3600);
}

// Lazy load data
add_filter('provice_pb_frontend_data', function($data) {
    // Only include necessary data
    return array_slice($data, 0, 10);
});

// Use transients for expensive operations
set_transient('provice_pb_data_' . $post_id, $data, HOUR_IN_SECONDS);
```

### Code Quality

```php
<?php

// Use consistent naming
class Provice_PB_Widget_Title { }

// Add docblocks
/**
 * Renders a widget
 *
 * @param array $widget The widget data
 * @return string HTML output
 */
function render_widget($widget) {
    // Implementation
}

// Use type hints (PHP 7.0+)
function process_data(array $data): string {
    // Implementation
}
```

---

## Debugging

### Enable Debug Mode

```php
// In wp-config.php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
define('PROVICE_PB_DEBUG', true);
```

### Logging

```php
<?php

// Log to debug.log
error_log('Debug message: ' . print_r($data, true));

// Log to custom file
file_put_contents(
    WP_CONTENT_DIR . '/provice-pb-debug.log',
    date('Y-m-d H:i:s') . ': ' . $message . PHP_EOL,
    FILE_APPEND
);
```

### Browser Console Debugging

```javascript
// Log to browser console
console.log('Debug:', data);

// Set breakpoint in DevTools
debugger;

// Monitor performance
console.time('operation');
// ... code ...
console.timeEnd('operation');
```

### Testing

```bash
# Run unit tests
npm run test

# Run with coverage
npm run test:coverage

# Run E2E tests
npm run test:e2e
```

---

## Resources

- **WordPress Plugin Handbook:** https://developer.wordpress.org/plugins/
- **REST API Documentation:** https://developer.wordpress.org/rest-api/
- **React Documentation:** https://react.dev
- **GitHub Repository:** https://github.com/provicepro1987-jpg/page-builder

---

**Happy developing! 🚀**
