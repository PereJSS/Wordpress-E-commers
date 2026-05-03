<?php
/**
 * Plugin Name: B-World Setup
 * Description: Configura el contenido inicial del proyecto: páginas, blog, menú y plugins.
 * Version: 1.0
 */

// Evita acceso directo
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'init', 'bworld_setup_run', 99 );

function bworld_setup_run() {
    // Solo corre una vez; usa una opción como bandera
    if ( get_option( 'bworld_setup_done' ) === '1' ) {
        return;
    }

    bworld_activate_plugins();
    $cf7_id  = bworld_create_cf7_form();
    bworld_create_pages( $cf7_id );
    bworld_create_blog_posts();
    bworld_setup_navigation_menu();
    bworld_set_blog_page();

    // Marca como completado
    update_option( 'bworld_setup_done', '1' );
}

/* =====================================================================
   1. ACTIVAR PLUGINS
   ===================================================================== */
function bworld_activate_plugins() {
    $active = get_option( 'active_plugins', [] );

    $to_activate = [
        'contact-form-7/wp-contact-form-7.php',
        'wordpress-seo/wp-seo.php',
    ];

    $changed = false;
    foreach ( $to_activate as $plugin ) {
        if ( ! in_array( $plugin, $active, true ) ) {
            $active[] = $plugin;
            $changed  = true;
        }
    }

    if ( $changed ) {
        sort( $active );
        update_option( 'active_plugins', $active );
    }
}

/* =====================================================================
   2. CREAR FORMULARIO DE CONTACT FORM 7
   ===================================================================== */
function bworld_create_cf7_form() {
    // Comprueba si ya existe un formulario CF7
    $existing = get_posts( [
        'post_type'      => 'wpcf7_contact_form',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
    ] );

    if ( ! empty( $existing ) ) {
        return $existing[0]->ID;
    }

    // Crea el formulario si CF7 está activo
    if ( ! function_exists( 'wpcf7_contact_form' ) ) {
        // CF7 aún no está cargado, se creará en la próxima carga
        return 0;
    }

    $form_id = wp_insert_post( [
        'post_title'   => 'Formulario de contacto',
        'post_type'    => 'wpcf7_contact_form',
        'post_status'  => 'publish',
        'post_content' => '',
    ] );

    if ( ! is_wp_error( $form_id ) ) {
        $form_body = '<label>Tu nombre (obligatorio)<br>
[text* your-name autocomplete:name]</label>

<label>Tu correo electrónico (obligatorio)<br>
[email* your-email autocomplete:email]</label>

<label>Asunto<br>
[text your-subject]</label>

<label>Tu mensaje<br>
[textarea your-message]</label>

[submit "Enviar mensaje"]';

        update_post_meta( $form_id, '_form',    $form_body );
        update_post_meta( $form_id, '_mail',    [
            'active'    => true,
            'recipient' => get_option( 'admin_email' ),
            'sender'    => 'B-World <wordpress@' . parse_url( home_url(), PHP_URL_HOST ) . '>',
            'subject'   => 'Nuevo mensaje de contacto – [your-subject]',
            'body'      => "De: [your-name] <[your-email]>\nAsunto: [your-subject]\n\nMensaje:\n[your-message]\n\n---\nEnviado desde " . home_url(),
            'additional_headers' => 'Reply-To: [your-email]',
            'attachments' => '',
            'use_html'   => false,
            'exclude_blank' => false,
        ] );
        update_post_meta( $form_id, '_mail_2',  [ 'active' => false ] );
        update_post_meta( $form_id, '_messages', [] );
        update_post_meta( $form_id, '_additional_settings', '' );
    }

    return is_wp_error( $form_id ) ? 0 : $form_id;
}

/* =====================================================================
   3. CREAR PÁGINAS REQUERIDAS
   ===================================================================== */
