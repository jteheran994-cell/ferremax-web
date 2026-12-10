<?php
require __DIR__ . '/config.php';
require __DIR__ . '/inc/carrito.php';
require __DIR__ . '/inc/datos.php';
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';

$items = carrito_items();
if (!$items) { header('Location: carrito.php'); exit; }

$err = [];
$v = ['nombre'=>'','apellido'=>'','doc'=>'','telf'=>'','correo'=>'','estado'=>'','ciudad'=>'','direccion'=>'','referencia'=>'','entrega'=>'delivery','pago'=>'pago_movil','notas'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($v as $k => $d) { $v[$k] = trim((string)($_POST[$k] ?? $d)); }
    if ($v['nombre'] === '') { $err['nombre'] = 1; }
    if ($v['apellido'] === '') { $err['apellido'] = 1; }
    $docL = strtoupper(preg_replace('/[^0-9VEJvej]/', '', $v['doc']));
    if (!preg_match('/^[VEJ]?[0-9]{6,9}$/', $docL)) { $err['doc'] = 1; }
    $telfL = preg_replace('/[^0-9]/', '', $v['telf']);
    if (!preg_match('/^0[0-9]{9,10}$/', $telfL)) { $err['telf'] = 1; }
    if (!filter_var($v['correo'], FILTER_VALIDATE_EMAIL)) { $err['correo'] = 1; }
    if ($v['entrega'] === 'delivery') {
        if ($v['estado'] === '') { $err['estado'] = 1; }
        if ($v['ciudad'] === '') { $err['ciudad'] = 1; }
        if (mb_strlen($v['direccion']) < 10) { $err['direccion'] = 1; }
    }
    if (!$err) { $_SESSION['checkout'] = $v; header('Location: pago.php'); exit; }
}

