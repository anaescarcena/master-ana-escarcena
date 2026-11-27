    </main>

    <footer class="pie">
        <div class="contenedor pie__columnas">
            <div>
                <span class="pie__marca">ANA ESCARCENA</span>
                <p>Consultora SEO y diseño web en Málaga y Estepona.</p>
            </div>

            <nav aria-label="Servicios">
                <span class="pie__titulo">Servicios</span>
                <?php
                // Menú editable desde Apariencia → Menús (ubicación "Menú del pie")
                wp_nav_menu(array(
                    'theme_location' => 'pie',
                    'container'      => false,
                    'fallback_cb'    => false,
                ));
                ?>
            </nav>

            <nav aria-label="Zonas">
                <span class="pie__titulo">Zonas</span>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/')); ?>">Málaga</a></li>
                    <li><a href="<?php echo esc_url(home_url('/estepona/')); ?>">Estepona</a></li>
                </ul>
            </nav>

            <address>
                <span class="pie__titulo">Contacto</span>
                <a href="mailto:anaescalvarez@gmail.com">anaescalvarez@gmail.com</a>
                <span>Estepona, Málaga</span>
            </address>
        </div>

        <div class="contenedor pie__legal">
            © <?php echo date('Y'); ?> Ana Escarcena Álvarez
        </div>

        <?php wp_footer();?>
    </footer>
    <script src="<?php echo get_template_directory_uri(); ?>/assets/js/tema.js?v=1" defer></script>
</body>
</html>
