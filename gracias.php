<?php
require __DIR__ . '/config.php';
require __DIR__ . '/inc/carrito.php';
require __DIR__ . '/inc/pedidos.php';
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
$n = (string)($_GET['n'] ?? '');
$p = $n !== '' ? pedido_por_numero($n) : null;
cabecera_html('Pedido confirmado');
menu_html();
$guia = $p ? 'GR-' . strtoupper(substr(md5($p['numero']), 0, 8)) : '';
$verifica = $p && in_array($p['pago'], ['pago_movil', 'transferencia'], true);
?>
<div class="contenedor" style="max-width:780px">
  <div class="migas"><a href="index.php">Inicio</a> › Pedido confirmado</div>
  <?php if (!$p) { ?>
    <div class="aviso err">No encontramos ese pedido. <a href="catalogo.php">Volver al catálogo</a></div>
  <?php } else { ?>
  <div style="text-align:center;margin:18px 0 22px">
    <div style="width:62px;height:62px;border-radius:50%;margin:0 auto 14px;background:rgba(47,158,95,.16);border:1px solid rgba(47,158,95,.5);display:flex;align-items:center;justify-content:center;font-size:26px;color:#79c98e">✓</div>
    <h1 style="font-size:28px;margin:0 0 6px">Pedido exitoso</h1>
    <p style="color:#a9b8ad;margin:0">Pago <?php echo $verifica ? 'reportado, en verificación' : 'exitoso'; ?>. Te enviamos la confirmación a <b><?php echo e($p['cliente']['correo']); ?></b>.</p>
  </div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:18px">
    <div class="cat"><small>Número de pedido</small><b style="font-size:17px"><?php echo e($p['numero']); ?></b></div>
    <div class="cat"><small>Número de guía</small><b style="font-size:17px"><?php echo e($guia); ?></b></div>
  </div>
  <div class="aviso info">Guarda el número de guía: lo pedimos en atención al cliente y en el retiro. Estado actual: <b><?php echo e($p['estado']); ?></b>.</div>
  <div style="display:flex;gap:0;margin:18px 0;font-size:11.5px;text-align:center;color:#7d8c82">
    <div style="flex:1;border-top:2px solid #79c98e;padding-top:8px;color:#79c98e">Recibido</div>
    <div style="flex:1;border-top:2px solid rgba(255,255,255,.15);padding-top:8px">Verificado</div>
    <div style="flex:1;border-top:2px solid rgba(255,255,255,.15);padding-top:8px">Despachado</div>
    <div style="flex:1;border-top:2px solid rgba(255,255,255,.15);padding-top:8px">Entregado</div>
  </div>
  <table style="width:100%;border-collapse:collapse;font-size:14px;margin:18px 0">
    <?php foreach ($p['items'] as $it) { ?>
    <tr><td style="padding:8px;border-bottom:1px solid var(--linea)"><?php echo (int)$it['cantidad']; ?> × <?php echo e($it['nombre']); ?></td><td style="padding:8px;border-bottom:1px solid var(--linea);text-align:right"><?php echo precio($it['precio'] * $it['cantidad']); ?></td></tr>
    <?php } ?>
    <tr><td style="padding:8px">Envío</td><td style="padding:8px;text-align:right"><?php echo $p['envio'] > 0 ? precio($p['envio']) : 'Gratis'; ?></td></tr>
    <tr><td style="padding:8px;font-weight:700">Total</td><td style="padding:8px;text-align:right;font-weight:700"><?php echo precio($p['total']); ?></td></tr>
  </table>
  <div class="aviso info">Pago: <?php echo e(str_replace('_', ' ', $p['pago'])); ?>. Referencia <?php echo e($p['ref']); ?>. Entrega: <?php echo $p['cliente']['entrega'] === 'retiro' ? 'retiro en tienda' : e($p['cliente']['direccion'] . ', ' . $p['cliente']['ciudad']); ?>.</div>
  <a class="btn btn-naranja" href="catalogo.php">Seguir comprando</a>
  <a class="btn btn-borde" href="paginas/contacto.php">Contactar a ventas</a>
  <?php } ?>
</div>
<?php pie_html(); ?>