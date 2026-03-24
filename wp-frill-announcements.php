<?php
/**
 * Plugin Name: Frill Announcements
 * Plugin URI:  https://offeringtree.com
 * Description: Displays a paginated list of announcements from the Frill API via a shortcode.
 * Version:     1.0.0
 * Author:      OfferingTree
 * License:     GPL-2.0-or-later
 * Text Domain: frill-announcements
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FRILL_ANN_VERSION', '1.0.0' );
define( 'FRILL_ANN_DIR', plugin_dir_path( __FILE__ ) );
define( 'FRILL_ANN_URL', plugin_dir_url( __FILE__ ) );

require_once FRILL_ANN_DIR . 'includes/class-frill-api.php';
require_once FRILL_ANN_DIR . 'includes/class-frill-admin.php';
require_once FRILL_ANN_DIR . 'includes/class-frill-shortcode.php';

add_action( 'plugins_loaded', 'frill_ann_init' );

function frill_ann_init() {
	$api       = new Frill_API();
	$shortcode = new Frill_Shortcode( $api );
	$shortcode->register();

	if ( is_admin() ) {
		$admin = new Frill_Admin();
		$admin->register();
	}
}

add_action( 'wp_enqueue_scripts', 'frill_ann_enqueue_styles' );

function frill_ann_enqueue_styles() {
	wp_enqueue_style(
		'frill-announcements',
		FRILL_ANN_URL . 'assets/css/frill-announcements.css',
		[],
		FRILL_ANN_VERSION
	);
}
