<?php
declare(strict_types=1);

function ped_dir(): string {
    $d = __DIR__ . '/../data';
    if (!is_dir($d)) { @mkdir($d, 0775, true); }
    return $d;
}
function ped_ip(): string {
    foreach (['HTTP_CF_CONNECTING_IP','HTTP_X_FORWARDED_FOR','REMOTE_ADDR'] as $k) {
        if (!empty($_SERVER[$k])) { return substr(trim(explode(',', (string)$_SERVER[$k])[0]), 0, 45); }
    }
    return '';
}
function pedido_numero(): string {
    return 'FM-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
}
function pedido_guardar(array $p): string {
    $p['numero'] = $p['numero'] ?? pedido_numero();
    $p['ts'] = date('c');
    $p['ip'] = ped_ip();
    $p['ua'] = substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 250);
    $p['estado'] = 'nuevo';
    file_put_contents(ped_dir() . '/pedidos.jsonl', json_encode($p, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL, FILE_APPEND | LOCK_EX);
    return $p['numero'];
}
function pedidos_todos(): array {
    $f = ped_dir() . '/pedidos.jsonl';
    if (!is_file($f)) { return []; }
    $out = [];
    foreach (file($f, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $l) {
        $j = json_decode($l, true);
        if (is_array($j)) { $out[] = $j; }
    }
    return $out;
}
function pedido_por_numero(string $n): ?array {
    foreach (pedidos_todos() as $p) { if (($p['numero'] ?? '') === $n) { return $p; } }
    return null;
}