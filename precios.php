<?php
$titulo      = "Precios de diseño web y SEO | Ana Escarcena";
$descripcion = "¿Cuánto cuesta una web con SEO? Landing desde 450 €, web profesional desde 1.200 € y planes SEO desde 100 €/mes. Sin permanencia y con todo detallado.";
$nueva_web   = true;

include $_SERVER['DOCUMENT_ROOT'].'/assets/header.php';

cabecera_pagina(
    "Precios",
    "Precios de diseño web y SEO",
    "Sabes desde el primer día qué pagas y qué incluye. Sin letra pequeña y sin permanencia: si no te convence el trabajo, puedes dejarlo cuando quieras.",
    ['' => 'Precios']
);
?>

    <!-- Índice de la página -->
    <div class="contenedor-web">
        <ul class="chips" aria-label="Contenido de la página">
            <li><a href="#diseno-web">Diseño web</a></li>
            <li><a href="#seo">Planes SEO</a></li>
            <li><a href="#de-que-depende">De qué depende el precio</a></li>
            <li><a href="#preguntas">Preguntas frecuentes</a></li>
        </ul>
    </div>

    <!-- Diseño web -->
    <section class="seccion" id="diseno-web">
        <div class="contenedor-web">
            <div class="seccion__cabecera">
                <div>
                    <p class="antetitulo">Diseño web</p>
                    <h2>Precio de una página web con SEO</h2>
                    <p>Diseño en WordPress, Shopify o el CMS que ya uses. Todas las webs incluyen la estructura SEO de base.</p>
                </div>
            </div>
            <div class="rejilla rejilla--3">
                <article class="precio">
                    <h3 class="precio__nombre">Landing page</h3>
                    <p class="precio__para">Para una campaña, un servicio concreto o para empezar a captar clientes.</p>
                    <p class="precio__importe"><small>desde</small><strong>450 €</strong><span>+ IVA</span></p>
                    <ul>
                        <li>Una página diseñada para convertir</li>
                        <li>Textos orientados a tu cliente</li>
                        <li>Estructura SEO de base</li>
                        <li>Adaptada a móvil y rápida</li>
                        <li>Formulario y llamadas a la acción</li>
                    </ul>
                    <a class="boton boton--secundario" href="/contacto">Pedir presupuesto</a>
                </article>
                <article class="precio precio--destacado">
                    <span class="etiqueta">La más pedida</span>
                    <h3 class="precio__nombre">Web profesional</h3>
                    <p class="precio__para">Tu web corporativa o de servicios, diseñada a medida para tu negocio.</p>
                    <p class="precio__importe"><small>desde</small><strong>1.200 €</strong><span>+ IVA</span></p>
                    <ul>
                        <li>Diseño a medida en WordPress, Shopify u otro CMS</li>
                        <li>Arquitectura de páginas según búsquedas reales</li>
                        <li>Títulos, descripciones y encabezados optimizados</li>
                        <li>Velocidad de carga y Core Web Vitals</li>
                        <li>Adaptada a móvil</li>
                        <li>Seguridad y formación para editarla</li>
                    </ul>
                    <a class="boton boton--primario" href="/contacto">Quiero mi web</a>
                </article>
                <article class="precio">
                    <h3 class="precio__nombre">Mantenimiento</h3>
                    <p class="precio__para">Tu web siempre actualizada, segura y funcionando, sin preocuparte de nada.</p>
                    <p class="precio__importe"><small>desde</small><strong>75 €</strong><span>+ IVA/mes</span></p>
                    <ul>
                        <li>Actualización del CMS, plugins, temas y PHP</li>
                        <li>Resolución de incidencias</li>
                        <li>Copia de seguridad mensual</li>
                        <li>Revisión de seguridad</li>
                    </ul>
                    <a class="boton boton--secundario" href="/contacto">Pedir información</a>
                </article>
            </div>
            <p class="nota">¿Tienda online o una web de gran tamaño? <a href="/contacto">Cuéntame tu proyecto</a> y te preparo un presupuesto a medida.</p>
        </div>
    </section>

    <!-- Planes SEO -->
    <section class="seccion seccion--panel" id="seo">
        <div class="contenedor-web">
            <div class="panel-seccion">
                <div class="seccion__cabecera">
                    <div>
                        <p class="antetitulo">Posicionamiento SEO</p>
                        <h2>Planes de SEO mensual</h2>
                        <p>Trabajo continuo para que tu web suba en Google, en Google Maps y en las respuestas de la inteligencia artificial. Sin permanencia.</p>
                    </div>
                </div>
                <div class="rejilla rejilla--3">
                    <article class="precio">
                        <h3 class="precio__nombre">SEO Local</h3>
                        <p class="precio__para">Para negocios físicos que quieren aparecer en Google Maps.</p>
                        <p class="precio__importe"><strong>100 €</strong><span>+ IVA/mes</span></p>
                        <ul>
                            <li>Optimización de la ficha de Google Business</li>
                            <li>Gestión y respuesta de reseñas</li>
                            <li>Publicaciones en la ficha</li>
                            <li>Optimización de categorías</li>
                            <li>Imágenes geolocalizadas</li>
                            <li>Consistencia NAP en directorios</li>
                            <li>Análisis de la competencia local</li>
                            <li>Informe mensual en Looker Studio</li>
                        </ul>
                        <a class="boton boton--secundario" href="/contacto">Solicitar información</a>
                    </article>
                    <article class="precio">
                        <h3 class="precio__nombre">SEO Web</h3>
                        <p class="precio__para">Para que tu web posicione por las búsquedas de tus clientes.</p>
                        <p class="precio__importe"><strong>150 €</strong><span>+ IVA/mes</span></p>
                        <ul>
                            <li>Estudio de palabras clave</li>
                            <li>Análisis de indexación</li>
                            <li>Mejora de la velocidad de carga</li>
                            <li>Optimización de metaetiquetas e imágenes</li>
                            <li>Mejora de la arquitectura interna</li>
                            <li>Sitemaps y datos estructurados</li>
                            <li>Configuración de conversiones</li>
                            <li>Informe mensual en Looker Studio</li>
                        </ul>
                        <a class="boton boton--secundario" href="/contacto">Solicitar información</a>
                    </article>
                    <article class="precio precio--destacado">
                        <span class="etiqueta">Recomendado</span>
                        <h3 class="precio__nombre">SEO Web + Local</h3>
                        <p class="precio__para">Lo mejor de los dos planes para negocios con clientes en su zona.</p>
                        <p class="precio__importe"><strong>200 €</strong><span>+ IVA/mes</span></p>
                        <ul>
                            <li>Auditoría SEO de la web y de Google Business</li>
                            <li>Optimización completa de la web y de la ficha</li>
                            <li>Palabras clave y búsquedas locales</li>
                            <li>SEO on page</li>
                            <li>Gestión de reseñas y publicaciones</li>
                            <li>Consistencia NAP y autoridad local</li>
                            <li>Análisis de la competencia</li>
                            <li>Informe mensual en Looker Studio</li>
                        </ul>
                        <a class="boton boton--primario" href="/contacto">Solicitar información</a>
                    </article>
                    <article class="precio">
                        <h3 class="precio__nombre">SEO + IA</h3>
                        <p class="precio__para">Para aparecer también en ChatGPT, Gemini y otras IA conversacionales.</p>
                        <p class="precio__importe"><strong>225 €</strong><span>+ IVA/mes</span></p>
                        <ul>
                            <li>Auditoría GEO y SEO inicial</li>
                            <li>Optimización completa de la web</li>
                            <li>Estudio de prompts y búsquedas en IA</li>
                            <li>Preguntas frecuentes estratégicas</li>
                            <li>Estructuración semántica del contenido</li>
                            <li>Archivo llms.txt</li>
                            <li>Presencia en directorios, medios y rankings</li>
                            <li>Informe mensual en Looker Studio</li>
                        </ul>
                        <a class="boton boton--secundario" href="/contacto">Solicitar información</a>
                    </article>
                    <article class="precio">
                        <h3 class="precio__nombre">SEO Total</h3>
                        <p class="precio__para">SEO web, SEO local y GEO en un solo plan.</p>
                        <p class="precio__importe"><strong>275 €</strong><span>+ IVA/mes</span></p>
                        <ul>
                            <li>SEO web completo</li>
                            <li>SEO local</li>
                            <li>GEO (posicionamiento en IA)</li>
                            <li>Optimización técnica y on page</li>
                            <li>Reseñas y presencia local</li>
                            <li>Contenido estratégico y preguntas frecuentes</li>
                            <li>Archivo llms.txt</li>
                            <li>Informe mensual en Looker Studio</li>
                        </ul>
                        <a class="boton boton--secundario" href="/contacto">Solicitar información</a>
                    </article>
                    <article class="precio">
                        <h3 class="precio__nombre">SEO Total Plus</h3>
                        <p class="precio__para">Todo lo anterior más autoridad y enlaces desde medios.</p>
                        <p class="precio__importe"><strong>495 €</strong><span>+ IVA/mes</span></p>
                        <ul>
                            <li>SEO web, SEO local y GEO</li>
                            <li>Link building con inversión en medios incluida</li>
                            <li>Autoridad digital y presencia en medios</li>
                            <li>Optimización técnica y on page</li>
                            <li>Estrategia de contenidos</li>
                            <li>Seguimiento y optimización continua</li>
                            <li>Informe mensual en Looker Studio</li>
                        </ul>
                        <a class="boton boton--secundario" href="/contacto">Solicitar información</a>
                    </article>
                </div>
                <p class="nota">Para tiendas online y webs de gran tamaño, solicita información: el precio depende del número de páginas y productos.</p>
            </div>
        </div>
    </section>

    <!-- Explicación del precio -->
    <section class="seccion" id="de-que-depende">
        <div class="contenedor-web dividido">
            <div>
                <p class="antetitulo">Presupuestos</p>
                <h2>¿De qué depende el precio de una web?</h2>
                <p>Los precios «desde» son el punto de partida. El presupuesto final depende de tres cosas, y te las explico antes de empezar para que no haya sorpresas:</p>
                <ul class="lista-check">
                    <li>El número de páginas y secciones que necesitas</li>
                    <li>La complejidad del diseño y las funcionalidades (reservas, tienda, áreas privadas…)</li>
                    <li>El CMS: WordPress, Shopify, PrestaShop u otro</li>
                </ul>
                <p>Trabajo con presupuestos cerrados: lo que aceptas es lo que pagas. Y en los planes SEO no hay permanencia: seguimos juntos mientras te aporte resultados.</p>
                <a class="boton boton--primario" href="/contacto">Pide tu presupuesto</a>
            </div>
            <div class="dividido__imagen"><?php hueco_imagen("Reunión de presupuesto con un cliente", "4 / 5"); ?></div>
        </div>
    </section>

    <!-- Preguntas frecuentes -->
    <section class="seccion seccion--panel" id="preguntas">
        <div class="contenedor-web">
            <div class="panel-seccion">
                <div class="faq">
                    <p class="antetitulo">Dudas</p>
                    <h2>Preguntas frecuentes sobre precios</h2>
                    <details>
                        <summary>¿Cuánto cuesta diseñar una página web profesional?</summary>
                        <p>Una web profesional empieza en 1.200 € + IVA y una landing page en 450 € + IVA. El precio final depende del número de páginas, del diseño y de las funcionalidades.</p>
                    </details>
                    <details>
                        <summary>¿Los planes SEO tienen permanencia?</summary>
                        <p>No. Puedes darte de baja cuando quieras. Prefiero que sigas porque ves resultados, no porque un contrato te obligue.</p>
                    </details>
                    <details>
                        <summary>¿Los precios incluyen IVA?</summary>
                        <p>No. Todos los precios de esta página son sin IVA.</p>
                    </details>
                    <details>
                        <summary>¿Cuánto se tarda en hacer una web?</summary>
                        <p>Una web profesional suele estar lista en un plazo de entre 3 y 6 semanas, según el tamaño y lo rápido que tengamos los contenidos.</p>
                    </details>
                    <details>
                        <summary>¿Cuándo se notan los resultados del SEO?</summary>
                        <p>Depende de la competencia de tu sector, pero los resultados suelen empezar a notarse en torno a los seis meses de trabajo continuo.</p>
                    </details>
                    <details>
                        <summary>¿Trabajas con mi CMS?</summary>
                        <p>Trabajo con WordPress, WooCommerce, Shopify, PrestaShop, Wix y Webflow. Si usas otro, dímelo en el formulario y lo vemos.</p>
                    </details>
                </div>
            </div>
        </div>
    </section>

    <?php cta_presupuesto("¿Quieres un presupuesto exacto?", "Cuéntame qué necesitas y qué CMS usas. Te envío una propuesta cerrada y sin compromiso."); ?>

<?php
include $_SERVER['DOCUMENT_ROOT'].'/assets/footer.php';
?>
