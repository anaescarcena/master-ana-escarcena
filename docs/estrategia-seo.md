# Estrategia SEO y reconstrucción de la web

Documento vivo del proyecto. Recoge el diagnóstico, la arquitectura propuesta, las decisiones y los cambios realizados.

**Estado de cada punto:**
- ✅ Aprobado
- 🟡 Propuesta, pendiente de validar
- ⛔ Requiere autorización: toca URLs, indexación o configuración SEO

**Rama de trabajo:** `wordpress` · **Commit de partida:** `a238abd`
**Copia de la base de datos:** `C:\master\github\backups\wordpress-2026-11-28.sql`, fuera del repo.

---

## 1. Diagnóstico del estado actual (28/11/2026)

### 1.1 Qué hay hoy

- **Instalación:** WordPress con el tema propio `asdrubal` y los plugins activos Secure Custom Fields (ACF), Classic Editor y `clase-sitemap`.
- **Contenido:** todo es de prueba de las clases del máster.

  | Tipo | Elementos |
  |---|---|
  | Páginas | Esta es la home, Página de ejemplo, Página2, Página con template 1, Quienes somos, Generador de sitemap |
  | Entradas | La vida, La vida del SEO, La vida del SEM, La vida de un community manager, Lo que hace el marketing digital, Artículo nuevo para el sitemap |
  | Categorías | SEO (slug `sin-categoria`), SEM (slug `otra-categoria-para-comprobar-campos-personalizados`), RRSS, Profuctos |

- **Grupos ACF:**
  - "Metaetiquetas" (title, metadescription, canonical, og, twitter, robots…), asignado a entradas, páginas y categorías.
  - "información extra" (precio, descripción corta).
  - "coches" (ejercicio).
- **Permalinks:** entradas en `/articulo/%postname%/` y páginas en la raíz. Portada estática: página ID 7. No hay página de blog asignada.

### 1.2 Problemas técnicos detectados

**Estado a 28/11/2026:**
- ✅ Corregidos: T1, T5, T6, T10 y T12.
- ✅ Se mantienen por decisión (meta robots genérica y elección por página): T2, T3 y T4.
- ✅ Se mantiene (base de datos compartida): T11.
- ⛔ Pendientes: T7, T8, T9 y T13.

| # | Problema | Impacto | Dónde |
|---|---|---|---|
| T1 | `<title>` vacío en todas las URLs: el campo ACF `title` está vacío y no hay valor por defecto | **Crítico** | `plantillas/components/metas-seo.php` |
| T2 | Meta robots fija en todas las URLs: `nosnippet, indexifembedded, notranslate, noimageindex`. Impide que Google muestre fragmento y que indexe imágenes | **Crítico** | `metas-seo.php`, línea 5 |
| T3 | El código lee el campo `robots_config`, pero el campo ACF se llama `metarobots`. El robots por página nunca se aplica | Alto | `metas-seo.php` / grupo ACF 36 |
| T4 | Hay dos meta robots en el `<head>`: la del tema y la de WordPress (`max-image-preview:large`) | Medio | tema + núcleo |
| T5 | Meta description vacía cuando no se rellena; no hay valor por defecto | Alto | `metas-seo.php` |
| T6 | `viewport` y `charset` repetidos tres veces. El `charset` no es lo primero del `<head>` | Bajo | `header.php` + `metas-seo.php` |
| T7 | Dos campos ACF con el mismo nombre `metatags_personalizados` en "Metaetiquetas" | Medio | grupo ACF 36 |
| T8 | `single.php` imprime meta description dentro del `<body>` y usa `$term` sin definir | Medio | `single.php` |
| T9 | Un script del pie renombra las hojas de estilo (`estilos-revisar.css`) | Medio | `metas-seo.php` |
| T10 | El nombre del sitio (`blogname`) está vacío. Afecta a Open Graph, datos estructurados y al título de la pestaña | Medio | Ajustes → Generales |
| T11 | La base de datos `wordpress` es **la misma** que usa `C:\laragon\www\Wordpress` (`Wordpress`), porque MySQL en Windows no distingue mayúsculas. Lo que se cambie en una web afecta a la otra | Alto (riesgo) | `wp-config.php` de ambas |
| T12 | `home.php` solo imprime "Hola profesor": el listado del blog no funcionará si se asigna una página de entradas | Medio | `home.php` |
| T13 | Slugs de categoría que no coinciden con su nombre (SEO → `sin-categoria`) | Medio | Entradas → Categorías |

