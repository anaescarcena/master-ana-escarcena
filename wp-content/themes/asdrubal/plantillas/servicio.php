<?php
/*
Template Name: Servicio
*/
// Plantilla para las páginas de servicio: /diseno-web/, /diseno-web/wordpress/, /diseno-web/shopify/,
// /seo-local/, /auditoria-seo/. Campos en inc/acf-servicio.php.
include_once get_template_directory() . '/header.php';

$h1          = get_field('srv_h1') ?: get_the_title();
$antetitulo  = get_field('srv_antetitulo');
$entradilla  = get_field('srv_entradilla');
$imagen      = get_field('srv_imagen');
$cta         = get_field('srv_cta') ?: 'Pide presupuesto';
$incluye     = get_field('srv_incluye');
$pasos       = get_field('srv_pasos');
$relacionados = get_field('srv_relacionados');
$faq         = get_field('srv_faq');
$contacto    = home_url('/contacto/');
$precios     = home_url('/precios/');
?>

<?php ae_migas(); ?>

<section class="hero-pagina"<?php if ($imagen) echo ' style="background-image: url(' . esc_url($imagen) . ')"'; ?>>
    <div class="contenedor">
        <div class="hero-pagina__contenido">
            <?php if ($antetitulo) : ?><p class="antetitulo"><?php echo esc_html($antetitulo); ?></p><?php endif; ?>
            <h1><?php echo esc_html($h1); ?></h1>
            <?php if ($entradilla) : ?><p class="hero-pagina__entradilla"><?php echo esc_html($entradilla); ?></p><?php endif; ?>
            <div class="hero-pagina__acciones">
                <a class="boton boton--primario" href="<?php echo esc_url($contacto); ?>"><?php echo esc_html($cta); ?></a>
                <a class="boton boton--borde" href="<?php echo esc_url($precios); ?>">Ver precios</a>
            </div>
        </div>
    </div>
</section>

<?php if ($incluye) : ?>
<section class="seccion">
    <div class="contenedor">
        <div class="seccion__cabecera">
            <h2><?php echo esc_html(get_field('srv_incluye_titulo') ?: 'Qué incluye'); ?></h2>
        </div>
        <div class="rejilla rejilla--3">
            <?php foreach ($incluye as $item) : ?>
                <div class="incluye">
                    <h3><?php echo esc_html($item['titulo']); ?></h3>
                    <?php if ($item['texto']) : ?><p><?php echo esc_html($item['texto']); ?></p><?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($pasos) : ?>
<section class="seccion seccion--negra">
    <div class="contenedor">
        <div class="seccion__cabecera">
            <h2><?php echo esc_html(get_field('srv_pasos_titulo') ?: 'Cómo trabajo'); ?></h2>
        </div>
        <ol class="pasos">
            <?php foreach ($pasos as $paso) : ?>
                <li>
                    <h3><?php echo esc_html($paso['titulo']); ?></h3>
                    <?php if ($paso['texto']) : ?><p><?php echo esc_html($paso['texto']); ?></p><?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
<?php endif; ?>

<?php if (trim(get_post_field('post_content', get_the_ID()))) : ?>
<section class="seccion">
    <div class="contenedor contenido-libre">
        <?php the_content(); ?>
    </div>
</section>
<?php endif; ?>

<?php if ($relacionados) : ?>
<section class="seccion seccion--gris">
    <div class="contenedor">
        <div class="seccion__cabecera">
            <h2>Servicios relacionados</h2>
        </div>
        <div class="rejilla rejilla--3">
            <?php foreach ($relacionados as $id) : ?>
                <article class="tarjeta">
                    <?php if (has_post_thumbnail($id)) echo get_the_post_thumbnail($id, 'medium_large', array('class' => 'tarjeta__imagen')); ?>
                    <div class="tarjeta__cuerpo">
                        <h3><?php echo esc_html(get_the_title($id)); ?></h3>
                        <?php $resumen = get_field('srv_entradilla', $id); if ($resumen) : ?><p><?php echo esc_html($resumen); ?></p><?php endif; ?>
                        <a class="enlace-subrayado" href="<?php echo esc_url(get_permalink($id)); ?>">Ver servicio →</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($faq) : ?>
<section class="seccion">
    <div class="contenedor faq">
        <h2>Preguntas frecuentes</h2>
        <?php foreach ($faq as $pregunta) : ?>
            <details>
                <summary><?php echo esc_html($pregunta['pregunta']); ?></summary>
                <p><?php echo esc_html($pregunta['respuesta']); ?></p>
            </details>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<section class="cta-final">
    <div class="contenedor cta-final__fila">
        <div>
            <h2><?php echo esc_html(get_field('srv_cta_titulo') ?: '¿Hablamos de tu proyecto?'); ?></h2>
            <p><?php echo esc_html(get_field('srv_cta_texto') ?: 'Cuéntame qué necesitas y en qué CMS está tu web.'); ?></p>
        </div>
        <a class="boton boton--primario" href="<?php echo esc_url($contacto); ?>"><?php echo esc_html($cta); ?></a>
    </div>
</section>

<?php include_once get_template_directory() . '/footer.php'; ?>