cabecera_html('Finalizar compra');
menu_html();
$sub = 0.0;
foreach ($items as $id => $q) { $p = producto((string)$id); if ($p) { $sub += $p['precio'] * (int)$q; } }
$envio = ($v['entrega'] === 'delivery' && $sub < GRATIS_DESDE) ? ENVIO : 0.0;
$total = $sub + $envio;
$b = function ($k) use ($err) { return isset($err[$k]) ? 'var(--rojo)' : 'var(--linea)'; };
?>
<div class="contenedor">
  <div class="migas"><a href="index.php">Inicio</a> › <a href="carrito.php">Carrito</a> › Finalizar</div>
  <div class="titulo-seccion"><h2>Datos de la entrega</h2><span>Paso 1 de 2</span></div>
  <?php if ($err) { ?><div class="aviso err">Revisa los campos marcados.</div><?php } ?>
  <form method="post" style="display:grid;grid-template-columns:1fr 330px;gap:26px;align-items:start">
    <div>
      <div class="rejilla" style="grid-template-columns:1fr 1fr;gap:12px">
        <label>Nombre *<input name="nombre" value="<?php echo e($v['nombre']); ?>" style="width:100%;padding:11px;border:1.5px solid <?php echo $b('nombre'); ?>;border-radius:8px"></label>
        <label>Apellido *<input name="apellido" value="<?php echo e($v['apellido']); ?>" style="width:100%;padding:11px;border:1.5px solid <?php echo $b('apellido'); ?>;border-radius:8px"></label>
        <label>Cédula o RIF *<input name="doc" value="<?php echo e($v['doc']); ?>" placeholder="V-12345678" style="width:100%;padding:11px;border:1.5px solid <?php echo $b('doc'); ?>;border-radius:8px"></label>
        <label>Teléfono *<input name="telf" value="<?php echo e($v['telf']); ?>" placeholder="0412-1234567" style="width:100%;padding:11px;border:1.5px solid <?php echo $b('telf'); ?>;border-radius:8px"></label>
      </div>
      <label style="display:block;margin-top:12px">Correo electrónico *<input name="correo" type="email" value="<?php echo e($v['correo']); ?>" style="width:100%;padding:11px;border:1.5px solid <?php echo $b('correo'); ?>;border-radius:8px"></label>
      <h3 style="font-size:15px;margin:22px 0 8px">Forma de entrega</h3>
      <label style="display:flex;gap:8px;align-items:center;border:1.5px solid var(--linea);border-radius:8px;padding:11px;margin-bottom:8px"><input type="radio" name="entrega" value="delivery" <?php echo $v['entrega']==='delivery'?'checked':''; ?>> Delivery en Caracas · <?php echo precio(ENVIO); ?> (gratis desde <?php echo precio(GRATIS_DESDE); ?>)</label>
      <label style="display:flex;gap:8px;align-items:center;border:1.5px solid var(--linea);border-radius:8px;padding:11px"><input type="radio" name="entrega" value="retiro" <?php echo $v['entrega']==='retiro'?'checked':''; ?>> Retiro en tienda · gratis · <?php echo DIRECC; ?></label>
      <div class="rejilla" style="grid-template-columns:1fr 1fr;gap:12px;margin-top:12px">
        <label>Estado *<input name="estado" value="<?php echo e($v['estado']); ?>" style="width:100%;padding:11px;border:1.5px solid <?php echo $b('estado'); ?>;border-radius:8px"></label>
        <label>Ciudad *<input name="ciudad" value="<?php echo e($v['ciudad']); ?>" style="width:100%;padding:11px;border:1.5px solid <?php echo $b('ciudad'); ?>;border-radius:8px"></label>
      </div>
      <label style="display:block;margin-top:12px">Dirección *<input name="direccion" value="<?php echo e($v['direccion']); ?>" placeholder="Calle, edificio, piso, apartamento" style="width:100%;padding:11px;border:1.5px solid <?php echo $b('direccion'); ?>;border-radius:8px"></label>
      <label style="display:block;margin-top:12px">Punto de referencia<input name="referencia" value="<?php echo e($v['referencia']); ?>" style="width:100%;padding:11px;border:1.5px solid var(--linea);border-radius:8px"></label>
      <label style="display:block;margin-top:12px">Notas del pedido<textarea name="notas" rows="3" style="width:100%;padding:11px;border:1.5px solid var(--linea);border-radius:8px"><?php echo e($v['notas']); ?></textarea></label>
      <h3 style="font-size:15px;margin:22px 0 8px">Forma de pago</h3>
      <?php $metodos = ['pago_movil'=>'Pago Móvil','transferencia'=>'Transferencia bancaria','zelle'=>'Zelle (USD)','tarjeta'=>'Tarjeta de débito o crédito','efectivo'=>'Efectivo contra entrega'];
      foreach ($metodos as $mk => $mn) { ?>
        <label style="display:flex;gap:8px;align-items:center;border:1.5px solid var(--linea);border-radius:8px;padding:10px;margin-bottom:7px"><input type="radio" name="pago" value="<?php echo $mk; ?>" <?php echo $v['pago']===$mk?'checked':''; ?>> <?php echo $mn; ?></label>
      <?php } ?>      <button class="btn btn-naranja btn-bloque" type="submit" style="margin-top:16px">Continuar al pago</button>
    </div>
    <aside style="border:1px solid var(--linea);border-radius:var(--radio);padding:16px;position:sticky;top:90px">
      <h3 style="margin:0 0 12px;font-size:15px">Tu pedido</h3>
      <?php foreach ($items as $id => $q) { $p = producto((string)$id); if (!$p) continue; ?>
        <div style="display:flex;justify-content:space-between;gap:8px;font-size:12.5px;margin-bottom:7px"><span><?php echo (int)$q; ?> × <?php echo e($p['nombre']); ?></span><b><?php echo precio($p['precio'] * (int)$q); ?></b></div>
      <?php } ?>
      <hr style="border:none;border-top:1px solid var(--linea);margin:12px 0">
      <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px"><span>Subtotal</span><b><?php echo precio($sub); ?></b></div>
      <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:10px"><span>Envío</span><b><?php echo $envio > 0 ? precio($envio) : 'Gratis'; ?></b></div>
      <div style="display:flex;justify-content:space-between;font-size:17px"><b>Total</b><b><?php echo precio($total); ?></b></div>
      <div style="font-size:11.5px;color:var(--gris);margin-top:10px">Total referencial en <?php echo bs($total); ?> a la tasa del día.</div>
    </aside>
  </form>
</div>
<?php pie_html(); ?>