function bworld_create_pages( $cf7_id ) {
    $pages = [

        // ── NOSOTROS ──────────────────────────────────────────────────
        'nosotros' => [
            'title'   => 'Nosotros',
            'slug'    => 'nosotros',
            'content' => '
<h1>Nuestra Historia</h1>
<p>B-World nació en 2020 con una idea sencilla pero poderosa: acercar los mejores libros del mundo a cada lector, sin importar donde se encuentre. Lo que comenzó como una pequeña selección de bestsellers internacionales se ha convertido en una de las librerías online de referencia en España.</p>
<p>Creemos firmemente que los libros cambian vidas, amplían horizontes y conectan culturas. Por eso, en B-World encontrarás desde las últimas novedades literarias hasta clásicos imprescindibles, en géneros tan variados como la fantasía épica, el thriller, la autoayuda, la biografía y mucho más.</p>

<h2>Misión</h2>
<p>Conectar lectores con los libros que transforman su manera de ver el mundo, ofreciendo una experiencia de compra sencilla, segura y apasionante.</p>

<h2>Visión</h2>
<p>Ser la librería online de referencia en habla hispana, reconocida por la calidad de su selección, la excelencia en el servicio al cliente y su compromiso con el fomento de la lectura.</p>

<h2>Nuestros Valores</h2>
<ul>
<li><strong>Pasión por la lectura:</strong> Somos lectores antes que vendedores. Cada título que seleccionamos lo hacemos con criterio y entusiasmo.</li>
<li><strong>Accesibilidad:</strong> Creemos que la cultura no debe tener barreras. Trabajamos para que los mejores libros lleguen a todos.</li>
<li><strong>Calidad:</strong> Solo trabajamos con editoriales y distribuidores de confianza, garantizando la mejor edición de cada obra.</li>
<li><strong>Confianza:</strong> Tu privacidad y seguridad son prioritarias. Compra con total tranquilidad.</li>
<li><strong>Sostenibilidad:</strong> Apostamos por el embalaje reciclado y el envío responsable.</li>
</ul>

<h2>Nuestro Equipo</h2>
<p>Detrás de B-World hay un equipo de lectores apasionados, expertos en literatura y comprometidos con brindarte la mejor experiencia de compra. Desde nuestros especialistas en selección editorial hasta nuestro equipo de atención al cliente, todos compartimos el mismo amor por los libros.</p>
',
        ],

        // ── SERVICIOS ────────────────────────────────────────────────
        'servicios' => [
            'title'   => 'Servicios',
            'slug'    => 'servicios',
            'content' => '
<h1>Nuestros Servicios</h1>
<p>En B-World no solo vendemos libros, ofrecemos una experiencia de lectura completa. Descubre todo lo que tenemos para ti:</p>

<h2>📦 Venta de Libros Físicos</h2>
<p>Explora nuestro amplio catálogo de libros en formato físico: tapa dura, tapa blanda y ediciones especiales. Contamos con las últimas novedades internacionales y clásicos de todos los géneros. Envío a toda España en 24-48 horas.</p>

<h2>📱 Libros Digitales (eBook)</h2>
<p>¿Prefieres leer en tu dispositivo? Disponemos de un creciente catálogo de eBooks en formato EPUB y PDF, compatibles con todos los lectores electrónicos y aplicaciones de lectura.</p>

<h2>🚀 Envío Express</h2>
<p>¿Lo quieres ya? Con nuestro servicio de envío express recibirás tu pedido en menos de 24 horas (en días laborables y en las principales ciudades españolas). Perfecto para regalos de última hora.</p>

<h2>🎁 Pack Regalo</h2>
<p>¿Regalar un libro? Lo hacemos especial. Añade nuestro servicio de empaquetado regalo e incluye una tarjeta personalizada con tu mensaje. Ideal para cumpleaños, Navidades o cualquier ocasión especial.</p>

<h2>📚 Club de Lectura B-World</h2>
<p>Únete a nuestra comunidad de lectores. Cada mes seleccionamos un libro para leer juntos y debatir en nuestro foro. Los miembros disfrutan de descuentos exclusivos, acceso anticipado a novedades y eventos virtuales con autores.</p>

<h2>🔍 Recomendaciones Personalizadas</h2>
<p>¿No sabes qué leer? Nuestro equipo de expertos literarios puede ayudarte a encontrar tu próxima lectura favorita. Cuéntanos tus gustos y te recomendaremos títulos adaptados a ti.</p>

<h2>📦 Suscripción Mensual</h2>
<p>Déjate sorprender con nuestra caja literaria mensual. Recibirás en casa una selección curada de 2-3 libros basada en tus preferencias de género, junto con sorpresas literarias exclusivas.</p>
',
        ],

        // ── BLOG ─────────────────────────────────────────────────────
        'blog' => [
            'title'   => 'Blog',
            'slug'    => 'blog',
            'content' => '',
        ],

        // ── CONTACTO ─────────────────────────────────────────────────
        'contacto' => [
            'title'   => 'Contacto',
            'slug'    => 'contacto',
            'content' => bworld_get_contacto_content( $cf7_id ),
        ],

        // ── POLÍTICA DE PRIVACIDAD ────────────────────────────────────
        'privacidad' => [
            'title'   => 'Política de Privacidad',
            'slug'    => 'politica-de-privacidad',
            'content' => '
<h1>Política de Privacidad</h1>
<p>En <strong>B-World</strong> nos comprometemos a proteger tu privacidad y a tratar tus datos personales con total transparencia, de acuerdo con el Reglamento General de Protección de Datos (RGPD) y la Ley Orgánica de Protección de Datos y garantía de los derechos digitales (LOPDGDD).</p>

<h2>Responsable del tratamiento</h2>
<ul>
<li><strong>Denominación:</strong> B-World</li>
<li><strong>Dirección:</strong> Calle Gran Vía 45, 28013 Madrid, España</li>
<li><strong>Correo electrónico:</strong> info@b-world.es</li>
</ul>

<h2>Datos que recopilamos</h2>
<p>Recopilamos los datos personales que nos proporcionas voluntariamente al:</p>
<ul>
<li>Registrarte como cliente en nuestra tienda online.</li>
<li>Realizar un pedido.</li>
<li>Suscribirte a nuestro boletín de noticias.</li>
<li>Enviarnos un mensaje a través del formulario de contacto.</li>
</ul>
<p>Los datos que podemos recopilar incluyen: nombre, apellidos, dirección de correo electrónico, dirección postal, número de teléfono e información de pago.</p>

<h2>Finalidad del tratamiento</h2>
<p>Utilizamos tus datos para:</p>
<ul>
<li>Gestionar tu cuenta de usuario y procesar tus pedidos.</li>
<li>Enviarte comunicaciones relacionadas con tus compras.</li>
<li>Enviarte nuestro boletín de noticias (solo si has dado tu consentimiento).</li>
<li>Mejorar nuestros productos y servicios.</li>
<li>Cumplir con obligaciones legales.</li>
</ul>

<h2>Tus derechos</h2>
<p>Tienes derecho a acceder, rectificar, suprimir, limitar el tratamiento, oponerte y solicitar la portabilidad de tus datos. Puedes ejercer estos derechos enviándonos un correo a <strong>info@b-world.es</strong>.</p>

<h2>Cookies</h2>
<p>Nuestro sitio web utiliza cookies propias y de terceros para mejorar tu experiencia de navegación, analizar el tráfico y personalizar el contenido. Puedes configurar o rechazar el uso de cookies en cualquier momento desde la configuración de tu navegador.</p>

<h2>Seguridad</h2>
<p>Aplicamos medidas técnicas y organizativas adecuadas para proteger tus datos contra el acceso no autorizado, la pérdida o la alteración. Las transacciones de pago se realizan a través de pasarelas seguras con cifrado SSL.</p>

<h2>Modificaciones</h2>
<p>Nos reservamos el derecho a actualizar esta política de privacidad en cualquier momento. Te notificaremos cualquier cambio relevante a través de nuestro sitio web.</p>
<p><em>Última actualización: Mayo 2026</em></p>
',
        ],

        // ── TÉRMINOS Y CONDICIONES ────────────────────────────────────
        'terminos' => [
            'title'   => 'Términos y Condiciones',
            'slug'    => 'terminos-y-condiciones',
            'content' => '
<h1>Términos y Condiciones de Uso</h1>
<p>Al acceder y utilizar el sitio web de <strong>B-World</strong> (https://b-world.es), aceptas los presentes términos y condiciones en su totalidad. Si no estás de acuerdo, te rogamos que no utilices este sitio.</p>

<h2>1. Propiedad intelectual</h2>
<p>Todo el contenido de este sitio web (textos, imágenes, logotipos, diseño) es propiedad de B-World y está protegido por las leyes de propiedad intelectual. Queda prohibida su reproducción sin autorización expresa.</p>

<h2>2. Uso del sitio</h2>
<p>Este sitio está destinado a uso personal y no comercial. No está permitido utilizar el sitio para fines ilegales o contrarios a estos términos.</p>

<h2>3. Compras y pagos</h2>
<p>Los precios indicados incluyen el IVA aplicable. B-World se reserva el derecho de modificar los precios sin previo aviso. Los pedidos confirmados se procesarán al precio vigente en el momento de la compra.</p>

<h2>4. Política de devoluciones</h2>
<p>Dispones de 14 días naturales desde la recepción del pedido para solicitar la devolución de cualquier artículo en perfecto estado. Consulta nuestra política completa de devoluciones para más información.</p>

<h2>5. Limitación de responsabilidad</h2>
<p>B-World no se hace responsable de los daños derivados del uso incorrecto del sitio o de la información proporcionada en él.</p>

<h2>6. Ley aplicable</h2>
<p>Estos términos se rigen por la legislación española. Cualquier controversia se someterá a los tribunales competentes de Madrid.</p>
<p><em>Última actualización: Mayo 2026</em></p>
',
        ],
    ];

    $created = [];
    foreach ( $pages as $key => $data ) {
        // Comprueba si ya existe por slug
        $existing = get_page_by_path( $data['slug'], OBJECT, 'page' );
        if ( $existing ) {
            $created[ $key ] = $existing->ID;
            continue;
        }

        $id = wp_insert_post( [
            'post_title'   => $data['title'],
            'post_name'    => $data['slug'],
            'post_content' => $data['content'],
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_author'  => 1,
        ] );

        if ( ! is_wp_error( $id ) ) {
            $created[ $key ] = $id;
        }
    }

    // Guarda IDs para usarlos en el menú
    update_option( 'bworld_page_ids', $created );

    return $created;
}

function bworld_get_contacto_content( $cf7_id ) {
    $form_shortcode = $cf7_id
        ? '[contact-form-7 id="' . intval( $cf7_id ) . '" title="Formulario de contacto"]'
        : '<p><em>El formulario de contacto se configurará automáticamente al activar Contact Form 7. Por favor, recarga la página.</em></p>';

    return '
<h1>Contacto</h1>
<p>¿Tienes alguna pregunta, sugerencia o incidencia con tu pedido? Estamos aquí para ayudarte. Rellena el formulario y te responderemos en menos de 24 horas.</p>

<div style="display:flex; flex-wrap:wrap; gap:40px; margin-top:30px;">
<div style="flex:1; min-width:280px;">
<h2>Envíanos un mensaje</h2>
' . $form_shortcode . '
</div>
<div style="flex:1; min-width:280px;">
<h2>Datos de contacto</h2>
<p>
<strong>B-World Librería Online</strong><br>
Calle Gran Vía 45<br>
28013 Madrid, España
</p>
<p>📞 <a href="tel:+34912345678">+34 912 345 678</a></p>
<p>✉️ <a href="mailto:info@b-world.es">info@b-world.es</a></p>
<p>🕐 Atención al cliente:<br>Lun–Vie: 9:00–18:00 h</p>

<h2>Síguenos</h2>
<p>
<a href="https://instagram.com/bworld_libros" target="_blank" rel="noopener noreferrer">Instagram</a> |
<a href="https://twitter.com/bworld_libros" target="_blank" rel="noopener noreferrer">Twitter/X</a> |
<a href="https://facebook.com/bworldlibros" target="_blank" rel="noopener noreferrer">Facebook</a>
</p>
</div>
</div>

<div style="margin-top:40px;">
<h2>Encuéntranos</h2>
<iframe
  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3037.0!2d-3.7038!3d40.4168!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0xd42289b0b9a3791%3A0x7d4f7dd9da15fc05!2sGran+V%C3%ADa%2C+Madrid!5e0!3m2!1ses!2ses!4v1"
  width="100%"
  height="400"
  style="border:0; border-radius:8px;"
  allowfullscreen=""
  loading="lazy"
  referrerpolicy="no-referrer-when-downgrade">
</iframe>
</div>
';
}

/* =====================================================================
   4. CREAR POSTS DEL BLOG
   ===================================================================== */
function bworld_create_blog_posts() {
    // Categorías del blog
    $categories = [
        'Recomendaciones'     => 'recomendaciones',
        'Novedades'           => 'novedades',
        'Consejos Literarios' => 'consejos-literarios',
        'Noticias'            => 'noticias',
    ];

    $cat_ids = [];
    foreach ( $categories as $name => $slug ) {
        $term = get_term_by( 'slug', $slug, 'category' );
        if ( $term ) {
            $cat_ids[ $slug ] = $term->term_id;
        } else {
            $result = wp_insert_term( $name, 'category', [ 'slug' => $slug ] );
            if ( ! is_wp_error( $result ) ) {
                $cat_ids[ $slug ] = $result['term_id'];
            }
        }
    }

    // Etiquetas
    $tags = [ 'libros', 'lectura', 'bestseller', 'fantasy', 'thriller', 'autoayuda', 'novela', 'reseña', 'novedades-2026', 'recomendaciones' ];
    foreach ( $tags as $tag ) {
        if ( ! get_term_by( 'slug', $tag, 'post_tag' ) ) {
            wp_insert_term( ucfirst( str_replace( '-', ' ', $tag ) ), 'post_tag', [ 'slug' => $tag ] );
        }
    }

    $posts = [
        [
            'title'      => 'Los mejores libros de fantasía épica que no puedes perderte en 2026',
            'slug'       => 'mejores-libros-fantasia-epica-2026',
            'excerpt'    => 'Descubre nuestra selección de los títulos de fantasía épica más esperados del año. Desde la continuación de grandes sagas hasta nuevas voces que están revolucionando el género.',
            'content'    => '
<p>La fantasía épica sigue siendo uno de los géneros más apasionantes de la literatura contemporánea. Si eres fan de mundos imaginarios, magia y aventuras de escala monumental, este año tiene reservadas grandes sorpresas para ti.</p>

<h2>El nombre del viento – Patrick Rothfuss</h2>
<p>Si todavía no has leído las crónicas de Kvothe, no esperes más. La historia del mago más grande de su época narrada en primera persona es una de las experiencias literarias más ricas que puedes tener. Rothfuss crea un mundo tan detallado y una voz tan única que es imposible no quedar atrapado desde las primeras páginas.</p>

<h2>The Way of Kings – Brandon Sanderson</h2>
<p>Sanderson es el rey indiscutible de la fantasía épica actual. The Stormlight Archive es su obra más ambiciosa: un mundo devastado por tormentas, caballeros radiantes y una conspiración que abarca milenios. Si buscas una saga para los próximos años, esta es tu respuesta.</p>

<h2>Seis de cuervos – Leigh Bardugo</h2>
<p>Para los que buscan fantasía con más ritmo y personajes complejos, el dueto de Seis de cuervos es imprescindible. Un atraco imposible, un grupo de marginados y una ciudad de intrigas. Una delicia de principio a fin.</p>

<h2>¿Por qué leer fantasía épica?</h2>
<p>La fantasía épica no solo entretiene; desarrolla la empatía, la imaginación y la capacidad de ver el mundo desde perspectivas completamente diferentes. A través de mundos imaginarios exploramos las grandes preguntas humanas: el bien y el mal, la lealtad, el sacrificio y el poder.</p>

<p>¿Tienes algún título favorito de fantasía épica? ¡Cuéntanoslo en los comentarios!</p>
',
            'categories' => [ 'recomendaciones' ],
            'tags'       => [ 'libros', 'fantasy', 'bestseller', 'recomendaciones' ],
        ],
        [
            'title'      => 'Guía definitiva para elegir tu próxima lectura',
            'slug'       => 'guia-elegir-proxima-lectura',
            'excerpt'    => '¿No sabes qué leer a continuación? Te damos los mejores consejos para encontrar ese libro que no podrás soltar.',
            'content'    => '
<p>Uno de los problemas más comunes entre los lectores habituales es saber qué libro elegir cuando tienes decenas en la lista de espera (o, lo que es peor, cuando no sabes por dónde empezar). Aquí tienes nuestra guía para tomar la mejor decisión.</p>

<h2>1. Identifica tus géneros favoritos</h2>
<p>¿Qué te ha apasionado más de los últimos libros que leíste? El género es el primer filtro. Si amas los thrillers psicológicos, autores como Gillian Flynn o Tana French son apuestas seguras. Si prefieres la autoayuda, James Clear o Brené Brown no te decepcionarán.</p>

<h2>2. Lee las primeras páginas antes de comprometerte</h2>
<p>Muchas librerías online (incluyendo la nuestra) ofrecen una vista previa de los primeros capítulos. Aprovéchala. Si las primeras cinco páginas no te enganchan, es probable que el libro no sea para ti en este momento.</p>

<h2>3. Consulta reseñas de lectores reales</h2>
<p>Las reseñas de lectores son más fiables que las de la contraportada. Plataformas como Goodreads o los comentarios de los clientes en nuestra tienda te darán una perspectiva honesta sobre el libro.</p>

<h2>4. Alterna géneros para evitar la fatiga lectora</h2>
<p>Si llevas semanas leyendo thrillers, puede que necesites un cambio. Intercalar un libro de humor, una novela gráfica o un ensayo breve puede renovar tu entusiasmo lector.</p>

<h2>5. Fíate de las recomendaciones personalizadas</h2>
<p>En B-World contamos con un equipo de lectores expertos que pueden ayudarte a encontrar tu próximo libro favorito. No dudes en contactarnos si necesitas una recomendación personalizada.</p>

<p><strong>Recuerda:</strong> no hay libros malos, solo libros que no son el momento adecuado para cada lector.</p>
',
            'categories' => [ 'consejos-literarios' ],
            'tags'       => [ 'lectura', 'recomendaciones', 'libros' ],
        ],
        [
            'title'      => 'Por qué leer es el mejor hábito que puedes cultivar',
            'slug'       => 'por-que-leer-mejor-habito',
            'excerpt'    => 'La ciencia lo confirma: leer regularmente mejora la memoria, reduce el estrés y aumenta la empatía. Descubre todos los beneficios de hacer de la lectura un hábito diario.',
            'content'    => '
<p>En un mundo dominado por las notificaciones, los vídeos cortos y la gratificación instantánea, encontrar tiempo para leer puede parecer un lujo. Pero la ciencia lleva décadas diciéndonos que la lectura es uno de los mejores hábitos que podemos incorporar a nuestra vida.</p>

<h2>Mejora tu memoria y concentración</h2>
<p>Cada vez que lees una novela, tu cerebro está trazando conexiones complejas entre personajes, tramas y escenarios. Este ejercicio mental fortalece la memoria y entrena la capacidad de concentración, habilidades que se traducen en un mejor rendimiento en todas las áreas de la vida.</p>

<h2>Reduce el estrés</h2>
<p>Un estudio de la Universidad de Sussex demostró que seis minutos de lectura pueden reducir los niveles de estrés hasta en un 68%. Más eficaz que un paseo o escuchar música. ¿Necesitas más razones?</p>

<h2>Aumenta la empatía</h2>
<p>Ponerse en la piel de un personaje ficticio activa los mismos circuitos neuronales que la empatía real. Los lectores habituales de ficción son más capaces de comprender las emociones y perspectivas de los demás.</p>

<h2>Expande tu vocabulario y habilidades comunicativas</h2>
<p>Cuanto más lees, mayor es tu exposición a palabras y estructuras gramaticales diversas. Esto no solo enriquece tu vocabulario, sino que también mejora tu capacidad para expresarte con claridad y precisión.</p>

<h2>¿Cómo crear el hábito de lectura?</h2>
<p>El secreto está en la constancia, no en la cantidad. Empieza con 15 minutos al día, elige libros que realmente te apasionen y establece un momento fijo (antes de dormir, con el café de la mañana). En pocas semanas, leer será una necesidad, no una obligación.</p>

<p>¡En B-World estamos aquí para ayudarte a encontrar ese libro que te convertirá en un lector de por vida!</p>
',
            'categories' => [ 'consejos-literarios' ],
            'tags'       => [ 'lectura', 'autoayuda', 'libros' ],
        ],
        [
            'title'      => 'Novedades literarias de mayo 2026: los títulos del mes',
            'slug'       => 'novedades-literarias-mayo-2026',
            'excerpt'    => 'El mes de mayo llega cargado de estrenos literarios. Repasamos los títulos más esperados que ya están disponibles en nuestra tienda.',
            'content'    => '
<p>Mayo es uno de los meses más generosos del año en cuanto a novedades literarias. Las editoriales aprovechan la primavera para lanzar algunos de sus títulos más esperados. En B-World te traemos un resumen de las novedades más destacadas que ya puedes encontrar en nuestra tienda.</p>

<h2>Ficción</h2>
<p>Este mes llegan varios títulos de autoras que han dominado las listas de bestsellers internacionales. La combinación de romance, misterio y prosa elegante que caracteriza a las novelas más vendidas del momento sigue siendo la fórmula ganadora. Busca nuestras secciones de <strong>Thriller y Misterio</strong> y <strong>Suspenso y Romance</strong> para los mejores títulos.</p>

<h2>No ficción</h2>
<p>Los libros de autoayuda y productividad siguen siendo los más vendidos a nivel global. Si buscas herramientas prácticas para mejorar tu vida personal o profesional, este mes hay varias opciones de calidad. Consulta nuestra categoría de <strong>Autoayuda y Productividad</strong>.</p>

<h2>Fantasía y Ciencia Ficción</h2>
<p>Los fans de la fantasía épica y la ciencia ficción tienen motivos para celebrar. Nuevas entregas de sagas consolidadas y debuts prometedores completan un catálogo que no para de crecer. Explora nuestra sección de <strong>Fantasía</strong> para no perderte nada.</p>

<h2>¿Cómo estar siempre al día?</h2>
<p>Suscríbete a nuestro boletín y te avisaremos cada vez que lleguen nuevas novedades a nuestra tienda. También puedes seguirnos en redes sociales para estar al tanto de promociones exclusivas y eventos literarios.</p>

<p>¡Feliz lectura desde el equipo de B-World! 📚</p>
',
            'categories' => [ 'novedades' ],
            'tags'       => [ 'novedades-2026', 'libros', 'bestseller', 'novela' ],
        ],
        [
            'title'      => 'Reseña: "Atomic Habits" de James Clear – El libro que cambiará tu vida',
            'slug'       => 'resena-atomic-habits-james-clear',
            'excerpt'    => 'Atomic Habits lleva más de 5 años en las listas de bestsellers y no es casualidad. Analizamos por qué este libro sobre hábitos se ha convertido en una obra de referencia.',
            'content'    => '
<p><strong>Título:</strong> Atomic Habits<br>
<strong>Autor:</strong> James Clear<br>
<strong>Género:</strong> Autoayuda / Productividad<br>
<strong>Valoración:</strong> ⭐⭐⭐⭐⭐ (5/5)</p>

<h2>¿De qué trata el libro?</h2>
<p>James Clear es experto en hábitos y su libro Atomic Habits (Hábitos Atómicos en español) presenta un sistema práctico y basado en la ciencia para construir buenos hábitos, eliminar los malos y dominar los pequeños comportamientos que conducen a resultados extraordinarios.</p>

<p>El título hace referencia al concepto de "cambios atómicos": pequeñas mejoras del 1% que, acumuladas con el tiempo, producen resultados extraordinarios.</p>

<h2>¿Por qué deberías leerlo?</h2>
<p>A diferencia de otros libros de autoayuda que prometen cambios mágicos, Clear ofrece estrategias concretas y aplicables desde el primer día. El libro está plagado de ejemplos reales: atletas olímpicos, empresas de éxito y personas ordinarias que transformaron su vida cambiando pequeñas rutinas.</p>

<p>Los cuatro pasos del sistema de Clear (hacerlo obvio, hacerlo atractivo, hacerlo sencillo y hacerlo satisfactorio) son fáciles de recordar y de aplicar en cualquier área de la vida.</p>

<h2>Conclusión</h2>
<p>Atomic Habits es uno de esos libros que recomendarías a cualquier persona, independientemente de su edad o situación. Es práctico, bien escrito y, sobre todo, funciona. No es casualidad que lleve más de cinco años en las listas de bestsellers mundiales.</p>

<p><strong>Disponible en B-World en formato físico y eBook.</strong></p>
',
            'categories' => [ 'recomendaciones' ],
            'tags'       => [ 'autoayuda', 'bestseller', 'reseña', 'lectura' ],
        ],
    ];

    foreach ( $posts as $post_data ) {
        // Comprueba si ya existe por slug
        $existing = get_page_by_path( $post_data['slug'], OBJECT, 'post' );
        if ( $existing ) {
            continue;
        }

        // Obtiene IDs de categorías
        $post_cats = [];
        foreach ( $post_data['categories'] as $cat_slug ) {
            if ( isset( $cat_ids[ $cat_slug ] ) ) {
                $post_cats[] = $cat_ids[ $cat_slug ];
            }
        }

        $post_id = wp_insert_post( [
            'post_title'   => $post_data['title'],
            'post_name'    => $post_data['slug'],
            'post_excerpt' => $post_data['excerpt'],
            'post_content' => $post_data['content'],
            'post_status'  => 'publish',
            'post_type'    => 'post',
            'post_author'  => 1,
            'post_category' => $post_cats,
        ] );

        if ( ! is_wp_error( $post_id ) && ! empty( $post_data['tags'] ) ) {
            wp_set_post_tags( $post_id, $post_data['tags'] );
        }
    }
}

/* =====================================================================
   5. CONFIGURAR MENÚ DE NAVEGACIÓN
   ===================================================================== */
function bworld_setup_navigation_menu() {
    $menu_name = 'Menú principal';
    $menu_slug = 'menu-principal';

    // Comprueba si ya existe
    $existing_menu = wp_get_nav_menu_object( $menu_slug );
    if ( ! $existing_menu ) {
        $menu_id = wp_create_nav_menu( $menu_name );
        if ( is_wp_error( $menu_id ) ) {
            return;
        }
    } else {
        $menu_id = $existing_menu->term_id;
        // Borra los ítems actuales para reconstruirlo limpio
        $items = wp_get_nav_menu_items( $menu_id );
        if ( $items ) {
            foreach ( $items as $item ) {
                wp_delete_post( $item->ID, true );
            }
        }
    }

    // Obtener IDs de páginas
    $inicio_page   = get_page_by_path( 'inicio',                OBJECT, 'page' );
    $nosotros_page = get_page_by_path( 'nosotros',              OBJECT, 'page' );
    $servicios_page = get_page_by_path( 'servicios',            OBJECT, 'page' );
    $blog_page     = get_page_by_path( 'blog',                  OBJECT, 'page' );
    $contacto_page = get_page_by_path( 'contacto',              OBJECT, 'page' );

    $menu_items = [
        [ 'title' => 'Inicio',    'page' => $inicio_page,    'order' => 1 ],
        [ 'title' => 'Nosotros',  'page' => $nosotros_page,  'order' => 2 ],
        [ 'title' => 'Servicios', 'page' => $servicios_page, 'order' => 3 ],
        [ 'title' => 'Blog',      'page' => $blog_page,      'order' => 4 ],
        [ 'title' => 'Contacto',  'page' => $contacto_page,  'order' => 5 ],
    ];

    foreach ( $menu_items as $item ) {
        if ( ! $item['page'] ) {
            continue;
        }
        wp_update_nav_menu_item( $menu_id, 0, [
            'menu-item-title'     => $item['title'],
            'menu-item-object'    => 'page',
            'menu-item-object-id' => $item['page']->ID,
            'menu-item-type'      => 'post_type',
            'menu-item-status'    => 'publish',
            'menu-item-position'  => $item['order'],
        ] );
    }

    // Asigna el menú a la ubicación 'menu' (Hello Elementor) y 'primary'
    $locations = get_theme_mod( 'nav_menu_locations', [] );
    $locations['menu']    = $menu_id;
    $locations['primary'] = $menu_id;
    set_theme_mod( 'nav_menu_locations', $locations );

    update_option( 'bworld_main_menu_id', $menu_id );
}

/* =====================================================================
   6. CONFIGURAR PÁGINA DE BLOG
   ===================================================================== */
function bworld_set_blog_page() {
    $blog_page = get_page_by_path( 'blog', OBJECT, 'page' );
    if ( $blog_page ) {
        // Establece la página de inicio estática y la página de blog
        $front_id = get_option( 'page_on_front' );
        if ( ! $front_id ) {
            $inicio = get_page_by_path( 'inicio', OBJECT, 'page' );
            if ( $inicio ) {
                update_option( 'show_on_front', 'page' );
                update_option( 'page_on_front', $inicio->ID );
            }
        }
        update_option( 'page_for_posts', $blog_page->ID );
    }
}
