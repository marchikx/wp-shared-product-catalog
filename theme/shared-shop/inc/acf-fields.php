<?php
/**
 * ACF field group: per-product spec fields stored on each site.
 *
 * @package shared-shop
 */

/**
 * Register the local field group (code-defined, no database export needed).
 *
 * @return void
 */
function shared_shop_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_shared_shop_specs',
			'title'    => 'Product specs',
			'fields'   => array(
				array(
					'key'   => 'field_spec_grates',
					'label' => 'Grates',
					'name'  => 'spec_grates',
					'type'  => 'number',
				),
				array(
					'key'   => 'field_spec_capacity_kg',
					'label' => 'Capacity (kg)',
					'name'  => 'spec_capacity_kg',
					'type'  => 'number',
				),
				array(
					'key'   => 'field_spec_dimensions_cm',
					'label' => 'Dimensions (cm)',
					'name'  => 'spec_dimensions_cm',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_spec_voltage_v',
					'label' => 'Voltage (V)',
					'name'  => 'spec_voltage_v',
					'type'  => 'number',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'product',
					),
				),
			),
		)
	);
}
add_action( 'acf/init', 'shared_shop_register_acf_fields' );
