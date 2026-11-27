<?php
$plantillas = __DIR__ .'/plantillas/';

// Activar la imagen destacada en entradas y páginas
add_theme_support('post-thumbnails');

function tresposts (){
        $plantillas = __DIR__ .'/plantillas/';
    include $plantillas .'tresposts.php';

}
add_shortcode('lastest_posts', 'tresposts');

// Menús editables desde Apariencia → Menús
register_nav_menus(array(
    'principal' => 'Menú principal',
    'pie'       => 'Menú del pie',
));

// Campos ACF de las plantillas de página
require_once __DIR__ . '/inc/acf-servicio.php';

// Migas de pan visibles + datos estructurados BreadcrumbList (arquitectura aprobada, §3.5)
function ae_migas() {
    if (is_front_page()) return;
    $elementos = array(array('nombre' => 'Inicio', 'url' => home_url('/')));
    if (is_page()) {
        foreach (array_reverse(get_post_ancestors(get_the_ID())) as $ancestro) {
            $elementos[] = array('nombre' => get_the_title($ancestro), 'url' => get_permalink($ancestro));
        }
    }
    $elementos[] = array('nombre' => get_the_title(), 'url' => '');

    echo '<nav class="migas contenedor" aria-label="Migas de pan"><ol>';
    $schema = array();
    foreach ($elementos as $i => $e) {
        echo $e['url']
            ? '<li><a href="' . esc_url($e['url']) . '">' . esc_html($e['nombre']) . '</a></li>'
            : '<li aria-current="page">' . esc_html($e['nombre']) . '</li>';
        $item = array('@type' => 'ListItem', 'position' => $i + 1, 'name' => $e['nombre']);
        if ($e['url']) $item['item'] = $e['url'];
        $schema[] = $item;
    }
    echo '</ol></nav>';
    echo '<script type="application/ld+json">' . wp_json_encode(array(
        '@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $schema,
    ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>';
}

?>

