<?php
/**
 * Tinta Brava theme functions and definitions
 *
 * @package TintaBrava
 */

if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

define( 'TINTA_BRAVA_VERSION', '1.0.0' );
define( 'TINTA_BRAVA_DIR', get_template_directory() );
define( 'TINTA_BRAVA_URI', get_template_directory_uri() );

/**
 * Setup del tema
 */
function tinta_brava_setup() {
  load_theme_textdomain( 'tinta-brava', TINTA_BRAVA_DIR . '/languages' );
  add_theme_support( 'title-tag' );
  add_theme_support( 'post-thumbnails' );
  add_theme_support( 'custom-logo', array(
    'height'      => 100,
    'width'       => 400,
    'flex-height' => true,
    'flex-width'  => true,
  ) );
  add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
  add_theme_support( 'customize-selective-refresh-widgets' );
  add_theme_support( 'responsive-embeds' );
  add_theme_support( 'align-wide' );
  add_theme_support( 'editor-styles' );

  register_nav_menus( array(
    'primary' => __( 'Menú principal', 'tinta-brava' ),
    'footer'  => __( 'Menú del pie', 'tinta-brava' ),
  ) );

  add_image_size( 'tinta-brava-card', 600, 450, true );
  add_image_size( 'tinta-brava-hero', 1600, 1000, true );
}
add_action( 'after_setup_theme', 'tinta_brava_setup' );

/**
 * Widgets
 */
function tinta_brava_widgets_init() {
  register_sidebar( array(
    'name'          => __( 'Pie de página', 'tinta-brava' ),
    'id'            => 'footer-1',
    'description'   => __( 'Widgets para el pie de página.', 'tinta-brava' ),
    'before_widget' => '<div id="%1$s" class="widget %2$s">',
    'after_widget'  => '</div>',
    'before_title'  => '<h4 class="widget-title">',
    'after_title'   => '</h4>',
  ) );
}
add_action( 'widgets_init', 'tinta_brava_widgets_init' );

/**
 * Personalizador
 */
