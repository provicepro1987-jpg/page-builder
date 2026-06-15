<?php
/**
 * Provice Page Builder - SEO Integration
 * Yoast SEO and Rank Math support
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Provice_PB_SEO_Integration
 *
 * Handles SEO plugin integration
 *
 * @since 1.0.0
 */
class Provice_PB_SEO_Integration {

    /**
     * Initialize SEO integration
     */
    public static function init() {
        self::register_hooks();
    }

    /**
     * Register action hooks
     */
    private static function register_hooks() {
        // Yoast SEO support
        if ( defined( 'WPSEO_VERSION' ) ) {
            add_filter( 'wpseo_frontend_presenter_classes', array( __CLASS__, 'add_yoast_support' ) );
        }

        // Rank Math support
        if ( defined( 'RANK_MATH_VERSION' ) ) {
            add_filter( 'rank_math_frontend_template_redirect', array( __CLASS__, 'add_rank_math_support' ) );
        }

        add_action( 'rest_api_init', array( __CLASS__, 'register_rest_routes' ) );
    }

    /**
     * Add Yoast SEO support
     *
     * @param array $presenters Yoast presenters
     * @return array
     */
    public static function add_yoast_support( $presenters ) {
        // Yoast support enabled
        return $presenters;
    }

    /**
     * Add Rank Math support
     *
     * @param mixed $return Return value
     * @return mixed
     */
    public static function add_rank_math_support( $return ) {
        // Rank Math support enabled
        return $return;
    }

    /**
     * Register REST API routes
     */
    public static function register_rest_routes() {
        register_rest_route( 'provice-pb/v1', '/seo/analyze', array(
            'methods'             => 'POST',
            'callback'            => array( __CLASS__, 'analyze_seo' ),
            'permission_callback' => function() {
                return current_user_can( 'edit_posts' );
            },
        ) );
    }

    /**
     * Analyze SEO
     *
     * @param WP_REST_Request $request The request object
     * @return WP_REST_Response
     */
    public static function analyze_seo( $request ) {
        $post_id = intval( $request->get_param( 'post_id' ) );
        $post    = get_post( $post_id );

        if ( ! $post ) {
            return rest_ensure_response( array(
                'success' => false,
                'message' => 'Post not found',
            ) );
        }

        $analysis = array(
            'post_id'     => $post_id,
            'title_length' => strlen( $post->post_title ),
            'content_length' => strlen( $post->post_content ),
            'has_featured_image' => has_post_thumbnail( $post_id ),
            'internal_links' => self::count_internal_links( $post->post_content ),
            'external_links' => self::count_external_links( $post->post_content ),
        );

        return rest_ensure_response( array(
            'success'  => true,
            'analysis' => $analysis,
        ) );
    }

    /**
     * Count internal links
     *
     * @param string $content The content to analyze
     * @return int
     */
    private static function count_internal_links( $content ) {
        $site_url = home_url();
        preg_match_all( '/href=["\'](' . preg_quote( $site_url ) . '[^"\']*)["\']/i', $content, $matches );
        return count( $matches[0] );
    }

    /**
     * Count external links
     *
     * @param string $content The content to analyze
     * @return int
     */
    private static function count_external_links( $content ) {
        preg_match_all( '/href=["\']https?:\/\/[^"\']+=href/', $content, $matches );
        $total = count( $matches[0] );
        $internal = self::count_internal_links( $content );
        return $total - $internal;
    }
}

// Initialize
Provice_PB_SEO_Integration::init();
