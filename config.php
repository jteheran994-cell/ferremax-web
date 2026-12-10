<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) { @session_start(); }
const MARCA = 'FerreMax';
const ESLOGAN = 'Ferretería, herramientas y materiales para obra y taller';
const RIF = 'J-40123456-7';
const TELF = '+58 212 555 1234';
const WHATS = '+58 412 555 1234';
const CORREO = 'ventas@ferremax.com.ve';
const DIRECC = 'Av. Libertador, Torre Ferremax, PB, Caracas';
const TASA = 36.50;
const ENVIO = 6.00;
const GRATIS_DESDE = 120.00;

function precio(float $usd): string { return '$' . number_format($usd, 2, '.', ','); }
function bs(float $usd): string { return 'Bs. ' . number_format($usd * TASA, 2, ',', '.'); }
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

const CATS = [
    'taladros'  => 'Taladros y atornilladores',
    'manuales'  => 'Herramientas manuales',
    'medicion'  => 'Medición y nivelación',
    'electrico' => 'Material eléctrico',
    'plomeria'  => 'Plomería',
    'pintura'   => 'Pintura y acabados',
    'fijacion'  => 'Fijación y tornillería',
    'seguridad' => 'Seguridad industrial',
];