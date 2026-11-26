<?php
$titulo      = "Blog de SEO y diseño web | Ana Escarcena";
$descripcion = "Guías y consejos de SEO técnico, WordPress y diseño web explicados de forma clara para negocios que quieren crecer en Google.";
$nueva_web   = true;

include $_SERVER['DOCUMENT_ROOT'].'/assets/header.php';

cabecera_pagina(
    "Blog",
    "Blog de SEO y diseño web",
    "Guías prácticas de SEO técnico, WordPress y diseño web, explicadas sin tecnicismos.",
    ['' => 'Blog']
);
en_construccion();
cta_presupuesto();

include $_SERVER['DOCUMENT_ROOT'].'/assets/footer.php';
?>
