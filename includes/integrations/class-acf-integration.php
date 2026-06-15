<?php
/**
 * Provice Page Builder - ACF Integration
 * Advanced Custom Fields support for dynamic content
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Provice_PB_ACF_Integration
 *
 * Handles ACF integration
 *
 * @since 1.0.0
 */
class Provice_PB_ACF_Integration {

    /**
     * Initialize ACF integration
     */
    public static function init() {
        // Only init if ACF is active
        if ( ! class_exists( 'ACF' ) && ! class_exists( 'acf' ) ) {
            return;
        }

        self::register_hooks();
    }

    /**
     * Register action hooks
     */
    private static function register_hooks() {
        add_action( 'rest_api_init', array( __CLASS__, 'register_rest_routes' ) );
        add_filter( 'provice_pb_dynamic_tags', array( __CLASS__, 'add_acf_tags' ) );
    }

    /**
     * Add ACF tags to dynamic tags
     *
     * @param array $tags Existing tags
     * @return array
     */
    public static function add_acf_tags( $tags ) {
        if ( ! isset( $tags['acf'] ) ) {
            $tags['acf'] = array();
        }

        $fields = acf_get_local_fields();

        foreach ( $fields as $field ) {
            $tags['acf'][ $field['name'] ] = $field['label'];
        }

        return $tags;
    }

    /**
     * Register REST API routes
     */
    public static function register_rest_routes() {
        register_rest_route( 'provice-pb/v1', '/acf/fields', array(
            'methods'             => 'GET',
            'callback'            => array( __CLASS__, 'get_acf_fields' ),
            'permission_callback' => function() {
                return current_user_can( 'edit_posts' );
            },
        ) );
    }

    /**
     * Get ACF fields
     *
     * @param WP_REST_Request $request The request object
     * @return WP_REST_Response
     */
    public static function get_acf_fields( $request ) {
        $fields = acf_get_local_fields();
        $items  = array();

        foreach ( $fields as $field ) {
            $items[] = array(
                'name'  => $field['name'],
                'label' => $field['label'],
                'type'  => $field['type'],
            );
        }

        return rest_ensure_response( array(
            'success' => true,
            'fields'  => $items,
        ) );
    }
}

// Initialize
Provice_PB_ACF_Integration::init();
