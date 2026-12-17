<?php
/** Stage 3E: WooCommerce product data in the approved editorial composition. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
global $product;
if ( ! have_posts() ) { return; }
the_post();
$product = wc_get_product( get_the_ID() );
if ( ! $product ) { return; }
$name = $product->get_name();
$id = $product->get_id();
$images = array_merge( array( $product->get_image_id() ), $product->get_gallery_image_ids() );
$roles = array( 'Isolated product', 'Catalogue flat lay', 'Detail close-up', 'Colour gallery', 'Model view' );
$classes = array( 'catalogue', 'catalogue', 'detail', 'colours', 'editorial' );
$colours = (array) get_post_meta( $id, '_sdbyann_confirmed_colours', true );
$components = (array) get_post_meta( $id, '_sdbyann_included_components', true );
$number = (int) get_post_meta( $id, '_sdbyann_catalogue_number', true );
$paired = 15 === $number ? 16 : ( 16 === $number ? 15 : 0 );
$paired_product = $paired ? get_posts( array( 'post_type' => 'product', 'posts_per_page' => 1, 'meta_key' => '_sdbyann_catalogue_number', 'meta_value' => $paired, 'fields' => 'ids' ) ) : array();
$sizes = $product->get_variation_attributes()['pa_size'] ?? array();
$reviews_enabled = comments_open( $id ) && 'yes' === get_option( 'woocommerce_enable_reviews', 'yes' );
?>
<main id="main" class="sd-product"><div class="container product-detail">
  <nav class="product-breadcrumb" aria-label="Breadcrumb"><a href="<?php echo esc_url( sdbyann_shop_url() ); ?>">Shop</a><span aria-hidden="true">/</span><span aria-current="page"><?php echo esc_html( $name ); ?></span></nav>
  <?php wc_print_notices(); ?>
  <div class="gallery" aria-label="<?php echo esc_attr( $name ); ?> gallery">
    <div class="main-image main-image--catalogue" data-main-frame>
      <?php echo wp_get_attachment_image( $images[0], 'full', false, array( 'data-main-image' => '', 'alt' => $name . ', isolated product', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
      <div class="gallery-nav"><button type="button" data-prev aria-label="Previous image">←</button><button type="button" data-next aria-label="Next image">→</button></div>
    </div>
    <div class="thumbnails" aria-label="Product images">
      <?php foreach ( $images as $index => $image_id ) : ?>
        <button type="button" class="thumb thumb--<?php echo esc_attr( $classes[ $index ] ?? 'catalogue' ); ?><?php echo 0 === $index ? ' active' : ''; ?>" data-thumb="<?php echo esc_attr( (string) $index ); ?>" data-src="<?php echo esc_url( wp_get_attachment_image_url( $image_id, 'full' ) ); ?>" data-srcset="<?php echo esc_attr( wp_get_attachment_image_srcset( $image_id, 'full' ) ?: '' ); ?>" data-sizes="<?php echo esc_attr( wp_get_attachment_image_sizes( $image_id, 'full' ) ?: '' ); ?>" data-alt="<?php echo esc_attr( $name . ', ' . strtolower( $roles[ $index ] ?? 'product image' ) ); ?>" data-role="<?php echo esc_attr( $classes[ $index ] ?? 'catalogue' ); ?>" aria-label="<?php echo esc_attr( 'View ' . strtolower( $roles[ $index ] ?? 'product' ) . ' image' ); ?>" aria-pressed="<?php echo 0 === $index ? 'true' : 'false'; ?>"><?php echo wp_get_attachment_image( $image_id, 'thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) ); ?></button>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="product-info">
    <h1><?php echo esc_html( $name ); ?></h1>
    <p class="price" data-product-price><?php echo wp_kses_post( sdbyann_product_price_html( $product ) ); ?></p>
    <?php if ( $paired_product ) : ?><p class="product-relationship"><a href="<?php echo esc_url( get_permalink( $paired_product[0] ) ); ?>">View the <?php echo esc_html( 15 === $number ? 'White Cotton Shirt' : 'Wine Color Pinafore' ); ?> separately</a></p><?php endif; ?>
    <?php if ( $product->is_type( 'variable' ) ) : ?>
      <?php woocommerce_variable_add_to_cart(); ?>
    <?php else : ?><?php woocommerce_template_single_add_to_cart(); ?><?php endif; ?>
    <div class="product-facts product-accordions">
      <section class="product-accordion"><h2><button type="button" class="product-accordion__toggle" aria-expanded="true" aria-controls="product-panel-description" data-accordion-toggle><span>Description</span><span class="product-accordion__chevron" aria-hidden="true"></span></button></h2><div class="product-accordion__panel" id="product-panel-description"><p class="product-facts__lead"><?php echo wp_kses_post( $product->get_short_description() ); ?></p><?php echo wp_kses_post( $product->get_description() ); ?></div></section>
      <section class="product-accordion"><h2><button type="button" class="product-accordion__toggle" aria-expanded="false" aria-controls="product-panel-details" data-accordion-toggle><span>Product Details</span><span class="product-accordion__chevron" aria-hidden="true"></span></button></h2><div class="product-accordion__panel" id="product-panel-details" hidden>
        <?php if ( $components ) : ?><p><strong>Included:</strong> <?php echo esc_html( implode( ' and ', $components ) ); ?>.</p><?php endif; ?>
        <p><strong>Available colours:</strong> <?php echo esc_html( implode( ', ', $colours ) ); ?>.</p>
        <p><strong>Available sizes:</strong> <?php echo esc_html( implode( ', ', $sizes ) ); ?>.</p>
        <?php if ( 0 === strpos( (string) get_post_meta( $id, '_sdbyann_surcharge_status', true ), 'confirmed-' ) ) : ?><p><strong>Size pricing:</strong><br><?php echo esc_html( 'Sizes 6–14: ' ); ?><?php echo wp_kses_post( wc_price( (float) $product->get_variation_price( 'min' ), array( 'decimals' => 0 ) ) ); ?><br><?php echo esc_html( 'Sizes 16, 18 and 20: ' ); ?><?php echo wp_kses_post( wc_price( (float) $product->get_variation_price( 'max' ), array( 'decimals' => 0 ) ) ); ?></p><?php endif; ?>
      </div></section>
      <section class="product-accordion"><h2><button type="button" class="product-accordion__toggle" aria-expanded="false" aria-controls="product-panel-reviews" data-accordion-toggle><span>Reviews (<?php echo esc_html( (string) $product->get_review_count() ); ?>)</span><span class="product-accordion__chevron" aria-hidden="true"></span></button></h2><div class="product-accordion__panel product-reviews" id="product-panel-reviews" hidden><?php if ( $reviews_enabled ) { comments_template(); } else { echo '<p>Reviews are currently unavailable.</p>'; } ?></div></section>
    </div>
  </div>
  <section class="product-related" aria-labelledby="related-title"><div class="section-head"><h2 id="related-title">You may also like</h2></div><div class="product-grid">
    <?php foreach ( sdbyann_product_related_rows( $product ) as $row ) { get_template_part( 'template-parts/shop-product-card', null, array( 'row' => $row ) ); } ?>
  </div></section>
</div></main>
