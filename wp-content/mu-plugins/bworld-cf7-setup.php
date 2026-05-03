<?php
/**
 * Plugin Name: B-World CF7 Setup
 * Description: Activa Contact Form 7, crea el formulario de contacto y
 *              actualiza la página de Contacto con el shortcode correcto.
 *              Se ejecuta una vez tras cada activación de CF7.
 * Version: 1.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* Asegurar que CF7 esté en active_plugins (por si el setup inicial falló) */
add_action( 'init', function () {
    $active   = get_option( 'active_plugins', [] );
    $cf7_slug = 'contact-form-7/wp-contact-form-7.php';

    if ( ! in_array( $cf7_slug, $active, true ) ) {
        $active[] = $cf7_slug;
        sort( $active );
        update_option( 'active_plugins', $active );
    }
}, 1 );

/* Una vez CF7 esté cargado, crear formulario y actualizar página */
add_action( 'init', function () {
    // Solo corre si CF7 está disponible y el formulario aún no existe
    if ( ! class_exists( 'WPCF7' ) ) return;
    if ( get_option( 'bworld_cf7_done' ) === '1' ) return;

    // Buscar si ya existe un formulario de contacto
    $existing = get_posts( [
        'post_type'      => 'wpcf7_contact_form',
        'posts_per_page' => 1,
        'post_status'    => 'publish',
    ] );

    if ( $existing ) {
        $form_id = $existing[0]->ID;
    } else {
        // Crear el formulario usando la API de CF7
        $form_id = wp_insert_post( [
            'post_type'   => 'wpcf7_contact_form',
            'post_status' => 'publish',
            'post_title'  => 'Formulario de contacto',
            'post_name'   => 'formulario-de-contacto',
        ] );

        if ( $form_id && ! is_wp_error( $form_id ) ) {
            // Campos del formulario
            $form_body = '<label>Nombre<br>
    [text* your-name autocomplete:name placeholder "Tu nombre"]</label>

<label>Correo electrónico<br>
    [email* your-email autocomplete:email placeholder "tu@email.com"]</label>

<label>Asunto<br>
    [text* your-subject placeholder "Motivo de tu consulta"]</label>

<label>Mensaje<br>
    [textarea your-message rows:5 placeholder "Escribe tu mensaje aquí..."]</label>

[submit "Enviar mensaje"]';

            update_post_meta( $form_id, '_form',           $form_body );
            update_post_meta( $form_id, '_mail',           [
                'subject'    => '[B-World] [your-subject]',
                'sender'     => 'B-World <wordpress@' . parse_url( home_url(), PHP_URL_HOST ) . '>',
                'recipient'  => get_option( 'admin_email' ),
                'body'       => "De: [your-name] <[your-email]>\n\n[your-message]",
                'additional_headers' => "Reply-To: [your-email]",
                'attachments'=> '',
                'use_html'   => 0,
                'exclude_blank' => 0,
            ] );
            update_post_meta( $form_id, '_mail_2',         [ 'active' => false ] );
            update_post_meta( $form_id, '_messages',       [] );
            update_post_meta( $form_id, '_additional_settings', '' );
        }
    }

    if ( ! $form_id || is_wp_error( $form_id ) ) return;

    // Actualizar la página de Contacto con el shortcode
    $page = get_page_by_path( 'contacto' );
    if ( $page ) {
        $contact_content = bworld_cf7_contact_page_content( $form_id );
        wp_update_post( [
            'ID'           => $page->ID,
            'post_content' => $contact_content,
        ] );
    }

    update_option( 'bworld_cf7_done', '1' );
}, 20 );

function bworld_cf7_contact_page_content( $form_id ) {
    return '<h1>Contacto</h1>
<p>¿Tienes alguna pregunta, sugerencia o incidencia con tu pedido? Estamos aquí para ayudarte. Rellena el formulario y te responderemos en menos de 24 horas.</p>

<div style="display:flex;flex-wrap:wrap;gap:2rem;margin-top:2rem;">
  <div style="flex:1;min-width:280px;">
    <h2>Envíanos un mensaje</h2>
    [contact-form-7 id="' . intval( $form_id ) . '" title="Formulario de contacto"]
  </div>
  <div style="flex:1;min-width:260px;">
    <h2>Datos de contacto</h2>
    <p><strong>B-World Librería Online</strong><br>Calle Gran Vía 45<br>28013 Madrid, España</p>
    <p>📞 <a href="tel:+34912345678">+34 912 345 678</a></p>
    <p>✉️ <a href="mailto:info@b-world.es">info@b-world.es</a></p>
    <p>🕐 Atención al cliente:<br>Lun–Vie: 9:00–18:00 h</p>
    <h2>Síguenos</h2>
    <p><a href="https://instagram.com/bworld_libros">Instagram</a> | <a href="https://twitter.com/bworld_libros">Twitter/X</a> | <a href="https://facebook.com/bworldlibros">Facebook</a></p>
  </div>
</div>

<div style="margin-top:2rem;">
  <h2>Encuéntranos</h2>
  <p><iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3037.355!2d-3.7037902!3d40.4200157!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd42288e4eb61e09%3A0xa40eed9d2c5cded0!2sGran%20V%C3%ADa%2C%2045%2C%2028013%20Madrid!5e0!3m2!1ses!2ses!4v1700000000000" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe></p>
</div>';
}
