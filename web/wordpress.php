<?php
$titulo      = "Diseño web WordPress con SEO | Ana Escarcena";
$descripcion = "Diseño web en WordPress a medida: temas ligeros, campos personalizados y SEO técnico de base. Diseño web WordPress en Estepona y Málaga.";
$nueva_web   = true;

include $_SERVER['DOCUMENT_ROOT'].'/assets/header.php';

cabecera_pagina(
    "Diseño web · WordPress",
    "Diseño web en WordPress con SEO",
    "Webs en WordPress a medida, ligeras y fáciles de editar, con una base técnica preparada para posicionar en Google.",
    ['/web' => 'Diseño web', '' => 'WordPress']
);
en_construccion();
cta_presupuesto();

include $_SERVER['DOCUMENT_ROOT'].'/assets/footer.php';
?>
