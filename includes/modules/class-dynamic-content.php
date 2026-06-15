<?php
/**
 * Provice Page Builder - Dynamic Content Module
 * Elementor-level dynamic content and data binding
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Provice_PB_Dynamic_Content
 *
 * Handles dynamic content, post queries, and data binding
 *
 * @since 1.0.0
 */
class Provice_PB_Dynamic_Content {

    /**
     * Dynamic tags
     *
     * @var array
     */
    private static $dynamic_tags = array();

    /**
     * Initialize dynamic content module
     */
    public static function init() {
        self::register_dynamic_tags();
        self::register_hooks();
    }

    /**
     * Register dynamic tags
     */
    private static function register_dynamic_tags() {
        self::$dynamic_tags = array(
            'post' => array(
                'title' => 'Post Title',
                'content' => 'Post Content',
                'excerpt' => 'Post Excerpt',
                'featured_image' => 'Featured Image',
                'author' => 'Post Author',
                'date' => 'Publish Date',
                'modified' => 'Modified Date',
                'url' => 'Post URL',
            ),
            'user' => array(
                'name' => 'User Name',
                'email' => 'User Email',
                'url' => 'User Website',
                'bio' => 'User Bio',
                'avatar' => 'User Avatar',
            ),
            'site' => array(
                'title' => 'Site Title',
                'tagline' => 'Site Tagline',
                'url' => 'Site URL',
                'admin_email' => 'Admin Email',
                'home_url' => 'Home URL',
            ),
            'acf' => array(
                'field' => 'ACF Field',
            ),
            'meta' => array(
                'custom' => 'Custom Meta Field',
            ),
        );

        /**
         * Filter dynamic tags
         *
         * @param array $dynamic_tags Available dynamic tags
         */
        self::$dynamic_tags = apply_filters( 'provice_pb_dynamic_tags', self::$dynamic_tags );
    }

    /**
     * Register action hooks
     */
    private static function register_hooks() {
        add_action( 'rest_api_init', array( __CLASS__, 'register_rest_routes' ) );
        add_filter( 'provice_pb_render_element', array( __CLASS__, 'parse_dynamic_content' ) );
    }

    /**
     * Register REST API routes
     */
    public static function register_rest_routes() {
        register_rest_route( 'provice-pb/v1', '/dynamic-tags', array(
            'methods'             => 'GET',
            'callback'            => array( __CLASS__, 'get_dynamic_tags' ),
            'permission_callback' => function() {
                return current_user_can( 'edit_posts' );
            },
        ) );

        register_rest_route( 'provice-pb/v1', '/posts', array(
            'methods'             => 'GET',
            'callback'            => array( __CLASS__, 'get_posts' ),
            'permission_callback' => function() {
                return current_user_can( 'edit_posts' );
            },
        ) );
    }

    /**
     * Get available dynamic tags
     *
     * @param WP_REST_Request $request The request object
     * @return WP_REST_Response
     */
    public static function get_dynamic_tags( $request ) {
        return rest_ensure_response( array(
            'success'       => true,
            'dynamic_tags'  => self::$dynamic_tags,
        ) );
    }

    /**
     * Get posts for dynamic query
     *
     * @param WP_REST_Request $request The request object
     * @return WP_REST_Response
     */
    public static function get_posts( $request ) {
        $post_type = $request->get_param( 'post_type' ) ?: 'post';
        $limit     = intval( $request->get_param( 'limit' ) ?: 10 );
        $offset    = intval( $request->get_param( 'offset' ) ?: 0 );

        $args = array(
            'post_type'      => sanitize_text_field( $post_type ),
            'posts_per_page' => $limit,
            'offset'         => $offset,
            'post_status'    => 'publish',
        );

        /**
         * Filter post query arguments
         *
         * @param array $args Query arguments
         */
        $args = apply_filters( 'provice_pb_dynamic_posts_query', $args );

        $query = new WP_Query( $args );
        $posts = array();

        if ( $query->have_posts() ) {
            foreach ( $query->posts as $post ) {
                $posts[] = array(
                    'id'       => $post->ID,
                    'title'    => get_the_title( $post ),
                    'excerpt'  => get_the_excerpt( $post ),
                    'url'      => get_permalink( $post ),
                    'image'    => get_the_post_thumbnail_url( $post ),
                    'date'     => get_the_date( 'Y-m-d', $post ),
                );
            }
        }

        wp_reset_postdata();

        return rest_ensure_response( array(
            'success' => true,
            'posts'   => $posts,
            'total'   => $query->found_posts,
        ) );
    }