---

## 2. Datos de partida

- **Keyword research:** `KW Research (SEO y diseño web en Estepona).xlsx` (volúmenes de julio de 2025 a junio de 2026).
- **Arquitectura propuesta:** `Arquitectura SEO.xlsx`.
- **Volúmenes complementarios:** Keyword Tool (Google, España, a 28/11/2026). Se consultaron para cubrir las páginas sin keywords del Excel.
- **Referencias:**

  | Web | Qué se toma de ella |
  |---|---|
  | asdrubalseo.com | Arquitectura, explicación de conceptos, SEO técnico, secciones, carruseles y contenedores |
  | flat101.es/blog | Blog |
  | snsmarketing.es | Precios y forma de presentar presupuestos |
  | opticalia.com y milstudios.es | Tipografía, tamaños e imágenes |

- **Pendiente de recibir:** lista de **competidores SEO** y posibles referencias visuales nuevas.

### 2.1 Volúmenes por grupo de búsqueda

| Grupo | Keywords (volumen mensual) | Total aprox. |
|---|---|---|
| SEO en Málaga | posicionamiento seo malaga (260) · agencia seo malaga (210) · consultor seo malaga (170, tendencia ↑) · seo local malaga (40) | ~680 |
| Diseño web en Málaga | diseño web malaga (590–880) · diseñador web malaga (880) · agencia diseño web malaga (30) | ~900+ |
| Diseño web SEO (sin ubicación) | diseño web seo (720) · diseño web y seo (720) · diseño web y posicionamiento seo (70) | ~1.500 |
| WordPress | diseñador en wordpress (140) · wordpress diseñador (140) · seo wordpress (110) · agencia diseño web wordpress (70) · diseno web wordpress (20) · optimizacion seo wordpress (10–20) | ~490 |
| Shopify | tienda online shopify (140) · diseño web shopify (70) · diseñador shopify (20) | ~230 |
| Estepona | diseño web estepona (140–170) · diseño web en estepona (30) · diseño paginas web estepona (10) · seo / posicionamiento seo / agencia seo / posicionamiento web estepona (10 cada una) | ~250 |
| Marbella | diseño web marbella (210, ↑) · seo marbella (90, ↑) | ~300 |
| SEO local (servicio) | seo local (1.000; intención mixta, mucha informativa) | 1.000 |
| Dentistas | seo para dentistas (170) · seo clinicas dentales (70) · marketing para dentistas (30) | ~270 |
| Turismo | seo para hoteles (70) · seo turismo (10) | ~80 |
| Auditoría | auditoria seo (480) | 480 |
| SEO e IA (GEO) | geo seo (720; término ambiguo, hay que revisar la SERP) · posicionamiento en chatgpt (30, ↑) | ~750 |
| Precios | precio pagina web (260) · cuanto cuesta una pagina web (210) · precio seo (170) · cuanto cuesta el seo (30) | ~670 |
| Perfil profesional | consultor seo freelance (320) · consultora seo (210) | ~530 |

---

## 3. Arquitectura ✅ (aprobada el 28/11/2026, implementada en la fase 2)

**Páginas creadas en WordPress (ID):**

| Página | ID | Estado |
|---|---|---|
| `/diseno-web/` | 81 | publicada |
| `/diseno-web/wordpress/` | 82 | publicada |
| `/diseno-web/shopify/` | 83 | publicada |
| `/seo-local/` | 84 | publicada |
| `/auditoria-seo/` | 85 | **borrador** (falta confirmar que ofreces el servicio) |
| `/seo-dentistas/` | 86 | publicada |
| `/seo-turismo/` | 87 | publicada |
| `/estepona/` | 88 | publicada |
| `/precios/` | 89 | publicada |
| `/contacto/` | 90 | publicada |
| `/blog/` | 91 | publicada · página de entradas |

**Otros cambios de esta fase:**
- `/quienes-somos/` (ID 16) pasa a ser `/sobre-mi/`.
- La portada sigue siendo la página ID 7.
- Entradas en `/blog/%postname%/` y categorías en `/blog/categoria/<slug>/`.
- Menús "Principal" y "Pie" creados y editables en Apariencia → Menús.

