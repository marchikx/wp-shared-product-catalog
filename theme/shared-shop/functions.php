<?php
/**
 * Theme bootstrap.
 *
 * @package shared-shop
 */

// Theme parts.
require_once get_template_directory() . '/inc/labels.php';
require_once get_template_directory() . '/inc/acf-fields.php';
require_once get_template_directory() . '/inc/catalog.php';
require_once get_template_directory() . '/inc/resolve.php';
require_once get_template_directory() . '/inc/spec-block.php';

/**
 * Theme supports and styles.
 *
 * @return void
 */
function shared_shop_setup() {
	add_theme_support( 'woocommerce' );
	add_theme_support( 'title-tag' );
}
add_action( 'after_setup_theme', 'shared_shop_setup' );

/**
 * Load the stylesheet.
 *
 * @return void
 */
function shared_shop_styles() {
	wp_enqueue_style( 'shared-shop', get_stylesheet_uri(), array(), '1.0.0' );
}
add_action( 'wp_enqueue_scripts', 'shared_shop_styles' );

/**
 * Render the spec block instead of the default title and price.
 *
 * @return void
 */
function shared_shop_hooks() {
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
	add_action( 'woocommerce_single_product_summary', 'shared_shop_render_spec_block', 5 );
}
add_action( 'init', 'shared_shop_hooks' );
