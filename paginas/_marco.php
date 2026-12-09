<?php
require __DIR__ . '/../config.php';
require __DIR__ . '/../inc/carrito.php';
require __DIR__ . '/../inc/datos.php';
require __DIR__ . '/../inc/head.php';
require __DIR__ . '/../inc/header.php';

function pagina(string $titulo, string $cuerpo): void {
    cabecera_html($titulo);
    menu_html();
    echo '<div class="contenedor" style="max-width:860px">';
    echo '<div class="migas"><a href="../index.php">Inicio</a> › ' . e($titulo) . '</div>';
    echo '<h1 style="font-size:26px;margin:6px 0 18px">' . e($titulo) . '</h1>';
    echo '<div style="font-size:14.5px;line-height:1.75">' . $cuerpo . '</div>';
    echo '</div>';
    pie_html();
}