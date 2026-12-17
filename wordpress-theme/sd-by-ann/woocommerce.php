<?php get_header(); ?>
<?php if ( function_exists( 'is_shop' ) && is_shop() ) : ?>
	<?php get_template_part( 'template-parts/shop-archive' ); ?>
<?php elseif ( function_exists( 'is_product' ) && is_product() ) : ?>
	<?php get_template_part( 'template-parts/single-product' ); ?>
<?php else : ?>
	<main id="main" class="content-page woo-context"><div class="container content-page__inner"><?php if ( function_exists( 'woocommerce_content' ) ) { woocommerce_content(); } ?></div></main>
<?php endif; ?>
<?php get_footer(); ?>
