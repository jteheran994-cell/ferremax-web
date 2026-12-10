<?php
function cabecera_html(string $titulo, string $desc = ''): void {
    $d = $desc !== '' ? $desc : 'FerreMax, ferretería premium en Caracas. Herramientas profesionales, entrega el mismo día y garantía escrita.';
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="utf-8">';
    echo '<title>' . e($titulo) . ' | ' . MARCA . '</title>';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<meta name="description" content="' . e($d) . '">';
    echo '<meta name="theme-color" content="#0b100d">';
    echo '<link rel="icon" type="image/png" href="assets/img/favicon.png">';
    echo '<link rel="stylesheet" href="assets/css/estilo.css?v=' . @filemtime(__DIR__ . '/../assets/css/estilo.css') . '">';
    echo '</head><body>';
}
