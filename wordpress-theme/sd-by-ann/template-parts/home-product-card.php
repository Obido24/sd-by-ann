<?php
/** Approved visual card, with real WooCommerce identity and data when available. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$product = $args['product'] ?? array();
if ( ! $product ) { return; }
?>
<article class="product-card" data-name="<?php echo esc_attr( strtolower( $product['name'] ) ); ?>" data-type="<?php echo esc_attr( $product['type'] ); ?>" data-colours="<?php echo esc_attr( implode( '|', $product['colours'] ) ); ?>">
  <a href="<?php echo esc_url( $product['url'] ); ?>" aria-label="<?php echo esc_attr( sprintf( '%s. Available colours: %s', $product['name'], implode( ', ', $product['colours'] ) ) ); ?>">
    <div class="product-card__media">
      <img loading="lazy" class="product-image--catalogue" src="<?php echo esc_url( $product['primary_url'] ); ?>" alt="<?php echo esc_attr( $product['name'] . ' flat lay' ); ?>" width="640" height="640">
      <img loading="lazy" class="hover product-image--editorial" src="<?php echo esc_url( $product['model_url'] ); ?>" alt="" aria-hidden="true" width="640" height="640">
    </div>
    <div class="product-card__meta">
      <h3><?php echo esc_html( $product['name'] ); ?></h3>
      <p class="product-card__price"><?php echo esc_html( sdbyann_home_price( $product['price'] ) ); ?></p>
      <div class="swatches" role="group" aria-label="Available colours">
        <?php foreach ( $product['colours'] as $colour ) : ?>
          <span class="swatch" role="img" aria-label="<?php echo esc_attr( $colour ); ?>" style="--swatch:<?php echo esc_attr( sdbyann_home_colour( $colour ) ); ?>" title="<?php echo esc_attr( $colour ); ?>"></span>
        <?php endforeach; ?>
      </div>
    </div>
  </a>
</article>
