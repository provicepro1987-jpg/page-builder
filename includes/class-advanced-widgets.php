<?php
/**
 * Advanced Widgets for Provice Page Builder
 */

class Provice_PB_Advanced_Widgets {
    
    public static function get_testimonial_widget() {
        return array(
            'id' => 'testimonial',
            'name' => 'Testimonial',
            'icon' => 'dashicons-format-quote',
            'category' => 'advanced',
            'description' => 'Display customer testimonials',
            'defaults' => array(
                'text' => 'This is an amazing product! Highly recommended.',
                'author' => 'John Doe',
                'title' => 'CEO, Company Name',
                'avatar' => '',
                'rating' => 5,
                'bg_color' => '#ffffff',
                'text_color' => '#333333',
            ),
            'controls' => array(
                'text',
                'author',
                'title',
                'avatar',
                'rating',
                'bg_color',
                'text_color',
            ),
        );
    }

    public static function get_pricing_table_widget() {
        return array(
            'id' => 'pricing_table',
            'name' => 'Pricing Table',
            'icon' => 'dashicons-calculator',
            'category' => 'advanced',
            'description' => 'Display pricing plans',
            'defaults' => array(
                'title' => 'Pricing Plans',
                'plans' => array(
                    array(
                        'name' => 'Starter',
                        'price' => '$9',
                        'period' => '/month',
                        'description' => 'Perfect for getting started',
                        'features' => array('Feature 1', 'Feature 2', 'Feature 3'),
                        'button_text' => 'Get Started',
                        'highlighted' => false,
                    ),
                    array(
                        'name' => 'Professional',
                        'price' => '$29',
                        'period' => '/month',
                        'description' => 'For growing businesses',
                        'features' => array('All Starter features', 'Feature 4', 'Feature 5'),
                        'button_text' => 'Get Started',
                        'highlighted' => true,
                    ),
                    array(
                        'name' => 'Enterprise',
                        'price' => 'Custom',
                        'period' => '/month',
                        'description' => 'For large organizations',
                        'features' => array('All Professional features', 'Feature 6', 'Custom support'),
                        'button_text' => 'Contact Us',
                        'highlighted' => false,
                    ),
                ),
                'currency' => '$',
            ),
            'controls' => array(
                'plans',
                'currency',
            ),
        );
    }

    public static function get_team_widget() {
        return array(
            'id' => 'team',
            'name' => 'Team Members',
            'icon' => 'dashicons-groups',
            'category' => 'advanced',
            'description' => 'Display team members',
            'defaults' => array(
                'members' => array(
                    array(
                        'name' => 'John Doe',
                        'position' => 'CEO & Founder',
                        'image' => '',
                        'bio' => 'Passionate about creating amazing solutions',
                        'social' => array(
                            'twitter' => '#',
                            'linkedin' => '#',
                            'facebook' => '#',
                        ),
                    ),
                ),
                'columns' => 3,
                'bg_color' => '#f9f9f9',
            ),
            'controls' => array(
                'members',
                'columns',
                'bg_color',
            ),
        );
    }

    public static function get_counter_widget() {
        return array(
            'id' => 'counter',
            'name' => 'Counter / Stats',
            'icon' => 'dashicons-chart-line',
            'category' => 'advanced',
            'description' => 'Display animated counters',
            'defaults' => array(
                'counters' => array(
                    array(
                        'number' => '1000',
                        'label' => 'Happy Customers',
                        'icon' => 'dashicons-smiley',
                    ),
                    array(
                        'number' => '500',
                        'label' => 'Projects Completed',
                        'icon' => 'dashicons-admin-page',
                    ),
                    array(
                        'number' => '99',
                        'label' => 'Success Rate',
                        'icon' => 'dashicons-thumbs-up',
                    ),
                    array(
                        'number' => '24',
                        'label' => 'Hours Support',
                        'icon' => 'dashicons-clock',
                    ),
                ),
                'columns' => 4,
                'number_color' => '#007bff',
                'label_color' => '#666666',
            ),
            'controls' => array(
                'counters',
                'columns',
                'number_color',
                'label_color',
            ),
        );
    }

    public static function get_tabs_widget() {
        return array(
            'id' => 'tabs',
            'name' => 'Tabs',
            'icon' => 'dashicons-editor-paragraph',
            'category' => 'advanced',
            'description' => 'Display content in tabs',
            'defaults' => array(
                'tabs' => array(
                    array(
                        'title' => 'Tab 1',
                        'content' => 'Content for tab 1',
                    ),
                    array(
                        'title' => 'Tab 2',
                        'content' => 'Content for tab 2',
                    ),
                    array(
                        'title' => 'Tab 3',
                        'content' => 'Content for tab 3',
                    ),
                ),
                'tab_bg_color' => '#f9f9f9',
                'active_tab_color' => '#007bff',
            ),
            'controls' => array(
                'tabs',
                'tab_bg_color',
                'active_tab_color',
            ),
        );
    }

