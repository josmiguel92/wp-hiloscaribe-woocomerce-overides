<?php
/*
Plugin Name: Hilos Caribe WooCommerce Overrides
Description: Plugin simple para hacer override de algunos settings y filtros de WooCommerce
Version: 1.0
Author: Josue Aguilar
*/

// Quitar campos innecesarios del checkout
add_filter('woocommerce_checkout_fields', function($fields) {
	unset($fields['billing']['billing_company']);
	unset($fields['billing']['billing_address_1']);
	unset($fields['billing']['billing_address_2']);
    unset( $fields[ 'billing' ][ 'billing_city' ] );
	unset($fields['billing']['billing_state']);
	unset($fields['billing']['billing_postcode']);

    // shipping fields
	unset($fields['shipping']['shipping_postcode']);
	unset($fields['shipping']['shipping_company']);
	unset($fields['shipping']['shipping_address_2']);

	return $fields;
});

// Deshabilitar validación de código postal, teléfono y estado
add_filter('woocommerce_default_address_fields', function($fields) {
	unset( $fields[ 'state' ][ 'validate' ] );
	unset( $fields[ 'postcode' ][ 'validate' ] );
	return $fields;
});