function tinta_brava_customize_register( $wp_customize ) {
  $wp_customize->add_section( 'tinta_brava_contact', array(
    'title'    => __( 'Datos de contacto', 'tinta-brava' ),
    'priority' => 30,
  ) );
  // Título principal
  $wp_customize->add_setting(
    'tinta_brava_hero_title',
    array(
      'default'           => 'Empieza a estampar en casa, una tirada a la vez.',
      'sanitize_callback' => 'sanitize_text_field',
    )
  );

  $wp_customize->add_control(
    'tinta_brava_hero_title',
    array(
      'label'   => __( 'Título principal', 'tinta-brava' ),
      'section' => 'tinta_brava_home',
      'type'    => 'text',
    )
  );

  // Descripción
  $wp_customize->add_setting(
    'tinta_brava_hero_lead',
    array(
      'default'           => 'Kits de linograbado y serigrafía con todo lo que necesitas para aprender la técnica y terminar tu primer proyecto.',
      'sanitize_callback' => 'sanitize_textarea_field',
    )
  );

  $wp_customize->add_control(
    'tinta_brava_hero_lead',
    array(
      'label'   => __( 'Descripción', 'tinta-brava' ),
      'section' => 'tinta_brava_home',
      'type'    => 'textarea',
    )
  );

  // Texto botón 1
  $wp_customize->add_setting(
    'tinta_brava_hero_button_1_text',
    array(
      'default'           => 'Ver los kits',
      'sanitize_callback' => 'sanitize_text_field',
    )
  );

  $wp_customize->add_control(
    'tinta_brava_hero_button_1_text',
    array(
      'label'   => __( 'Texto botón principal', 'tinta-brava' ),
      'section' => 'tinta_brava_home',
      'type'    => 'text',
    )
  );

  // Enlace botón 1
  $wp_customize->add_setting(
    'tinta_brava_hero_button_1_url',
    array(
      'default'           => home_url( '/kits/' ),
      'sanitize_callback' => 'esc_url_raw',
    )
  );

  $wp_customize->add_control(
    'tinta_brava_hero_button_1_url',
    array(
      'label'   => __( 'Enlace botón principal', 'tinta-brava' ),
      'section' => 'tinta_brava_home',
      'type'    => 'url',
    )
  );

  // Texto botón 2
  $wp_customize->add_setting(
    'tinta_brava_hero_button_2_text',
    array(
      'default'           => 'Aprende primero',
      'sanitize_callback' => 'sanitize_text_field',
    )
  );

  $wp_customize->add_control(
    'tinta_brava_hero_button_2_text',
    array(
      'label'   => __( 'Texto botón secundario', 'tinta-brava' ),
      'section' => 'tinta_brava_home',
      'type'    => 'text',
    )
  );

  // Enlace botón 2
  $wp_customize->add_setting(
    'tinta_brava_hero_button_2_url',
    array(
      'default'           => home_url( '/tutoriales/' ),
      'sanitize_callback' => 'esc_url_raw',
    )
  );

  $wp_customize->add_control(
    'tinta_brava_hero_button_2_url',
    array(
      'label'   => __( 'Enlace botón secundario', 'tinta-brava' ),
      'section' => 'tinta_brava_home',
      'type'    => 'url',
    )
  );

  $wp_customize->add_setting( 'tinta_brava_whatsapp', array(
    'default'           => '573000000000',
    'sanitize_callback' => 'sanitize_text_field',
  ) );
  $wp_customize->add_control( 'tinta_brava_whatsapp', array(
    'label'   => __( 'Número de WhatsApp (con código de país, sin +)', 'tinta-brava' ),
    'section' => 'tinta_brava_contact',
    'type'    => 'text',
  ) );

  $wp_customize->add_setting( 'tinta_brava_instagram', array(
    'default'           => 'tintabrava',
    'sanitize_callback' => 'sanitize_text_field',
  ) );
  $wp_customize->add_control( 'tinta_brava_instagram', array(
    'label'   => __( 'Usuario de Instagram (sin @)', 'tinta-brava' ),
    'section' => 'tinta_brava_contact',
    'type'    => 'text',
  ) );

  $wp_customize->add_setting( 'tinta_brava_email', array(
    'default'           => 'hola@tintabrava.co',
    'sanitize_callback' => 'sanitize_email',
  ) );
  $wp_customize->add_control( 'tinta_brava_email', array(
    'label'   => __( 'Correo de contacto', 'tinta-brava' ),
    'section' => 'tinta_brava_contact',
    'type'    => 'email',
  ) );


  /**
   * Sección de imagenes home
   */
  $wp_customize->add_section(
    'tinta_brava_home',
    array(
      'title'    => __( 'Hero inicio', 'tinta-brava' ),
      'priority' => 30,
    )
  );

  // Imagen 1
  $wp_customize->add_setting(
    'tinta_brava_hero_image_1',
    array(
      'sanitize_callback' => 'absint',
    )
  );

  $wp_customize->add_control(
    new WP_Customize_Media_Control(
      $wp_customize,
      'tinta_brava_hero_image_1',
      array(
        'label'     => __( 'Imagen Hero 1', 'tinta-brava' ),
        'section'   => 'tinta_brava_home',
        'mime_type' => 'image',
      )
    )
  );

  // Imagen 2
  $wp_customize->add_setting(
    'tinta_brava_hero_image_2',
    array(
      'sanitize_callback' => 'absint',
    )
  );

  $wp_customize->add_control(
    new WP_Customize_Media_Control(
      $wp_customize,
      'tinta_brava_hero_image_2',
      array(
        'label'     => __( 'Imagen Hero 2', 'tinta-brava' ),
        'section'   => 'tinta_brava_home',
        'mime_type' => 'image',
      )
    )
  );

  /**
   * Sección "Hecho en Bogotá" — foto opcional en vez del dibujo del skyline
   */
  $wp_customize->add_section(
    'tinta_brava_bogota',
    array(
      'title'    => __( 'Hecho en Bogotá', 'tinta-brava' ),
      'priority' => 31,
    )
  );

  $wp_customize->add_setting(
    'tinta_brava_bogota_image',
    array(
      'sanitize_callback' => 'absint',
    )
  );

  $wp_customize->add_control(
    new WP_Customize_Media_Control(
      $wp_customize,
      'tinta_brava_bogota_image',
      array(
        'label'       => __( 'Foto de Bogotá', 'tinta-brava' ),
        'description' => __( 'Opcional. Si subís una foto, reemplaza el dibujo del skyline en la sección "Hecho en Bogotá".', 'tinta-brava' ),
        'section'     => 'tinta_brava_bogota',
        'mime_type'   => 'image',
      )
    )
  );

  // Sello de Bogotá (imagen, reemplaza el SVG del sello)
  $wp_customize->add_setting(
    'tinta_brava_bogota_stamp_image',
    array(
      'sanitize_callback' => 'absint',
    )
  );

  $wp_customize->add_control(
    new WP_Customize_Media_Control(
      $wp_customize,
      'tinta_brava_bogota_stamp_image',
      array(
        'label'       => __( 'Sello de Bogotá', 'tinta-brava' ),
        'description' => __( 'Opcional. Reemplaza el sello circular dibujado junto al texto.', 'tinta-brava' ),
        'section'     => 'tinta_brava_bogota',
        'mime_type'   => 'image',
      )
    )
  );

  /**
   * Marco del hero — imagen opcional detrás de la foto principal
   * (reemplaza el fondo de "papel rasgado" en terracota).
   */
  $wp_customize->add_setting(
    'tinta_brava_hero_frame_image',
    array(
      'sanitize_callback' => 'absint',
    )
  );

  $wp_customize->add_control(
    new WP_Customize_Media_Control(
      $wp_customize,
      'tinta_brava_hero_frame_image',
      array(
        'label'       => __( 'Marco detrás de la foto del hero', 'tinta-brava' ),
        'description' => __( 'Opcional. Reemplaza el fondo de "papel rasgado" en terracota que asoma detrás de la foto principal.', 'tinta-brava' ),
        'section'     => 'tinta_brava_home',
        'mime_type'   => 'image',
      )
    )
  );

  /**
   * Sección "Producto destacado" — ilustración junto al texto
   */
  $wp_customize->add_section(
    'tinta_brava_featured',
    array(
      'title'    => __( 'Producto destacado', 'tinta-brava' ),
      'priority' => 32,
    )
  );

  $wp_customize->add_setting(
    'tinta_brava_featured_leaf_image',
    array(
      'sanitize_callback' => 'absint',
    )
  );

  $wp_customize->add_control(
    new WP_Customize_Media_Control(
      $wp_customize,
      'tinta_brava_featured_leaf_image',
      array(
        'label'       => __( 'Ilustración junto al texto', 'tinta-brava' ),
        'description' => __( 'Opcional. Reemplaza el dibujo de rama junto al título de "Destacado".', 'tinta-brava' ),
        'section'     => 'tinta_brava_featured',
        'mime_type'   => 'image',
      )
    )
  );

  /**
   * Sección "Tienda" — interruptor de compra en línea
   */
  $wp_customize->add_section(
    'tinta_brava_shop',
    array(
      'title'    => __( 'Tienda', 'tinta-brava' ),
      'priority' => 33,
    )
  );

  $wp_customize->add_setting(
    'tinta_brava_online_checkout',
    array(
      'default'           => false,
      'sanitize_callback' => 'rest_sanitize_boolean',
    )
  );

  $wp_customize->add_control(
    'tinta_brava_online_checkout',
    array(
      'type'        => 'checkbox',
      'label'       => __( 'Activar compra en línea', 'tinta-brava' ),
      'description' => __( 'Muestra "Comprar ahora", carrito y finalizar compra. Actívalo solo cuando tengas una pasarela de pago configurada en WooCommerce. Apagado: catálogo + pedidos por WhatsApp.', 'tinta-brava' ),
      'section'     => 'tinta_brava_shop',
    )
  );
}
add_action( 'customize_register', 'tinta_brava_customize_register' );