    /**
     * Parse dynamic content in elements
     *
     * @param array $element The element to parse
     * @return array
     */
    public static function parse_dynamic_content( $element ) {
        if ( empty( $element['props'] ) ) {
            return $element;
        }

        $props = $element['props'];

        // Check for dynamic content tags
        foreach ( $props as $key => $value ) {
            if ( is_string( $value ) && strpos( $value, '[' ) !== false ) {
                $props[ $key ] = self::replace_dynamic_tags( $value );
            }
        }

        $element['props'] = $props;
        return $element;
    }

    /**
     * Replace dynamic tags with actual values
     *
     * @param string $content The content to parse
     * @return string
     */
    public static function replace_dynamic_tags( $content ) {
        // Post tags
        if ( preg_match_all( '/\[post:([^\]]+)\]/', $content, $matches ) ) {
            foreach ( $matches[1] as $tag ) {
                $value = self::get_post_value( $tag );
                $content = str_replace( "[post:$tag]", $value, $content );
            }
        }

        // User tags
        if ( preg_match_all( '/\[user:([^\]]+)\]/', $content, $matches ) ) {
            foreach ( $matches[1] as $tag ) {
                $value = self::get_user_value( $tag );
                $content = str_replace( "[user:$tag]", $value, $content );
            }
        }

        // Site tags
        if ( preg_match_all( '/\[site:([^\]]+)\]/', $content, $matches ) ) {
            foreach ( $matches[1] as $tag ) {
                $value = self::get_site_value( $tag );
                $content = str_replace( "[site:$tag]", $value, $content );
            }
        }

        // ACF tags
        if ( function_exists( 'get_field' ) && preg_match_all( '/\[acf:([^\]]+)\]/', $content, $matches ) ) {
            foreach ( $matches[1] as $field_name ) {
                $value = get_field( $field_name );
                $content = str_replace( "[acf:$field_name]", $value, $content );
            }
        }

        return $content;
    }

    /**
     * Get post value by tag
     *
     * @param string $tag The tag name
     * @return string
     */
    private static function get_post_value( $tag ) {
        global $post;

        if ( ! $post ) {
            return '';
        }

        switch ( $tag ) {
            case 'title':
                return get_the_title( $post );
            case 'content':
                return get_the_content( null, false, $post );
            case 'excerpt':
                return get_the_excerpt( $post );
            case 'featured_image':
                return get_the_post_thumbnail_url( $post );
            case 'author':
                return get_the_author_meta( 'display_name', $post->post_author );
            case 'date':
                return get_the_date( 'Y-m-d', $post );
            case 'modified':
                return get_the_modified_date( 'Y-m-d', $post );
            case 'url':
                return get_permalink( $post );
            default:
                return apply_filters( 'provice_pb_get_post_value', '', $tag, $post );
        }
    }

    /**
     * Get user value by tag
     *
     * @param string $tag The tag name
     * @return string
     */
    private static function get_user_value( $tag ) {
        $user_id = get_current_user_id();

        if ( ! $user_id ) {
            return '';
        }

        switch ( $tag ) {
            case 'name':
                return get_the_author_meta( 'display_name', $user_id );
            case 'email':
                return get_the_author_meta( 'user_email', $user_id );
            case 'url':
                return get_the_author_meta( 'user_url', $user_id );
            case 'bio':
                return get_the_author_meta( 'description', $user_id );
            case 'avatar':
                return get_avatar_url( $user_id );
            default:
                return apply_filters( 'provice_pb_get_user_value', '', $tag, $user_id );
        }
    }

    /**
     * Get site value by tag
     *
     * @param string $tag The tag name
     * @return string
     */
    private static function get_site_value( $tag ) {
        switch ( $tag ) {
            case 'title':
                return get_bloginfo( 'name' );
            case 'tagline':
                return get_bloginfo( 'description' );
            case 'url':
                return get_site_url();
            case 'admin_email':
                return get_option( 'admin_email' );
            case 'home_url':
                return home_url();
            default:
                return apply_filters( 'provice_pb_get_site_value', '', $tag );
        }
    }
}

// Initialize
Provice_PB_Dynamic_Content::init();
