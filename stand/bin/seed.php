<?php
// phpcs:ignoreFile -- stand helper run through `wp eval-file`, not theme code.
/**
 * Seeds one market: locale, currency, one product with local name, description, price and ACF specs.
 * Run: wp eval-file seed.php <market>
 */

$market = isset( $args[0] ) ? $args[0] : '';
$repo   = getenv( 'REPO_DIR' );
$stand  = getenv( 'STAND_DIR' );
$cfg    = json_decode( file_get_contents( "$repo/stand/markets/$market.json" ), true );

if ( ! is_array( $cfg ) ) {
	WP_CLI::error( "unknown market: $market" );
}

update_option( 'WPLANG', $cfg['locale'] );
update_option( 'blogname', $cfg['site_name'] );
update_option( 'permalink_structure', '/%postname%/' );

$cur = $cfg['currency'];
update_option( 'woocommerce_currency', $cur['code'] );
update_option( 'woocommerce_price_decimal_sep', $cur['decimal'] );
update_option( 'woocommerce_price_thousand_sep', $cur['thousand'] );
update_option( 'woocommerce_price_num_decimals', $cur['decimals'] );
update_option( 'woocommerce_currency_pos', $cur['position'] );
update_option( 'woocommerce_calc_taxes', 'no' );
update_option( 'woocommerce_coming_soon', 'no' );
update_option( 'woocommerce_store_pages_only', 'no' );

// Which catalog this site reads, and whether it is connected to it yet.
update_option( 'shared_shop_catalog_path', getenv( 'CATALOG_PATH' ) );
update_option( 'shared_shop_catalog_connected', $cfg['connected'] ? '1' : '0' );

$p       = $cfg['product'];
$product = new WC_Product_Simple();
$product->set_name( $p['name'] );
$product->set_slug( $p['slug'] );
$product->set_sku( $p['sku'] );
$product->set_short_description( $p['short_description'] );
$product->set_regular_price( $p['price'] );
$product->set_status( 'publish' );
$id = $product->save();

foreach ( $cfg['local_specs'] as $key => $value ) {
	update_field( 'spec_' . $key, $value, $id );
}

flush_rewrite_rules();

WP_CLI::success( "product $id" );
