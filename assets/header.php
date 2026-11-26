<?php
/*
 * Cabecera común.
 * Variables que puede definir cada página ANTES del include:
 *   $titulo       -> <title> y og:title
 *   $descripcion  -> meta description y og:description
 *   $robots       -> meta robots (por defecto "index, follow")
 *   $canonical    -> URL canónica (por defecto, la URL actual sin parámetros)
 *   $og_imagen    -> imagen para redes (por defecto /imagenes/imagenopengraph.png)
 *   $nueva_web    -> true para usar el diseño nuevo (css/web.css + menú nuevo).
 *                    Sin definir, se mantiene el diseño antiguo de los ejercicios.
 */
include_once $_SERVER['DOCUMENT_ROOT']. '/assets/functions.php';

$titulo      = empty($titulo) ? "Página sin metatittle" : $titulo;
$robots      = empty($robots) ? "index, follow" : $robots;
$esquema     = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$dominio     = $esquema . '://' . $_SERVER['HTTP_HOST'];
$ruta_actual = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$canonical   = empty($canonical) ? $dominio . $ruta_actual : $canonical;
$og_imagen   = empty($og_imagen) ? $dominio . '/imagenes/imagenopengraph.png' : $og_imagen;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?php echo htmlspecialchars($titulo); ?></title>
<?php if (!empty($descripcion)) { ?>
    <meta name="description" content="<?php echo htmlspecialchars($descripcion); ?>">
<?php } ?>
    <meta name="robots" content="<?php echo htmlspecialchars($robots); ?>">
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical); ?>">

    <meta property="og:locale" content="es_ES">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Ana Escarcena · SEO y diseño web">
    <meta property="og:title" content="<?php echo htmlspecialchars($titulo); ?>">
<?php if (!empty($descripcion)) { ?>
    <meta property="og:description" content="<?php echo htmlspecialchars($descripcion); ?>">
<?php } ?>
    <meta property="og:url" content="<?php echo htmlspecialchars($canonical); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($og_imagen); ?>">
    <meta name="twitter:card" content="summary_large_image">

<?php if (!empty($nueva_web)) { ?>
    <link rel="preload" href="/css/woff/nunito-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="/css/nunito.css">
    <link rel="stylesheet" href="/css/web.css">
<?php } else { ?>
    <link rel="stylesheet" href="/css/estilo.css">
<?php } ?>
</head>

<body>
<?php if (!empty($nueva_web)) { ?>
    <a class="saltar" href="#contenido">Saltar al contenido</a>
    <header class="cabecera">
        <div class="cabecera__interior">
            <a class="logo" href="/">
                <span class="logo__marca">AE</span>
                <span class="logo__texto">Ana Escarcena<small>SEO y diseño web</small></span>
            </a>
            <button class="menu-boton" type="button" aria-expanded="false" aria-controls="menu-principal">
                <span class="menu-boton__icono" aria-hidden="true"></span>
                <span class="menu-boton__texto">Menú</span>
            </button>
            <nav id="menu-principal" class="nav" aria-label="Menú principal">
                <ul class="nav__lista">
                    <?php
                    $menu = [
                        '/'              => 'Inicio',
                        '/web'           => 'Diseño web',
                        '/web/wordpress' => 'WordPress',
                        '/seo-estepona'  => 'SEO Estepona',
                        '/precios'       => 'Precios',
                        '/blog'          => 'Blog',
                        '/sobre-mi'      => 'Sobre mí',
                    ];
                    foreach ($menu as $enlace => $texto) {
                        $activo = ($ruta_actual === $enlace) ? ' aria-current="page"' : '';
                        echo '<li><a href="' . $enlace . '"' . $activo . '>' . $texto . '</a></li>';
                    }
                    ?>
                    <li><a class="boton boton--primario boton--pequeno" href="/contacto"<?php echo ($ruta_actual === '/contacto') ? ' aria-current="page"' : ''; ?>>Pide presupuesto</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main id="contenido">
<?php } else { ?>
    <header>
        <nav id="menu-principal">
            <ul class="menu">
                <li><a href="/">Inicio</a>
                </li><li><a href="/quienes-somos">Quiénes Somos</a>
                </li><li><a href="/contacto">Contacto</a>
                </li><li><a href="/carpeta/archivo-carpeta">Archivo dentro de carpeta</a>
                </li><li><a href="/nuevo">Nueva página redirección</a>
                </li><li><a href="/basica">Web básica</a>
                </li><li><a href="/practicas">Prácticas</a>
                </li>
            </ul>
            </nav>
        </header>
<?php } ?>
