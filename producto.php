<?php
require __DIR__ . '/config.php';
require __DIR__ . '/inc/carrito.php';
require __DIR__ . '/inc/datos.php';
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/tarjeta.php';

$id = (string)($_GET['id'] ?? '');
$p = producto($id);
if (!$p) { http_response_code(404); cabecera_html('Producto no encontrado'); menu_html(); echo '<div class="contenedor"><div class="aviso err">El producto no existe. <a href="catalogo.php">Volver al catálogo</a></div></div>'; pie_html(); exit; }

cabecera_html($p['nombre'], $p['desc']);
menu_html();
$sin = $p['stock'] <= 0;
?>
<div class="contenedor">
  <div class="migas"><a href="index.php">Inicio</a> › <a href="catalogo.php?cat=<?php echo e($p['cat']); ?>"><?php echo e(CATS[$p['cat']]); ?></a> › <?php echo e($p['nombre']); ?></div>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:32px;align-items:start">
    <div>
      <div style="border:1px solid var(--linea);border-radius:var(--radio);overflow:hidden;background:#f2f3f5">
        <img src="assets/img/<?php echo e($id); ?>.jpg" alt="<?php echo e($p['nombre']); ?>" style="width:100%;aspect-ratio:1/1;object-fit:cover">
      </div>
      <div style="display:flex;gap:8px;margin-top:8px">
        <img src="assets/img/<?php echo e($id); ?>.jpg" alt="" style="width:74px;height:74px;object-fit:cover;border:2px solid var(--naranja);border-radius:8px">
        <img src="assets/img/<?php echo e($id); ?>.jpg" alt="" style="width:74px;height:74px;object-fit:cover;border:1px solid var(--linea);border-radius:8px;filter:brightness(1.04)">
        <img src="assets/img/<?php echo e($id); ?>.jpg" alt="" style="width:74px;height:74px;object-fit:cover;border:1px solid var(--linea);border-radius:8px;filter:contrast(1.05)">
      </div>
    </div>
    <div>
      <span class="prod-marca"><?php echo e($p['marca']); ?></span>
      <h1 style="font-size:26px;line-height:1.25;margin:6px 0 10px"><?php echo e($p['nombre']); ?></h1>
      <div style="font-size:13px;color:var(--gris);margin-bottom:12px">Código <?php echo strtoupper(e($id)); ?> · <?php echo e(CATS[$p['cat']]); ?></div>
      <div style="display:flex;align-items:flex-end;gap:12px;margin-bottom:6px">
        <strong style="font-size:30px"><?php echo precio((float)$p['precio']); ?></strong>
        <?php if ($p['antes'] > 0) { ?><s style="color:var(--gris)"><?php echo precio((float)$p['antes']); ?></s><span class="badge" style="position:static">-<?php echo round(100 - ($p['precio'] * 100 / $p['antes'])); ?>%</span><?php } ?>
      </div>
      <div style="color:var(--gris);font-size:13px;margin-bottom:16px"><?php echo bs((float)$p['precio']); ?> · IVA incluido</div>
      <?php if ($sin) { ?><div class="aviso err">Producto agotado. Consulta reposición al <?php echo TELF; ?>.</div><?php } else { ?>
      <div class="aviso ok"><?php echo $p['stock'] < 10 ? 'Quedan pocas unidades: ' . (int)$p['stock'] : 'Disponible: ' . (int)$p['stock'] . ' unidades'; ?> · Entrega hoy si compras antes de las 2 pm</div>
      <?php } ?>
      <form method="post" action="carrito.php" style="display:flex;gap:10px;align-items:center;margin-bottom:12px">
        <input type="hidden" name="accion" value="agregar">
        <input type="hidden" name="id" value="<?php echo e($id); ?>">
        <input type="number" name="q" value="1" min="1" max="<?php echo max(1, (int)$p['stock']); ?>" style="width:78px;padding:11px;border:1.5px solid var(--linea);border-radius:var(--radio);text-align:center">
        <button class="btn btn-naranja" style="flex:1" type="submit" <?php echo $sin ? 'disabled' : ''; ?>>Agregar al carrito</button>
      </form>
      <a class="btn btn-borde btn-bloque" href="carrito.php">Ver carrito</a>
      <ul style="list-style:none;padding:0;margin:18px 0 0;font-size:13px;color:var(--gris);display:flex;flex-direction:column;gap:7px">
        <li>Envío gratis desde <?php echo precio(GRATIS_DESDE); ?> · Delivery <?php echo precio(ENVIO); ?> en Caracas</li>
        <li>Retiro gratis en tienda: <?php echo DIRECC; ?></li>
        <li>Garantía de fábrica y factura fiscal</li>
        <li>Pago móvil, transferencia, Zelle, tarjeta o efectivo</li>
      </ul>
    </div>
  </div>

  <section class="bloque">
    <div class="titulo-seccion"><h2>Descripción y especificaciones</h2></div>
    <p style="max-width:820px"><?php echo e($p['desc']); ?></p>
    <table style="border-collapse:collapse;margin-top:16px;font-size:14px;min-width:420px">
      <?php foreach ($p['specs'] as $s) { [$k, $v] = array_pad(explode(':', $s, 2), 2, ''); ?>
      <tr><th style="text-align:left;padding:9px 16px;background:var(--fondo);border:1px solid var(--linea);width:200px;font-weight:600"><?php echo e(trim($k)); ?></th><td style="padding:9px 16px;border:1px solid var(--linea)"><?php echo e(trim($v)); ?></td></tr>
      <?php } ?>
    </table>
  </section>

  <section class="bloque">
    <div class="titulo-seccion"><h2>Productos relacionados</h2></div>
    <div class="rejilla productos">
      <?php $i = 0; foreach (PRODUCTOS as $rid => $rp) { if ($rp['cat'] === $p['cat'] && $rid !== $id && $i < 4) { tarjeta((string)$rid, $rp); $i++; } } ?>
    </div>
  </section>
</div>
<?php pie_html(); ?>