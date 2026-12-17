<?php
/** SD By Ann theme foundation. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
require_once get_template_directory() . '/inc/home.php';
require_once get_template_directory() . '/inc/catalogue-selection.php';
require_once get_template_directory() . '/inc/shop.php';
require_once get_template_directory() . '/inc/product.php';
require_once get_template_directory() . '/inc/contact.php';

function sdbyann_setup() {
	load_theme_textdomain( 'sd-by-ann', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'width' => 212, 'height' => 136, 'flex-width' => true, 'flex-height' => true, 'unlink-homepage-logo' => false ) );
	add_theme_support( 'woocommerce' );
	register_nav_menus( array(
		'primary' => __( 'Primary Navigation', 'sd-by-ann' ),
		'footer_explore' => __( 'Footer Explore', 'sd-by-ann' ),
		'footer_care' => __( 'Footer Customer Care', 'sd-by-ann' ),
	) );
}
add_action( 'after_setup_theme', 'sdbyann_setup' );

function sdbyann_asset_version( $relative ) {
	$path = get_template_directory() . '/' . ltrim( $relative, '/' );
	return file_exists( $path ) ? (string) filemtime( $path ) : wp_get_theme()->get( 'Version' );
}
function sdbyann_assets() {
	wp_enqueue_style( 'sdbyann-style', get_stylesheet_uri(), array(), sdbyann_asset_version( 'style.css' ) );
	wp_enqueue_style( 'sdbyann-shell', get_template_directory_uri() . '/assets/css/shell.css', array( 'sdbyann-style' ), sdbyann_asset_version( 'assets/css/shell.css' ) );
	wp_enqueue_script( 'sdbyann-shell', get_template_directory_uri() . '/assets/js/shell.js', array(), sdbyann_asset_version( 'assets/js/shell.js' ), true );
	if ( is_page() && ( ! function_exists( 'is_cart' ) || ! is_cart() ) && ( ! function_exists( 'is_checkout' ) || ! is_checkout() ) ) {
		wp_enqueue_style( 'sdbyann-pages', get_template_directory_uri() . '/assets/css/pages.css', array( 'sdbyann-shell' ), sdbyann_asset_version( 'assets/css/pages.css' ) );
	}
	if ( is_page( array( 'our-story', 'contact' ) ) ) {
		wp_enqueue_style( 'sdbyann-supporting', get_template_directory_uri() . '/assets/css/supporting.css', array( 'sdbyann-pages' ), sdbyann_asset_version( 'assets/css/supporting.css' ) );
	}
	if ( is_page( 'contact' ) ) {
		wp_enqueue_script( 'sdbyann-supporting', get_template_directory_uri() . '/assets/js/supporting.js', array(), sdbyann_asset_version( 'assets/js/supporting.js' ), true );
	}
	if ( is_front_page() ) {
		wp_enqueue_style( 'sdbyann-home', get_template_directory_uri() . '/assets/css/home.css', array( 'sdbyann-shell' ), sdbyann_asset_version( 'assets/css/home.css' ) );
		wp_enqueue_script( 'sdbyann-home', get_template_directory_uri() . '/assets/js/home.js', array(), sdbyann_asset_version( 'assets/js/home.js' ), true );
	}
	if ( function_exists( 'is_shop' ) && is_shop() ) {
		wp_enqueue_style( 'sdbyann-shop', get_template_directory_uri() . '/assets/css/shop.css', array( 'sdbyann-shell' ), sdbyann_asset_version( 'assets/css/shop.css' ) );
		wp_enqueue_script( 'sdbyann-shop', get_template_directory_uri() . '/assets/js/shop.js', array(), sdbyann_asset_version( 'assets/js/shop.js' ), true );
	}
	if ( function_exists( 'is_product' ) && is_product() ) {
		wp_enqueue_style( 'sdbyann-product', get_template_directory_uri() . '/assets/css/product.css', array( 'sdbyann-shell' ), sdbyann_asset_version( 'assets/css/product.css' ) );
		wp_enqueue_script( 'wc-add-to-cart-variation' );
		wp_enqueue_script( 'sdbyann-product', get_template_directory_uri() . '/assets/js/product.js', array( 'jquery', 'wc-add-to-cart-variation' ), sdbyann_asset_version( 'assets/js/product.js' ), true );
		$colour_map = array();
		foreach ( (array) get_post_meta( get_queried_object_id(), '_sdbyann_confirmed_colours', true ) as $colour ) {
			$colour_map[ strtolower( $colour ) ] = sdbyann_home_colour( $colour );
		}
		wp_add_inline_script( 'sdbyann-product', 'window.sdbyannColourMap = ' . wp_json_encode( $colour_map ) . ';', 'before' );
		if ( 0 === strpos( (string) get_post_meta( get_queried_object_id(), '_sdbyann_surcharge_status', true ), 'confirmed-' ) ) {
			$current_product = wc_get_product( get_queried_object_id() );
			if ( $current_product ) { wp_add_inline_script( 'sdbyann-product', 'window.sdbyannBasePrice = ' . wp_json_encode( (float) $current_product->get_variation_price( 'min' ) ) . ';', 'before' ); }
		}
	}
	if ( function_exists( 'is_cart' ) && is_cart() ) {
		wp_enqueue_style( 'sdbyann-cart', get_template_directory_uri() . '/assets/css/cart.css', array( 'sdbyann-shell' ), sdbyann_asset_version( 'assets/css/cart.css' ) );
		if ( wp_script_is( 'wc-blocks-data-store', 'registered' ) ) {
			wp_enqueue_script( 'sdbyann-cart', get_template_directory_uri() . '/assets/js/cart.js', array( 'wp-data', 'wc-blocks-data-store' ), sdbyann_asset_version( 'assets/js/cart.js' ), true );
		}
	}
	if ( function_exists( 'is_checkout' ) && is_checkout() && ! is_order_received_page() ) {
		wp_enqueue_style( 'sdbyann-checkout', get_template_directory_uri() . '/assets/css/checkout.css', array( 'sdbyann-shell' ), sdbyann_asset_version( 'assets/css/checkout.css' ) );
	}
	if ( function_exists( 'WC' ) && function_exists( 'is_cart' ) && ( is_cart() || is_checkout() ) && wp_script_is( 'wc-blocks-data-store', 'registered' ) ) {
		wp_enqueue_script( 'sdbyann-block-cart-count', get_template_directory_uri() . '/assets/js/block-cart-count.js', array( 'wp-data', 'wc-blocks-data-store' ), sdbyann_asset_version( 'assets/js/block-cart-count.js' ), true );
	}
	wp_enqueue_style( 'sdbyann-motion', get_template_directory_uri() . '/assets/css/motion.css', array( 'sdbyann-shell' ), sdbyann_asset_version( 'assets/css/motion.css' ) );
	wp_enqueue_script( 'sdbyann-motion', get_template_directory_uri() . '/assets/js/motion.js', array(), sdbyann_asset_version( 'assets/js/motion.js' ), true );
}
add_action( 'wp_enqueue_scripts', 'sdbyann_assets' );

/** Links remain functional before editors create the corresponding pages or menus. */
function sdbyann_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}
function sdbyann_shop_url() {
	return function_exists( 'wc_get_page_id' ) && wc_get_page_id( 'shop' ) > 0 ? get_permalink( wc_get_page_id( 'shop' ) ) : sdbyann_page_url( 'shop' );
}
function sdbyann_collections_url() {
	return add_query_arg( 'style', 'Dress/Gown', sdbyann_shop_url() );
}
/** Preserve old Collections bookmarks while keeping genuine missing routes on the 404 page. */
function sdbyann_redirect_legacy_collections() {
	if ( ! is_404() ) { return; }
	global $wp;
	if ( 'collections' === trim( (string) $wp->request, '/' ) ) {
		wp_safe_redirect( sdbyann_collections_url(), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'sdbyann_redirect_legacy_collections' );
/** Highlight Collections, rather than Shop, for the approved filtered Shop entry. */
function sdbyann_collections_menu_state( $items, $args ) {
	if ( ! in_array( $args->theme_location ?? '', array( 'primary', 'footer_explore' ), true ) || ! function_exists( 'is_shop' ) || ! is_shop() ) { return $items; }
	$style = isset( $_GET['style'] ) ? sanitize_text_field( wp_unslash( $_GET['style'] ) ) : '';
	if ( 'Dress/Gown' !== $style ) { return $items; }
	foreach ( $items as $item ) {
		if ( 'Collections' === trim( $item->title ) ) {
			$item->current = true;
			if ( ! in_array( 'current-menu-item', $item->classes, true ) ) { $item->classes[] = 'current-menu-item'; }
		} elseif ( 'Shop' === trim( $item->title ) ) {
			$item->current = false;
			$item->classes = array_diff( $item->classes, array( 'current-menu-item', 'current_page_item' ) );
		}
	}
	return $items;
}
add_filter( 'wp_nav_menu_objects', 'sdbyann_collections_menu_state', 10, 2 );
function sdbyann_cart_url() {
	return function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : sdbyann_page_url( 'cart' );
}
function sdbyann_cart_count() {
	return function_exists( 'WC' ) && WC() && WC()->cart ? (int) WC()->cart->get_cart_contents_count() : 0;
}
function sdbyann_cart_badge() {
	return '<span class="badge" data-cart-count>' . esc_html( (string) sdbyann_cart_count() ) . '</span>';
}
function sdbyann_cart_fragment( $fragments ) {
	$fragments['[data-cart-count]'] = sdbyann_cart_badge();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'sdbyann_cart_fragment' );

function sdbyann_logo() {
	if ( has_custom_logo() ) {
		$logo_id = get_theme_mod( 'custom_logo' );
		return wp_get_attachment_image( $logo_id, 'full', false, array( 'alt' => __( 'Serenity Design by Ann', 'sd-by-ann' ) ) );
	}
	return '<img src="' . esc_url( get_template_directory_uri() . '/assets/images/sd-by-ann-logo-transparent.png' ) . '" alt="' . esc_attr__( 'Serenity Design by Ann', 'sd-by-ann' ) . '" width="106" height="68">';
}
function sdbyann_icon( $name ) {
	$paths = array(
		'menu' => '<path d="M3 7h18M3 12h18M3 17h18"/>',
		'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
		'bag' => '<path d="M5 8h14l-1 13H6L5 8Z"/><path d="M9 9V6a3 3 0 0 1 6 0v3"/>',
		'close' => '<path d="m5 5 14 14M19 5 5 19"/>',
		'account' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-5 3-7 8-7s8 2 8 7"/>',
		'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/>',
		'tiktok' => '<path d="M14 3v11.2a4.2 4.2 0 1 1-3.7-4.17V7.7A6.5 6.5 0 1 0 16.3 14V9.2a7.5 7.5 0 0 0 4.1 1.2V7.9A5.2 5.2 0 0 1 16.3 3Z"/>',
		'youtube' => '<rect x="2.5" y="5" width="19" height="14" rx="4"/><path d="m10 9 5 3-5 3Z"/>',
		'facebook' => '<path d="M14.5 21v-8h3l.5-3.5h-3.5V7.4c0-1 .3-1.7 1.8-1.7H18V2.5c-.5-.1-1.8-.2-2.7-.2-2.8 0-4.5 1.6-4.5 4.7v2.5H8V13h2.8v8Z"/>',
	);
	return isset( $paths[ $name ] ) ? '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>' : '';
}
function sdbyann_fallback_items( $location ) {
	$items = array(
		'Home' => home_url( '/' ),
		'Shop' => sdbyann_shop_url(),
		'Collections' => sdbyann_collections_url(),
		'Our Story' => sdbyann_page_url( 'our-story' ),
		'Contact' => sdbyann_page_url( 'contact' ),
	);
	if ( 'footer_explore' === $location ) { $items['Cart'] = sdbyann_cart_url(); }
	if ( 'footer_care' === $location ) { $items = array( 'Shop All' => sdbyann_shop_url(), 'Shopping Bag' => sdbyann_cart_url(), 'My Account' => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : sdbyann_page_url( 'my-account' ) ); }
	foreach ( $items as $label => $url ) {
		echo '<a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
	}
}
function sdbyann_menu( $location ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu( array( 'theme_location' => $location, 'container' => false, 'menu_class' => 'menu-list', 'items_wrap' => '<ul class="%2$s">%3$s</ul>', 'depth' => 1 ) );
	} else {
		sdbyann_fallback_items( $location );
	}
}
