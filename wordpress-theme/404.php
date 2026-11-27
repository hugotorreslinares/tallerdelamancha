<?php
/**
 * Página no encontrada
 *
 * @package TintaBrava
 */
get_header();
?>

<section class="page-header error-404">
  <div class="container">
    <h1><?php esc_html_e( 'Esta página no existe', 'tinta-brava' ); ?></h1>
    <p><?php esc_html_e( 'Puede que el enlace esté mal escrito o que la página haya cambiado de lugar.', 'tinta-brava' ); ?></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="hero-actions">
      <a class="btn btn-primary" href="<?php echo esc_url( home_url( '/kits/' ) ); ?>"><?php esc_html_e( 'Ver los kits', 'tinta-brava' ); ?></a>
      <a class="btn btn-ghost" href="<?php echo esc_url( home_url( '/tutoriales/' ) ); ?>"><?php esc_html_e( 'Tutoriales', 'tinta-brava' ); ?></a>
      <a class="btn btn-whatsapp" href="<?php echo esc_url( tinta_brava_whatsapp_url( '', 'Página 404' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Escríbenos', 'tinta-brava' ); ?></a>
    </div>
    <?php tinta_brava_search_form(); ?>
  </div>
</section>

<?php get_footer(); ?>
