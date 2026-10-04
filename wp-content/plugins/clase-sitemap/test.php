<?php
/*
Plugin Name: Lección de Sitemap
Plugin URI:
Description: Ejercicio para la clase.
Author: TUNOMBRE
Author URI: https://carlos.sanchezdonate.com
Version: 0.1
License: GPLv2
*/

//Borrar el sitemap nativo de Wordpress:
include 'includes/borrar-sitemap.php';

//Generar plantilla:
include 'includes/template-generator.php';

//Datos estructurados
include 'includes/json.php';

?>

