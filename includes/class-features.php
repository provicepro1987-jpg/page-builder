<?php
/**
 * Advanced Features for Provice Page Builder
 */

class Provice_PB_Features {
    
    public static function setup_responsive_controls() {
        return array(
            'desktop' => array(
                'width' => '100%',
                'padding' => '20',
                'margin' => '0',
            ),
            'tablet' => array(
                'width' => '100%',
                'padding' => '15',
                'margin' => '0',
            ),
            'mobile' => array(
                'width' => '100%',
                'padding' => '10',
                'margin' => '0',
            ),
        );
    }

    public static function setup_animations() {
        return array(
            'fadeIn' => array(
                'name' => 'Fade In',
                'duration' => 0.5,
                'delay' => 0,
            ),
            'slideInUp' => array(
                'name' => 'Slide In Up',
                'duration' => 0.5,
                'delay' => 0,
            ),
            'slideInDown' => array(
                'name' => 'Slide In Down',
                'duration' => 0.5,
                'delay' => 0,
            ),
            'slideInLeft' => array(
                'name' => 'Slide In Left',
                'duration' => 0.5,
                'delay' => 0,
            ),
            'slideInRight' => array(
                'name' => 'Slide In Right',
                'duration' => 0.5,
                'delay' => 0,
            ),
            'zoomIn' => array(
                'name' => 'Zoom In',
                'duration' => 0.5,
                'delay' => 0,
            ),
            'bounceIn' => array(
                'name' => 'Bounce In',
                'duration' => 0.6,
                'delay' => 0,
            ),
            'heartBeat' => array(
                'name' => 'Heart Beat',
                'duration' => 0.8,
                'delay' => 0,
            ),
        );
    }

    public static function setup_color_schemes() {
        return array(
            'light' => array(
                'name' => 'Light',
                'primary' => '#007bff',
                'secondary' => '#6c757d',
                'background' => '#ffffff',
                'text' => '#333333',
            ),
            'dark' => array(
                'name' => 'Dark',
                'primary' => '#0d6efd',
                'secondary' => '#6c757d',
                'background' => '#1a1a1a',
                'text' => '#ffffff',
            ),
            'nature' => array(
                'name' => 'Nature',
                'primary' => '#27ae60',
                'secondary' => '#f39c12',
                'background' => '#ecf0f1',
                'text' => '#2c3e50',
            ),
            'ocean' => array(
                'name' => 'Ocean',
                'primary' => '#3498db',
                'secondary' => '#2980b9',
                'background' => '#ecf0f1',
                'text' => '#34495e',
            ),
        );
    }

    public static function setup_typography_presets() {
        return array(
            'heading1' => array(
                'font_size' => '48px',
                'line_height' => '1.2',
                'font_weight' => '700',
                'letter_spacing' => '0',
            ),
            'heading2' => array(
                'font_size' => '36px',
                'line_height' => '1.3',
                'font_weight' => '700',
                'letter_spacing' => '0',
            ),
            'heading3' => array(
                'font_size' => '28px',
                'line_height' => '1.4',
                'font_weight' => '600',
                'letter_spacing' => '0',
            ),
            'body' => array(
                'font_size' => '16px',
                'line_height' => '1.6',
                'font_weight' => '400',
                'letter_spacing' => '0',
            ),
            'small' => array(
                'font_size' => '14px',
                'line_height' => '1.5',
                'font_weight' => '400',
                'letter_spacing' => '0',
            ),
        );
    }

    public static function setup_spacing_system() {
        return array(
            'xs' => '8px',
            'sm' => '12px',
            'md' => '16px',
            'lg' => '24px',
            'xl' => '32px',
            '2xl' => '48px',
            '3xl' => '64px',
        );
    }

    public static function setup_shadow_presets() {
        return array(
            'none' => 'none',
            'sm' => '0 1px 2px 0 rgba(0, 0, 0, 0.05)',
            'md' => '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)',
            'lg' => '0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)',
            'xl' => '0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)',
            '2xl' => '0 25px 50px -12px rgba(0, 0, 0, 0.25)',
        );
    }

    public static function setup_border_radius_presets() {
        return array(
            'none' => '0px',
            'sm' => '2px',
            'md' => '4px',
            'lg' => '8px',
            'xl' => '12px',
            '2xl' => '16px',
            'full' => '9999px',
        );
    }

    public static function setup_breakpoints() {
        return array(
            'xs' => array(
                'label' => 'Extra Small',
                'width' => '0px',
                'icon' => 'dashicons-smartphone',
            ),
            'sm' => array(
                'label' => 'Small',
                'width' => '640px',
                'icon' => 'dashicons-smartphone',
            ),
            'md' => array(
                'label' => 'Medium',
                'width' => '768px',
                'icon' => 'dashicons-tablet',
            ),
            'lg' => array(
                'label' => 'Large',
                'width' => '1024px',
                'icon' => 'dashicons-laptop',
            ),
            'xl' => array(
                'label' => 'Extra Large',
                'width' => '1280px',
                'icon' => 'dashicons-desktop',
            ),
            '2xl' => array(
                'label' => '2XL',
                'width' => '1536px',
                'icon' => 'dashicons-desktop',
            ),
        );
    }

    public static function setup_hover_effects() {
        return array(
            'none' => 'None',
            'scale' => 'Scale',
            'lift' => 'Lift',
            'shadow' => 'Shadow',
            'rotate' => 'Rotate',
            'glow' => 'Glow',
            'color' => 'Color Change',
        );
    }

    public static function setup_text_effects() {
        return array(
            'none' => 'None',
            'underline' => 'Underline',
            'strikethrough' => 'Strikethrough',
            'overline' => 'Overline',
            'uppercase' => 'Uppercase',
            'lowercase' => 'Lowercase',
            'capitalize' => 'Capitalize',
        );
    }
}

/**
 * Get all features configuration
 */
if ( ! function_exists( 'provice_pb_get_features_config' ) ) {
    function provice_pb_get_features_config() {
        return array(
            'responsive' => Provice_PB_Features::setup_responsive_controls(),
            'animations' => Provice_PB_Features::setup_animations(),
            'color_schemes' => Provice_PB_Features::setup_color_schemes(),
            'typography' => Provice_PB_Features::setup_typography_presets(),
            'spacing' => Provice_PB_Features::setup_spacing_system(),
            'shadows' => Provice_PB_Features::setup_shadow_presets(),
            'border_radius' => Provice_PB_Features::setup_border_radius_presets(),
            'breakpoints' => Provice_PB_Features::setup_breakpoints(),
            'hover_effects' => Provice_PB_Features::setup_hover_effects(),
            'text_effects' => Provice_PB_Features::setup_text_effects(),
        );
    }
}
