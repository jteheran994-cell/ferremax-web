<?php
declare(strict_types=1);

function carrito_iniciar(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
    if (!isset($_SESSION['carrito']) || !is_array($_SESSION['carrito'])) { $_SESSION['carrito'] = []; }
}
function carrito_items(): array { carrito_iniciar(); return $_SESSION['carrito']; }
function carrito_agregar(string $id, int $q = 1): void {
    carrito_iniciar();
    $c = &$_SESSION['carrito'];
    $c[$id] = max(1, (int)($c[$id] ?? 0) + $q);
}
function carrito_set(string $id, int $q): void {
    carrito_iniciar();
    if ($q <= 0) { unset($_SESSION['carrito'][$id]); return; }
    $_SESSION['carrito'][$id] = $q;
}
function carrito_quitar(string $id): void { carrito_iniciar(); unset($_SESSION['carrito'][$id]); }
function carrito_vaciar(): void { carrito_iniciar(); $_SESSION['carrito'] = []; }
function carrito_total(): int { return array_sum(carrito_items()); }