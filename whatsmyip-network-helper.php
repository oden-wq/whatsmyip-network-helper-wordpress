<?php
/**
 * Plugin Name: WhatsMyIP Network Helper
 * Plugin URI: https://github.com/oden-wq/whatsmyip-network-helper-wordpress
 * Description: A private, browser-local IPv4 network calculator tool with shortcode embedding and download support.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * Author: WebFinance
 * Author URI: https://whatsmyip.com/
 * License: MIT
 * License URI: https://opensource.org/license/mit
 * Text Domain: whatsmyip-network-helper
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
/** Register local assets. */
function whatsmyip_network_assets() {
 wp_register_style( 'whatsmyip-network-helper', plugins_url( 'assets/tool.css', __FILE__ ), array(), '1.0.0' );
 wp_register_script( 'whatsmyip-network-helper', plugins_url( 'assets/tool.js', __FILE__ ), array(), '1.0.0', true );
}
add_action( 'wp_enqueue_scripts', 'whatsmyip_network_assets' );
/** Render one independent tool instance. Attribution is opt-in. */
function whatsmyip_network_render( $attributes = array() ) {
 $attributes = shortcode_atts( array( 'attribution' => 'no' ), $attributes, 'whatsmyip_network' );
 wp_enqueue_style( 'whatsmyip-network-helper' );
 wp_enqueue_script( 'whatsmyip-network-helper' );
 ob_start();
 ?>
 <div class="wpc-whatsmyip-network-helper wp-exclude-emoji">
 <?php require __DIR__ . '/template.php'; ?>
 <?php if ( 'yes' === $attributes['attribution'] ) : ?>
 <p class="wpc-attribution"><a href="https://whatsmyip.com/">WhatsMyIP — public IP address and network tools</a></p>
 <?php endif; ?>
 </div>
 <?php
 return ob_get_clean();
}
add_shortcode( 'whatsmyip_network', 'whatsmyip_network_render' );
