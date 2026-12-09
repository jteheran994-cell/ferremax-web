<?php
require __DIR__ . '/config.php';
require __DIR__ . '/inc/carrito.php';
require __DIR__ . '/inc/datos.php';
require __DIR__ . '/inc/pedidos.php';
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';

$items = carrito_items();
$d = $_SESSION['checkout'] ?? null;
if (!$items || !$d) { header('Location: carrito.php'); exit; }

$sub = 0.0;
foreach ($items as $id => $q) { $p = producto((string)$id); if ($p) { $sub += $p['precio'] * (int)$q; } }
$envio = ($d['entrega'] === 'delivery' && $sub < GRATIS_DESDE) ? ENVIO : 0.0;
$total = $sub + $envio;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lineas = [];
    foreach ($items as $id => $q) { $p = producto((string)$id); if ($p) { $lineas[] = ['id' => $id, 'nombre' => $p['nombre'], 'precio' => $p['precio'], 'cantidad' => (int)$q]; } }
    $num = pedido_guardar(['cliente' => $d, 'items' => $lineas, 'subtotal' => $sub, 'envio' => $envio, 'total' => $total, 'pago' => $d['pago'], 'ref' => trim((string)($_POST['ref'] ?? ''))]);
    carrito_vaciar();
    unset($_SESSION['checkout']);
    header('Location: gracias.php?n=' . urlencode($num));
    exit;
}

