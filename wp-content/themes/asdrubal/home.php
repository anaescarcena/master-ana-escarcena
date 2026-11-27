<?php
// Listado del blog (página asignada en Ajustes → Lectura → "Página de entradas").
// Antes: echo '<h1>Hola profesor</h1>';
include_once 'header.php';
$pagina_blog = get_option('page_for_posts');
?>

<div class="generico blog">
    <h1><?php echo $pagina_blog ? esc_html(get_the_title($pagina_blog)) : 'Blog'; ?></h1>

    <div class="blog__rejilla">
        <section class="blog__entradas" aria-label="Artículos">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                <article class="blog__entrada">
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <p class="blog__meta">
                        <time datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time>
                        · <?php the_category(', '); ?>
                    </p>
                    <?php the_excerpt(); ?>
                </article>
            <?php endwhile; ?>
                <?php the_posts_pagination(); ?>
            <?php else : ?>
                <p>Todavía no hay artículos publicados.</p>
            <?php endif; ?>
        </section>

        <aside class="blog__lateral" aria-label="Navegación del blog">
            <section>
                <h2>Categorías</h2>
                <ul>
                    <?php wp_list_categories(array('title_li' => '', 'show_count' => true)); ?>
                </ul>
            </section>
            <section>
                <h2>Últimos artículos</h2>
                <ul>
                    <?php
                    $ultimos = wp_get_recent_posts(array('numberposts' => 5, 'post_status' => 'publish'));
                    foreach ($ultimos as $ultimo) {
                        echo '<li><a href="' . esc_url(get_permalink($ultimo['ID'])) . '">' . esc_html($ultimo['post_title']) . '</a></li>';
                    }
                    ?>
                </ul>
            </section>
        </aside>
    </div>
</div>

<?php include_once 'footer.php'; ?>
