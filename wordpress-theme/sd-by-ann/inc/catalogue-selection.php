<?php
/** Stage 3C: record the approved colour choice without size × colour variations. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function sdbyann_catalogue_colours( $product_id ) {
	if ( '1' !== get_post_meta( $product_id, '_sdbyann_catalogue_product', true ) ) { return array(); }
	$terms = get_the_terms( $product_id, 'pa_colour' );
	if ( ! is_array( $terms ) ) { return array(); }
	$order = array_map( 'sanitize_title', (array) get_post_meta( $product_id, '_sdbyann_confirmed_colours', true ) );
	usort( $terms, function ( $a, $b ) use ( $order ) { return array_search( $a->slug, $order, true ) <=> array_search( $b->slug, $order, true ); } );
	return $terms;
}

function sdbyann_catalogue_selected_colour( $product_id ) {
	$terms = sdbyann_catalogue_colours( $product_id );
	if ( ! $terms ) { return null; }
	$submitted = isset( $_POST['sdbyann_colour'] ) && is_string( $_POST['sdbyann_colour'] ) ? sanitize_title( wp_unslash( $_POST['sdbyann_colour'] ) ) : '';
	if ( ! $submitted && 1 === count( $terms ) ) { return reset( $terms ); }
	foreach ( $terms as $term ) { if ( $term->slug === $submitted ) { return $term; } }
	return null;
}

function sdbyann_catalogue_colour_control() {
	global $product;
	if ( ! $product || ! $product->is_type( 'variable' ) ) { return; }
	$terms = sdbyann_catalogue_colours( $product->get_id() );
	if ( ! $terms ) { return; }
	echo '<p class="sdbyann-colour-choice"><label for="sdbyann-colour">' . esc_html__( 'Colour', 'sd-by-ann' ) . '</label> ';
	echo '<select id="sdbyann-colour" name="sdbyann_colour" required>';
	if ( count( $terms ) > 1 ) { echo '<option value="">' . esc_html__( 'Choose a colour', 'sd-by-ann' ) . '</option>'; }
	foreach ( $terms as $term ) { echo '<option value="' . esc_attr( $term->slug ) . '">' . esc_html( $term->name ) . '</option>'; }
	echo '</select></p>';
}
add_action( 'woocommerce_before_variations_form', 'sdbyann_catalogue_colour_control' );

function sdbyann_catalogue_validate_colour( $passed, $product_id ) {
	if ( ! sdbyann_catalogue_colours( $product_id ) ) { return $passed; }
	if ( ! sdbyann_catalogue_selected_colour( $product_id ) ) {
		wc_add_notice( __( 'Please choose a confirmed colour.', 'sd-by-ann' ), 'error' );
		return false;
	}
	return $passed;
}
add_filter( 'woocommerce_add_to_cart_validation', 'sdbyann_catalogue_validate_colour', 10, 2 );

function sdbyann_catalogue_cart_colour( $data, $product_id ) {
	$term = sdbyann_catalogue_selected_colour( $product_id );
	if ( $term ) { $data['sdbyann_colour'] = array( 'slug' => $term->slug, 'label' => $term->name ); }
	return $data;
}
add_filter( 'woocommerce_add_cart_item_data', 'sdbyann_catalogue_cart_colour', 10, 2 );

function sdbyann_catalogue_cart_item_data( $item_data, $cart_item ) {
	if ( ! empty( $cart_item['sdbyann_colour']['label'] ) ) {
		$item_data[] = array( 'key' => __( 'Colour', 'sd-by-ann' ), 'value' => sanitize_text_field( $cart_item['sdbyann_colour']['label'] ) );
	}
	return $item_data;
}
add_filter( 'woocommerce_get_item_data', 'sdbyann_catalogue_cart_item_data', 10, 2 );

function sdbyann_catalogue_order_colour( $item, $cart_item_key, $values ) {
	if ( ! empty( $values['sdbyann_colour']['label'] ) ) {
		$item->add_meta_data( __( 'Colour', 'sd-by-ann' ), sanitize_text_field( $values['sdbyann_colour']['label'] ), true );
	}
}
add_action( 'woocommerce_checkout_create_order_line_item', 'sdbyann_catalogue_order_colour', 10, 3 );
