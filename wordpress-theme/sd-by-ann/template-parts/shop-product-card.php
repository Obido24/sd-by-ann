<?php
/** One real WooCommerce catalogue card. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$row = $args['row'] ?? null;
if ( ! $row ) { return; }
$product = $row['product'];
$name = $product->get_name();
$price = sdbyann_home_price( $row['min'] );
if ( $row['max'] > $row['min'] ) { $price .= '–' . sdbyann_home_price( $row['max'] ); }
?>
<article class="product-card" data-product-number="<?php echo esc_attr( (string) $row['number'] ); ?>">
  <a href="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>" aria-label="<?php echo esc_attr( sprintf( 'View %s. Available colours: %s', $name, implode( ', ', $row['colours'] ) ) ); ?>">
    <div class="product-card__media">
      <?php echo wp_get_attachment_image( $row['image_ids'][1], 'full', false, array( 'class' => 'product-image--catalogue', 'alt' => $name . ' flat lay', 'loading' => 'lazy' ) ); ?>
      <?php echo wp_get_attachment_image( $row['image_ids'][4], 'full', false, array( 'class' => 'hover product-image--editorial', 'alt' => '', 'aria-hidden' => 'true', 'loading' => 'lazy' ) ); ?>
    </div>
    <div class="product-card__meta"><h2><?php echo esc_html( $name ); ?></h2><p class="product-card__price"><?php echo esc_html( $price ); ?></p><div class="swatches" role="group" aria-label="Available colours">
      <?php foreach ( $row['colours'] as $colour ) : ?><span class="swatch" role="img" aria-label="<?php echo esc_attr( $colour ); ?>" title="<?php echo esc_attr( $colour ); ?>" style="--swatch:<?php echo esc_attr( sdbyann_home_colour( $colour ) ); ?>"></span><?php endforeach; ?>
    </div></div>
  </a>
</article>