/**
 * Cargar helpers
 */
require_once TINTA_BRAVA_DIR . '/inc/enqueue.php';
require_once TINTA_BRAVA_DIR . '/inc/helpers.php';
require_once TINTA_BRAVA_DIR . '/inc/shortcodes.php';
require_once TINTA_BRAVA_DIR . '/inc/setup.php';
require_once TINTA_BRAVA_DIR . '/inc/seo-security.php';

/**
 * Cargar WooCommerce (solo si está activo)
 */
if ( class_exists( 'WooCommerce' ) ) {
  require_once TINTA_BRAVA_DIR . '/inc/woocommerce/catalog-mode.php';
  require_once TINTA_BRAVA_DIR . '/inc/woocommerce/product-meta.php';
  require_once TINTA_BRAVA_DIR . '/inc/woocommerce/delivery-zone.php';
}

/**
 * Registrar Custom Post Types
 */
function tinta_brava_register_cpts() {
  register_post_type( 'fair', array(
    'labels' => array(
      'name'          => __( 'Ferias', 'tinta-brava' ),
      'singular_name' => __( 'Feria', 'tinta-brava' ),
      'add_new_item'  => __( 'Añadir nueva feria', 'tinta-brava' ),
    ),
    'public'       => true,
    'has_archive'  => true,
    'menu_icon'    => 'dashicons-calendar-alt',
    'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
    'show_in_rest' => true,
    'rewrite'      => array( 'slug' => 'ferias' ),
  ) );

  register_taxonomy( 'fair_status', 'fair', array(
    'labels' => array(
      'name' => __( 'Estado', 'tinta-brava' ),
      'singular_name' => __( 'Estado', 'tinta-brava' ),
    ),
    'public'       => true,
    'hierarchical' => true,
    'show_in_rest' => true,
    'rewrite'      => array( 'slug' => 'estado-feria' ),
  ) );
}
add_action( 'init', 'tinta_brava_register_cpts' );

/**
 * Metaboxes para ferias
 */
function tinta_brava_fair_meta_boxes() {
  add_meta_box(
    'tinta_brava_fair_details',
    __( 'Detalles de la feria', 'tinta-brava' ),
    'tinta_brava_fair_details_render',
    'fair',
    'normal',
    'high'
  );
}
add_action( 'add_meta_boxes', 'tinta_brava_fair_meta_boxes' );

