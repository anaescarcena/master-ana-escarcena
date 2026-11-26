<?php
$titulo      = "Diseño web y SEO en Málaga | Ana Escarcena";
$descripcion = "Diseño web y posicionamiento SEO en Málaga: webs en WordPress, Shopify y otros CMS, rápidas y preparadas para aparecer en Google. Pide presupuesto.";
$nueva_web   = true;
define("pagina","inicio");

include $_SERVER['DOCUMENT_ROOT'].'/assets/header.php';
?>

    <!-- 1. Hero: imagen de ancho completo + H1, propuesta de valor y CTA visibles sin hacer scroll -->
    <section class="hero-portada">
        <div class="hero-portada__imagen"><?php hueco_imagen("Imagen de cabecera a ancho completo (Málaga / espacio de trabajo)", "auto"); ?></div>
        <div class="contenedor-web">
            <div class="hero-portada__caja">
                <p class="antetitulo">Diseño web y SEO en Málaga</p>
                <h1>Diseño web en Málaga que <span class="resaltado">posiciona</span> en Google</h1>
                <p class="entradilla">Diseño páginas web en WordPress, Shopify y otros CMS con el <strong>posicionamiento SEO</strong> trabajado desde el primer día: estructura, textos y velocidad pensados para que tus clientes te encuentren.</p>
                <div class="hero__acciones">
                    <a class="boton boton--primario" href="/contacto">Pide presupuesto</a>
                    <a class="boton boton--secundario" href="/precios">Ver precios</a>
                </div>
                <ul class="hero__garantias">
                    <li>Sin permanencia</li>
                    <li>SEO técnico incluido</li>
                    <li>Trato directo conmigo</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- 2. Cifras de confianza -->
    <section class="contenedor-web" aria-label="Datos clave">
        <div class="cifras">
            <p class="cifra"><strong>4<em> años</em></strong><span>trabajando en SEO</span></p>
            <p class="cifra"><strong>3</strong><span>agencias de marketing digital</span></p>
            <p class="cifra"><strong>0<em> meses</em></strong><span>de permanencia</span></p>
            <p class="cifra"><strong>100<em>%</em></strong><span>webs adaptadas a móvil</span></p>
        </div>
    </section>

    <!-- 3. Servicios: enlazado interno hacia las páginas que queremos posicionar -->
    <section class="seccion">
        <div class="contenedor-web carrusel" data-carrusel>
            <div class="seccion__cabecera">
                <div>
                    <p class="antetitulo">Servicios</p>
                    <h2>Diseño web y posicionamiento SEO para tu negocio</h2>
                    <p>Una web bonita que nadie encuentra no vende. Por eso diseño y SEO van juntos en todos mis proyectos.</p>
                </div>
                <div class="carrusel__controles">
                    <button class="carrusel__boton" type="button" data-anterior aria-label="Servicio anterior">←</button>
                    <button class="carrusel__boton" type="button" data-siguiente aria-label="Servicio siguiente">→</button>
                </div>
            </div>
            <ul class="carrusel__pista">
                <li>
                    <article class="tarjeta">
                        <div class="tarjeta__imagen"><?php hueco_imagen("Maqueta de web en portátil y móvil", "16 / 10"); ?></div>
                        <div class="tarjeta__cuerpo">
                            <span class="etiqueta">Diseño web</span>
                            <h3>Diseño web SEO</h3>
                            <p>Webs a medida con la arquitectura, los textos y la velocidad pensados para posicionar desde el lanzamiento.</p>
                            <a class="enlace-flecha" href="/web">Diseño web y SEO</a>
                        </div>
                    </article>
                </li>
                <li>
                    <article class="tarjeta">
                        <div class="tarjeta__imagen"><?php hueco_imagen("Panel de WordPress con la web", "16 / 10"); ?></div>
                        <div class="tarjeta__cuerpo">
                            <span class="etiqueta">WordPress</span>
                            <h3>Diseño web en WordPress</h3>
                            <p>Temas ligeros y campos personalizados para que edites tu contenido sin miedo, con una base técnica limpia.</p>
                            <a class="enlace-flecha" href="/web/wordpress">Diseño web WordPress</a>
                        </div>
                    </article>
                </li>
                <li>
                    <article class="tarjeta">
                        <div class="tarjeta__imagen"><?php hueco_imagen("Vista de Estepona / negocio local", "16 / 10"); ?></div>
                        <div class="tarjeta__cuerpo">
                            <span class="etiqueta">SEO local</span>
                            <h3>SEO en Estepona</h3>
                            <p>Posicionamiento para negocios de la Costa del Sol que quieren aparecer cuando les buscan cerca.</p>
                            <a class="enlace-flecha" href="/seo-estepona">SEO en Estepona</a>
                        </div>
                    </article>
                </li>
                <li>
                    <article class="tarjeta">
                        <div class="tarjeta__imagen"><?php hueco_imagen("Clínica dental", "16 / 10"); ?></div>
                        <div class="tarjeta__cuerpo">
                            <span class="etiqueta">Próximamente</span>
                            <h3>SEO para dentistas</h3>
                            <p>Estrategias de posicionamiento para clínicas dentales que quieren llenar su agenda desde Google.</p>
                        </div>
                    </article>
                </li>
                <li>
                    <article class="tarjeta">
                        <div class="tarjeta__imagen"><?php hueco_imagen("Alojamiento turístico en la costa", "16 / 10"); ?></div>
                        <div class="tarjeta__cuerpo">
                            <span class="etiqueta">Próximamente</span>
                            <h3>SEO para turismo</h3>
                            <p>Visibilidad en Google para hoteles, apartamentos y negocios turísticos de la Costa del Sol.</p>
                        </div>
                    </article>
                </li>
            </ul>
        </div>
    </section>

    <!-- 4. Explicación del concepto (imagen + texto) -->
    <section class="seccion seccion--panel">
        <div class="contenedor-web">
            <div class="panel-seccion dividido">
                <div class="dividido__imagen"><?php hueco_imagen("Esquema de arquitectura web o pantalla con Search Console", "5 / 4"); ?></div>
                <div>
                    <p class="antetitulo">Diseño web SEO</p>
                    <h2>¿Qué significa diseñar una web «con SEO»?</h2>
                    <p>El SEO es lo que hace que tu web aparezca en Google cuando alguien busca lo que ofreces, por ejemplo «diseño web en Málaga». Si se tiene en cuenta desde el diseño, después no hay que rehacer nada.</p>
                    <ul class="lista-check">
                        <li>Estudio de palabras clave de tu sector</li>
                        <li>Una página para cada servicio que quieres vender</li>
                        <li>Títulos, textos y enlaces pensados para Google</li>
                        <li>Carga rápida y Core Web Vitals cuidados</li>
                    </ul>
                    <a class="enlace-flecha" href="/web">Cómo trabajo el diseño web SEO</a>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Proceso -->
    <section class="seccion">
        <div class="contenedor-web">
            <div class="panel-seccion panel-seccion--oscuro">
                <div class="seccion__cabecera">
                    <div>
                        <p class="antetitulo">Cómo trabajo</p>
                        <h2>De la idea a una web que se encuentra</h2>
                    </div>
                </div>
                <ol class="pasos">
                    <li><h3>Análisis</h3><p>Estudio tu negocio, tu competencia en Málaga y lo que buscan tus clientes.</p></li>
                    <li><h3>Estructura</h3><p>Defino las páginas, los textos clave y cómo se enlazan entre sí.</p></li>
                    <li><h3>Diseño y desarrollo</h3><p>Construyo la web en el CMS que mejor encaja contigo: rápida y fácil de editar.</p></li>
                    <li><h3>Lanzamiento</h3><p>Reviso la indexación, mido los primeros datos y te enseño a gestionarla.</p></li>
                </ol>
            </div>
        </div>
    </section>

    <!-- 6. Sobre mí + CMS (imagen + texto invertido) -->
    <section class="seccion seccion--panel">
        <div class="contenedor-web">
            <div class="panel-seccion dividido dividido--invertido">
                <div class="dividido__imagen hero__imagen">
                    <img src="/imagenes/anaescarcena.jpeg" alt="Ana Escarcena, consultora SEO y diseñadora web en Málaga" width="400" height="400" loading="lazy">
                    <p class="hero__ficha"><strong>Ana Escarcena</strong><span>Consultora SEO · Máster en SEO Técnico</span></p>
                </div>
                <div>
                    <p class="antetitulo">Quién está detrás</p>
                    <h2>Una consultora SEO que también diseña tu web</h2>
                    <p>Soy Ana Escarcena. Llevo desde 2022 trabajando en posicionamiento web en agencias de Málaga y Madrid, y me he especializado en SEO técnico. Diseño webs en el CMS que necesita tu negocio:</p>
                    <ul class="chips">
                        <li>WordPress</li>
                        <li>WooCommerce</li>
                        <li>Shopify</li>
                        <li>PrestaShop</li>
                        <li>Wix</li>
                        <li>Webflow</li>
                    </ul>
                    <p style="margin-top:1.6rem"><a class="enlace-flecha" href="/sobre-mi">Conoce mi trayectoria</a></p>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. Avance de precios -->
    <section class="seccion">
        <div class="contenedor-web">
            <div class="seccion__cabecera">
                <div>
                    <p class="antetitulo">Precios</p>
                    <h2>Precios claros, sin permanencia</h2>
                    <p>Sabes desde el principio qué pagas y qué incluye.</p>
                </div>
                <a class="boton boton--secundario" href="/precios">Ver todos los precios</a>
            </div>
            <div class="rejilla rejilla--3">
                <div class="precio">
                    <h3 class="precio__nombre">Landing page</h3>
                    <p class="precio__importe"><small>desde</small><strong>450 €</strong></p>
                    <p class="precio__para">Una página diseñada para convertir visitas en clientes.</p>
                </div>
                <div class="precio precio--destacado">
                    <span class="etiqueta">La más pedida</span>
                    <h3 class="precio__nombre">Web profesional</h3>
                    <p class="precio__importe"><small>desde</small><strong>1.200 €</strong></p>
                    <p class="precio__para">Tu web a medida en WordPress, Shopify u otro CMS, con SEO de base.</p>
                </div>
                <div class="precio">
                    <h3 class="precio__nombre">Posicionamiento SEO</h3>
                    <p class="precio__importe"><small>desde</small><strong>100 €</strong><span>/mes</span></p>
                    <p class="precio__para">Planes mensuales de SEO local, SEO web y SEO para IA.</p>
                </div>
            </div>
            <p class="nota">Precios sin IVA.</p>
        </div>
    </section>

    <!-- 8. Preguntas frecuentes -->
    <section class="seccion seccion--panel">
        <div class="contenedor-web">
            <div class="panel-seccion">
                <div class="faq">
                    <p class="antetitulo">Dudas</p>
                    <h2>Preguntas frecuentes</h2>
                    <details>
                        <summary>¿Cuánto cuesta una página web en Málaga?</summary>
                        <p>Depende del número de páginas, del CMS y de las funcionalidades. Una landing empieza en 450 € y una web profesional en 1.200 €. En la página de <a href="/precios">precios</a> te explico qué incluye cada opción.</p>
                    </details>
                    <details>
                        <summary>¿Trabajas solo en Málaga?</summary>
                        <p>Trabajo desde Estepona con negocios de toda la provincia de Málaga y también en remoto con clientes de cualquier lugar.</p>
                    </details>
                    <details>
                        <summary>¿Podré editar la web sin saber programar?</summary>
                        <p>Sí. Preparo la web para que puedas cambiar textos e imágenes sin tocar código, y te enseño a hacerlo.</p>
                    </details>
                    <details>
                        <summary>¿Cuándo empezaré a ver resultados en Google?</summary>
                        <p>El SEO es un trabajo a medio plazo. Una web bien construida se indexa correctamente desde el principio, y los resultados en búsquedas competidas suelen notarse en torno a los seis meses.</p>
                    </details>
                </div>
            </div>
        </div>
    </section>

    <?php cta_presupuesto(); ?>

<?php
include $_SERVER['DOCUMENT_ROOT'].'/assets/footer.php';
?>