**Sin redirección 301** de `/quienes-somos/` ni de `/articulo/…`: la web es local y no está indexada (decisión anterior).

### 3.1 Árbol de URLs

```
/                                   Home · SEO en Málaga (marca + servicio principal)
├── /diseno-web/                    Diseño web SEO en Málaga (hub de diseño)
│   ├── /diseno-web/wordpress/      Diseño web en WordPress
│   └── /diseno-web/shopify/        Tienda online en Shopify             (oportunidad)
├── /seo-local/                     Servicio de SEO local (Google Business, Maps)
├── /auditoria-seo/                 Auditoría SEO técnica                (oportunidad)
├── /seo-dentistas/                 Sector dentistas
├── /seo-turismo/                   Sector turismo y hoteles
├── /estepona/                      Página local: diseño web y SEO en Estepona
├── /precios/                       Precios de diseño web y SEO
├── /sobre-mi/                      Perfil, trayectoria y forma de trabajar
├── /contacto/                      Formulario con selector de CMS
└── /blog/                          Blog (categorías + entradas)
    ├── /blog/categoria/seo-tecnico/ …
    └── /blog/<entrada>/
```

### 3.2 Página → keyword → intención

| URL | Intención | KW principal | KW secundarias | Tipo de página |
|---|---|---|---|---|
| `/` | Transaccional local | posicionamiento seo málaga | agencia / consultora seo málaga, consultor seo freelance | Servicio + marca |
| `/diseno-web/` | Transaccional | diseño web málaga | diseño web seo, diseño web y seo, diseño web y posicionamiento seo | Servicio (hub) |
| `/diseno-web/wordpress/` | Transaccional | diseñador wordpress | agencia diseño web wordpress, seo wordpress, optimización seo wordpress | Servicio |
| `/diseno-web/shopify/` | Transaccional | tienda online shopify | diseño web shopify, diseñador shopify | Servicio |
| `/seo-local/` | Mixta (transaccional + informativa) | seo local | seo local málaga, google business | Servicio con bloque explicativo |
| `/auditoria-seo/` | Transaccional | auditoria seo | — | Servicio |
| `/seo-dentistas/` | Transaccional sectorial | seo para dentistas | seo clínicas dentales, marketing para dentistas | Sector |
| `/seo-turismo/` | Transaccional sectorial | seo para hoteles | seo turismo | Sector |
| `/estepona/` | Transaccional local | diseño web estepona | seo estepona, posicionamiento (seo / web) estepona, agencia seo estepona | Local |
| `/precios/` | Comercial (investigación) | precio página web | cuánto cuesta una página web, precio seo | Precios |
| `/sobre-mi/` | Navegacional / confianza | Ana Escarcena (marca) | consultora seo | Perfil |
| `/contacto/` | Conversión | — | — | Formulario |
| `/blog/` | Informativa | — | — | Listado |

### 3.3 Cambios respecto a `Arquitectura SEO.xlsx` y por qué

1. **`/web/` pasa a `/diseno-web/`.** El slug incluye la keyword y se entiende sin contexto. ⛔
2. **"diseño web estepona" sale de `/web/` y va a `/estepona/`.** En el Excel compartía página con "diseño web seo" (sin ubicación), y una página no puede posicionar bien a la vez para una búsqueda local y otra nacional.
3. **Una sola página local para Estepona, no `/seo-estepona/` + otra de diseño.** Las búsquedas de SEO en Estepona suman unas 40 al mes. Dos páginas locales finas competirían entre sí. Unidas, unas 250 búsquedas al mes y una página sólida.
4. **La home pasa de Estepona a Málaga** (decisión ya tomada ✅), con el SEO como enfoque principal ✅. El diseño web en Málaga va a `/diseno-web/` para que la home no compita con esa página.
5. **Se añaden oportunidades con volumen** que encajan con tus servicios: Shopify (~230), auditoría SEO (480) y, como posible, Marbella (~300). Ver §5.

### 3.4 Riesgos de canibalización y cómo evitarlos

