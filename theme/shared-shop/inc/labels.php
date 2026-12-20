<?php
/**
 * Spec labels per locale (theme strings, not catalog data).
 *
 * @package shared-shop
 */

/**
 * Label for a spec key in the current site locale.
 *
 * @param string $key Spec key.
 * @return string
 */
function shared_shop_label( $key ) {
	$labels = array(
		'fr_FR' => array(
			'grates'        => 'Grilles',
			'capacity_kg'   => 'Chargement (kg)',
			'dimensions_cm' => 'Dimensions L × P × H (cm)',
			'voltage_v'     => 'Tension (V)',
		),
		'sv_SE' => array(
			'grates'        => 'Galler',
			'capacity_kg'   => 'Kapacitet (kg)',
			'dimensions_cm' => 'Yttermått B × D × H (cm)',
			'voltage_v'     => 'Spänning (V)',
		),
		'ro_RO' => array(
			'grates'        => 'Grătare',
			'capacity_kg'   => 'Capacitate (kg)',
			'dimensions_cm' => 'Dimensiuni L × A × Î (cm)',
			'voltage_v'     => 'Tensiune (V)',
		),
		'en_US' => array(
			'grates'        => 'Grates',
			'capacity_kg'   => 'Capacity (kg)',
			'dimensions_cm' => 'Dimensions W × D × H (cm)',
			'voltage_v'     => 'Voltage (V)',
		),
	);

	$locale = get_locale();
	if ( ! isset( $labels[ $locale ] ) ) {
		$locale = 'en_US';
	}

	return isset( $labels[ $locale ][ $key ] ) ? $labels[ $locale ][ $key ] : $key;
}