function tinta_brava_fair_details_render( $post ) {
  wp_nonce_field( 'tinta_brava_save_fair', 'tinta_brava_fair_nonce' );
  $date     = get_post_meta( $post->ID, 'fair_date', true );
  $end_date = get_post_meta( $post->ID, 'fair_end_date', true );
  $location = get_post_meta( $post->ID, 'fair_location', true );
  $city     = get_post_meta( $post->ID, 'fair_city', true );
  $stand    = get_post_meta( $post->ID, 'fair_stand', true );
  $time     = get_post_meta( $post->ID, 'fair_time', true );
  ?>
  <p><label><strong><?php esc_html_e( 'Fecha inicio', 'tinta-brava' ); ?></strong></label><br>
    <input type="date" name="fair_date" value="<?php echo esc_attr( $date ); ?>" style="width:100%"></p>
  <p><label><strong><?php esc_html_e( 'Fecha fin', 'tinta-brava' ); ?></strong></label><br>
    <input type="date" name="fair_end_date" value="<?php echo esc_attr( $end_date ); ?>" style="width:100%"></p>
  <p><label><strong><?php esc_html_e( 'Lugar', 'tinta-brava' ); ?></strong></label><br>
    <input type="text" name="fair_location" value="<?php echo esc_attr( $location ); ?>" style="width:100%"></p>
  <p><label><strong><?php esc_html_e( 'Ciudad', 'tinta-brava' ); ?></strong></label><br>
    <input type="text" name="fair_city" value="<?php echo esc_attr( $city ); ?>" style="width:100%"></p>
  <p><label><strong><?php esc_html_e( 'Stand (opcional)', 'tinta-brava' ); ?></strong></label><br>
    <input type="text" name="fair_stand" value="<?php echo esc_attr( $stand ); ?>" style="width:100%"></p>
  <p><label><strong><?php esc_html_e( 'Horario', 'tinta-brava' ); ?></strong></label><br>
    <input type="text" name="fair_time" value="<?php echo esc_attr( $time ); ?>" style="width:100%"></p>
  <?php
}

function tinta_brava_save_fair( $post_id ) {
  if ( ! isset( $_POST['tinta_brava_fair_nonce'] ) ) return;
  if ( ! wp_verify_nonce( $_POST['tinta_brava_fair_nonce'], 'tinta_brava_save_fair' ) ) return;
  if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
  if ( ! current_user_can( 'edit_post', $post_id ) ) return;
  $fields = array( 'fair_date', 'fair_end_date', 'fair_location', 'fair_city', 'fair_stand', 'fair_time' );
  foreach ( $fields as $f ) {
    if ( isset( $_POST[ $f ] ) ) {
      update_post_meta( $post_id, $f, sanitize_text_field( $_POST[ $f ] ) );
    }
  }
}
add_action( 'save_post_fair', 'tinta_brava_save_fair' );

/**
 * Formulario de contacto: handler
 */
function tinta_brava_handle_contact_form() {
  $back = wp_get_referer() ?: home_url( '/contacto/' );
  $back = remove_query_arg( 'contacto', $back );

  if ( ! isset( $_POST['tinta_brava_contact_nonce'] ) || ! wp_verify_nonce( $_POST['tinta_brava_contact_nonce'], 'tinta_brava_contact' ) ) {
    wp_safe_redirect( add_query_arg( 'contacto', 'fail', $back ) );
    exit;
  }

  // Honeypot: un humano no ve este campo; si viene lleno es un bot, se responde "ok" sin enviar.
  if ( ! empty( $_POST['website'] ) ) {
    wp_safe_redirect( add_query_arg( 'contacto', 'ok', $back ) );
    exit;
  }

  $name    = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
  $email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
  $subject = sanitize_text_field( wp_unslash( $_POST['subject'] ?? '' ) );
  $message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

  if ( '' === $name || ! is_email( $email ) || '' === $message ) {
    wp_safe_redirect( add_query_arg( 'contacto', 'error', $back ) );
    exit;
  }

  $to      = get_theme_mod( 'tinta_brava_email', 'hola@tintabrava.co' );
  $subj    = '[' . get_bloginfo( 'name' ) . '] ' . $subject;
  $body    = sprintf( "Nombre: %s\nCorreo: %s\nAsunto: %s\n\nMensaje:\n%s", $name, $email, $subject, $message );
  $headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );

  $sent = wp_mail( $to, $subj, $body, $headers );

  wp_safe_redirect( add_query_arg( 'contacto', $sent ? 'ok' : 'fail', $back ) );
  exit;
}
add_action( 'admin_post_nopriv_tinta_brava_contact', 'tinta_brava_handle_contact_form' );
add_action( 'admin_post_tinta_brava_contact', 'tinta_brava_handle_contact_form' );
