<?php
/** The approved Stage 1 editorial Our Story composition. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$shop_url = sdbyann_shop_url();
$contact_url = sdbyann_page_url( 'contact' );
?>
<main id="main" class="sd-supporting sd-story">
  <header class="page-hero"><div class="container"><p class="eyebrow">Serenity Design By Ann</p><h1>Our Story</h1><p class="lead">Refined womenswear, shaped with intention.</p></div></header>
  <section class="section"><div class="container story-grid">
    <img src="<?php echo esc_url( sdbyann_home_image_url( 'products/01-cape-dress/web/05-cape-dress-brown-original-model-enhanced.webp' ) ); ?>" alt="Model wearing the SD By Ann Cape Dress" width="960" height="1280">
    <div class="story-copy"><p class="eyebrow">The brand</p><h2>Designed for presence.</h2><p>Serenity Design By Ann is a retail brand and manufacturer of made-to-order womenswear. Its collection moves between dresses, sets and statement pieces, with structure and colour at the centre of the design point of view.</p><p>The sixteen pieces in this collection show the range of that approach: considered silhouettes for work, gathering and occasions that call for presence.</p><a class="button" href="<?php echo esc_url( $shop_url ); ?>">Explore the Collection</a></div>
  </div></section>
  <section class="section section--tint"><div class="container story-detail">
    <div><p class="eyebrow">Our point of view</p><h2>Made to order, made to be worn.</h2><p>Made-to-order is part of SD By Ann's confirmed positioning. Product pages show the currently confirmed colours, sizes and pricing for each piece.</p><p>For questions about a piece or a visit to the shop, connect with the brand directly.</p><a class="text-link" href="<?php echo esc_url( $contact_url ); ?>">Visit or contact SD By Ann</a></div>
    <img loading="lazy" src="<?php echo esc_url( sdbyann_home_image_url( 'products/10-margenta-set/web/05-margenta-set-original-model-enhanced.webp' ) ); ?>" alt="Model wearing the SD By Ann Margenta Set" width="960" height="1280">
  </div></section>
</main>
<?php get_footer(); ?>
