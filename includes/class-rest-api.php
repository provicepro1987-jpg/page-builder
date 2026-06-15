<?php
/**
 * REST API Handler
 */

class Provice_PB_REST_API {
    public function __construct() {
        add_action( 'rest_api_init', array( $this, 'register_rest_routes' ) );
    }

    public function register_rest_routes() {
        // Save page data
        register_rest_route( 'provice-pb/v1', '/pages/(?P<id>\d+)', array(
            'methods' => 'POST',
            'callback' => array( $this, 'save_page_data' ),
            'permission_callback' => array( $this, 'check_permission' ),
        ) );

        // Get page data
        register_rest_route( 'provice-pb/v1', '/pages/(?P<id>\d+)', array(
            'methods' => 'GET',
            'callback' => array( $this, 'get_page_data' ),
            'permission_callback' => array( $this, 'check_permission' ),
        ) );

        // Get templates
        register_rest_route( 'provice-pb/v1', '/templates', array(
            'methods' => 'GET',
            'callback' => array( $this, 'get_templates' ),
            'permission_callback' => array( $this, 'check_permission' ),
        ) );

        // Get widgets
        register_rest_route( 'provice-pb/v1', '/widgets', array(
            'methods' => 'GET',
            'callback' => array( $this, 'get_widgets' ),
            'permission_callback' => array( $this, 'check_permission' ),
        ) );
    }

    public function save_page_data( $request ) {
        $post_id = $request['id'];
        $data = $request->get_json_params();

        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return new WP_Error( 'forbidden', 'You cannot edit this post', array( 'status' => 403 ) );
        }

        update_post_meta( $post_id, '_provice_pb_data', $data );

        return array(
            'success' => true,
            'message' => 'Page data saved successfully',
            'data' => $data,
        );
    }

    public function get_page_data( $request ) {
        $post_id = $request['id'];
        $data = get_post_meta( $post_id, '_provice_pb_data', true );

        return array(
            'success' => true,
            'data' => $data ? $data : array(),
        );
    }

    public function get_templates() {
        $templates = array(
            array(
                'id' => 1,
                'name' => 'Blank',
                'preview' => PROVICE_PB_URL . 'assets/templates/blank.png',
            ),
            array(
                'id' => 2,
                'name' => 'Hero Section',
                'preview' => PROVICE_PB_URL . 'assets/templates/hero.png',
            ),
            array(
                'id' => 3,
                'name' => 'Features',
                'preview' => PROVICE_PB_URL . 'assets/templates/features.png',
            ),
            array(
                'id' => 4,
                'name' => 'Pricing',
                'preview' => PROVICE_PB_URL . 'assets/templates/pricing.png',
            ),
            array(
                'id' => 5,
                'name' => 'Contact',
                'preview' => PROVICE_PB_URL . 'assets/templates/contact.png',
            ),
        );

        return array(
            'success' => true,
            'templates' => $templates,
        );
    }

    public function get_widgets() {
        $widgets = array(
            array(
                'id' => 'heading',
                'name' => 'Heading',
                'icon' => 'dashicons-heading',
                'category' => 'basic',
            ),
            array(
                'id' => 'paragraph',
                'name' => 'Paragraph',
                'icon' => 'dashicons-align-left',
                'category' => 'basic',
            ),
            array(
                'id' => 'button',
                'name' => 'Button',
                'icon' => 'dashicons-admin-generic',
                'category' => 'basic',
            ),
            array(
                'id' => 'image',
                'name' => 'Image',
                'icon' => 'dashicons-format-image',
                'category' => 'media',
            ),
            array(
                'id' => 'video',
                'name' => 'Video',
                'icon' => 'dashicons-format-video',
                'category' => 'media',
            ),
            array(
                'id' => 'column',
                'name' => 'Column',
                'icon' => 'dashicons-columns',
                'category' => 'layout',
            ),
            array(
                'id' => 'section',
                'name' => 'Section',
                'icon' => 'dashicons-layout',
                'category' => 'layout',
            ),
            array(
                'id' => 'form',
                'name' => 'Form',
                'icon' => 'dashicons-feedback',
                'category' => 'advanced',
            ),
            array(
                'id' => 'slider',
                'name' => 'Slider',
                'icon' => 'dashicons-image-rotate',
                'category' => 'advanced',
            ),
            array(
                'id' => 'accordion',
                'name' => 'Accordion',
                'icon' => 'dashicons-editor-list',
                'category' => 'advanced',
            ),
        );

        return array(
            'success' => true,
            'widgets' => $widgets,
        );
    }

    public function check_permission() {
        return current_user_can( 'edit_posts' );
    }
}

// Initialize REST API
new Provice_PB_REST_API();