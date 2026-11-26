# Máster Ana Escarcena

## Revisado 20/11/2025

## Revisado 12/12/2025

## 09/01/2026 Ejercicios CSS, FUentes y PHP revisados, todo correcto

## 15/01/2026 Ejercicios condicionales PHP correcto.

## 9/4/26 Revisado - Web básica, metaetiquetas

## 01/07/26 Revisado Sitemaps y robots.txt: Todo perfecto

## 13/07/26 Revisado URLs y sitemaps

---

# Nueva web: SEO y diseño web (registro del proyecto)

## Decisiones aprobadas

- **Enfoque principal: SEO.** Todos los titles incluyen "SEO".
- **Home** orientada a Málaga (diseño web y SEO en Málaga).
- **Estepona** tiene URL propia: `/seo-estepona`. La ubicación del negocio es Estepona.
- **Precios** en URL propia (`/precios`), no en contacto.
- **Contacto** con formulario y lista de tipos de CMS. Solo diseño en WordPress, Shopify y CMS habituales (sin SEM).
- **Diseño:** tono naranja con colores planos, **sin degradados de fondo**, y tipografía **Nunito**. Referencias: opticalia.com y milstudios.es (tipografía, tamaños, imágenes) y asdrubalseo.com (secciones, carruseles, contenedores).
- **Imágenes reales.** Donde aún no hay foto se deja un hueco marcado, con `hueco_imagen()`.
- **SEO por posición de UI/UX:** H1 y propuesta de valor visibles sin hacer scroll, enlaces a las páginas de servicio justo después del hero, migas de pan y FAQ.
- **Precios** tomados de snsmarketing.es, sin SEM. Todos sin IVA.
- **URLs sin `.php`**, con la regla actual del `.htaccess`, que no se modifica (prueba en local). La web no está indexada (solo local), así que no hacen falta redirecciones 301.
- **Ejercicios del máster:** se conservan con su diseño antiguo y no se eliminan.

## Arquitectura de URLs

| URL | Archivo | Keywords |
|---|---|---|
| `/` | `index.php` | diseño web en málaga, diseñador web málaga, posicionamiento seo málaga |
| `/seo-estepona` | `seo-estepona.php` | seo estepona, posicionamiento seo estepona, agencia seo en estepona, posicionamiento web estepona |
| `/web` | `web.php` | diseño web estepona, diseño web seo, diseño web y seo, diseño web y posicionamiento seo |
| `/web/wordpress` | `web/wordpress.php` | diseñador en wordpress, wordpress diseñador, agencia diseño web wordpress, diseno web wordpress |
| `/precios` | `precios.php` | — |
| `/contacto` | `contacto.php` | — |
| `/blog` | `blog.php` | — |
| `/sobre-mi` | `sobre-mi.php` | marca personal |
| `/practicas` | `practicas.php` | ejercicios antiguos de la home (noindex) |
| `/seo-local`, `/seo-dentistas`, `/seo-turismo` | pendientes | sin keywords todavía |

## Estructura técnica

- `assets/header.php`: cada página define antes del include:
  - `$titulo`, `$descripcion`, `$robots` (por defecto `index, follow`)
  - `$canonical` (por defecto, la URL actual)
  - `$og_imagen`
  - `$nueva_web = true`, que activa el diseño nuevo.

  Sin `$nueva_web`, la página se ve con `estilo.css` y el menú antiguo.
- `assets/footer.php`: cierra `<main>` y carga `scripts/web.js` en las páginas nuevas.
- `css/web.css`: estilos de la web nueva. `css/estilo.css` se queda para los ejercicios.
- `scripts/web.js`: menú desplegable en móvil y botones de los carruseles (`data-carrusel`).
- `css/nunito.css` + `css/woff/nunito-*.woff2`: Nunito alojada en local (licencia OFL).

## Componentes reutilizables (`assets/functions.php`)

- `cabecera_pagina($antetitulo, $h1, $entradilla, $migas)`: hero de las páginas interiores, con migas opcionales.
- `migas($migas)`: migas de pan visibles con datos estructurados BreadcrumbList.
- `hueco_imagen($descripcion, $ratio)`: hueco para una imagen pendiente.
- `cta_presupuesto($titulo, $texto)`: banda naranja con botón a contacto.
- `en_construccion()`: aviso temporal para las páginas sin contenido.

## Criterios de diseño

- **Paleta:**
  - naranja de marca `#f7931e`
  - naranja para texto `#b45309` (contraste AA)
  - fondo crema `#fffaf4`
  - bloques `#fff1e2`
  - texto `#1f1a17`
- **Tipografía:** Catamaran, ya incluida en `css/woff`.
- **Botones** redondeados. El principal es naranja con texto oscuro, para que sea legible.
- **Cabecera de la home** (`.hero-portada`): imagen a ancho completo con el texto en una caja crema encima. En móvil, la imagen va arriba y la caja debajo. De momento es un hueco, en stand by hasta tener la imagen.
- **Tarjetas** blancas con imagen arriba y etiqueta. Carrusel con scroll-snap y flechas.

## Estado

- 26/11/26 · Parte 1: base técnica, diseño, home y URLs creadas.
- 26/11/26 · Parte 2: rediseño (Nunito, sin degradados, imágenes, carrusel), `/sobre-mi` (datos de LinkedIn) y `/precios`. **Pendiente de revisión.**