<?php get_header(); ?>
<main id="main" class="content-page"><div class="container content-page__inner"><p class="eyebrow">404</p><h1><?php esc_html_e( 'Page not found', 'sd-by-ann' ); ?></h1><p><?php esc_html_e( 'The page you requested could not be found.', 'sd-by-ann' ); ?></p><a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Return home', 'sd-by-ann' ); ?></a></div></main>
<?php get_footer(); ?>
