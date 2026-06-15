<?php
/**
 * Provice Page Builder - Advanced Animation Module
 * Elementor-level animation and motion effects
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Provice_PB_Advanced_Animations
 *
 * Handles advanced animations and motion effects
 *
 * @since 1.0.0
 */
class Provice_PB_Advanced_Animations {

    /**
     * Animation library
     *
     * @var array
     */
    private static $animations = array();

    /**
     * Initialize animations module
     */
    public static function init() {
        self::register_animations();
        self::register_hooks();
    }

    /**
     * Register available animations
     */
    private static function register_animations() {
        self::$animations = array(
            'entrance' => array(
                'fadeIn' => array(
                    'name'      => 'Fade In',
                    'duration'  => 600,
                    'delay'     => 0,
                ),
                'slideInUp' => array(
                    'name'      => 'Slide In Up',
                    'duration'  => 600,
                    'delay'     => 0,
                ),
                'slideInDown' => array(
                    'name'      => 'Slide In Down',
                    'duration'  => 600,
                    'delay'     => 0,
                ),
                'slideInLeft' => array(
                    'name'      => 'Slide In Left',
                    'duration'  => 600,
                    'delay'     => 0,
                ),
                'slideInRight' => array(
                    'name'      => 'Slide In Right',
                    'duration'  => 600,
                    'delay'     => 0,
                ),
                'zoomIn' => array(
                    'name'      => 'Zoom In',
                    'duration'  => 600,
                    'delay'     => 0,
                ),
                'bounceIn' => array(
                    'name'      => 'Bounce In',
                    'duration'  => 750,
                    'delay'     => 0,
                ),
                'rotateIn' => array(
                    'name'      => 'Rotate In',
                    'duration'  => 600,
                    'delay'     => 0,
                ),
                'flipInX' => array(
                    'name'      => 'Flip In X',
                    'duration'  => 600,
                    'delay'     => 0,
                ),
                'flipInY' => array(
                    'name'      => 'Flip In Y',
                    'duration'  => 600,
                    'delay'     => 0,
                ),
            ),
            'hover' => array(
                'hover-scale' => array(
                    'name'      => 'Scale',
                    'transform' => 'scale(1.05)',
                ),
                'hover-lift' => array(
                    'name'      => 'Lift',
                    'transform' => 'translateY(-10px)',
                ),
                'hover-rotate' => array(
                    'name'      => 'Rotate',
                    'transform' => 'rotate(5deg)',
                ),
                'hover-skew' => array(
                    'name'      => 'Skew',
                    'transform' => 'skew(10deg)',
                ),
            ),
            'scroll' => array(
                'scroll-fade' => array(
                    'name'   => 'Fade on Scroll',
                    'effect' => 'fade',
                ),
                'scroll-scale' => array(
                    'name'   => 'Scale on Scroll',
                    'effect' => 'scale',
                ),
                'scroll-slide' => array(
                    'name'   => 'Slide on Scroll',
                    'effect' => 'slide',
                ),
            ),
        );

        /**
         * Filter animations
         *
         * @param array $animations Available animations
         */
        self::$animations = apply_filters( 'provice_pb_animations', self::$animations );
    }

    /**
     * Register action hooks
     */
    private static function register_hooks() {
        add_action( 'rest_api_init', array( __CLASS__, 'register_rest_routes' ) );
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_animation_assets' ) );
    }

    /**
     * Register REST API routes
     */
    public static function register_rest_routes() {
        register_rest_route( 'provice-pb/v1', '/animations', array(
            'methods'             => 'GET',
            'callback'            => array( __CLASS__, 'get_animations' ),
            'permission_callback' => function() {
                return current_user_can( 'edit_posts' );
            },
        ) );
    }

    /**
     * Get animations
     *
     * @param WP_REST_Request $request The request object
     * @return WP_REST_Response
     */
    public static function get_animations( $request ) {
        return rest_ensure_response( array(
            'success'   => true,
            'animations' => self::$animations,
        ) );
    }

    /**
     * Enqueue animation assets
     */
    public static function enqueue_animation_assets() {
        wp_enqueue_style(
            'animate-css',
            'https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css',
            array(),
            '4.1.1'
        );

        wp_enqueue_script(
            'provice-pb-animations',
            PROVICE_PB_URL . 'assets/js/animations.js',
            array( 'jquery' ),
            PROVICE_PB_VERSION,
            true
        );
    }
}

// Initialize
Provice_PB_Advanced_Animations::init();