    public static function get_gallery_widget() {
        return array(
            'id' => 'gallery',
            'name' => 'Gallery',
            'icon' => 'dashicons-format-gallery',
            'category' => 'advanced',
            'description' => 'Display image gallery with lightbox',
            'defaults' => array(
                'images' => array(),
                'columns' => 3,
                'spacing' => 10,
                'lightbox' => true,
                'hover_effect' => 'zoom',
            ),
            'controls' => array(
                'images',
                'columns',
                'spacing',
                'lightbox',
                'hover_effect',
            ),
        );
    }

    public static function get_timeline_widget() {
        return array(
            'id' => 'timeline',
            'name' => 'Timeline',
            'icon' => 'dashicons-editor-ul',
            'category' => 'advanced',
            'description' => 'Display timeline events',
            'defaults' => array(
                'events' => array(
                    array(
                        'date' => 'January 2024',
                        'title' => 'Company Founded',
                        'content' => 'We started our journey',
                        'icon' => 'dashicons-admin-generic',
                    ),
                    array(
                        'date' => 'March 2024',
                        'title' => 'First Product Launch',
                        'content' => 'Launched our flagship product',
                        'icon' => 'dashicons-rocket',
                    ),
                    array(
                        'date' => 'June 2024',
                        'title' => '1000 Users',
                        'content' => 'Reached 1000 active users',
                        'icon' => 'dashicons-groups',
                    ),
                ),
                'orientation' => 'vertical',
                'line_color' => '#007bff',
            ),
            'controls' => array(
                'events',
                'orientation',
                'line_color',
            ),
        );
    }

    public static function get_cta_widget() {
        return array(
            'id' => 'cta',
            'name' => 'Call to Action',
            'icon' => 'dashicons-megaphone',
            'category' => 'advanced',
            'description' => 'Display attention-grabbing CTA',
            'defaults' => array(
                'heading' => 'Ready to get started?',
                'description' => 'Join thousands of satisfied customers',
                'button_text' => 'Start Free Trial',
                'button_url' => '#',
                'button_color' => '#007bff',
                'bg_color' => '#f0f0f0',
                'bg_image' => '',
                'text_alignment' => 'center',
            ),
            'controls' => array(
                'heading',
                'description',
                'button_text',
                'button_url',
                'button_color',
                'bg_color',
                'bg_image',
                'text_alignment',
            ),
        );
    }

    public static function get_divider_widget() {
        return array(
            'id' => 'divider',
            'name' => 'Divider',
            'icon' => 'dashicons-minus',
            'category' => 'basic',
            'description' => 'Add a divider between elements',
            'defaults' => array(
                'style' => 'solid',
                'color' => '#cccccc',
                'width' => '100',
                'height' => '2',
                'spacing' => '20',
            ),
            'controls' => array(
                'style',
                'color',
                'width',
                'height',
                'spacing',
            ),
        );
    }

    public static function get_icon_box_widget() {
        return array(
            'id' => 'icon_box',
            'name' => 'Icon Box',
            'icon' => 'dashicons-format-image',
            'category' => 'advanced',
            'description' => 'Icon with text',
            'defaults' => array(
                'icon' => 'dashicons-star-filled',
                'title' => 'Feature Title',
                'description' => 'Feature description goes here',
                'icon_color' => '#007bff',
                'icon_size' => '48',
                'text_alignment' => 'center',
            ),
            'controls' => array(
                'icon',
                'title',
                'description',
                'icon_color',
                'icon_size',
                'text_alignment',
            ),
        );
    }

    public static function get_progress_bar_widget() {
        return array(
            'id' => 'progress_bar',
            'name' => 'Progress Bar',
            'icon' => 'dashicons-performance',
            'category' => 'advanced',
            'description' => 'Animated progress bars',
            'defaults' => array(
                'bars' => array(
                    array(
                        'label' => 'WordPress',
                        'percentage' => 90,
                    ),
                    array(
                        'label' => 'PHP',
                        'percentage' => 85,
                    ),
                    array(
                        'label' => 'JavaScript',
                        'percentage' => 80,
                    ),
                ),
                'bar_color' => '#007bff',
                'height' => '10',
            ),
            'controls' => array(
                'bars',
                'bar_color',
                'height',
            ),
        );
    }
}

// Initialize advanced widgets
if ( ! function_exists( 'provice_pb_register_advanced_widgets' ) ) {
    function provice_pb_register_advanced_widgets() {
        $widgets = array(
            Provice_PB_Advanced_Widgets::get_testimonial_widget(),
            Provice_PB_Advanced_Widgets::get_pricing_table_widget(),
            Provice_PB_Advanced_Widgets::get_team_widget(),
            Provice_PB_Advanced_Widgets::get_counter_widget(),
            Provice_PB_Advanced_Widgets::get_tabs_widget(),
            Provice_PB_Advanced_Widgets::get_gallery_widget(),
            Provice_PB_Advanced_Widgets::get_timeline_widget(),
            Provice_PB_Advanced_Widgets::get_cta_widget(),
            Provice_PB_Advanced_Widgets::get_divider_widget(),
            Provice_PB_Advanced_Widgets::get_icon_box_widget(),
            Provice_PB_Advanced_Widgets::get_progress_bar_widget(),
        );
        
        return apply_filters( 'provice_pb_advanced_widgets', $widgets );
    }
}
