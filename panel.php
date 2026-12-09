<?php
declare(strict_types=1);
require __DIR__ . '/guard.php';
require __DIR__ . '/inc/pedidos.php';

$estados = ['nuevo','confirmado','despachado','entregado','anulado'];
$f = (string)($_GET['f'] ?? 'todos');
if (!in_array($f, array_merge(['todos'], $estados), true)) { $f = 'todos'; }

if (($_GET['csv'] ?? '') === '1') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=pedidos.csv');
    $o = fopen('php://output', 'w');
    fwrite($o, "\xEF\xBB\xBF");
    fputcsv($o, ['numero','fecha','nombre','doc','telf','correo','direccion','pago','ref','total','estado']);
    foreach (array_reverse(pedidos_todos()) as $p) {
        $c = $p['cliente'] ?? [];
        fputcsv($o, [$p['numero'] ?? '', $p['ts'] ?? '', $c['nombre'] ?? '', $c['doc'] ?? '', $c['telf'] ?? '', $c['correo'] ?? '', ($c['direccion'] ?? '') . ' ' . ($c['ciudad'] ?? ''), $p['pago'] ?? '', $p['ref'] ?? '', $p['total'] ?? '', $p['estado'] ?? '']);
    }
    fclose($o);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['num'], $_POST['estado']) && in_array($_POST['estado'], $estados, true)) {
    $todas = pedidos_todos();
    foreach ($todas as &$p) { if (($p['numero'] ?? '') === $_POST['num']) { $p['estado'] = $_POST['estado']; } }
    unset($p);
    $f2 = ped_dir() . '/pedidos.jsonl';
    file_put_contents($f2, implode(PHP_EOL, array_map(fn($x) => json_encode($x, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $todas)) . PHP_EOL, LOCK_EX);
    header('Location: panel.php?f=' . urlencode($f));
    exit;
}

$todos = array_reverse(pedidos_todos());
$lista = $f === 'todos' ? $todos : array_values(array_filter($todos, fn($x) => ($x['estado'] ?? 'nuevo') === $f));
$venta = 0.0;
foreach ($lista as $x) { if (($x['estado'] ?? '') !== 'anulado') { $venta += (float)($x['total'] ?? 0); } }
$h = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Pedidos</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
body{margin:0;padding:14px;font-family:Helvetica,Arial,sans-serif;background:#f5f6f8;font-size:14px;color:#16191d}
h1{font-size:1rem;margin:0 0 10px}
.b{display:flex;gap:6px;flex-wrap:wrap;margin-bottom:10px;align-items:center}
a.tab{border:1px solid #e3e6ea;background:#fff;color:#444;padding:5px 11px;border-radius:20px;font-size:.76rem;text-decoration:none}
a.tab.on{background:#f26522;color:#fff;border-color:#f26522}
a.btn{border:1px solid #e3e6ea;background:#fff;padding:5px 10px;border-radius:8px;font-size:.76rem;text-decoration:none;color:#444}
.margen{margin-left:auto;font-size:.8rem}.margen b{background:#16191d;color:#fff;padding:3px 10px;border-radius:20px}
table{width:100%;border-collapse:collapse;background:#fff;font-size:.78rem}
th,td{padding:6px 7px;border-bottom:1px solid #eceff2;text-align:left;vertical-align:top}
th{background:#f1f3f5;font-size:.65rem;text-transform:uppercase;color:#666}
td.k{font-family:Consolas,monospace;word-break:break-all}
.es{font-size:.66rem;padding:2px 7px;border-radius:10px;background:#eef1f4}
.es.nuevo{background:#fdf0cf;color:#8a6a13}
.es.entregado{background:#d9f2c4;color:#3d5a2b}
.es.anulado{background:#f6d5d0;color:#c0392b}
form.sel{display:flex;gap:4px}
select{padding:3px;border:1px solid #e3e6ea;border-radius:6px;font-size:.72rem}
button{border:none;background:#f26522;color:#fff;border-radius:6px;padding:4px 8px;font-size:.7rem;cursor:pointer}
details summary{cursor:pointer;color:#666;font-size:.72rem}
.vacio{padding:28px;text-align:center;color:#888;background:#fff;border-radius:10px}
</style></head><body>
<h1>Pedidos</h1>
<div class="b">
<a class="tab <?php echo $f==='todos'?'on':''; ?>" href="?f=todos">Todos</a>
<?php foreach ($estados as $e) { echo '<a class="tab ' . ($f===$e?'on':'') . '" href="?f=' . $e . '">' . ucfirst($e) . '</a>'; } ?>
<a class="btn" href="?csv=1">CSV</a>
<a class="btn" href="?salir=1">Salir</a>
<div class="margen"><b><?php echo count($lista); ?> pedidos</b> · <?php echo number_format($venta, 2, ',', '.'); ?> USD</div>
</div>
<?php if (!$lista) { ?>
<div class="vacio">Sin pedidos en este filtro.</div>
<?php } else { ?>
<table><thead><tr><th>N°</th><th>Fecha</th><th>Cliente</th><th>Total</th><th>Pago</th><th>Estado</th><th></th></tr></thead><tbody>
<?php foreach ($lista as $p) { $c = $p['cliente'] ?? []; ?>
<tr>
<td class="k"><?php echo $h($p['numero'] ?? ''); ?></td>
<td><?php echo $h(substr((string)($p['ts'] ?? ''), 0, 16)); ?></td>
<td><?php echo $h(($c['nombre'] ?? '') . ' ' . ($c['apellido'] ?? '')); ?><br><span style="color:#888"><?php echo $h($c['telf'] ?? ''); ?></span></td>
<td><?php echo number_format((float)($p['total'] ?? 0), 2, '.', ','); ?></td>
<td><?php echo $h(str_replace('_', ' ', $p['pago'] ?? '')); ?></td>
<td><span class="es <?php echo $h($p['estado'] ?? 'nuevo'); ?>"><?php echo $h($p['estado'] ?? 'nuevo'); ?></span></td>
<td>
<form class="sel" method="post"><input type="hidden" name="num" value="<?php echo $h($p['numero'] ?? ''); ?>">
<select name="estado"><?php foreach ($estados as $e) { echo '<option' . (($p['estado'] ?? '') === $e ? ' selected' : '') . '>' . $e . '</option>'; } ?></select>
<button type="submit">OK</button></form>
<details style="margin-top:5px"><summary>Ver</summary>
<div style="font-size:.74rem;line-height:1.5">
<?php echo $h($c['doc'] ?? ''); ?><br><?php echo $h($c['correo'] ?? ''); ?><br>
<?php echo $h(($c['direccion'] ?? '') . ', ' . ($c['ciudad'] ?? '') . ', ' . ($c['estado'] ?? '')); ?><br>
Ref: <?php echo $h($p['ref'] ?? ''); ?><br>
<?php foreach (($p['items'] ?? []) as $it) { echo (int)$it['cantidad'] . ' x ' . $h($it['nombre']) . '<br>'; } ?>
</div></details>
</td>
</tr>
<?php } ?>
</tbody></table>
<?php } ?>
</body></html>