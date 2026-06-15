<?php
/**
 * Templates Handler
 */

class Provice_PB_Templates {
    private $templates = array();

    public function __construct() {
        $this->register_templates();
    }

    public function register_templates() {
        $this->register_template( 'blank', $this->get_blank_template() );
        $this->register_template( 'hero', $this->get_hero_template() );
        $this->register_template( 'features', $this->get_features_template() );
        $this->register_template( 'pricing', $this->get_pricing_template() );
        $this->register_template( 'contact', $this->get_contact_template() );
    }

    public function register_template( $id, $template ) {
        $this->templates[ $id ] = $template;
    }

    public function get_blank_template() {
        return array(
            'id' => 'blank',
            'name' => 'Blank',
            'description' => 'Start with a blank page',
            'content' => array(),
        );
    }

    public function get_hero_template() {
        return array(
            'id' => 'hero',
            'name' => 'Hero Section',
            'description' => 'Hero section with heading and CTA',
            'content' => array(
                array(
                    'type' => 'section',
                    'props' => array(
                        'bg_color' => '#007bff',
                        'padding' => '80 20',
                        'min_height' => '500',
                    ),
                    'children' => array(
                        array(
                            'type' => 'heading',
                            'props' => array(
                                'text' => 'Welcome to Our Website',
                                'level' => 'h1',
                                'color' => '#ffffff',
                                'size' => '48',
                                'alignment' => 'center',
                            ),
                        ),
                        array(
                            'type' => 'paragraph',
                            'props' => array(
                                'text' => 'Build amazing websites with our page builder',
                                'color' => '#ffffff',
                                'alignment' => 'center',
                            ),
                        ),
                        array(
                            'type' => 'button',
                            'props' => array(
                                'text' => 'Get Started',
                                'bg_color' => '#ffffff',
                                'text_color' => '#007bff',
                                'alignment' => 'center',
                            ),
                        ),
                    ),
                ),
            ),
        );
    }

    public function get_features_template() {
        return array(
            'id' => 'features',
            'name' => 'Features',
            'description' => 'Features section',
            'content' => array(),
        );
    }

    public function get_pricing_template() {
        return array(
            'id' => 'pricing',
            'name' => 'Pricing',
            'description' => 'Pricing section',
            'content' => array(),
        );
    }

    public function get_contact_template() {
        return array(
            'id' => 'contact',
            'name' => 'Contact',
            'description' => 'Contact form',
            'content' => array(),
        );
    }

    public function get_all_templates() {
        return $this->templates;
    }
}