<?php
/** The real WooCommerce Cart Block within the approved Shopping Bag composition. */
get_header();
?>
<main id="main" class="sd-cart-page">
  <header class="sd-cart-hero"><div class="container">
    <p class="eyebrow">Your selection</p>
    <h1>Shopping Bag</h1>
    <p>Review the pieces you have chosen.</p>
  </div></header>
  <section class="sd-cart-section"><div class="container">
    <?php while ( have_posts() ) : the_post(); ?>
      <article <?php post_class( 'sd-cart-content' ); ?>>
        <?php the_content(); ?>
        <div class="sd-cart-empty">
          <h2>Your bag is empty.</h2>
          <p>Discover the collection and find something made for you.</p>
          <a class="button" href="<?php echo esc_url( sdbyann_shop_url() ); ?>">Continue Shopping</a>
        </div>
        <a class="sd-cart-continue" href="<?php echo esc_url( sdbyann_shop_url() ); ?>">Continue Shopping</a>
      </article>
    <?php endwhile; ?>
  </div></section>
</main>
<?php get_footer(); ?>
