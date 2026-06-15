<?php
/**
 * Widgets Handler
 */

class Provice_PB_Widgets {
    private $widgets = array();

    public function __construct() {
        $this->register_widgets();
    }

    public function register_widgets() {
        // Basic Widgets
        $this->register_widget( 'heading', $this->get_heading_widget() );
        $this->register_widget( 'paragraph', $this->get_paragraph_widget() );
        $this->register_widget( 'button', $this->get_button_widget() );
        
        // Media Widgets
        $this->register_widget( 'image', $this->get_image_widget() );
        $this->register_widget( 'video', $this->get_video_widget() );
        
        // Layout Widgets
        $this->register_widget( 'column', $this->get_column_widget() );
        $this->register_widget( 'section', $this->get_section_widget() );
        
        // Advanced Widgets
        $this->register_widget( 'form', $this->get_form_widget() );
        $this->register_widget( 'slider', $this->get_slider_widget() );
        $this->register_widget( 'accordion', $this->get_accordion_widget() );
    }

    public function register_widget( $id, $widget ) {
        $this->widgets[ $id ] = $widget;
    }

    public function get_heading_widget() {
        return array(
            'id' => 'heading',
            'name' => 'Heading',
            'icon' => 'dashicons-heading',
            'defaults' => array(
                'text' => 'Enter heading text',
                'level' => 'h2',
                'alignment' => 'left',
                'color' => '#000000',
                'size' => '32',
            ),
            'controls' => array(
                'text',
                'level',
                'alignment',
                'color',
                'size',
            ),
        );
    }

    public function get_paragraph_widget() {
        return array(
            'id' => 'paragraph',
            'name' => 'Paragraph',
            'icon' => 'dashicons-align-left',
            'defaults' => array(
                'text' => 'Enter paragraph text',
                'alignment' => 'left',
                'color' => '#333333',
                'size' => '16',
                'line_height' => '1.5',
            ),
            'controls' => array(
                'text',
                'alignment',
                'color',
                'size',
                'line_height',
            ),
        );
    }

    public function get_button_widget() {
        return array(
            'id' => 'button',
            'name' => 'Button',
            'icon' => 'dashicons-admin-generic',
            'defaults' => array(
                'text' => 'Click me',
                'url' => '#',
                'bg_color' => '#007bff',
                'text_color' => '#ffffff',
                'padding' => '10 20',
                'border_radius' => '4',
                'alignment' => 'left',
            ),
            'controls' => array(
                'text',
                'url',
                'bg_color',
                'text_color',
                'padding',
                'border_radius',
                'alignment',
            ),
        );
    }

    public function get_image_widget() {
        return array(
            'id' => 'image',
            'name' => 'Image',
            'icon' => 'dashicons-format-image',
            'defaults' => array(
                'src' => '',
                'alt' => '',
                'width' => '100',
                'height' => 'auto',
                'alignment' => 'center',
            ),
            'controls' => array(
                'src',
                'alt',
                'width',
                'height',
                'alignment',
            ),
        );
    }

    public function get_video_widget() {
        return array(
            'id' => 'video',
            'name' => 'Video',
            'icon' => 'dashicons-format-video',
            'defaults' => array(
                'url' => '',
                'type' => 'youtube',
                'width' => '100',
                'height' => '560',
            ),
            'controls' => array(
                'url',
                'type',
                'width',
                'height',
            ),
        );
    }

    public function get_column_widget() {
        return array(
            'id' => 'column',
            'name' => 'Column',
            'icon' => 'dashicons-columns',
            'defaults' => array(
                'width' => '50',
                'bg_color' => '#ffffff',
                'padding' => '20',
            ),
            'controls' => array(
                'width',
                'bg_color',
                'padding',
            ),
        );
    }

    public function get_section_widget() {
        return array(
            'id' => 'section',
            'name' => 'Section',
            'icon' => 'dashicons-layout',
            'defaults' => array(
                'bg_color' => '#ffffff',
                'padding' => '40 20',
                'min_height' => '400',
            ),
            'controls' => array(
                'bg_color',
                'padding',
                'min_height',
            ),
        );
    }

    public function get_form_widget() {
        return array(
            'id' => 'form',
            'name' => 'Contact Form',
            'icon' => 'dashicons-feedback',
            'defaults' => array(
                'fields' => array(
                    array( 'type' => 'text', 'label' => 'Name', 'required' => true ),
                    array( 'type' => 'email', 'label' => 'Email', 'required' => true ),
                    array( 'type' => 'textarea', 'label' => 'Message', 'required' => true ),
                ),
                'submit_text' => 'Send',
            ),
            'controls' => array(
                'fields',
                'submit_text',
            ),
        );
    }

    public function get_slider_widget() {
        return array(
            'id' => 'slider',
            'name' => 'Slider',
            'icon' => 'dashicons-image-rotate',
            'defaults' => array(
                'slides' => array(),
                'autoplay' => true,
                'interval' => 5000,
            ),
            'controls' => array(
                'slides',
                'autoplay',
                'interval',
            ),
        );
    }

    public function get_accordion_widget() {
        return array(
            'id' => 'accordion',
            'name' => 'Accordion',
            'icon' => 'dashicons-editor-list',
            'defaults' => array(
                'items' => array(),
            ),
            'controls' => array(
                'items',
            ),
        );
    }

    public function get_all_widgets() {
        return $this->widgets;
    }
}