| Riesgo | Páginas | Solución |
|---|---|---|
| "Málaga" en dos páginas | `/` y `/diseno-web/` | La home se centra en SEO y `/diseno-web/` en diseño. Titles y H1 diferenciados, enlace cruzado con anchor exacto |
| SEO local genérico frente a páginas de ciudad | `/seo-local/`, `/estepona/`, `/` | `/seo-local/` explica el servicio (sin ciudad). Las páginas de ciudad lo enlazan y no repiten la explicación |
| Precio en dos sitios | `/precios/` y posibles entradas de blog tipo "cuánto cuesta una web" | Una sola URL para la intención de precio. El blog enlaza a `/precios/` |
| SEO para WordPress | `/diseno-web/wordpress/` y entradas sobre SEO en WordPress | La página de servicio se queda la transaccional; el blog solo trata tutoriales |
| "Consultora SEO" | `/` y `/sobre-mi/` | La home trabaja "consultora SEO Málaga". `/sobre-mi/` se orienta a marca y confianza, sin optimizar esa keyword |
| Contenido de prueba | Entradas y páginas de ejemplo | Eliminar o pasar a noindex ⛔ (necesita tu aprobación) |

### 3.5 Enlazado interno y navegación

- **Menú principal:**
  - Servicios (desplegable: SEO local · Auditoría SEO · Diseño web · WordPress · Shopify · Sectores)
  - Precios · Blog · Sobre mí · botón "Pide presupuesto"
- **Pie:**
  - Servicios
  - Zonas: Málaga (home) y Estepona
  - Sectores
  - Enlaces legales
- **Modelo hub → páginas hijas:**
  - `/diseno-web/` enlaza a WordPress y Shopify, y estas vuelven al hub.
  - Las páginas de sector enlazan a `/seo-local/` y a `/precios/`.
- **Migas de pan** en todas las páginas interiores, con datos estructurados BreadcrumbList.
- **Blog:** cada entrada enlaza al menos a una página de servicio relacionada y a su categoría. La barra lateral muestra categorías y últimas entradas (referencia: Flat 101).
- **Al final de cada servicio:** banda de presupuesto que lleva a `/contacto/` y enlace a `/precios/`.

### 3.6 Blog: categorías propuestas 🟡

SEO técnico · SEO local · WordPress · Diseño web · SEO e IA (GEO)

Las categorías actuales (SEO, SEM, RRSS, Profuctos) son de prueba. Renombrarlas o borrarlas cambia URLs ⛔.

---

## 4. Contenidos

### 4.1 Contenidos existentes

Todo el contenido actual de WordPress es de prueba: no hay textos reutilizables para la web real.

Sí son reutilizables los textos que se redactaron en la rama `main` (commit `b151cb5`, "Primer contacto"):
- home de diseño web y SEO,
- `/precios/`, con las tarifas adaptadas de SNS Marketing,
- `/sobre-mi/`, con la trayectoria de LinkedIn.

Se adaptarán a esta arquitectura.

### 4.2 Criterios de redacción ✅

- Lenguaje natural, profesional y cercano, en primera persona.
- Sin textos genéricos ni keywords forzadas. La keyword principal va en title, H1, primer párrafo y URL; el resto, solo donde encaje.
- **No se inventa nada:** ni experiencia, ni resultados, ni clientes, ni testimonios, ni características. Los datos que no estén confirmados se marcan como `[PENDIENTE: …]` en el texto.
- Cada página explica el concepto al cliente sin jerga (como hace Asdrubal) y termina con una llamada a la acción clara.

### 4.3 Análisis de competidores (28/11/2026)

| Competidor | Enfoque | Precios | Confianza | Puntos débiles |
|---|---|---|---|---|
| **Cinpy** (cinpy.com/diseno-web-estepona) | Agencia con páginas por ciudad: Estepona, Marbella, Málaga, Madrid y Sotogrande. Diseño, SEO, SEM e IA. Proceso en 6 pasos | No (tiene un apartado "Precio…" sin cifras) | "+300 clientes", "+13 años", 10 proyectos con nombre, reseñas | Texto repetitivo centrado en la keyword, errores de concordancia, sin FAQ y casos sin resultados |
| **Noglen** (noglen.com) | Agencia de marketing de Estepona: ciudades (Estepona, Marbella, Sotogrande, Málaga) y sectores (dentistas, restaurantes, cerrajeros) | No | Ninguna visible | Home casi vacía, párrafos duplicados, FAQ sin respuestas, ©2024 |
| **FML Marketing** (fmlmarketing.com) | Captación de clientes en la Costa del Sol, **en inglés/neerlandés**, para público internacional | No | Casos con cifras y testimonios | No compite en búsquedas en español. Slugs "marbella" aunque está en Estepona |
| **Daniel Pérez** (especialista-posicionamiento-seo) | Especialista SEO para toda España, en primera persona, con GEO y FAQ de 9 preguntas | No ("estudio gratuito") | "+15 años", Google Partner | Sin casos ni testimonios, contenido genérico, sin páginas locales |

