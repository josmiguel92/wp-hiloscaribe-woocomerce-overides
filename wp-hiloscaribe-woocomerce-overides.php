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



add_filter( 'woocommerce_order_number', 'prefijo_personalizado_orden_segun_pasarela', 1, 2 );
function prefijo_personalizado_orden_segun_pasarela( $order_id, $order ) {
    // Obtiene el ID de la pasarela de pago
    $payment_gateway_id = $order->get_payment_method();

    // Define tus prefijos aquí
    $prefijo = '';
    if ( 'psigate' == $payment_gateway_id ) {
        $prefijo = 'TAXHL-';
    } elseif ( 'tropipay' == $payment_gateway_id ) {
        $prefijo = 'TTP-HILOS-';
    }
    elseif (str_contains($payment_gateway_id, 'paguelofacil')) {
        $prefijo = 'PF-HILOS-';
    }

    // Devuelve el nuevo número de orden con el prefijo
    return $prefijo . $order_id;
}

function change_paguelofacil_payment_method_gateway_text( $translation, $text, $domain ) {
	if ( $domain == 'woocommerce-payments' && $text == 'Credit card / debit card' ) {
		$translation = 'This string was changed with code!';
	}
	return $translation;
    
}
add_filter( 'gettext_woocommerce-payments', 'change_paguelofacil_payment_method_gateway_text', 999, 3 );

add_filter( 'woocommerce_gateway_title', 'cxc_change_paguelofacil_payment_gateway_title', 25, 2 );

function cxc_change_paguelofacil_payment_gateway_title( $title, $gateway_id ){

	if(str_contains($gateway_id, 'paguelofacil') ) {
		$title = 'Paguelofacil';
	}

	return $title;
}

add_filter( 'woocommerce_gateway_description', 'cxc_change_paguelofacil_payment_gateway_description', 25, 2 );

function cxc_change_paguelofacil_payment_gateway_description( $description, $gateway_id ) {

	if( str_contains($gateway_id, 'paguelofacil') ) {
		// you can use HTML tags here
		$description = 'Paguelofacil es una plataforma de pagos que te permite pagar con tarjeta de crédito o cuenta bancaria.';
	}

	return $description;
}