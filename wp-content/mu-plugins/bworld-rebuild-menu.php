<?php
/**
 * Plugin Name: B-World Rebuild Menu
 * Description: Reestructura el menú de navegación en tiempo real:
 *              - Agrupa las categorías de producto bajo "Tienda" (desplegable)
 *              - Elimina Política de Privacidad y Términos del menú principal
 * Version: 2.0
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Intercepta los ítems del menú antes de renderizar y los restructura.
 */
add_filter( 'wp_nav_menu_objects', function ( $sorted_menu_items, $args ) {

    // Verificar que hay categorías de producto en este menú
    $has_categories = false;
    foreach ( $sorted_menu_items as $item ) {
        if ( $item->object === 'product_cat' ) {
            $has_categories = true;
            break;
        }
    }
    if ( ! $has_categories ) return $sorted_menu_items;

    // Páginas legales que ocultamos del menú principal
    $hide_slugs = [ 'politica-de-privacidad', 'terminos-y-condiciones' ];

    // Crear ítem padre "Tienda" (fake, ID negativo para no colisionar)
    $tienda        = new stdClass();
    $tienda->ID    = -999;
    $tienda->db_id = -999;
    $tienda->menu_item_parent     = '0';
    $tienda->post_parent          = 0;
    $tienda->type                 = 'custom';
    $tienda->object               = 'custom';
    $tienda->type_label           = 'Enlace personalizado';
    $tienda->title                = 'Tienda';
    $tienda->url                  = function_exists( 'wc_get_page_permalink' )
                                        ? wc_get_page_permalink( 'shop' )
                                        : home_url( '/tienda/' );
    $tienda->target               = '';
    $tienda->attr_title           = '';
    $tienda->description          = '';
    $tienda->classes              = [ 'menu-item', 'menu-item-type-custom', 'menu-tienda-parent' ];
    $tienda->xfn                  = '';
    $tienda->current              = false;
    $tienda->current_item_ancestor= false;
    $tienda->current_item_parent  = false;
    $tienda->menu_order           = 2;
    $tienda->post_title           = 'Tienda';
    $tienda->post_status          = 'publish';

    $result       = [];
    $inicio_added = false;

    foreach ( $sorted_menu_items as $item ) {

        // Eliminar páginas legales del menú principal
        $url_slug = trim( parse_url( $item->url, PHP_URL_PATH ), '/' );
        $url_slug = basename( $url_slug );
        if ( in_array( $url_slug, $hide_slugs, true ) ) continue;

        // Inyectar "Tienda" justo después de "Inicio"
        if ( ! $inicio_added && $item->object === 'product_cat' ) {
            $result[]     = $tienda;
            $inicio_added = true;
        }

        // Hacer las categorías hijas de "Tienda"
        if ( $item->object === 'product_cat' ) {
            $item->menu_item_parent = '-999';
            $item->db_id            = $item->ID;
        }

        $result[] = $item;
    }

    return $result;
}, 10, 2 );
