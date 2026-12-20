<?php
/**
 * Product spec block.
 *
 * @package shared-shop
 */

/**
 * Spec keys in display order.
 *
 * @return string[]
 */
function shared_shop_spec_keys() {
	return array( 'grates', 'capacity_kg', 'dimensions_cm', 'voltage_v' );
}

/**
 * Value of one spec for a product.
 *
 * Today every site reads its own ACF field.
 *
 * @param string     $key     Spec key.
 * @param WC_Product $product Product.
 * @return mixed
 */
function shared_shop_spec( $key, $product ) {
	$value = function_exists( 'get_field' ) ? get_field( 'spec_' . $key, $product->get_id() ) : null;

	return ( null === $value || '' === $value ) ? '—' : $value;
}

/**
 * Print the block on the single product page.
 *
 * @return void
 */
function shared_shop_render_spec_block() {
	global $product;

	if ( ! $product instanceof WC_Product ) {
		return;
	}
	?>
	<section class="spec-block" data-product-sku="<?php echo esc_attr( $product->get_sku() ); ?>">
		<h1 class="spec-block__title product_title entry-title" data-field="name"><?php echo esc_html( $product->get_name() ); ?></h1>
		<p class="spec-block__price" data-field="price"><?php echo wp_kses_post( $product->get_price_html() ); ?></p>
		<dl class="spec-block__list">
			<?php foreach ( shared_shop_spec_keys() as $key ) : ?>
				<div class="spec-block__row" data-spec="<?php echo esc_attr( $key ); ?>">
					<dt><?php echo esc_html( shared_shop_label( $key ) ); ?></dt>
					<dd><?php echo esc_html( shared_shop_spec( $key, $product ) ); ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</section>
	<?php
}
