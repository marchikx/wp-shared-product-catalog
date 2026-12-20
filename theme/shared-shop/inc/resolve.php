<?php
/**
 * Where each piece of product data comes from.
 *
 * Shared technical data (specs): the catalog on connected sites, the site's own ACF field otherwise.
 * Local data (name, price): the site's own value first, the catalog only as a fallback.
 *
 * @package shared-shop
 */

/**
 * Value of one spec.
 *
 * @param string     $key     Spec key.
 * @param WC_Product $product Product.
 * @return mixed
 */
function shared_shop_resolve_spec( $key, $product ) {
	if ( shared_shop_catalog_connected() ) {
		$item  = shared_shop_catalog_item( $product->get_sku() );
		$value = isset( $item['specs'][ $key ] ) ? $item['specs'][ $key ] : null;
	} else {
		$value = function_exists( 'get_field' ) ? get_field( 'spec_' . $key, $product->get_id() ) : null;
	}

	return ( null === $value || '' === $value ) ? '—' : $value;
}

/**
 * Product name: local (translated) first, then the catalog name for this language.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function shared_shop_resolve_name( $product ) {
	if ( '' !== $product->get_name() || ! shared_shop_catalog_connected() ) {
		return $product->get_name();
	}

	$item  = shared_shop_catalog_item( $product->get_sku() );
	$names = isset( $item['names'] ) ? $item['names'] : array();
	$lang  = substr( get_locale(), 0, 2 );

	if ( isset( $names[ $lang ] ) ) {
		return $names[ $lang ];
	}

	return isset( $names['en'] ) ? $names['en'] : $product->get_sku();
}

/**
 * Price HTML: the local price first, then the catalog base price.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function shared_shop_resolve_price_html( $product ) {
	if ( '' !== $product->get_price() || ! shared_shop_catalog_connected() ) {
		return $product->get_price_html();
	}

	$item = shared_shop_catalog_item( $product->get_sku() );

	return isset( $item['base_price_eur'] ) ? wc_price( $item['base_price_eur'], array( 'currency' => 'EUR' ) ) : '';
}
