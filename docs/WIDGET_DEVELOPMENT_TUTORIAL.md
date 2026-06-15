# Widget Development Tutorial

## 📚 Table of Contents

1. [Basic Widget](#basic-widget)
2. [Widget with Controls](#widget-with-controls)
3. [Advanced Widget](#advanced-widget)
4. [Widget with Data](#widget-with-data)
5. [Frontend Rendering](#frontend-rendering)
6. [Widget Testing](#widget-testing)

---

## Basic Widget

### Step 1: Define the Widget

```php
<?php
// File: includes/widgets/class-hello-widget.php

class Provice_PB_Hello_Widget {
    
    public static function get_widget() {
        return array(
            'id' => 'hello',
            'name' => 'Hello Widget',
            'icon' => 'dashicons-info',
            'category' => 'basic',
            'description' => 'A simple hello world widget',
            'defaults' => array(
                'text' => 'Hello World!',
            ),
        );
    }
}
```

### Step 2: Register the Widget

```php
<?php
// In your main plugin file or functions.php

add_filter('provice_pb_widgets', function($widgets) {
    $widgets[] = Provice_PB_Hello_Widget::get_widget();
    return $widgets;
});
```

### Step 3: Render on Frontend

```php
<?php

add_filter('provice_pb_render_element', function($element) {
    if ($element['type'] === 'hello') {
        $text = isset($element['props']['text']) ? $element['props']['text'] : 'Hello World!';
        return sprintf('<div class="ppb-hello-widget">%s</div>', esc_html($text));
    }
    return $element;
});
```

---

## Widget with Controls

### Step 1: Define Controls

```php
<?php

class Provice_PB_Greeting_Widget {
    
    public static function get_widget() {
        return array(
            'id' => 'greeting',
            'name' => 'Greeting Widget',
            'icon' => 'dashicons-smiley',
            'category' => 'basic',
            'description' => 'A greeting widget with customization',
            'defaults' => array(
                'greeting' => 'Hello',
                'name' => 'John',
                'color' => '#333333',
                'size' => '24',
                'alignment' => 'left',
            ),
            'controls' => array(
                'greeting',
                'name',
                'color',
                'size',
                'alignment',
            ),
        );
    }
}
```

### Step 2: Handle Controls in UI

```javascript
// In assets/js/builder.js

const GreetingWidgetControls = {
    renderControls: function(element) {
        const props = element.props;
        
        return `
            <div class="ppb-control-group">
                <label>Greeting</label>
                <input type="text" value="${props.greeting}" 
                    onchange="updateProp('greeting', this.value)">
            </div>
            
            <div class="ppb-control-group">
                <label>Name</label>
                <input type="text" value="${props.name}" 
                    onchange="updateProp('name', this.value)">
            </div>
            
            <div class="ppb-control-group">
                <label>Color</label>
                <input type="color" value="${props.color}" 
                    onchange="updateProp('color', this.value)">
            </div>
            
            <div class="ppb-control-group">
                <label>Size</label>
                <input type="number" value="${props.size}" 
                    onchange="updateProp('size', this.value)">
            </div>
            
            <div class="ppb-control-group">
                <label>Alignment</label>
                <select onchange="updateProp('alignment', this.value)">
                    <option value="left" ${props.alignment === 'left' ? 'selected' : ''}>Left</option>
                    <option value="center" ${props.alignment === 'center' ? 'selected' : ''}>Center</option>
                    <option value="right" ${props.alignment === 'right' ? 'selected' : ''}>Right</option>
                </select>
            </div>
        `;
    }
};
```

### Step 3: Frontend Rendering

```php
<?php

add_filter('provice_pb_render_element', function($element) {
    if ($element['type'] === 'greeting') {
        $greeting = isset($element['props']['greeting']) ? $element['props']['greeting'] : 'Hello';
        $name = isset($element['props']['name']) ? $element['props']['name'] : 'John';
        $color = isset($element['props']['color']) ? $element['props']['color'] : '#333333';
        $size = isset($element['props']['size']) ? intval($element['props']['size']) : 24;
        $alignment = isset($element['props']['alignment']) ? $element['props']['alignment'] : 'left';
        
        return sprintf(
            '<div class="ppb-greeting-widget" style="text-align: %s; color: %s; font-size: %spx;">%s, %s!</div>',
            esc_attr($alignment),
            esc_attr($color),
            esc_attr($size),
            esc_html($greeting),
            esc_html($name)
        );
    }
    return $element;
});
```

---

## Advanced Widget

### Step 1: Create Widget Class

```php
<?php
// File: includes/widgets/class-product-card-widget.php

class Provice_PB_Product_Card_Widget {
    
    public static function register() {
        add_filter('provice_pb_widgets', array(__CLASS__, 'add_widget'));
        add_action('rest_api_init', array(__CLASS__, 'register_api'));
    }

    public static function add_widget($widgets) {
        $widgets[] = array(
            'id' => 'product_card',
            'name' => 'Product Card',
            'icon' => 'dashicons-cart',
            'category' => 'ecommerce',
            'description' => 'Display a product with image and details',
            'defaults' => array(
                'title' => 'Product Name',
                'image' => '',
                'price' => '99.99',
                'currency' => '$',
                'description' => 'Product description',
                'button_text' => 'Add to Cart',
                'button_url' => '#',
            ),
            'controls' => array(
                'title',
                'image',
                'price',
                'currency',
                'description',
                'button_text',
                'button_url',
            ),
        );
        return $widgets;
    }

    public static function register_api() {
        register_rest_route('provice-pb/v1', '/product-card/get', array(
            'methods' => 'GET',
            'callback' => array(__CLASS__, 'get_products'),
            'permission_callback' => function() {
                return current_user_can('edit_posts');
            },
        ));
    }

    public static function get_products($request) {
        // Fetch products from WooCommerce or custom post type
        $products = get_posts(array(
            'post_type' => 'product',
            'numberposts' => 10,
        ));

        return rest_ensure_response($products);
    }
}

add_action('init', array('Provice_PB_Product_Card_Widget', 'register'));
```

### Step 2: Frontend Template

```php
<?php

add_filter('provice_pb_render_element', function($element) {
    if ($element['type'] === 'product_card') {
        $props = $element['props'];
        
        return sprintf(
            '<div class="ppb-product-card">
                <img src="%s" alt="%s" class="ppb-product-image">
                <h3 class="ppb-product-title">%s</h3>
                <p class="ppb-product-description">%s</p>
                <span class="ppb-product-price">%s%s</span>
                <a href="%s" class="ppb-button">%s</a>
            </div>',
            esc_url($props['image']),
            esc_attr($props['title']),
            esc_html($props['title']),
            wp_kses_post($props['description']),
            esc_html($props['currency']),
            esc_html($props['price']),
            esc_url($props['button_url']),
            esc_html($props['button_text'])
        );
    }
    return $element;
});
```

---

## Widget with Data

### Step 1: Widget with Dynamic Data

```php
<?php

class Provice_PB_Team_Member_Widget {
    
    public static function get_widget() {
        return array(
            'id' => 'team_member',
            'name' => 'Team Member',
            'icon' => 'dashicons-businessman',
            'category' => 'advanced',
            'defaults' => array(
                'members' => array(),
            ),
        );
    }

    public static function get_members() {
        // Fetch from custom post type
        $members = get_posts(array(
            'post_type' => 'team_member',
            'numberposts' => -1,
        ));

        return array_map(function($member) {
            return array(
                'id' => $member->ID,
                'name' => $member->post_title,
                'position' => get_post_meta($member->ID, '_position', true),
                'bio' => $member->post_excerpt,
                'image' => get_post_meta($member->ID, '_image', true),
            );
        }, $members);
    }
}
```

### Step 2: API Endpoint

```php
<?php

add_action('rest_api_init', function() {
    register_rest_route('provice-pb/v1', '/team-members', array(
        'methods' => 'GET',
        'callback' => function() {
            return rest_ensure_response(
                Provice_PB_Team_Member_Widget::get_members()
            );
        },
        'permission_callback' => function() {
            return current_user_can('edit_posts');
        },
    ));
});
```

---

## Frontend Rendering

### Rendering with Styles

```php
<?php

add_filter('provice_pb_render_element', function($element) {
    if ($element['type'] === 'team_member') {
        $members = $element['props']['members'] ?? array();
        
        $html = '<div class="ppb-team-members">';
        
        foreach ($members as $member) {
            $html .= sprintf(
                '<div class="ppb-team-member">
                    <img src="%s" alt="%s" class="ppb-member-image">
                    <h3>%s</h3>
                    <p class="ppb-position">%s</p>
                    <p class="ppb-bio">%s</p>
                </div>',
                esc_url($member['image']),
                esc_attr($member['name']),
                esc_html($member['name']),
                esc_html($member['position']),
                wp_kses_post($member['bio'])
            );
        }
        
        $html .= '</div>';
        return $html;
    }
    return $element;
});
```

### Styling

```css
/* In assets/css/frontend.css */

.ppb-team-members {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
    margin: 30px 0;
}

.ppb-team-member {
    text-align: center;
    padding: 20px;
    border-radius: 8px;
    background: #f9f9f9;
    transition: all 0.3s ease;
}

.ppb-team-member:hover {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    transform: translateY(-5px);
}

.ppb-member-image {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 15px;
}

.ppb-position {
    color: #007bff;
    font-weight: 600;
    margin: 10px 0;
}

.ppb-bio {
    color: #666;
    font-size: 14px;
    line-height: 1.6;
}
```

---

## Widget Testing

### Unit Tests

```php
<?php
// File: tests/test-widgets.php

class Test_Provice_PB_Widgets extends WP_UnitTestCase {
    
    public function test_widget_registration() {
        $widgets = apply_filters('provice_pb_widgets', array());
        $this->assertTrue(count($widgets) > 0);
    }

    public function test_widget_defaults() {
        $widget = Provice_PB_Hello_Widget::get_widget();
        $this->assertEquals('hello', $widget['id']);
        $this->assertEquals('Hello Widget', $widget['name']);
    }

    public function test_widget_rendering() {
        $element = array(
            'type' => 'hello',
            'props' => array(
                'text' => 'Test',
            ),
        );
        
        $output = apply_filters('provice_pb_render_element', $element);
        $this->assertStringContainsString('ppb-hello-widget', $output);
    }
}
```

### Integration Tests

```javascript
// In assets/js/__tests__/widget.test.js

describe('Widget Tests', () => {
    test('renders widget element', () => {
        const element = {
            type: 'hello',
            props: { text: 'Hello World' }
        };
        
        const rendered = renderElement(element);
        expect(rendered).toContain('Hello World');
    });

    test('updates widget props', () => {
        const element = { type: 'hello', props: {} };
        updateElementProp(element, 'text', 'Updated');
        expect(element.props.text).toBe('Updated');
    });
});
```

---

## Complete Widget Example

```php
<?php
/**
 * File: includes/widgets/class-testimonial-widget.php
 * 
 * Complete testimonial widget with all features
 */

class Provice_PB_Testimonial_Widget {
    
    public static function register() {
        add_filter('provice_pb_widgets', array(__CLASS__, 'add_widget'));
        add_filter('provice_pb_render_element', array(__CLASS__, 'render'));
        add_action('wp_enqueue_scripts', array(__CLASS__, 'enqueue_scripts'));
    }

    public static function add_widget($widgets) {
        $widgets[] = array(
            'id' => 'testimonial_complete',
            'name' => 'Testimonial Complete',
            'icon' => 'dashicons-format-quote',
            'category' => 'advanced',
            'description' => 'Display customer testimonials',
            'defaults' => array(
                'quote' => 'This is an amazing service!',
                'author' => 'Jane Doe',
                'position' => 'CEO',
                'image' => '',
                'rating' => 5,
                'bg_color' => '#f9f9f9',
                'text_color' => '#333',
            ),
            'controls' => array(
                'quote',
                'author',
                'position',
                'image',
                'rating',
                'bg_color',
                'text_color',
            ),
        );
        return $widgets;
    }

    public static function render($element) {
        if ($element['type'] !== 'testimonial_complete') {
            return $element;
        }

        $props = $element['props'];
        $quote = isset($props['quote']) ? $props['quote'] : '';
        $author = isset($props['author']) ? $props['author'] : '';
        $position = isset($props['position']) ? $props['position'] : '';
        $image = isset($props['image']) ? $props['image'] : '';
        $rating = isset($props['rating']) ? intval($props['rating']) : 5;
        $bg_color = isset($props['bg_color']) ? $props['bg_color'] : '#f9f9f9';
        $text_color = isset($props['text_color']) ? $props['text_color'] : '#333';

        // Generate stars
        $stars = '';
        for ($i = 0; $i < 5; $i++) {
            $stars .= '<span class="ppb-star ' . ($i < $rating ? 'filled' : 'empty') . '">★</span>';
        }

        return sprintf(
            '<div class="ppb-testimonial" style="background-color: %s; color: %s;">
                <div class="ppb-testimonial-body">
                    <p class="ppb-testimonial-quote">%s</p>
                    <div class="ppb-testimonial-rating">%s</div>
                </div>
                <div class="ppb-testimonial-footer">
                    %s
                    <div class="ppb-testimonial-info">
                        <h4>%s</h4>
                        <p>%s</p>
                    </div>
                </div>
            </div>',
            esc_attr($bg_color),
            esc_attr($text_color),
            wp_kses_post($quote),
            $stars,
            $image ? sprintf('<img src="%s" alt="%s" class="ppb-testimonial-image">', esc_url($image), esc_attr($author)) : '',
            esc_html($author),
            esc_html($position)
        );
    }

    public static function enqueue_scripts() {
        wp_enqueue_style('ppb-testimonial', PROVICE_PB_URL . 'assets/css/testimonial.css');
    }
}

add_action('init', array('Provice_PB_Testimonial_Widget', 'register'));
```

---

**Happy widget development! 🚀**
