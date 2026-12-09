<?php
require __DIR__ . '/config.php';
require __DIR__ . '/inc/pedidos.php';
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
$n = (string)($_GET['n'] ?? '');
$p = $n !== '' ? pedido_por_numero($n) : null;
cabecera_html('Pedido confirmado');
menu_html();
?>
<div class="contenedor" style="max-width:760px">
  <div class="migas"><a href="index.php">Inicio</a> › Pedido</div>
  <?php if (!$p) { ?>
    <div class="aviso err">No encontramos ese pedido. <a href="catalogo.php">Volver al catálogo</a></div>
  <?php } else { ?>
  <div class="aviso ok" style="font-size:15px"><b>Pedido recibido.</b> Tu número es <b><?php echo e($p['numero']); ?></b>. Te contactaremos al <?php echo e($p['cliente']['telf']); ?> para coordinar la entrega.</div>
  <h1 style="font-size:23px">Gracias, <?php echo e($p['cliente']['nombre']); ?></h1>
  <p style="color:var(--gris);font-size:13.5px">Guardamos tu pedido con los datos indicados. Si el pago fue por transferencia o pago móvil, verifica que la referencia coincida.</p>
  <table style="width:100%;border-collapse:collapse;font-size:14px;margin:18px 0">
    <?php foreach ($p['items'] as $it) { ?>
    <tr><td style="padding:8px;border-bottom:1px solid var(--linea)"><?php echo (int)$it['cantidad']; ?> × <?php echo e($it['nombre']); ?></td><td style="padding:8px;border-bottom:1px solid var(--linea);text-align:right"><?php echo precio($it['precio'] * $it['cantidad']); ?></td></tr>
    <?php } ?>
    <tr><td style="padding:8px">Envío</td><td style="padding:8px;text-align:right"><?php echo $p['envio'] > 0 ? precio($p['envio']) : 'Gratis'; ?></td></tr>
    <tr><td style="padding:8px;font-weight:700">Total</td><td style="padding:8px;text-align:right;font-weight:700"><?php echo precio($p['total']); ?></td></tr>
  </table>
  <div class="aviso info">Método de pago: <?php echo e(str_replace('_', ' ', $p['pago'])); ?>. Referencia: <?php echo e($p['ref']); ?>.</div>
  <a class="btn btn-naranja" href="catalogo.php">Seguir comprando</a>
  <a class="btn btn-borde" href="paginas/contacto.php">Contactar a ventas</a>
  <?php } ?>
</div>
<?php pie_html(); ?>