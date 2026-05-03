<?php
/**
 * Plugin Name: B-World Page Styles
 * Description: Aplica los estilos de marca (colores, tipografía Elementor Kit) a las páginas generadas por mu-plugin.
 * Version: 1.2
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$bworld_page_slugs = [ 'nosotros', 'servicios', 'contacto', 'politica-de-privacidad', 'terminos-y-condiciones', 'blog' ];

/* Encola la hoja de estilos en las páginas afectadas */
add_action( 'wp_enqueue_scripts', function () use ( $bworld_page_slugs ) {
    if ( ! is_page() && ! is_home() && ! is_singular( 'post' ) ) return;

    $post = get_queried_object();
    if ( is_page() && ( ! $post || ! in_array( $post->post_name, $bworld_page_slugs, true ) ) ) return;

    wp_register_style(
        'bworld-page-styles',
        content_url( 'mu-plugins/bworld-page-styles.css' ),
        [],
        '1.6'
    );
    wp_enqueue_style( 'bworld-page-styles' );
} );

/* Añade el slug de la página como clase al body para poder usarlo en CSS */
add_filter( 'body_class', function ( $classes ) use ( $bworld_page_slugs ) {
    if ( ! is_page() ) return $classes;

    $post = get_queried_object();
    if ( $post && in_array( $post->post_name, $bworld_page_slugs, true ) ) {
        $classes[] = sanitize_html_class( $post->post_name );
    }
    return $classes;
} );
