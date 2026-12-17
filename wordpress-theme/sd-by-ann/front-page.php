<?php
/** Approved Stage 1 homepage, rendered through the shared WordPress shell. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$shop_url = sdbyann_shop_url();
$story_url = sdbyann_page_url( 'our-story' );
?>
<main id="main">
  <section class="hero">
    <div class="hero__media"><img src="<?php echo esc_url( sdbyann_home_image_url( 'products/12-pink-cape-dress/web/05-pink-cape-dress-original-model-enhanced.webp' ) ); ?>" alt="SD By Ann pink cape dress" width="960" height="1280" fetchpriority="high"></div>
    <div class="container hero__content">
      <p class="eyebrow">The Serenity Edit</p><h1>Designed for presence.</h1>
      <p>Refined silhouettes, considered details and confident colour for the woman who defines her own occasion.</p>
      <div class="hero__actions"><a class="button button--light" href="<?php echo esc_url( $shop_url ); ?>">Shop the collection</a><a class="button button--outline" href="<?php echo esc_url( $story_url ); ?>">Discover our story</a></div>
    </div>
  </section>
  <section class="section" aria-labelledby="home-collection-title"><div class="container">
    <div class="section-head"><div><p class="eyebrow">New signatures</p><h2 id="home-collection-title">The collection</h2></div><a class="text-link" href="<?php echo esc_url( $shop_url ); ?>">View all 16 pieces</a></div>
    <div class="product-grid" data-featured><?php sdbyann_home_cards( array( 1, 2, 3, 4 ) ); ?></div>
  </div></section>
  <section class="editorial" aria-labelledby="home-poise-title">
    <div class="editorial__image"><img loading="lazy" src="<?php echo esc_url( sdbyann_home_image_url( 'products/10-margenta-set/web/05-margenta-set-original-model-enhanced.webp' ) ); ?>" alt="Margenta Set by SD By Ann" width="960" height="1280"></div>
    <div class="editorial__copy"><p class="eyebrow">Our point of view</p><h2 id="home-poise-title">Poise, cut with intention.</h2><p>SD By Ann brings a measured confidence to everyday dressing. Each piece balances precise structure with graceful movement, created to carry you from the working day to the moments that follow.</p><a class="button button--light" href="<?php echo esc_url( $story_url ); ?>">Meet the brand</a></div>
  </section>
  <section class="section section--tint" aria-labelledby="home-style-title"><div class="container">
    <div class="section-head"><div><p class="eyebrow">Find your expression</p><h2 id="home-style-title">Shop by style</h2></div></div>
    <div class="style-grid">
      <a class="style-card" href="<?php echo esc_url( $shop_url ); ?>"><img loading="lazy" src="<?php echo esc_url( sdbyann_home_image_url( 'products/02-sky-blue-dress/web/05-sky-blue-dress-original-model-enhanced.webp' ) ); ?>" alt="Sky blue dress" width="960" height="1280"><span class="style-card__label">Dresses</span></a>
      <a class="style-card" href="<?php echo esc_url( $shop_url ); ?>"><img loading="lazy" src="<?php echo esc_url( sdbyann_home_image_url( 'products/05-beige-and-brown-set/web/05-beige-and-brown-set-original-model-enhanced.webp' ) ); ?>" alt="Beige and Brown Set" width="960" height="1280"><span class="style-card__label">Sets</span></a>
      <a class="style-card" href="<?php echo esc_url( $shop_url ); ?>"><img loading="lazy" src="<?php echo esc_url( sdbyann_home_image_url( 'products/13-polkadot-cape/web/05-polkadot-cape-original-model-enhanced.webp' ) ); ?>" alt="Polkadot Cape outfit" width="960" height="1280"><span class="style-card__label">Statement capes</span></a>
    </div>
  </div></section>
  <section class="section" aria-labelledby="home-layering-title"><div class="container signature">
    <div class="signature__image"><img loading="lazy" src="<?php echo esc_url( sdbyann_home_image_url( 'products/15-wine-color-pinafore/web/05-wine-color-pinafore-original-model-enhanced.webp' ) ); ?>" alt="Wine Color Pinafore styled with a white shirt" width="960" height="1280"></div>
    <div class="signature__copy"><p class="eyebrow">The signature look</p><h2 id="home-layering-title">Modern layering, considered line.</h2><p class="lead">The Wine Color Pinafore meets the crisp White Cotton Shirt: two separately sold pieces, styled as one assured statement.</p><a class="button" href="<?php echo esc_url( $shop_url ); ?>">Explore the look</a></div>
  </div></section>
  <section class="section section--tint" aria-labelledby="home-curated-title"><div class="container">
    <div class="section-head"><div><p class="eyebrow">A considered wardrobe</p><h2 id="home-curated-title">Curated for you</h2></div></div>
    <div class="product-grid" data-curated><?php sdbyann_home_cards( array( 5, 6, 7, 10, 11, 13, 15, 16 ) ); ?></div>
  </div></section>
  <section class="section" aria-label="Our values"><h2 class="sr-only">Our values</h2><div class="container values">
    <div><div class="value__number" aria-hidden="true">01</div><h3>Purposeful design</h3><p>Strong lines and thoughtful finishing shape every silhouette.</p></div>
    <div><div class="value__number" aria-hidden="true">02</div><h3>Confident expression</h3><p>Colour and form chosen for a quietly memorable presence.</p></div>
    <div><div class="value__number" aria-hidden="true">03</div><h3>Made for your story</h3><p>A collection designed around the many rooms women lead.</p></div>
  </div></section>
  <section class="section section--tint" aria-labelledby="home-studio-title"><div class="container">
    <div class="section-head"><div><p class="eyebrow">@sdbyann</p><h2 id="home-studio-title">In the studio</h2></div><div><a class="text-link" href="https://instagram.com/sdbyann">Follow on Instagram</a></div></div>
    <div class="social-grid">
      <img loading="lazy" src="<?php echo esc_url( sdbyann_home_image_url( 'products/01-cape-dress/web/03-cape-dress-brown-detail-closeup.webp' ) ); ?>" alt="Cape dress detail" width="640" height="640">
      <img loading="lazy" src="<?php echo esc_url( sdbyann_home_image_url( 'products/07-blue-stripe-blazer-set/web/05-blue-stripe-blazer-set-original-model-enhanced.webp' ) ); ?>" alt="Blue Stripe Blazer Set" width="640" height="640">
      <img loading="lazy" src="<?php echo esc_url( sdbyann_home_image_url( 'products/11-navy-blue-tweed-button-dress/web/03-navy-blue-tweed-button-dress-detail-closeup.webp' ) ); ?>" alt="Tweed dress detail" width="640" height="640">
      <img loading="lazy" src="<?php echo esc_url( sdbyann_home_image_url( 'products/14-white-cape-dress/web/05-white-cape-dress-original-model-enhanced.webp' ) ); ?>" alt="White Cape Dress" width="640" height="640">
      <img loading="lazy" src="<?php echo esc_url( sdbyann_home_image_url( 'products/03-green-dress-with-flay/web/05-green-dress-with-flay-original-model-enhanced.webp' ) ); ?>" alt="Green Dress with Flay" width="640" height="640">
    </div>
  </div></section>
</main>
<section class="newsletter" aria-labelledby="home-newsletter-title">
  <p class="eyebrow">The SD letter</p><h2 id="home-newsletter-title">First look, considered notes.</h2><p>Join us for collection stories and new arrivals.</p>
  <form data-newsletter action="https://manage.kmail-lists.com/subscriptions/subscribe" method="get" aria-describedby="sdbyann-newsletter-consent">
    <input type="hidden" name="a" value="YurmiX"><input type="hidden" name="g" value="SSzbPw">
    <label class="sr-only" for="sdbyann-newsletter-email">Email address</label><input id="sdbyann-newsletter-email" required type="email" autocomplete="email" maxlength="254" placeholder="Your email address"><button type="submit">Join</button>
  </form>
  <p class="newsletter__consent" id="sdbyann-newsletter-consent">By joining, you agree to receive SD By Ann marketing emails via Klaviyo. Unsubscribe at any time. <a href="<?php echo esc_url( get_privacy_policy_url() ); ?>">Privacy Policy</a>.</p>
  <p class="newsletter__fallback"><a href="https://manage.kmail-lists.com/subscriptions/subscribe?a=YurmiX&amp;g=SSzbPw">Prefer to use our signup page?</a></p>
  <noscript><p>Join opens our secure signup page, where you can enter your email and confirm your subscription.</p></noscript>
  <p data-status role="status" aria-live="polite"></p>
</section>
<?php get_footer(); ?>
