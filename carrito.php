<?php
require __DIR__ . '/config.php';
require __DIR__ . '/inc/carrito.php';
require __DIR__ . '/inc/datos.php';
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';

$m = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acc = (string)($_POST['accion'] ?? '');
    $id = (string)($_POST['id'] ?? '');
    if ($acc === 'agregar' && producto($id)) {
        carrito_agregar($id, max(1, (int)($_POST['q'] ?? 1)));
        $m = 'agregado';
    }
    if ($acc === 'quitar') { carrito_quitar($id); $m = 'quitado'; }
    if ($acc === 'set' && producto($id)) { carrito_set($id, (int)($_POST['q'] ?? 1)); }
    if ($acc === 'vaciar') { carrito_vaciar(); $m = 'vaciado'; }
    header('Location: carrito.php?m=' . $m);
    exit;
}
$m = (string)($_GET['m'] ?? '');

cabecera_html('Carrito');
menu_html();
$items = carrito_items();
$sub = 0.0;
foreach ($items as $id => $q) { $p = producto((string)$id); if ($p) { $sub += $p['precio'] * (int)$q; } }
$envio = ($sub > 0 && $sub < GRATIS_DESDE) ? ENVIO : 0.0;
$total = $sub + $envio;
?>
<div class="contenedor">
  <div class="migas"><a href="index.php">Inicio</a> › Carrito</div>
  <?php if ($m === 'agregado') { ?><div class="aviso ok">Producto agregado al carrito.</div><?php } ?>
  <?php if ($m === 'quitado') { ?><div class="aviso info">Producto retirado.</div><?php } ?>
  <?php if ($m === 'vaciado') { ?><div class="aviso info">Carrito vaciado.</div><?php } ?>
  <div class="titulo-seccion"><h2>Tu carrito</h2><span><?php echo carrito_total(); ?> artículos</span></div>
  <?php if (!$items) { ?>
    <div class="aviso info">El carrito está vacío. <a href="catalogo.php"><b>Ver catálogo</b></a></div>
  <?php } else { ?>
  <div style="display:grid;grid-template-columns:1fr 320px;gap:24px;align-items:start">
    <div>
      <?php foreach ($items as $id => $q) { $p = producto((string)$id); if (!$p) continue; ?>
      <div style="display:grid;grid-template-columns:84px 1fr auto;gap:12px;border:1px solid var(--linea);border-radius:var(--radio);padding:10px;margin-bottom:10px;align-items:center">
        <img src="assets/img/<?php echo e($id); ?>.jpg" alt="" style="width:84px;height:84px;object-fit:cover;border-radius:8px">
        <div>
          <a href="producto.php?id=<?php echo e($id); ?>" style="font-weight:600;font-size:14px"><?php echo e($p['nombre']); ?></a>
          <div style="font-size:12px;color:var(--gris);margin:2px 0 8px"><?php echo e($p['marca']); ?> · <?php echo precio((float)$p['precio']); ?> c/u</div>
          <div style="display:flex;gap:6px;align-items:center">
            <form method="post" style="display:flex;gap:6px;align-items:center">
              <input type="hidden" name="accion" value="set"><input type="hidden" name="id" value="<?php echo e($id); ?>">
              <input type="number" name="q" value="<?php echo (int)$q; ?>" min="1" max="<?php echo max(1,(int)$p['stock']); ?>" style="width:64px;padding:7px;border:1px solid var(--linea);border-radius:7px;text-align:center">
              <button class="btn btn-borde" style="padding:7px 11px;font-size:12px" type="submit">Actualizar</button>
            </form>
            <form method="post"><input type="hidden" name="accion" value="quitar"><input type="hidden" name="id" value="<?php echo e($id); ?>"><button class="btn btn-borde" style="padding:7px 11px;font-size:12px" type="submit">Quitar</button></form>
          </div>
        </div>
        <strong style="font-size:15px"><?php echo precio($p['precio'] * (int)$q); ?></strong>
      </div>
      <?php } ?>
      <div style="display:flex;gap:8px;margin-top:6px">
        <a class="btn btn-borde" href="catalogo.php">Seguir comprando</a>
        <form method="post"><input type="hidden" name="accion" value="vaciar"><button class="btn btn-borde" type="submit">Vaciar carrito</button></form>
      </div>
    </div>
    <aside style="border:1px solid var(--linea);border-radius:var(--radio);padding:16px">
      <h3 style="margin:0 0 12px;font-size:16px">Resumen</h3>
      <div style="display:flex;justify-content:space-between;font-size:13.5px;margin-bottom:7px"><span>Subtotal</span><b><?php echo precio($sub); ?></b></div>
      <div style="display:flex;justify-content:space-between;font-size:13.5px;margin-bottom:7px"><span>Envío</span><b><?php echo $envio > 0 ? precio($envio) : 'Gratis'; ?></b></div>
      <?php if ($envio > 0) { ?><div class="aviso info" style="font-size:12px;margin:8px 0">Te faltan <?php echo precio(GRATIS_DESDE - $sub); ?> para envío gratis.</div><?php } ?>
      <hr style="border:none;border-top:1px solid var(--linea);margin:12px 0">
      <div style="display:flex;justify-content:space-between;font-size:17px;margin-bottom:14px"><b>Total</b><b><?php echo precio($total); ?></b></div>
      <a class="btn btn-naranja btn-bloque" href="checkout.php">Finalizar compra</a>
      <div style="font-size:12px;color:var(--gris);margin-top:10px">Pago seguro. Factura fiscal incluida.</div>
    </aside>
  </div>
  <?php } ?>
</div>
<?php pie_html(); ?>