**Conclusiones:**
- **Ningún competidor publica precios.** Tu página `/precios/` es un diferencial claro (SNS y Sánchez Donate sí los publican).
- Los locales (Cinpy, Noglen) **compiten con páginas por ciudad y sector de texto genérico y repetido**. La oportunidad es hacer páginas locales y de sector con contenido real: proceso, qué incluye, FAQ con respuestas y explicaciones claras.
- Los que trabajan en primera persona (Daniel Pérez) se parecen a tu enfoque, pero no tienen enfoque local ni casos.
- Noglen ya trabaja "seo dental" y "diseño web clínicas dentales": tu página `/seo-dentistas/` tiene competencia local directa.

**Referencias de arquitectura añadidas:**

| Web | Qué aporta |
|---|---|
| kuokoa-studio.es | Servicios agrupados por objetivo (Presencia, Visibilidad, Rendimiento) en un menú desplegable. FAQ comercial que explica cuestiones como el precio. URLs planas |
| sanchezdonate.net/servicios-seo | Hub de servicios con índice por áreas, tarjetas numeradas con precio o "presupuesto a medida", llamada a la acción para reservar llamada y prueba social con logos |

### 4.4 Diferenciación frente a competidores

Lo que sí es real y diferencial según tu perfil:
- **Perfil técnico:** máster en SEO técnico (Asdrubal Academy) y experiencia en agencias (La Biznaga Digital, SER o no SER, Flat 101).
- **Formación en publicidad (UMA):** textos que, además de posicionar, convencen.
- **SEO desde el diseño:** la web se plantea según las búsquedas, no se optimiza después.
- **SEO para IA (GEO)** y analítica y CRO (certificaciones de LIN3S).
- **Trato directo y local:** vives en Estepona y conoces la Costa del Sol.

Frente a agencias grandes como SNS, el argumento es la cercanía y la especialización técnica. Frente a las genéricas, el trabajo hecho a medida.

---

## 5. Oportunidades detectadas 🟡

| Oportunidad | Volumen | Nota |
|---|---|---|
| Auditoría SEO | 480 | Encaja con tu máster (auditorías técnicas de principio a fin) |
| Shopify | ~230 | Ya trabajas con Shopify según el enfoque acordado |
| Marbella | ~300, al alza | Solo si de verdad atiendes allí. Si no, sería una página puerta (*doorway*) |
| SEO para IA / GEO | ~750 | Revisar la SERP de "geo seo" antes de decidir |
| Consultor SEO freelance | 320 | Se puede trabajar desde la home o `/sobre-mi/`, pero solo en una de las dos |

---

## 6. Direcciones creativas 🟡 (propuestas, sin implementar)

| | A · Editorial cálido | B · Técnico limpio | C · Mediterráneo |
|---|---|---|---|
| **Idea** | Titulares grandes y editoriales, fondo crema, naranja plano, fotos grandes (milstudios / opticalia). Es la línea que te gustó en la rama `main` | Estética de herramienta SEO: blanco, gris tinta, naranja como acento, detalles de "datos" (fragmentos de Google, métricas, código) (asdrubalseo) | Fotografía de la Costa del Sol a todo el ancho, naranja terracota con azul mar como secundario, formas suaves |
| **Tipografía** | Nunito 800–900 en titulares | Nunito + monoespaciada para etiquetas | Nunito en todo, pesos más ligeros en el texto |
| **Paleta** | `#f7931e` · `#faf6f1` · `#1c1917` | `#f7931e` · `#ffffff` · `#111827` · `#f3f4f6` | `#e8772e` · `#0e4d64` · `#fbf5ee` |
| **Componentes** | Cabecera con imagen a ancho completo y caja de texto, paneles redondeados, carrusel | Rejillas, tarjetas con datos, índice de anclas, tablas comparativas | Bandas de foto, tarjetas sobre imagen, iconografía local |
| **Encaje SEO / UX** | Muy legible y cálido. Comunica cercanía | Transmite especialización técnica | Refuerza lo local (Málaga y Estepona). Depende mucho de tener buenas fotos |

