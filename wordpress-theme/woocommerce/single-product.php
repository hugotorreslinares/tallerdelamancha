<?php
/**
 * Plantilla de producto personalizado Tinta Brava
 * Modo catálogo + WhatsApp
 *
 * @package TintaBrava
 */

defined( 'ABSPATH' ) || exit;
get_header();
$product = wc_get_product( get_the_ID() );

if ( ! $product ) {
    wp_die('No se pudo cargar el producto.');
}
$is_coming_soon = get_post_meta( $product->get_id(), '_tinta_brava_coming_soon', true );
$sold_out       = ! $is_coming_soon && tinta_brava_is_sold_out( $product );
$wa_message     = sprintf( 'Hola, quiero el %s', $product->get_name() );
$price_text     = $product->get_price() ? tinta_brava_format_price( $product->get_price() ) : '';
$note           = tinta_brava_purchase_note();
$gallery_ids    = array_values( array_filter( array_merge( array( get_post_thumbnail_id() ), $product->get_gallery_image_ids() ) ) );
$lead           = wp_strip_all_tags( $product->get_short_description() ) ?: wp_trim_words( wp_strip_all_tags( $product->get_description() ), 30 );
$availability   = $sold_out ? 'OutOfStock' : ( $product->is_on_backorder() ? 'BackOrder' : 'InStock' );
$schema         = array(
  '@context'    => 'https://schema.org',
  '@type'       => 'Product',
  'name'        => $product->get_name(),
  'description' => $lead,
  'image'       => array_values( array_filter( array_map( 'wp_get_attachment_url', $gallery_ids ) ) ),
  'brand'       => array( '@type' => 'Brand', 'name' => get_bloginfo( 'name' ) ),
  'offers'      => array(
    '@type'         => 'Offer',
    'url'           => get_permalink(),
    'priceCurrency' => 'COP',
    'price'         => $product->get_price(),
    'availability'  => 'https://schema.org/' . $availability,
  ),
);
?>

<section class="page-header">
  <div class="container">
    <p class="breadcrumb">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Inicio', 'tinta-brava' ); ?></a> /
      <a href="<?php echo esc_url( home_url( '/kits/' ) ); ?>"><?php esc_html_e( 'Kits', 'tinta-brava' ); ?></a> /
      <?php the_title(); ?>
    </p>
  </div>
</section>


<script type="application/ld+json"><?php echo wp_json_encode( $schema ); ?></script>

