<?php
/** Approved homepage card order, sourced from real WooCommerce products after Stage 3C. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function sdbyann_home_products() {
	static $products = null;
	if ( null === $products ) {
		$path = get_template_directory() . '/data/home-products.json';
		$decoded = file_exists( $path ) ? json_decode( file_get_contents( $path ), true ) : array();
		$products = array();
		foreach ( is_array( $decoded ) ? $decoded : array() as $fallback ) {
			$number = (int) $fallback['number'];
			$matches = get_posts( array( 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => 1, 'fields' => 'ids', 'meta_key' => '_sdbyann_catalogue_number', 'meta_value' => $number ) );
			$woo = $matches && function_exists( 'wc_get_product' ) ? wc_get_product( $matches[0] ) : null;
			$image_ids = $woo ? (array) get_post_meta( $woo->get_id(), '_sdbyann_catalogue_image_ids', true ) : array();
			if ( $woo && count( $image_ids ) === 5 ) {
				$products[] = array(
					'number' => $number,
					'name' => $woo->get_name(),
					'type' => get_post_meta( $woo->get_id(), '_sdbyann_catalogue_type', true ),
					'colours' => (array) get_post_meta( $woo->get_id(), '_sdbyann_confirmed_colours', true ),
					'price' => (int) $woo->get_variation_regular_price( 'min' ),
					'primary_url' => wp_get_attachment_url( $image_ids[1] ),
					'model_url' => wp_get_attachment_url( $image_ids[4] ),
					'url' => get_permalink( $woo->get_id() ),
				);
			} else {
				$fallback['primary_url'] = sdbyann_home_image_url( $fallback['primary'] );
				$fallback['model_url'] = sdbyann_home_image_url( $fallback['model'] );
				$fallback['url'] = sdbyann_shop_url();
				$products[] = $fallback;
			}
		}
	}
	return $products;
}

function sdbyann_home_image_url( $relative ) {
	return get_template_directory_uri() . '/assets/images/home/' . ltrim( $relative, '/' );
}

function sdbyann_home_price( $amount ) {
	return '₦' . number_format( (int) $amount );
}

function sdbyann_home_colour( $name ) {
	$colours = array(
		'brown' => '#5d3628', 'white' => '#f7f5ef', 'blue' => '#5d8fc5', 'sky blue' => '#88b9e8',
		'red' => '#a62635', 'black' => '#161616', 'beige' => '#d3b995', 'green' => '#477246',
		'off-white' => '#ede9db', 'burnt orange' => '#b75f30', 'onion' => '#b56b85',
		'beige/brown' => '#96725b', 'blue/navy stripe' => '#182b4f', 'margenta' => '#8b286f',
		'navy blue' => '#1a2948', 'burgundy' => '#68253a', 'ivory' => '#f0eadb',
		'pink' => '#e7a3bb', 'black/white polkadot' => '#333', 'wine' => '#72253f',
	);
	return $colours[ strtolower( $name ) ] ?? '#999';
}

function sdbyann_home_cards( $numbers ) {
	foreach ( sdbyann_home_products() as $product ) {
		if ( in_array( (int) $product['number'], $numbers, true ) ) {
			get_template_part( 'template-parts/home-product-card', null, array( 'product' => $product ) );
		}
	}
}
