<?php
/**
 * Plugin Name: B-World Delete Hello World (temporal)
 * Description: Elimina el post "Hello World" de WordPress. Se autoeliminará tras ejecutarse.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'init', function () {
    if ( get_option( 'bworld_hello_deleted' ) === '1' ) {
        return;
    }

    // Busca el post "Hello World" por slug o título
    $hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
    if ( ! $hello ) {
        // Búsqueda por título como fallback
        $posts = get_posts( [
            'title'          => 'Hello world!',
            'post_type'      => 'post',
            'post_status'    => 'any',
            'posts_per_page' => 1,
        ] );
        $hello = ! empty( $posts ) ? $posts[0] : null;
    }

    if ( $hello ) {
        wp_delete_post( $hello->ID, true ); // true = borrado permanente
    }

    // Elimina también el comentario de muestra
    $sample_comment = get_comments( [
        'author_email' => 'wapuu@wordpress.example',
        'number'       => 1,
    ] );
    foreach ( $sample_comment as $comment ) {
        wp_delete_comment( $comment->comment_ID, true );
    }

    update_option( 'bworld_hello_deleted', '1' );
}, 20 );
