<?php if (!empty($nueva_web)) { ?>
    </main>
    <footer class="pie">
        <div class="pie__interior">
            <div class="pie__marca">
                <p class="pie__nombre">Ana Escarcena</p>
                <p>SEO y diseño web en WordPress, Shopify y otros CMS. Desde Estepona para toda la Costa del Sol.</p>
            </div>
            <nav class="pie__nav" aria-label="Servicios">
                <p class="pie__titulo">Servicios</p>
                <ul>
                    <li><a href="/web">Diseño web SEO</a></li>
                    <li><a href="/web/wordpress">Diseño web WordPress</a></li>
                    <li><a href="/seo-estepona">SEO en Estepona</a></li>
                    <li><a href="/precios">Precios</a></li>
                </ul>
            </nav>
            <nav class="pie__nav" aria-label="Más información">
                <p class="pie__titulo">Ana</p>
                <ul>
                    <li><a href="/sobre-mi">Sobre mí</a></li>
                    <li><a href="/blog">Blog</a></li>
                    <li><a href="/contacto">Contacto</a></li>
                </ul>
            </nav>
            <address class="pie__contacto">
                <p class="pie__titulo">Contacto</p>
                <a href="mailto:anaescalvarez@gmail.com">anaescalvarez@gmail.com</a><br>
                Estepona, Málaga
            </address>
        </div>
        <p class="pie__legal">© <?php echo date('Y'); ?> Ana Escarcena Álvarez</p>
    </footer>
    <script src="/scripts/web.js" defer></script>
<?php } else { ?>
<footer>
        <address>
    (c) <a href="mailto:anaescalvarez@gmail.com">Ana Escarcena Álvarez</a><br>
    Estepona, España
        </address>
    </footer>
<?php } ?>