<section class="product-detail">
  <div class="container">
    <div class="product-grid">
      <div class="product-gallery">
        <div class="gallery-main" id="gallery-main">
          <?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'large' ); endif; ?>
        </div>
        <?php if ( count( $gallery_ids ) > 1 ) : ?>
          <div class="gallery-thumbs">
            <?php foreach ( $gallery_ids as $i => $id ) : ?>
              <button type="button" class="gallery-thumb" aria-label="<?php echo esc_attr( sprintf( __( 'Ver imagen %d', 'tinta-brava' ), $i + 1 ) ); ?>" aria-current="<?php echo 0 === $i ? 'true' : 'false'; ?>"
                data-src="<?php echo esc_url( wp_get_attachment_image_url( $id, 'large' ) ); ?>"
                data-srcset="<?php echo esc_attr( wp_get_attachment_image_srcset( $id, 'large' ) ); ?>">
                <?php echo wp_get_attachment_image( $id, 'thumbnail', false, array( 'alt' => '' ) ); ?>
              </button>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="product-info">
        <p class="eyebrow">
          <?php
          $cats = wp_get_post_terms( $product->get_id(), 'product_cat', array( 'fields' => 'names' ) );
          echo esc_html( implode( ' · ', $cats ) );
          ?>
        </p>
        <h1><?php the_title(); ?></h1>
        <p class="lead"><?php echo esc_html( $lead ); ?></p>

        <?php if ( $is_coming_soon ) : ?>
          <div class="callout">
            <strong><?php esc_html_e( 'Próximamente:', 'tinta-brava' ); ?></strong> <?php esc_html_e( 'Este kit está en desarrollo. Avísame por WhatsApp cuando esté disponible.', 'tinta-brava' ); ?>
          </div>
          <div class="product-cta">
            <a class="btn btn-whatsapp btn-lg" href="<?php echo esc_url( tinta_brava_whatsapp_url( $wa_message . ' (preventa)', 'Ficha · avísame cuando llegue' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Avísame cuando llegue', 'tinta-brava' ); ?></a>
            <a class="btn btn-ghost btn-lg" href="<?php echo esc_url( home_url( '/kits/' ) ); ?>"><?php esc_html_e( 'Ver otros kits', 'tinta-brava' ); ?></a>
          </div>
        <?php else : ?>
          <?php if ( $price_text ) : ?>
            <div class="price-row">
              <span class="price-label"><?php esc_html_e( 'Precio', 'tinta-brava' ); ?></span>
              <span class="price"><?php echo esc_html( $price_text ); ?></span>
            </div>
          <?php endif; ?>

          <?php if ( $sold_out ) : ?>
            <div class="callout">
              <strong><?php esc_html_e( 'Agotado:', 'tinta-brava' ); ?></strong> <?php esc_html_e( 'Este kit no está disponible por ahora. Mira los otros kits del catálogo.', 'tinta-brava' ); ?>
            </div>
            <div class="product-cta">
              <?php tinta_brava_sold_out_button( 'btn-lg' ); ?>
              <a class="btn btn-ghost btn-lg" href="<?php echo esc_url( home_url( '/kits/' ) ); ?>"><?php esc_html_e( 'Ver otros kits', 'tinta-brava' ); ?></a>
            </div>
          <?php else : ?>
            <div class="product-cta" id="product-cta">
              <?php tinta_brava_buy_button( $product, 'btn-lg' ); ?>
              <a class="btn <?php echo tinta_brava_online_checkout_enabled() ? 'btn-ghost' : 'btn-whatsapp'; ?> btn-lg" href="<?php echo esc_url( tinta_brava_whatsapp_url( $wa_message . ( $price_text ? ' (' . $price_text . ')' : '' ), 'Ficha · botón principal' ) ); ?>" target="_blank" rel="noopener"><?php echo tinta_brava_online_checkout_enabled() ? esc_html__( 'Preguntar por WhatsApp', 'tinta-brava' ) : esc_html__( 'Pedir por WhatsApp', 'tinta-brava' ); ?></a>
              <?php if ( tinta_brava_has_upcoming_fair() ) : ?>
                <a class="btn btn-ghost btn-lg" href="<?php echo esc_url( tinta_brava_whatsapp_url( 'Hola, quiero reservar el ' . $product->get_name() . ' para la próxima feria', 'Ficha · reservar para feria' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Reservar para feria', 'tinta-brava' ); ?></a>
              <?php endif; ?>
            </div>
          <?php endif; ?>
          <p class="product-note"><?php echo esc_html( $note['shipping'] . ' ' . $note['payment'] ); ?></p>
        <?php endif; ?>

        <div class="product-meta">
          <div class="product-meta-item">
            <strong><?php echo esc_html( get_post_meta( $product->get_id(), '_tinta_brava_time', true ) ?: '2-3 h' ); ?></strong>
            <?php esc_html_e( 'Por proyecto', 'tinta-brava' ); ?>
          </div>
          <div class="product-meta-item">
            <strong><?php echo esc_html( get_post_meta( $product->get_id(), '_tinta_brava_prints', true ) ?: '+15' ); ?></strong>
            <?php esc_html_e( 'Estampas por kit', 'tinta-brava' ); ?>
          </div>
          <div class="product-meta-item">
            <strong>1</strong>
            <?php esc_html_e( 'Persona (compartible)', 'tinta-brava' ); ?>
          </div>
        </div>
      </div>
    </div>

    <div class="section product-section-block">
      <h2><?php esc_html_e( 'Sobre este kit', 'tinta-brava' ); ?></h2>
      <div class="post-content post-content-page">
        <?php the_content(); ?>
      </div>
    </div>

    <?php
    $includes = get_post_meta( $product->get_id(), '_tinta_brava_includes', true );
    if ( $includes ) :
      $items = array_filter( array_map( 'trim', explode( "\n", $includes ) ) );
    ?>
      <div class="section product-section-block">
        <h2><?php esc_html_e( 'Qué incluye el kit', 'tinta-brava' ); ?></h2>
        <ul class="kit-includes" role="list">
          <?php foreach ( $items as $item ) : ?>
            <li><?php echo esc_html( $item ); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <div class="section product-section-block">
      <h2><?php esc_html_e( 'Preguntas frecuentes', 'tinta-brava' ); ?></h2>
      <div class="faq">
        <?php
        $faqs = array(
          array( __( '¿Cuánto cuesta el envío y cuánto demora?', 'tinta-brava' ), esc_html( $note['shipping'] ) ),
          array( __( '¿Cómo pago?', 'tinta-brava' ), esc_html( $note['payment'] ) ),
          array( __( '¿Puedo devolver el kit?', 'tinta-brava' ), sprintf( wp_kses( __( 'Sí, revisa las condiciones en nuestra <a href="%s">política de devoluciones</a>.', 'tinta-brava' ), array( 'a' => array( 'href' => array() ) ) ), esc_url( home_url( '/devoluciones/' ) ) ) ),
        );
        foreach ( $faqs as $n => $faq ) : ?>
          <div class="faq-item" aria-expanded="false">
            <button type="button" class="faq-q" aria-expanded="false" aria-controls="faq-a-<?php echo (int) $n; ?>"><?php echo esc_html( $faq[0] ); ?></button>
            <div class="faq-a" id="faq-a-<?php echo (int) $n; ?>"><p><?php echo $faq[1]; // phpcs:ignore WordPress.Security.EscapeOutput -- escapado arriba ?></p></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="section section-cta product-section-block">
      <div class="cta-inner">
        <?php if ( $sold_out ) : ?>
          <h2><?php esc_html_e( 'Este kit está agotado', 'tinta-brava' ); ?></h2>
          <p><?php esc_html_e( 'Mientras vuelve, revisa los otros kits: todos incluyen lo necesario para tu primera estampa.', 'tinta-brava' ); ?></p>
          <a class="btn btn-primary btn-lg" href="<?php echo esc_url( home_url( '/kits/' ) ); ?>"><?php esc_html_e( 'Ver los kits', 'tinta-brava' ); ?></a>
        <?php else : ?>
          <h2><?php esc_html_e( '¿Te animas?', 'tinta-brava' ); ?></h2>
          <p><?php esc_html_e( 'Escríbenos y te ayudamos a elegir y a hacer tu pedido.', 'tinta-brava' ); ?></p>
          <a class="btn btn-whatsapp btn-lg" href="<?php echo esc_url( tinta_brava_whatsapp_url( $wa_message, 'Ficha · CTA final' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Pedir por WhatsApp', 'tinta-brava' ); ?></a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php if ( ! $is_coming_soon ) : ?>
  <div class="product-sticky" id="product-sticky">
    <span class="product-sticky-price"><?php echo esc_html( $price_text ); ?></span>
    <?php
    if ( $sold_out ) {
      tinta_brava_sold_out_button();
    } elseif ( tinta_brava_online_checkout_enabled() ) {
      tinta_brava_buy_button( $product );
    } else {
      ?><a class="btn btn-whatsapp" href="<?php echo esc_url( tinta_brava_whatsapp_url( $wa_message, 'Ficha · barra fija móvil' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Pedir por WhatsApp', 'tinta-brava' ); ?></a><?php
    }
    ?>
  </div>
<?php endif; ?>
<?php get_footer(); ?>
