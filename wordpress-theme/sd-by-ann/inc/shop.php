<?php
/** WooCommerce-backed Shop archive state. No parallel catalogue data. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function sdbyann_shop_request_values( $key ) {
	$value = isset( $_GET[ $key ] ) ? wp_unslash( $_GET[ $key ] ) : array();
	if ( ! is_array( $value ) ) { $value = array( $value ); }
	return array_values( array_filter( array_map( 'sanitize_text_field', array_filter( $value, 'is_scalar' ) ), 'strlen' ) );
}

function sdbyann_shop_state() {
	$rows = array();
	$types = array();
	$colours = array();
	if ( function_exists( 'wc_get_products' ) ) {
		$products = wc_get_products( array( 'status' => 'publish', 'limit' => -1, 'return' => 'objects' ) );
		foreach ( $products as $product ) {
			$id = $product->get_id();
			if ( '1' !== get_post_meta( $id, '_sdbyann_catalogue_product', true ) ) { continue; }
			$number = (int) get_post_meta( $id, '_sdbyann_catalogue_number', true );
			$type = (string) get_post_meta( $id, '_sdbyann_catalogue_type', true );
			$approved_colours = (array) get_post_meta( $id, '_sdbyann_confirmed_colours', true );
			$image_ids = (array) get_post_meta( $id, '_sdbyann_catalogue_image_ids', true );
			$min = $product->is_type( 'variable' ) ? (float) $product->get_variation_regular_price( 'min' ) : (float) $product->get_regular_price();
			$max = $product->is_type( 'variable' ) ? (float) $product->get_variation_regular_price( 'max' ) : $min;
			if ( ! $number || ! $type || count( $image_ids ) !== 5 ) { continue; }
			$rows[] = array(
				'product' => $product, 'number' => $number, 'type' => $type,
				'colours' => $approved_colours, 'image_ids' => $image_ids,
				'min' => $min, 'max' => $max,
			);
		}
	}
	usort( $rows, function ( $a, $b ) { return $a['number'] <=> $b['number']; } );
	foreach ( $rows as $row ) {
		$types[ $row['type'] ] = $row['type'];
		foreach ( $row['colours'] as $colour ) { $colours[ $colour ] = $colour; }
	}
	$types = array_values( $types );
	$colours = array_values( $colours );
	natcasesort( $colours );
	$colours = array_values( $colours );
	$selected_types = array_values( array_intersect( sdbyann_shop_request_values( 'style' ), $types ) );
	$selected_colours = array_values( array_intersect( sdbyann_shop_request_values( 'colour' ), $colours ) );
	$price = isset( $_GET['price'] ) && is_scalar( $_GET['price'] ) ? sanitize_key( wp_unslash( $_GET['price'] ) ) : 'all';
	if ( ! in_array( $price, array( 'all', 'under45', '45to55', 'over55' ), true ) ) { $price = 'all'; }
	$sort = isset( $_GET['sort'] ) && is_scalar( $_GET['sort'] ) ? sanitize_key( wp_unslash( $_GET['sort'] ) ) : 'featured';
	if ( ! in_array( $sort, array( 'featured', 'low', 'high', 'name' ), true ) ) { $sort = 'featured'; }
	$search = isset( $_GET['q'] ) && is_scalar( $_GET['q'] ) ? trim( sanitize_text_field( wp_unslash( $_GET['q'] ) ) ) : '';
	$exact_name = false;
	foreach ( $rows as $row ) { if ( $search !== '' && 0 === strcasecmp( $row['product']->get_name(), $search ) ) { $exact_name = true; break; } }
	$rows = array_values( array_filter( $rows, function ( $row ) use ( $selected_types, $selected_colours, $price, $search, $exact_name ) {
		if ( $search !== '' && ( $exact_name ? 0 !== strcasecmp( $row['product']->get_name(), $search ) : false === stripos( $row['product']->get_name(), $search ) ) ) { return false; }
		if ( $selected_types && ! in_array( $row['type'], $selected_types, true ) ) { return false; }
		if ( $selected_colours && ! array_intersect( $selected_colours, $row['colours'] ) ) { return false; }
		$base = $row['min'];
		if ( 'under45' === $price && $base >= 45000 ) { return false; }
		if ( '45to55' === $price && ( $base < 45000 || $base > 55000 ) ) { return false; }
		if ( 'over55' === $price && $base <= 55000 ) { return false; }
		return true;
	} ) );
	if ( 'featured' !== $sort ) {
		usort( $rows, function ( $a, $b ) use ( $sort ) {
			if ( 'name' === $sort ) { $compare = strcasecmp( $a['product']->get_name(), $b['product']->get_name() ); }
			else { $compare = $a['min'] <=> $b['min']; if ( 'high' === $sort ) { $compare *= -1; } }
			return $compare ?: ( $a['number'] <=> $b['number'] );
		} );
	}
	return compact( 'rows', 'types', 'colours', 'selected_types', 'selected_colours', 'price', 'sort', 'search' );
}
