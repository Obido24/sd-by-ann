<?php get_header(); ?>
<main id="main" class="content-page"><div class="container content-page__inner">
<?php if ( is_search() ) : ?><p class="eyebrow"><?php esc_html_e( 'Search', 'sd-by-ann' ); ?></p><h1><?php printf( esc_html__( 'Results for: %s', 'sd-by-ann' ), esc_html( get_search_query() ) ); ?></h1><?php elseif ( is_archive() ) : ?><h1><?php the_archive_title(); ?></h1><?php endif; ?>
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
  <article <?php post_class( 'entry' ); ?>><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><div class="entry__summary"><?php the_excerpt(); ?></div></article>
<?php endwhile; the_posts_pagination(); else : ?><p><?php esc_html_e( 'No content found.', 'sd-by-ann' ); ?></p><?php endif; ?>
</div></main>
<?php get_footer(); ?>
