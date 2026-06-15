<?php
/**
 * Plugin Name: Provice Page Builder
 * Plugin URI: https://github.com/provicepro1987-jpg/page-builder
 * Description: A powerful drag-and-drop page builder for WordPress with React
 * Version: 1.0.0
 * Author: Adnan Ullah
 * Author URI: https://github.com/provicepro1987-jpg
 * License: GPL-2.0+
 * License URI: http://www.opensource.org/licenses/gpl-2.0.txt
 * Text Domain: provice-page-builder
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

// Define plugin constants
define( 'PROVICE_PB_VERSION', '1.0.0' );
define( 'PROVICE_PB_PATH', plugin_dir_path( __FILE__ ) );
define( 'PROVICE_PB_URL', plugin_dir_url( __FILE__ ) );
define( 'PROVICE_PB_BASENAME', plugin_basename( __FILE__ ) );

// Load plugin files
require_once PROVICE_PB_PATH . 'includes/class-provice-page-builder.php';
require_once PROVICE_PB_PATH . 'includes/class-rest-api.php';
require_once PROVICE_PB_PATH . 'includes/class-widgets.php';
require_once PROVICE_PB_PATH . 'includes/class-templates.php';

// Initialize plugin
function provice_page_builder_init() {
    new Provice_Page_Builder();
}
add_action( 'plugins_loaded', 'provice_page_builder_init' );

// Activation hook
register_activation_hook( __FILE__, 'provice_page_builder_activate' );
function provice_page_builder_activate() {
    // Create required tables or options
    update_option( 'provice_pb_activated', true );
}

// Deactivation hook
register_deactivation_hook( __FILE__, 'provice_page_builder_deactivate' );
function provice_page_builder_deactivate() {
    delete_option( 'provice_pb_activated' );
}