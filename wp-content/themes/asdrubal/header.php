<!DOCTYPE html>
<html <?php language_attributes(); ?>>

    <head><meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="preload" href="<?php echo get_template_directory_uri(); ?>/assets/fonts/nunito-latin.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/assets/css/tema.css?v=1" type="text/css" media="all">
<?php
/* Antes se cargaba style.css (estilos de los ejercicios del máster).
   Se sustituye por assets/css/tema.css con el diseño aprobado (paleta H, 28/11/2026).
   style.css se conserva: WordPress lo necesita para identificar el tema. */
?>

<?php /*
    <link rel="stylesheet" href="/css/estilo.css">

<title>
    <?php
    if (empty($titulo)) {
    echo "Página sin metatittle";
    }

    else {
        echo $titulo ;
    }


    include_once $_SERVER['DOCUMENT_ROOT']. '/assets/functions.php';

    </title>
    */

    ?>

<?php include get_template_directory() . '/plantillas/components/metas-seo.php';
wp_head();
?>

</head>

<body <?php body_class(); ?>>
    <a class="saltar" href="#contenido">Saltar al contenido</a>

    <div class="aviso-superior">
        SEO y diseño web en Málaga, Estepona y en remoto · <a href="<?php echo esc_url(home_url('/contacto/')); ?>">Pide presupuesto sin compromiso</a>
    </div>

    <header class="cabecera">
        <div class="contenedor cabecera__fila">
            <a class="logo" href="<?php echo esc_url(home_url('/')); ?>">
                <span class="logo__barra" aria-hidden="true"></span>
                <span class="logo__texto"><strong>ANA ESCARCENA</strong><small>SEO &amp; diseño web</small></span>
            </a>

            <button class="menu-boton" type="button" aria-expanded="false" aria-controls="menu-principal">Menú</button>

            <nav id="menu-principal" class="nav-principal" aria-label="Menú principal">
                <?php
                // Menú editable desde Apariencia → Menús (ubicación "Menú principal")
                wp_nav_menu(array(
                    'theme_location' => 'principal',
                    'container'      => false,
                    'menu_class'     => 'menu',
                    'fallback_cb'    => false,
                ));
                ?>
            </nav>

            <a class="boton boton--primario boton--pequeno cabecera__cta" href="<?php echo esc_url(home_url('/contacto/')); ?>">Pide presupuesto</a>
        </div>
    </header>

    <main id="contenido">
