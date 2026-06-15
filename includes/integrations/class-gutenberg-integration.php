<?php
/**
 * Provice Page Builder - Gutenberg Integration
 * Full Gutenberg block support
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Provice_PB_Gutenberg_Integration
 *
 * Handles Gutenberg block integration
 *
 * @since 1.0.0
 */
class Provice_PB_Gutenberg_Integration {

    /**
     * Initialize Gutenberg integration
     */
    public static function init() {
        self::register_hooks();
    }

    /**
     * Register action hooks
     */
    private static function register_hooks() {
        add_action( 'init', array( __CLASS__, 'register_block' ) );
        add_action( 'enqueue_block_editor_assets', array( __CLASS__, 'enqueue_block_assets' ) );
    }

    /**
     * Register Gutenberg block
     */
    public static function register_block() {
        register_block_type( 'provice-pb/builder', array(
            'render_callback' => array( __CLASS__, 'render_block' ),
        ) );
    }

    /**
     * Enqueue block assets
     */
    public static function enqueue_block_assets() {
        wp_enqueue_script(
            'provice-pb-gutenberg-block',
            PROVICE_PB_URL . 'assets/js/gutenberg-block.js',
            array( 'wp-blocks', 'wp-element', 'wp-editor', 'wp-components' ),
            PROVICE_PB_VERSION
        );

        wp_enqueue_style(
            'provice-pb-gutenberg-block',
            PROVICE_PB_URL . 'assets/css/gutenberg-block.css',
            array(),
            PROVICE_PB_VERSION
        );
    }

    /**
     * Render Gutenberg block
     *
     * @param array $attributes Block attributes
     * @return string
     */
    public static function render_block( $attributes ) {
        $page_id = isset( $attributes['pageId'] ) ? intval( $attributes['pageId'] ) : 0;

        if ( ! $page_id ) {
            return '<div class="ppb-gutenberg-block">' . esc_html__( 'No page selected', 'provice-page-builder' ) . '</div>';
        }

        $page_data = get_post_meta( $page_id, '_provice_pb_data', true );

        if ( empty( $page_data ) ) {
            return '<div class="ppb-gutenberg-block">' . esc_html__( 'Page not found', 'provice-page-builder' ) . '</div>';
        }

        // Render page content
        return self::render_page_content( $page_data );
    }

    /**
     * Render page content
     *
     * @param array $page_data Page data
     * @return string
     */
    private static function render_page_content( $page_data ) {
        $html = '<div class="ppb-page-content">';

        if ( ! empty( $page_data['elements'] ) ) {
            foreach ( $page_data['elements'] as $element ) {
                $html .= apply_filters( 'provice_pb_render_element', $element );
            }
        }

        $html .= '</div>';
        return $html;
    }
}

// Initialize
Provice_PB_Gutenberg_Integration::init();
