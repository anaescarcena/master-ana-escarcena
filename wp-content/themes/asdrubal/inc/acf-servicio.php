<?php
/*
 * Campos ACF de la plantilla "Servicio" (plantillas/servicio.php).
 * Se definen en código para que estén en git; los valores se rellenan desde el editor de la página.
 */
add_action('acf/init', function () {
    if (!function_exists('acf_add_local_field_group')) return;

    acf_add_local_field_group(array(
        'key'      => 'group_plantilla_servicio',
        'title'    => 'Plantilla · Servicio',
        'position' => 'acf_after_title',
        'style'    => 'default',
        'location' => array(array(array(
            'param'    => 'page_template',
            'operator' => '==',
            'value'    => 'plantillas/servicio.php',
        ))),
        'fields'   => array(

            // --- Cabecera
            array('key' => 'field_srv_tab_cabecera', 'label' => 'Cabecera', 'type' => 'tab'),
            array('key' => 'field_srv_antetitulo', 'label' => 'Antetítulo', 'name' => 'srv_antetitulo', 'type' => 'text',
                  'instructions' => 'Texto corto en mayúsculas sobre el H1. Ej.: Diseño web en Málaga'),
            array('key' => 'field_srv_h1', 'label' => 'H1', 'name' => 'srv_h1', 'type' => 'text',
                  'instructions' => 'Si se deja vacío, se usa el título de la página. Debe incluir la keyword principal.'),
            array('key' => 'field_srv_entradilla', 'label' => 'Entradilla', 'name' => 'srv_entradilla', 'type' => 'textarea', 'rows' => 3,
                  'instructions' => '1-2 frases bajo el H1: qué ofreces y a quién.'),
            array('key' => 'field_srv_imagen', 'label' => 'Imagen de cabecera', 'name' => 'srv_imagen', 'type' => 'image',
                  'return_format' => 'url', 'preview_size' => 'medium',
                  'instructions' => 'Foto apaisada (mín. 1920 px de ancho). Se oscurece para que el texto se lea. Opcional.'),
            array('key' => 'field_srv_cta', 'label' => 'Texto del botón', 'name' => 'srv_cta', 'type' => 'text',
                  'default_value' => 'Pide presupuesto'),

            // --- Qué incluye
            array('key' => 'field_srv_tab_incluye', 'label' => 'Qué incluye', 'type' => 'tab'),
            array('key' => 'field_srv_incluye_titulo', 'label' => 'Título de la sección', 'name' => 'srv_incluye_titulo', 'type' => 'text',
                  'default_value' => 'Qué incluye'),
            array('key' => 'field_srv_incluye', 'label' => 'Elementos', 'name' => 'srv_incluye', 'type' => 'repeater',
                  'layout' => 'block', 'button_label' => 'Añadir elemento',
                  'sub_fields' => array(
                      array('key' => 'field_srv_incluye_t', 'label' => 'Título', 'name' => 'titulo', 'type' => 'text'),
                      array('key' => 'field_srv_incluye_x', 'label' => 'Texto', 'name' => 'texto', 'type' => 'textarea', 'rows' => 2),
                  )),

            // --- Cómo trabajo
            array('key' => 'field_srv_tab_pasos', 'label' => 'Cómo trabajo', 'type' => 'tab'),
            array('key' => 'field_srv_pasos_titulo', 'label' => 'Título de la sección', 'name' => 'srv_pasos_titulo', 'type' => 'text',
                  'default_value' => 'Cómo trabajo'),
            array('key' => 'field_srv_pasos', 'label' => 'Pasos', 'name' => 'srv_pasos', 'type' => 'repeater',
                  'layout' => 'block', 'button_label' => 'Añadir paso', 'max' => 6,
                  'sub_fields' => array(
                      array('key' => 'field_srv_pasos_t', 'label' => 'Título', 'name' => 'titulo', 'type' => 'text'),
                      array('key' => 'field_srv_pasos_x', 'label' => 'Texto', 'name' => 'texto', 'type' => 'textarea', 'rows' => 2),
                  )),

            // --- Relacionados
            array('key' => 'field_srv_tab_relacionados', 'label' => 'Relacionados', 'type' => 'tab'),
            array('key' => 'field_srv_relacionados', 'label' => 'Servicios relacionados', 'name' => 'srv_relacionados', 'type' => 'relationship',
                  'post_type' => array('page'), 'return_format' => 'id', 'max' => 3, 'filters' => array('search'),
                  'instructions' => 'Hasta 3 páginas. Refuerzan el enlazado interno.'),

            // --- FAQ
            array('key' => 'field_srv_tab_faq', 'label' => 'Preguntas frecuentes', 'type' => 'tab'),
            array('key' => 'field_srv_faq', 'label' => 'Preguntas', 'name' => 'srv_faq', 'type' => 'repeater',
                  'layout' => 'block', 'button_label' => 'Añadir pregunta',
                  'sub_fields' => array(
                      array('key' => 'field_srv_faq_p', 'label' => 'Pregunta', 'name' => 'pregunta', 'type' => 'text'),
                      array('key' => 'field_srv_faq_r', 'label' => 'Respuesta', 'name' => 'respuesta', 'type' => 'textarea', 'rows' => 3),
                  )),

            // --- Llamada final
            array('key' => 'field_srv_tab_cta', 'label' => 'Llamada final', 'type' => 'tab'),
            array('key' => 'field_srv_cta_titulo', 'label' => 'Título', 'name' => 'srv_cta_titulo', 'type' => 'text',
                  'default_value' => '¿Hablamos de tu proyecto?'),
            array('key' => 'field_srv_cta_texto', 'label' => 'Texto', 'name' => 'srv_cta_texto', 'type' => 'text',
                  'default_value' => 'Cuéntame qué necesitas y en qué CMS está tu web.'),
        ),
    ));
});
