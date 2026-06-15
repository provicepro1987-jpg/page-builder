<?php
/**
 * Provice Page Builder - WooCommerce Integration
 * Full WooCommerce support with product elements
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Provice_PB_WooCommerce_Integration
 *
 * Handles WooCommerce integration
 *
 * @since 1.0.0
 */
class Provice_PB_WooCommerce_Integration {

    /**
     * Initialize WooCommerce integration
     */
    public static function init() {
        // Only init if WooCommerce is active
        if ( ! class_exists( 'WooCommerce' ) ) {
            return;
        }

        self::register_hooks();
        self::register_widgets();
    }

    /**
     * Register action hooks
     */
    private static function register_hooks() {
        add_action( 'rest_api_init', array( __CLASS__, 'register_rest_routes' ) );
        add_filter( 'provice_pb_widgets', array( __CLASS__, 'register_woo_widgets' ) );
    }

    /**
     * Register WooCommerce widgets
     *
     * @param array $widgets Existing widgets
     * @return array
     */
    public static function register_woo_widgets( $widgets ) {
        $widgets[] = array(
            'id'          => 'woo_products',
            'name'        => 'WooCommerce Products',
            'icon'        => 'dashicons-cart',
            'category'    => 'woocommerce',
            'description' => 'Display WooCommerce products',
            'defaults'    => array(
                'product_ids'   => array(),
                'category'      => '',
                'limit'         => 12,
                'columns'       => 4,
                'orderby'       => 'date',
                'order'         => 'DESC',
            ),
        );

        $widgets[] = array(
            'id'          => 'woo_single_product',
            'name'        => 'Single Product',
            'icon'        => 'dashicons-tag',
            'category'    => 'woocommerce',
            'description' => 'Display single product',
            'defaults'    => array(
                'product_id' => '',
                'show_price' => true,
                'show_rating' => true,
                'show_description' => true,
            ),
        );

        $widgets[] = array(
            'id'          => 'woo_cart',
            'name'        => 'Shopping Cart',
            'icon'        => 'dashicons-cart',
            'category'    => 'woocommerce',
            'description' => 'Display shopping cart',
        );

        $widgets[] = array(
            'id'          => 'woo_checkout',
            'name'        => 'Checkout',
            'icon'        => 'dashicons-editor-paste-text',
            'category'    => 'woocommerce',
            'description' => 'Display checkout page',
        );

        return $widgets;
    }

    /**
     * Register REST API routes
     */
    public static function register_rest_routes() {
        register_rest_route( 'provice-pb/v1', '/woo/products', array(
            'methods'             => 'GET',
            'callback'            => array( __CLASS__, 'get_products' ),
            'permission_callback' => '__return_true',
        ) );

        register_rest_route( 'provice-pb/v1', '/woo/categories', array(
            'methods'             => 'GET',
            'callback'            => array( __CLASS__, 'get_categories' ),
            'permission_callback' => '__return_true',
        ) );

        register_rest_route( 'provice-pb/v1', '/woo/product/(?P<id>\d+)', array(
            'methods'             => 'GET',
            'callback'            => array( __CLASS__, 'get_product' ),
            'permission_callback' => '__return_true',
        ) );
    }

    /**
     * Get products
     *
     * @param WP_REST_Request $request The request object
     * @return WP_REST_Response
     */
    public static function get_products( $request ) {
        $args = array(
            'status' => 'publish',
            'limit'  => intval( $request->get_param( 'limit' ) ?: 12 ),
            'offset' => intval( $request->get_param( 'offset' ) ?: 0 ),
        );

        if ( $request->get_param( 'category' ) ) {
            $args['category'] = sanitize_text_field( $request->get_param( 'category' ) );
        }

        $products = wc_get_products( $args );
        $items    = array();

        foreach ( $products as $product ) {
            $items[] = array(
                'id'       => $product->get_id(),
                'name'     => $product->get_name(),
                'price'    => $product->get_price(),
                'image'    => wp_get_attachment_url( $product->get_image_id() ),
                'url'      => $product->get_permalink(),
                'rating'   => $product->get_average_rating(),
                'in_stock' => $product->is_in_stock(),
            );
        }

        return rest_ensure_response( array(
            'success'  => true,
            'products' => $items,
        ) );
    }

    /**
     * Get product categories
     *
     * @param WP_REST_Request $request The request object
     * @return WP_REST_Response
     */
    public static function get_categories( $request ) {
        $categories = get_terms( array(
            'taxonomy' => 'product_cat',
            'hide_empty' => false,
        ) );

        $items = array();
        foreach ( $categories as $category ) {
            $items[] = array(
                'id'    => $category->term_id,
                'name'  => $category->name,
                'slug'  => $category->slug,
                'count' => $category->count,
            );
        }

        return rest_ensure_response( array(
            'success'     => true,
            'categories'  => $items,
        ) );
    }

    /**
     * Get single product
     *
     * @param WP_REST_Request $request The request object
     * @return WP_REST_Response
     */
    public static function get_product( $request ) {
        $product_id = intval( $request['id'] );
        $product    = wc_get_product( $product_id );

        if ( ! $product ) {
            return rest_ensure_response( array(
                'success' => false,
                'message' => 'Product not found',
            ) );
        }

        return rest_ensure_response( array(
            'success' => true,
            'product' => array(
                'id'          => $product->get_id(),
                'name'        => $product->get_name(),
                'description' => $product->get_description(),
                'short_description' => $product->get_short_description(),
                'price'       => $product->get_price(),
                'image'       => wp_get_attachment_url( $product->get_image_id() ),
                'images'      => array_map( function( $image_id ) {
                    return wp_get_attachment_url( $image_id );
                }, $product->get_gallery_image_ids() ),
                'url'         => $product->get_permalink(),
                'rating'      => $product->get_average_rating(),
                'review_count' => $product->get_review_count(),
                'in_stock'    => $product->is_in_stock(),
                'categories'  => wp_get_post_terms( $product_id, 'product_cat', array( 'fields' => 'names' ) ),
            ),
        ) );
    }

    /**
     * Register widgets separately
     */
    public static function register_widgets() {
        // Additional widget registration if needed
    }
}

// Initialize
Provice_PB_WooCommerce_Integration::init();
