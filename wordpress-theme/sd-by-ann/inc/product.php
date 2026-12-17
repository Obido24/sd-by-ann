<?php
/** Presentation helpers for the real WooCommerce single product. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function sdbyann_product_related_rows( $current ) {
	$rows = array();
	$number = (int) get_post_meta( $current->get_id(), '_sdbyann_catalogue_number', true );
	$type = (string) get_post_meta( $current->get_id(), '_sdbyann_catalogue_type', true );
	$colours = (array) get_post_meta( $current->get_id(), '_sdbyann_confirmed_colours', true );
	$paired = 15 === $number ? 16 : ( 16 === $number ? 15 : 0 );
	foreach ( wc_get_products( array( 'status' => 'publish', 'limit' => -1 ) ) as $product ) {
		$id = $product->get_id();
		if ( $id === $current->get_id() || '1' !== get_post_meta( $id, '_sdbyann_catalogue_product', true ) ) { continue; }
		$images = (array) get_post_meta( $id, '_sdbyann_catalogue_image_ids', true );
		if ( 5 !== count( $images ) ) { continue; }
		$row_number = (int) get_post_meta( $id, '_sdbyann_catalogue_number', true );
		$row_type = (string) get_post_meta( $id, '_sdbyann_catalogue_type', true );
		$row_colours = (array) get_post_meta( $id, '_sdbyann_confirmed_colours', true );
		$rows[] = array(
			'product' => $product, 'number' => $row_number, 'type' => $row_type,
			'colours' => $row_colours, 'image_ids' => $images,
			'min' => (float) $product->get_variation_price( 'min' ),
			'max' => (float) $product->get_variation_price( 'max' ),
			'score' => ( $type === $row_type ? 2 : 0 ) + ( $paired === $row_number ? 3 : 0 ) + ( array_intersect( $colours, $row_colours ) ? 1 : 0 ),
		);
	}
	usort( $rows, function ( $a, $b ) { return ( $b['score'] <=> $a['score'] ) ?: ( $a['number'] <=> $b['number'] ); } );
	return array_slice( $rows, 0, 4 );
}

function sdbyann_product_price_html( $product ) {
	$min = (float) $product->get_variation_price( 'min' );
	$max = (float) $product->get_variation_price( 'max' );
	return wc_price( $min, array( 'decimals' => 0 ) ) . ( $max > $min ? '–' . wc_price( $max, array( 'decimals' => 0 ) ) : '' );
}

/** Reject malformed posted quantities before WooCommerce normalizes them. */
function sdbyann_product_validate_quantity( $passed, $product_id ) {
	if ( '1' !== get_post_meta( $product_id, '_sdbyann_catalogue_product', true ) ) { return $passed; }
	$raw = isset( $_REQUEST['quantity'] ) && is_scalar( $_REQUEST['quantity'] ) ? trim( (string) wp_unslash( $_REQUEST['quantity'] ) ) : '1';
	if ( ! ctype_digit( $raw ) || (int) $raw < 1 ) {
		wc_add_notice( __( 'Please enter a valid quantity of at least one.', 'sd-by-ann' ), 'error' );
		return false;
	}
	return $passed;
}
add_filter( 'woocommerce_add_to_cart_validation', 'sdbyann_product_validate_quantity', 20, 2 );
