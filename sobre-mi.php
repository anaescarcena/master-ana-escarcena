<?php
$titulo      = "Sobre mí: Ana Escarcena, consultora SEO y diseño web";
$descripcion = "Soy Ana Escarcena, consultora SEO especializada en SEO técnico y diseño web. Conoce mi trayectoria en agencias de Málaga y Madrid y mi formación.";
$nueva_web   = true;

include $_SERVER['DOCUMENT_ROOT'].'/assets/header.php';
?>

    <section class="hero">
        <div class="contenedor-web hero__rejilla">
            <div>
                <?php migas(['' => 'Sobre mí']); ?>
                <p class="antetitulo">Sobre mí</p>
                <h1>Hola, soy Ana Escarcena, <span class="resaltado">consultora SEO</span></h1>
                <p class="entradilla">Ayudo a negocios a aparecer en Google con webs bien construidas y una estrategia SEO que se entiende. Vengo de la publicidad, me enamoré del SEO técnico y hoy combino las dos cosas: webs que comunican y que posicionan.</p>
                <div class="hero__acciones">
                    <a class="boton boton--primario" href="/contacto">Trabajemos juntos</a>
                    <a class="boton boton--secundario" href="/precios">Ver precios</a>
                </div>
            </div>
            <div class="hero__imagen">
                <img src="/imagenes/anaescarcena.jpeg" alt="Retrato de Ana Escarcena, consultora SEO" width="400" height="400" fetchpriority="high">
                <p class="hero__ficha"><strong>SEO técnico y GEO</strong><span>Estepona · Málaga · Remoto</span></p>
            </div>
        </div>
    </section>

    <section class="contenedor-web" aria-label="Datos clave">
        <div class="cifras">
            <p class="cifra"><strong>2022</strong><span>empiezo en SEO</span></p>
            <p class="cifra"><strong>3</strong><span>agencias de marketing digital</span></p>
            <p class="cifra"><strong>1</strong><span>máster en SEO técnico</span></p>
            <p class="cifra"><strong>2</strong><span>certificaciones en analítica y CRO</span></p>
        </div>
    </section>

    <section class="seccion">
        <div class="contenedor-web dividido">
            <div>
                <p class="antetitulo">Mi historia</p>
                <h2>De la publicidad al SEO técnico</h2>
                <p>Estudié Publicidad y Relaciones Públicas en la Universidad de Málaga. Durante la carrera descubrí que una buena campaña no sirve de mucho si nadie encuentra la web, y empecé mis prácticas como consultora SEO en La Biznaga Digital.</p>
                <p>Desde entonces he trabajado el posicionamiento de marcas en agencias de Málaga y Madrid, he creado contenido para redes y me he especializado en la parte más técnica del SEO: rastreo, indexación, rendimiento, datos estructurados y arquitectura web.</p>
                <p>Hoy trabajo como consultora SEO y GEO (posicionamiento en buscadores y en inteligencias artificiales) y estoy terminando el Máster en SEO Técnico de Asdrubal Academy.</p>
            </div>
            <div class="dividido__imagen"><?php hueco_imagen("Ana en una sesión de trabajo o formación", "4 / 5"); ?></div>
        </div>
    </section>

    <section class="seccion seccion--panel">
        <div class="contenedor-web">
            <div class="panel-seccion dividido" style="align-items:start">
                <div>
                    <p class="antetitulo">Experiencia</p>
                    <h2>Mi trayectoria profesional</h2>
                    <p>Agencias de marketing digital y empresas de software SEO, siempre con el posicionamiento web en el centro.</p>
                </div>
                <ol class="trayectoria">
                    <li>
                        <span class="trayectoria__fecha">Jun. 2026 – actualidad</span>
                        <h3>Consultora SEO</h3>
                        <p class="trayectoria__lugar">Flat 101</p>
                        <p>SEO y GEO para proyectos digitales.</p>
                    </li>
                    <li>
                        <span class="trayectoria__fecha">Nov. 2024 – jun. 2026</span>
                        <h3>Técnica SEO</h3>
                        <p class="trayectoria__lugar">SER o no SER · Madrid</p>
                        <p>Posicionamiento web para clientes de agencia.</p>
                    </li>
                    <li>
                        <span class="trayectoria__fecha">Jul. 2024 – oct. 2024</span>
                        <h3>Creative Specialist</h3>
                        <p class="trayectoria__lugar">DinoRANK</p>
                        <p>Creación y optimización de contenido para TikTok e Instagram, e investigación de tendencias.</p>
                    </li>
                    <li>
                        <span class="trayectoria__fecha">Dic. 2023 – nov. 2024</span>
                        <h3>Consultora de posicionamiento web</h3>
                        <p class="trayectoria__lugar">La Biznaga Digital · Málaga</p>
                        <p>SEO y WordPress para proyectos de clientes.</p>
                    </li>
                    <li>
                        <span class="trayectoria__fecha">Dic. 2022 – ago. 2023</span>
                        <h3>Consultora SEO en prácticas</h3>
                        <p class="trayectoria__lugar">La Biznaga Digital · Málaga</p>
                        <p>Posicionamiento de marcas en internet y copywriting digital.</p>
                    </li>
                </ol>
            </div>
        </div>
    </section>

    <section class="seccion">
        <div class="contenedor-web">
            <div class="seccion__cabecera">
                <div>
                    <p class="antetitulo">Formación</p>
                    <h2>Formación y certificaciones</h2>
                </div>
            </div>
            <div class="rejilla rejilla--2">
                <article class="tarjeta">
                    <div class="tarjeta__cuerpo">
                        <span class="etiqueta">Oct. 2025 – oct. 2026</span>
                        <h3>Máster en SEO Técnico</h3>
                        <p><strong>Asdrubal Academy.</strong> Auditorías técnicas, rastreo e indexación, arquitectura web y enlazado interno, WPO y Core Web Vitals, SEO para JavaScript, datos estructurados, migraciones y SEO local e internacional.</p>
                    </div>
                </article>
                <article class="tarjeta">
                    <div class="tarjeta__cuerpo">
                        <span class="etiqueta">2019 – 2023</span>
                        <h3>Grado en Publicidad y Relaciones Públicas</h3>
                        <p><strong>Universidad de Málaga.</strong> La base de comunicación con la que escribo textos que, además de posicionar, convencen.</p>
                    </div>
                </article>
                <article class="tarjeta">
                    <div class="tarjeta__cuerpo">
                        <span class="etiqueta">Mayo 2026</span>
                        <h3>Curso Experto en Analítica Digital Avanzado</h3>
                        <p><strong>LIN3S.</strong> Análisis de datos y analítica web para medir lo que de verdad aporta tu web.</p>
                    </div>
                </article>
                <article class="tarjeta">
                    <div class="tarjeta__cuerpo">
                        <span class="etiqueta">Junio 2026</span>
                        <h3>Curso de CRO Avanzado</h3>
                        <p><strong>LIN3S.</strong> Optimización de la conversión para que las visitas se conviertan en clientes.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="seccion seccion--panel">
        <div class="contenedor-web">
            <div class="panel-seccion panel-seccion--oscuro">
                <div class="seccion__cabecera">
                    <div>
                        <p class="antetitulo">Cómo trabajo</p>
                        <h2>Lo que puedes esperar de mí</h2>
                    </div>
                </div>
                <ol class="pasos">
                    <li><h3>Claridad</h3><p>Te explico qué hago y por qué, sin tecnicismos innecesarios.</p></li>
                    <li><h3>Base técnica</h3><p>Webs que Google rastrea e indexa bien desde el primer día.</p></li>
                    <li><h3>Datos</h3><p>Decisiones basadas en búsquedas reales y en analítica, no en intuiciones.</p></li>
                    <li><h3>Sin permanencia</h3><p>Seguimos trabajando juntos porque funciona, no por contrato.</p></li>
                </ol>
            </div>
        </div>
    </section>

    <script type="application/ld+json"><?php echo json_encode([
        '@context'    => 'https://schema.org',
        '@type'       => 'Person',
        'name'        => 'Ana Escarcena Álvarez',
        'jobTitle'    => 'Consultora SEO',
        'image'       => $dominio . '/imagenes/anaescarcena.jpeg',
        'url'         => $dominio . '/sobre-mi',
        'sameAs'      => ['https://www.linkedin.com/in/ana-escarcena-%C3%A1lvarez-659b9a211/'],
        'alumniOf'    => [
            ['@type' => 'CollegeOrUniversity', 'name' => 'Universidad de Málaga'],
            ['@type' => 'EducationalOrganization', 'name' => 'Asdrubal Academy'],
        ],
        'knowsAbout'  => ['SEO técnico', 'GEO', 'Diseño web', 'WordPress', 'Analítica digital', 'CRO'],
        'address'     => ['@type' => 'PostalAddress', 'addressLocality' => 'Estepona', 'addressRegion' => 'Málaga', 'addressCountry' => 'ES'],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>

    <?php cta_presupuesto("¿Te ayudo con tu web?", "Cuéntame tu proyecto y en qué CMS está tu web. Te respondo personalmente con una propuesta clara."); ?>

<?php
include $_SERVER['DOCUMENT_ROOT'].'/assets/footer.php';
?>