cabecera_html('Pago');
menu_html();
?>
<div class="contenedor">
  <div class="migas"><a href="index.php">Inicio</a> › <a href="carrito.php">Carrito</a> › Pago</div>
  <div class="titulo-seccion"><h2>Pago del pedido</h2><span>Paso 2 de 2</span></div>
  <div style="display:grid;grid-template-columns:1fr 330px;gap:26px;align-items:start">
    <div>
      <div class="aviso info">Total a pagar: <b><?php echo precio($total); ?></b> (<?php echo bs($total); ?>)</div>
      <form method="post" style="border:1px solid var(--linea);border-radius:var(--radio);padding:18px">
        <?php if ($d['pago'] === 'pago_movil') { ?>
          <h3 style="margin:0 0 10px;font-size:16px">Datos para Pago Móvil</h3>
          <table style="font-size:14px;border-collapse:collapse;margin-bottom:14px">
            <tr><th style="text-align:left;padding:7px 14px;background:var(--fondo);border:1px solid var(--linea)">Banco</th><td style="padding:7px 14px;border:1px solid var(--linea)">Banesco · 0134</td></tr>
            <tr><th style="text-align:left;padding:7px 14px;background:var(--fondo);border:1px solid var(--linea)">Cédula / RIF</th><td style="padding:7px 14px;border:1px solid var(--linea)"><?php echo RIF; ?></td></tr>
            <tr><th style="text-align:left;padding:7px 14px;background:var(--fondo);border:1px solid var(--linea)">Teléfono</th><td style="padding:7px 14px;border:1px solid var(--linea)">0412-5551234</td></tr>
            <tr><th style="text-align:left;padding:7px 14px;background:var(--fondo);border:1px solid var(--linea)">Titular</th><td style="padding:7px 14px;border:1px solid var(--linea)"><?php echo MARCA; ?>, C.A.</td></tr>
          </table>
          <label style="display:block;font-size:13px">Número de referencia del pago móvil
            <input name="ref" required placeholder="Ej. 004512873" style="width:100%;padding:11px;border:1.5px solid var(--linea);border-radius:8px;margin-top:5px">
          </label>
        <?php } elseif ($d['pago'] === 'transferencia') { ?>
          <h3 style="margin:0 0 10px;font-size:16px">Datos para transferencia</h3>
          <table style="font-size:14px;border-collapse:collapse;margin-bottom:14px">
            <tr><th style="text-align:left;padding:7px 14px;background:var(--fondo);border:1px solid var(--linea)">Banco</th><td style="padding:7px 14px;border:1px solid var(--linea)">Banco Nacional de Crédito · 0191</td></tr>
            <tr><th style="text-align:left;padding:7px 14px;background:var(--fondo);border:1px solid var(--linea)">Cuenta corriente</th><td style="padding:7px 14px;border:1px solid var(--linea)">0191-0042-21-0123456789</td></tr>
            <tr><th style="text-align:left;padding:7px 14px;background:var(--fondo);border:1px solid var(--linea)">RIF</th><td style="padding:7px 14px;border:1px solid var(--linea)"><?php echo RIF; ?></td></tr>
          </table>
          <label style="display:block;font-size:13px">Número de referencia
            <input name="ref" required style="width:100%;padding:11px;border:1.5px solid var(--linea);border-radius:8px;margin-top:5px">
          </label>        <?php } elseif ($d['pago'] === 'zelle') { ?>
          <h3 style="margin:0 0 10px;font-size:16px">Pago con Zelle</h3>
          <div class="aviso info">Envía <?php echo precio($total); ?> a <b>pagos@ferremax.com.ve</b> · Titular: FerreMax C.A.</div>
          <label style="display:block;font-size:13px">Correo del titular que envía
            <input name="ref" required type="email" style="width:100%;padding:11px;border:1.5px solid var(--linea);border-radius:8px;margin-top:5px">
          </label>
        <?php } elseif ($d['pago'] === 'tarjeta') { ?>
          <h3 style="margin:0 0 10px;font-size:16px">Datos de la tarjeta</h3>
          <label style="display:block;font-size:13px">Número de tarjeta<input name="ref" required inputmode="numeric" maxlength="19" placeholder="0000 0000 0000 0000" style="width:100%;padding:11px;border:1.5px solid var(--linea);border-radius:8px;margin:5px 0 10px"></label>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
            <label style="font-size:13px">Vencimiento<input placeholder="MM/AA" maxlength="5" style="width:100%;padding:11px;border:1.5px solid var(--linea);border-radius:8px;margin-top:5px"></label>
            <label style="font-size:13px">CVV<input placeholder="123" maxlength="4" style="width:100%;padding:11px;border:1.5px solid var(--linea);border-radius:8px;margin-top:5px"></label>
          </div>
        <?php } else { ?>
          <h3 style="margin:0 0 10px;font-size:16px">Pago en efectivo</h3>
          <div class="aviso info">Paga al momento de recibir. Ten el monto exacto: <b><?php echo precio($total); ?></b>.</div>
          <input type="hidden" name="ref" value="efectivo">
        <?php } ?>
        <button class="btn btn-naranja btn-bloque" type="submit" style="margin-top:14px">Confirmar pedido</button>
        <div style="font-size:11.5px;color:var(--gris);margin-top:10px">Al confirmar aceptas los <a href="paginas/terminos.php">términos</a> y la <a href="paginas/privacidad.php">política de privacidad</a>.</div>
      </form>
    </div>
    <aside style="border:1px solid var(--linea);border-radius:var(--radio);padding:16px">
      <h3 style="margin:0 0 10px;font-size:15px">Entrega</h3>
      <div style="font-size:13px;line-height:1.5"><?php echo e($d['nombre'] . ' ' . $d['apellido']); ?><br><?php echo e($d['doc']); ?><br><?php echo e($d['telf']); ?><br><?php echo e($d['correo']); ?></div>
      <hr style="border:none;border-top:1px solid var(--linea);margin:12px 0">
      <div style="font-size:13px"><?php echo $d['entrega'] === 'retiro' ? 'Retiro en tienda' : e($d['direccion'] . ', ' . $d['ciudad'] . ', ' . $d['estado']); ?></div>
      <hr style="border:none;border-top:1px solid var(--linea);margin:12px 0">
      <div style="display:flex;justify-content:space-between;font-size:17px"><b>Total</b><b><?php echo precio($total); ?></b></div>
    </aside>
  </div>
</div>
<?php pie_html(); ?>