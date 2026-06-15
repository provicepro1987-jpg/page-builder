<?php
/**
 * Main Provice Page Builder Class
 */

class Provice_Page_Builder {
    private static $instance = null;

    public static function get_instance() {
        if ( is_null( self::$instance ) ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        $this->load_dependencies();
        $this->setup_hooks();
    }

    private function load_dependencies() {
        // Load all dependencies
    }

    private function setup_hooks() {
        // Admin scripts and styles
        add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
        
        // Frontend scripts and styles
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ) );
        
        // Admin menu
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        
        // Add editor meta box
        add_action( 'add_meta_boxes', array( $this, 'add_editor_metabox' ) );
    }

    public function enqueue_admin_assets() {
        global $post;
        
        if ( isset( $post ) && isset( $post->post_type ) && 'page' === $post->post_type ) {
            // React
            wp_enqueue_script( 'react', 'https://cdnjs.cloudflare.com/ajax/libs/react/18.2.0/react.min.js', array(), '18.2.0', true );
            wp_enqueue_script( 'react-dom', 'https://cdnjs.cloudflare.com/ajax/libs/react-dom/18.2.0/react-dom.min.js', array( 'react' ), '18.2.0', true );
            
            // Builder JS
            wp_enqueue_script( 'provice-pb-builder', PROVICE_PB_URL . 'assets/js/builder.js', array( 'react', 'react-dom', 'wp-i18n', 'wp-api-fetch' ), PROVICE_PB_VERSION, true );
            
            // Builder CSS
            wp_enqueue_style( 'provice-pb-builder', PROVICE_PB_URL . 'assets/css/builder.css', array(), PROVICE_PB_VERSION );
            
            // Localize script
            wp_localize_script( 'provice-pb-builder', 'ProvidePBBuilder', array(
                'rest_url' => rest_url( 'provice-pb/v1/' ),
                'nonce' => wp_create_nonce( 'wp_rest' ),
                'post_id' => $post->ID,
            ) );
        }
    }

    public function enqueue_frontend_assets() {
        wp_enqueue_style( 'provice-pb-frontend', PROVICE_PB_URL . 'assets/css/frontend.css', array(), PROVICE_PB_VERSION );
        wp_enqueue_script( 'provice-pb-frontend', PROVICE_PB_URL . 'assets/js/frontend.js', array( 'jquery' ), PROVICE_PB_VERSION, true );
    }

    public function add_admin_menu() {
        add_menu_page(
            'Provice Page Builder',
            'Provice Builder',
            'manage_options',
            'provice-page-builder',
            array( $this, 'render_admin_page' ),
            'dashicons-layout',
            20
        );
    }

    public function render_admin_page() {
        echo '<div id="provice-pb-admin" class="provice-pb-container"></div>';
    }

    public function add_editor_metabox() {
        add_meta_box(
            'provice-pb-editor',
            'Provice Page Builder',
            array( $this, 'render_editor_metabox' ),
            'page',
            'normal',
            'high'
        );
    }

    public function render_editor_metabox( $post ) {
        echo '<div id="provice-pb-editor" class="provice-pb-editor"></div>';
    }
}