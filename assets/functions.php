<?php 

function ctas(){

    echo 'holita';
}

function reutilizable1(){
?>
    <h2>Esto es un h2 para un bloque reutilizable</h2>
<?php
}

/* ---------- Componentes de la nueva web ---------- */

/*
 * Migas de pan visibles + datos estructurados BreadcrumbList.
 * $migas = ['/web' => 'Diseño web', '' => 'Página actual'] (la última sin enlace).
 */
function migas($migas){
    $dominio  = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];
    $todas    = array_merge(['/' => 'Inicio'], $migas);
    $elementos = [];
    $posicion  = 1;
?>
    <nav class="migas" aria-label="Migas de pan">
        <ol>
<?php
    foreach ($todas as $url => $texto) {
        $ultima = ($posicion === count($todas));
        if ($ultima || $url === '') {
            echo '            <li aria-current="page">' . $texto . "</li>\n";
        } else {
            echo '            <li><a href="' . $url . '">' . $texto . "</a></li>\n";
        }
        $elemento = ['@type' => 'ListItem', 'position' => $posicion, 'name' => $texto];
        if (!$ultima && $url !== '') { $elemento['item'] = $dominio . $url; }
        $elementos[] = $elemento;
        $posicion++;
    }
?>
        </ol>
    </nav>
    <script type="application/ld+json"><?php echo json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $elementos], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
<?php
}

/* Hueco reservado para una imagen que aún no tenemos. $ratio en formato CSS: "4 / 3". */
function hueco_imagen($descripcion, $ratio = "4 / 3"){
    echo '<div class="hueco" style="--ratio: ' . $ratio . '" role="img" aria-label="Imagen pendiente: ' . htmlspecialchars($descripcion) . '"><span>' . $descripcion . '</span></div>';
}

/* Cabecera de sección interior: migas, antetítulo, H1 y entradilla. */
function cabecera_pagina($antetitulo, $h1, $entradilla, $migas = []){
?>
    <section class="hero hero--interior">
        <div class="contenedor-web">
            <?php if (!empty($migas)) { migas($migas); } ?>
            <p class="antetitulo"><?php echo $antetitulo; ?></p>
            <h1><?php echo $h1; ?></h1>
            <p class="entradilla"><?php echo $entradilla; ?></p>
        </div>
    </section>
<?php
}

/* Aviso temporal para las páginas creadas pero aún sin contenido. */
function en_construccion(){
?>
    <section class="seccion">
        <div class="contenedor-web">
            <div class="aviso">
                <p><strong>Sección en preparación.</strong> El contenido completo de esta página se publicará en breve.</p>
            </div>
        </div>
    </section>
<?php
}

/* Banda de llamada a la acción hacia el formulario de contacto. */
function cta_presupuesto($titulo = "¿Hablamos de tu proyecto?", $texto = "Cuéntame qué necesitas y en qué CMS está (o estará) tu web. Te respondo con una propuesta clara y sin compromiso."){
?>
    <section class="cta">
        <div class="contenedor-web cta__interior">
            <div>
                <h2><?php echo $titulo; ?></h2>
                <p><?php echo $texto; ?></p>
            </div>
            <a class="boton boton--oscuro" href="/contacto">Pide presupuesto</a>
        </div>
    </section>
<?php
}

