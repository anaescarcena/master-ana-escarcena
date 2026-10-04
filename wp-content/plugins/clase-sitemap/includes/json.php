<?php
/**
 * Datos estructurados (JSON-LD) para entradas, usando los campos ACF
 * ya configurados desde el panel de WordPress (og_image, metadescription,
 * canonical...). El plugin solo vuelca esos valores en el schema.
 */

add_action('wp_head', 'clase_sitemap_json_ld');

function clase_sitemap_json_ld() {
    if (!is_singular()) {
        return;
    }

    $term = get_queried_object();
    $url  = get_field('canonical', $term) ?: get_permalink();
    ?>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "NewsArticle",
      "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "<?php echo esc_js($url); ?>"
      },
      "headline": "<?php echo esc_js(get_the_title()); ?>",
      "image": [
        "<?php the_field('og_image'); ?>"
      ],
      "datePublished": "<?php echo get_the_date('c'); ?>",
      "dateModified": "<?php echo get_the_modified_date('c'); ?>",
      "author": {
        "@type": "Person",
        "name": "<?php if ( get_field('author_json') ) { the_field('author_json'); } else { echo 'Ana Escárcena'; } ?>"
      },
      "publisher": {
        "@type": "Person",
        "name": "Ana Escárcena"
      },
      "description": "<?php echo esc_js(get_field('metadescription')); ?>"
    }
    </script>
    <?php
}
