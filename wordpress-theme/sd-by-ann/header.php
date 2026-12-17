<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'sd-by-ann' ); ?></a>
<div class="utility"><?php esc_html_e( 'Made with intention · Sizes 6–20 · Nigerian design', 'sd-by-ann' ); ?></div>
<header class="site-header">
  <div class="container nav">
    <button class="icon-button menu-toggle" type="button" data-open="nav" aria-controls="mobile-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Open menu', 'sd-by-ann' ); ?>"><?php echo sdbyann_icon( 'menu' ); ?></button>
    <div class="nav__start">
      <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'SD By Ann home', 'sd-by-ann' ); ?>"><?php echo sdbyann_logo(); ?></a>
      <nav class="nav__links" aria-label="<?php esc_attr_e( 'Primary navigation', 'sd-by-ann' ); ?>"><?php sdbyann_menu( 'primary' ); ?></nav>
    </div>
    <div class="nav__actions">
      <button class="icon-button" type="button" data-open="search" aria-controls="site-search" aria-expanded="false" aria-label="<?php esc_attr_e( 'Search', 'sd-by-ann' ); ?>"><?php echo sdbyann_icon( 'search' ); ?><span class="nav-label"><?php esc_html_e( 'Search', 'sd-by-ann' ); ?></span></button>
      <a class="icon-button" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : sdbyann_page_url( 'my-account' ) ); ?>" aria-label="<?php esc_attr_e( 'My Account', 'sd-by-ann' ); ?>"><?php echo sdbyann_icon( 'account' ); ?></a>
      <a class="icon-button bag-link" href="<?php echo esc_url( sdbyann_cart_url() ); ?>" aria-label="<?php esc_attr_e( 'Shopping bag', 'sd-by-ann' ); ?>"><?php echo sdbyann_icon( 'bag' ); ?><?php echo sdbyann_cart_badge(); ?></a>
    </div>
  </div>
</header>
<div class="overlay" data-overlay hidden></div>
<aside class="panel mobile-nav" id="mobile-nav" aria-label="<?php esc_attr_e( 'Mobile navigation', 'sd-by-ann' ); ?>" aria-hidden="true" inert>
  <div class="panel__head"><span class="eyebrow"><?php esc_html_e( 'Menu', 'sd-by-ann' ); ?></span><button class="icon-button" type="button" data-close aria-label="<?php esc_attr_e( 'Close menu', 'sd-by-ann' ); ?>"><?php echo sdbyann_icon( 'close' ); ?></button></div>
  <div class="panel__body"><nav aria-label="<?php esc_attr_e( 'Mobile primary navigation', 'sd-by-ann' ); ?>"><?php sdbyann_menu( 'primary' ); ?><a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : sdbyann_page_url( 'my-account' ) ); ?>"><?php esc_html_e( 'My Account', 'sd-by-ann' ); ?></a><a class="mobile-bag-link" href="<?php echo esc_url( sdbyann_cart_url() ); ?>"><?php esc_html_e( 'Shopping bag', 'sd-by-ann' ); ?></a></nav></div>
</aside>
<section class="panel search-modal" id="site-search" aria-label="<?php esc_attr_e( 'Site search', 'sd-by-ann' ); ?>" aria-hidden="true" inert>
  <div class="panel__head"><span class="eyebrow"><?php esc_html_e( 'Search the collection', 'sd-by-ann' ); ?></span><button class="icon-button" type="button" data-close aria-label="<?php esc_attr_e( 'Close search', 'sd-by-ann' ); ?>"><?php echo sdbyann_icon( 'close' ); ?></button></div>
  <div class="search-shell"><form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>"><label for="sdbyann-search" class="sr-only"><?php esc_html_e( 'Search', 'sd-by-ann' ); ?></label><input id="sdbyann-search" type="search" name="s" placeholder="<?php esc_attr_e( 'Search the collection…', 'sd-by-ann' ); ?>" required><button class="button" type="submit"><?php esc_html_e( 'Search', 'sd-by-ann' ); ?></button></form></div>
</section>
