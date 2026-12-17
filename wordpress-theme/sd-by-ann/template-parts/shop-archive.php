<?php
/** Approved Shop composition with server-filtered WooCommerce records. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$shop = sdbyann_shop_state();
$selected_count = count( $shop['selected_types'] ) + count( $shop['selected_colours'] ) + ( 'all' === $shop['price'] ? 0 : 1 );
?>
<main id="main" class="sd-shop">
  <header class="page-hero"><div class="container"><p class="eyebrow">The full edit</p><h1>Shop the collection</h1><p class="lead">Sixteen considered pieces, created in sizes 6–20.</p></div></header>
  <section class="shop-section" aria-label="Shop the collection"><div class="container">
    <form class="shop-layout" method="get" action="<?php echo esc_url( sdbyann_shop_url() ); ?>" role="search" data-shop-form>
      <aside class="filters" id="shop-filters" aria-label="Product filters" data-shop-filters>
        <div class="shop-search"><label for="shop-query">Search pieces</label><div class="shop-search__row"><input id="shop-query" name="q" type="search" value="<?php echo esc_attr( $shop['search'] ); ?>" placeholder="Search the collection" autocomplete="off"><button type="submit" aria-label="Search products"><?php echo sdbyann_icon( 'search' ); ?></button></div></div>
        <fieldset><legend>Style</legend>
          <?php foreach ( $shop['types'] as $type ) : ?><label class="filter-option"><input type="checkbox" name="style[]" value="<?php echo esc_attr( $type ); ?>" <?php checked( in_array( $type, $shop['selected_types'], true ) ); ?>> <span><?php echo esc_html( $type ); ?></span></label><?php endforeach; ?>
        </fieldset>
        <fieldset><legend>Colour</legend>
          <?php foreach ( $shop['colours'] as $colour ) : ?><label class="filter-option"><input type="checkbox" name="colour[]" value="<?php echo esc_attr( $colour ); ?>" <?php checked( in_array( $colour, $shop['selected_colours'], true ) ); ?>> <span><?php echo esc_html( $colour ); ?></span></label><?php endforeach; ?>
        </fieldset>
        <fieldset><legend>Price</legend>
          <?php foreach ( array( 'all' => 'All prices', 'under45' => 'Under ₦45,000', '45to55' => '₦45,000–₦55,000', 'over55' => 'Over ₦55,000' ) as $value => $label ) : ?><label class="filter-option"><input type="radio" name="price" value="<?php echo esc_attr( $value ); ?>" <?php checked( $shop['price'], $value ); ?>> <span><?php echo esc_html( $label ); ?></span></label><?php endforeach; ?>
        </fieldset>
        <fieldset><legend>Size</legend><p>Listed sizes: 6–20. Choose your size on each product page.</p></fieldset>
        <div class="shop-filter-actions"><button class="button shop-apply" type="submit">Apply filters</button><a href="<?php echo esc_url( sdbyann_shop_url() ); ?>">Clear filters</a></div>
      </aside>
      <div class="shop-results" id="shop-results">
        <div class="shop-toolbar"><div class="shop-toolbar__discovery"><button class="button button--outline mobile-filter-button" type="button" data-filter-toggle aria-controls="shop-filters" aria-expanded="false">Filters<?php if ( $selected_count ) : ?> <span class="filter-count"><?php echo esc_html( (string) $selected_count ); ?></span><?php endif; ?></button><span class="shop-count" aria-live="polite"><?php echo esc_html( sprintf( _n( '%d piece', '%d pieces', count( $shop['rows'] ), 'sd-by-ann' ), count( $shop['rows'] ) ) ); ?></span></div><label class="shop-sort"><span>Sort by</span><select name="sort" data-shop-sort><option value="featured" <?php selected( $shop['sort'], 'featured' ); ?>>Featured</option><option value="low" <?php selected( $shop['sort'], 'low' ); ?>>Price: low to high</option><option value="high" <?php selected( $shop['sort'], 'high' ); ?>>Price: high to low</option><option value="name" <?php selected( $shop['sort'], 'name' ); ?>>Name</option></select></label></div>
        <?php if ( $shop['rows'] ) : ?><div class="product-grid" data-shop-grid>
          <?php foreach ( $shop['rows'] as $row ) : ?><?php get_template_part( 'template-parts/shop-product-card', null, array( 'row' => $row ) ); ?><?php endforeach; ?>
        </div><?php else : ?><div class="empty shop-empty" role="status"><h2>No pieces match</h2><p>Adjust the filters to explore more of the collection.</p><a class="button button--outline" href="<?php echo esc_url( sdbyann_shop_url() ); ?>">View all pieces</a></div><?php endif; ?>
      </div>
    </form>
  </div></section>
</main>
