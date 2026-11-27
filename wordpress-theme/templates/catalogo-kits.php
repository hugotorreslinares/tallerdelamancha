<?php
/**
 * Template Name: Catálogo de Kits
 *
 * @package TintaBrava
 */
get_header();
?>

<section class="page-header">
  <div class="container">
    <p class="breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Inicio', 'tinta-brava' ); ?></a> / <?php the_title(); ?></p>
    <h1><?php the_title(); ?></h1>
    <?php if ( has_excerpt() ) : ?><p><?php echo get_the_excerpt(); ?></p><?php endif; ?>
  </div>
</section>

<?php
$filter_terms = array_filter(
  (array) get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true ) ),
  function ( $t ) { return ! in_array( $t->slug, array( 'insumos', 'uncategorized' ), true ); }
);
?>
<section class="section">
  <div class="container">
    <?php if ( count( $filter_terms ) > 1 ) : ?>
      <div class="kit-filters" role="group" aria-label="<?php esc_attr_e( 'Filtrar kits por técnica', 'tinta-brava' ); ?>">
        <button type="button" class="kit-filter" data-filter="all" aria-pressed="true"><?php esc_html_e( 'Todos', 'tinta-brava' ); ?></button>
        <?php foreach ( $filter_terms as $term ) : ?>
          <button type="button" class="kit-filter" data-filter="<?php echo esc_attr( $term->slug ); ?>" aria-pressed="false"><?php echo esc_html( $term->name ); ?></button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <div class="grid kits-grid">
      <?php
      $products = new WP_Query( array(
        'post_type'      => 'product',
        'tax_query'      => tinta_brava_exclude_supplies_tax_query(),
        'posts_per_page' => 12,
        'orderby'        => 'menu_order date',
        'order'          => 'ASC',
      ) );
      if ( $products->have_posts() ) :
        while ( $products->have_posts() ) : $products->the_post();
          global $product;
          if ( ! $product ) continue;
          $price = $product->get_price();
          $is_coming = get_post_meta( get_the_ID(), '_tinta_brava_coming_soon', true );
          $sold_out  = tinta_brava_is_sold_out( $product );
      ?>
        <article class="card" id="<?php echo esc_attr( $product->get_slug() ); ?>" data-cat="<?php echo esc_attr( wp_get_post_terms( get_the_ID(), 'product_cat', array( 'fields' => 'slugs' ) )[0] ?? '' ); ?>">
          <div class="card-img">
            <?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'tinta-brava-card' ); endif; ?>
          </div>
          <div class="card-body">
            <p class="meta">
              <?php
              $cats = wp_get_post_terms( get_the_ID(), 'product_cat', array( 'fields' => 'names' ) );
              echo esc_html( implode( ' · ', $cats ) );
              if ( $is_coming ) echo ' · <span class="badge">' . esc_html__( 'Pronto', 'tinta-brava' ) . '</span>';
              elseif ( $sold_out ) echo ' · <span class="badge badge--sold-out">' . esc_html__( 'Agotado', 'tinta-brava' ) . '</span>';
              ?>
            </p>
            <h3><?php the_title(); ?></h3>
            <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
            <?php if ( $price && ! $is_coming ) : ?>
              <div class="price-row">
                <span class="price-label"><?php esc_html_e( 'Precio', 'tinta-brava' ); ?></span>
                <span class="price"><?php echo esc_html( tinta_brava_format_price( $price ) ); ?></span>
              </div>
            <?php endif; ?>
            <div class="card-actions">
              <a class="btn <?php echo tinta_brava_online_checkout_enabled() || $sold_out ? 'btn-ghost' : 'btn-primary'; ?>" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Ver detalles', 'tinta-brava' ); ?></a>
              <?php if ( $sold_out ) : ?>
                <?php tinta_brava_sold_out_button(); ?>
              <?php else : ?>
                <?php tinta_brava_buy_button( $product ); ?>
                <a class="btn btn-whatsapp" href="<?php echo esc_url( tinta_brava_whatsapp_url( 'Hola, me interesa el ' . get_the_title(), 'Catálogo · tarjeta de kit' ) ); ?>" target="_blank" rel="noopener">WhatsApp</a>
              <?php endif; ?>
            </div>
          </div>
        </article>
      <?php endwhile; wp_reset_postdata();
      else :
        echo '<p>' . esc_html__( 'Aún no hay productos en el catálogo.', 'tinta-brava' ) . '</p>';
      endif;
      ?>
    </div>

    <div class="section section-cta" style="margin-top: 4rem;">
      <div class="cta-inner">
        <h2><?php esc_html_e( '¿No sabes cuál te conviene?', 'tinta-brava' ); ?></h2>
        <p><?php esc_html_e( 'Escríbenos por WhatsApp, te preguntamos tu experiencia y te recomendamos el kit adecuado.', 'tinta-brava' ); ?></p>
        <a class="btn btn-whatsapp btn-lg" href="<?php echo esc_url( tinta_brava_whatsapp_url( 'Hola, necesito ayuda eligiendo un kit', 'Catálogo · ayuda para elegir' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Recomiéndame un kit', 'tinta-brava' ); ?></a>
      </div>
    </div>
  </div>
</section>

<?php get_footer(); ?>
