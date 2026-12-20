<?php
/**
 * Shared catalog reader.
 *
 * @package shared-shop
 */

/**
 * Is this site connected to the shared catalog yet?
 *
 * Sites are connected one by one (option, per site), so a site that is not
 * connected keeps reading everything the old way.
 *
 * @return bool
 */
function shared_shop_catalog_connected() {
	return '1' === get_option( 'shared_shop_catalog_connected', '0' );
}

/**
 * One product entry of the shared catalog, by SKU. Read once per request.
 *
 * @param string $sku Product SKU.
 * @return array Empty when the catalog or the SKU is missing.
 */
function shared_shop_catalog_item( $sku ) {
	static $products = null;

	if ( null === $products ) {
		$path     = (string) get_option( 'shared_shop_catalog_path', '' );
		$data     = ( '' !== $path && is_readable( $path ) ) ? wp_json_file_decode( $path, array( 'associative' => true ) ) : null;
		$products = ( is_array( $data ) && isset( $data['products'] ) ) ? $data['products'] : array();
	}

	return isset( $products[ $sku ] ) ? $products[ $sku ] : array();
}
