<?php
/**
 * Plugin Name: Lead Route
 * Plugin URI: https://github.com/charltones28/lead-route
 * Description: Enterprise-grade lead routing and webhook integration.
 * Version: 1.0.0
 * Author: Charles Okon
 * Role: Software Developer
 * Text Domain: lead-route
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * Native PSR-4 Autoloader
 * Bypasses the need for Composer while maintaining enterprise namespace structure.
 */
spl_autoload_register( function ( $class ) {
    $prefix   = 'LeadRoute\\';
    $base_dir = __DIR__ . '/src/';

    // Does the class use the namespace prefix?
    $len = strlen( $prefix );
    if ( strncmp( $prefix, $class, $len ) !== 0 ) {
        return;
    }

    // Get the relative class name and map it to the file path
    $relative_class = substr( $class, $len );
    $file           = $base_dir . str_replace( '\\', '/', $relative_class ) . '.php';

    if ( file_exists( $file ) ) {
        require $file;
    }
} );

// Bootstrap the plugin
function lead_route_init() {
    new \LeadRoute\Admin\Settings();
    new \LeadRoute\API\WebhookClient();
}
add_action( 'plugins_loaded', 'lead_route_init' );