<?php
/** The real WooCommerce Checkout Block in the approved Checkout composition. */
get_header();
?>
<main id="main" class="sd-checkout-page">
  <header class="sd-checkout-hero"><div class="container">
    <p class="eyebrow">Your details</p>
    <h1>Checkout</h1>
    <p>Review your selection and enter the details needed for your order.</p>
  </div></header>
  <section class="sd-checkout-section"><div class="container">
    <?php while ( have_posts() ) : the_post(); ?>
      <article <?php post_class( 'sd-checkout-content' ); ?>><?php the_content(); ?></article>
    <?php endwhile; ?>
  </div></section>
</main>
<?php get_footer(); ?>