**Siguiente paso:** maquetar las tres como fichas de estilo (*style tiles*) para compararlas antes de elegir. No se cierra el branding hasta tu aprobación.

---

## 7. Plan por fases

| Fase | Contenido | Requiere |
|---|---|---|
| 0 | Diagnóstico y estrategia (este documento) | ✅ Hecho |
| 1 | Correcciones técnicas del tema | ✅ Hecho (salvo meta robots, por decisión de Ana) |
| 2 | Crear y reorganizar páginas, permalinks del blog y menús | ✅ Hecho, pendiente de revisión |
| 3 | Plantillas de página con campos ACF por tipo (servicio, local, sector, precios, contacto, blog) en estilo neutro | Aprobar la fase 2 |
| 4 | Contenidos página a página | Validar cada página |
| 5 | Branding y diseño definitivo | Elegir dirección creativa (§6) |

**Antes de cada fase:** copia de la base de datos en `C:\master\github\backups\` y commit en la rama `wordpress`.

---

## 8. Registro de cambios

| Fecha | Cambio | Motivo |
|---|---|---|
| 28/11/2026 | Creado este documento. Copia de la base de datos. Sin cambios en el código ni en la base de datos | Fase 0: diagnóstico |
| 28/11/2026 | **Fase 1 (tema):**<br>• `metas-seo.php`: title por defecto «Título \| Ana Escarcena» y description por defecto (extracto) si los campos ACF están vacíos; no se imprime una description vacía; fuera el viewport y charset duplicados<br>• `header.php`: charset como primera etiqueta y menú con `wp_nav_menu` (ubicación "principal")<br>• `functions.php`: menús "principal" y "pie" registrados<br>• `footer.php`: menú del pie, y "Madrid" pasa a "Estepona, Málaga"<br>• `home.php`: listado del blog con barra lateral (categorías y últimos artículos)<br>• Nombre del sitio: "Ana Escarcena". Descripción: "Consultora SEO y diseño web en Málaga"<br>La meta robots **no se toca** (decisión de Ana) | T1, T5, T6, T10, T12 |
| 28/11/2026 | **Diseño aprobado: propuesta H**<br>• Paleta: neutros + amarillo `#FFC400` (botones, siempre con texto negro), `#7A5600` (iconos y ✓), `#FFD84D` (sobre fondo negro), `#FFF6CC` (etiquetas), negro `#141414`, texto `#333333`, grises `#6B6B6B` / `#F2F2F2` / `#DEDEDE`<br>• Tipografía: Nunito<br>• Estilo: tema WordPress/Shopify, esquinas de 4 px<br>• Lienzo con todas las propuestas: claude.ai/artifact/D71Va8qxWfHFkNEHQSMcJq | Elección de Ana |
| 28/11/2026 | **Fase 3 · entrega 1 (base del tema + plantilla Servicio)**<br>• `assets/css/tema.css` sustituye a `style.css` (que se conserva) en `header.php`<br>• Nunito alojada en `assets/fonts/`<br>• Cabecera nueva: barra de aviso, logo, menú con desplegables, botón y menú móvil (`assets/js/tema.js`)<br>• Pie nuevo en 4 columnas<br>• `ae_migas()` en `functions.php`: migas visibles con BreadcrumbList<br>• Plantilla `plantillas/servicio.php` con sus campos en `inc/acf-servicio.php`: cabecera, qué incluye, cómo trabajo, contenido libre, relacionados, FAQ y llamada final<br>• Aplicada a `/diseno-web/` (ID 81) con contenido de prueba<br>• Desactivado el script `master_fix_css_names` (renombraba las hojas de estilo y rompía `tema.css`)<br>• Copia previa: `backups/wordpress-2026-11-28-fase3.sql` | Primera plantilla |
| 28/11/2026 | **Fase 2 (base de datos):** páginas creadas con title y meta description en ACF, quienes-somos pasa a sobre-mi, página de entradas `/blog/`, permalinks `/blog/%postname%/` y `/blog/categoria/`, menús Principal y Pie. El `.htaccess` no se ha modificado. Copia previa: `backups/wordpress-2026-11-28.sql` | Arquitectura aprobada |
