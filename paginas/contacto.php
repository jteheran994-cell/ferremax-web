<?php
require __DIR__ . '/../config.php';
require __DIR__ . '/../inc/carrito.php';
require __DIR__ . '/../inc/datos.php';
require __DIR__ . '/../inc/head.php';
require __DIR__ . '/../inc/header.php';

$ok = false;
$err = [];
$v = ['nombre'=>'','correo'=>'','telf'=>'','asunto'=>'Consulta de producto','mensaje'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($v as $k => $d) { $v[$k] = trim((string)($_POST[$k] ?? $d)); }
    if ($v['nombre'] === '') { $err['nombre'] = 1; }
    if (!filter_var($v['correo'], FILTER_VALIDATE_EMAIL)) { $err['correo'] = 1; }
    if (mb_strlen($v['mensaje']) < 12) { $err['mensaje'] = 1; }
    if (!$err) {
        $dir = __DIR__ . '/../data';
        if (!is_dir($dir)) { @mkdir($dir, 0775, true); }
        $v['ts'] = date('c');
        $v['ip'] = $_SERVER['REMOTE_ADDR'] ?? '';
        file_put_contents($dir . '/mensajes.jsonl', json_encode($v, JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND | LOCK_EX);
        $ok = true;
        $v = ['nombre'=>'','correo'=>'','telf'=>'','asunto'=>'Consulta de producto','mensaje'=>''];
    }
}
cabecera_html('Contacto');
menu_html();
?>
<div class="contenedor" style="max-width:900px">
  <div class="migas"><a href="../index.php">Inicio</a> › Contacto</div>
  <div class="titulo-seccion"><h2>Hablemos</h2><span>Respuesta en menos de 24 horas hábiles</span></div>
  <?php if ($ok) { ?><div class="aviso ok">Mensaje enviado. Te responderemos al correo indicado.</div><?php } ?>
  <?php if ($err) { ?><div class="aviso err">Completa los campos marcados.</div><?php } ?>
  <div style="display:grid;grid-template-columns:1fr 300px;gap:26px;align-items:start">
    <form method="post" style="border:1px solid var(--linea);border-radius:var(--radio);padding:18px">
      <div class="rejilla" style="grid-template-columns:1fr 1fr;gap:12px">
        <label>Nombre *<input name="nombre" value="<?php echo e($v['nombre']); ?>" style="width:100%;padding:11px;border:1.5px solid var(--linea);border-radius:8px"></label>
        <label>Correo *<input name="correo" type="email" value="<?php echo e($v['correo']); ?>" style="width:100%;padding:11px;border:1.5px solid var(--linea);border-radius:8px"></label>
      </div>
      <div class="rejilla" style="grid-template-columns:1fr 1fr;gap:12px;margin-top:12px">
        <label>Teléfono<input name="telf" value="<?php echo e($v['telf']); ?>" style="width:100%;padding:11px;border:1.5px solid var(--linea);border-radius:8px"></label>
        <label>Asunto
          <select name="asunto" style="width:100%;padding:11px;border:1.5px solid var(--linea);border-radius:8px">
            <?php foreach (['Consulta de producto','Estado de un pedido','Garantía','Devolución','Compra al mayor','Facturación','Otro'] as $a) { echo '<option' . ($a === $v['asunto'] ? ' selected' : '') . '>' . e($a) . '</option>'; } ?>
          </select>
        </label>
      </div>
      <label style="display:block;margin-top:12px">Mensaje *<textarea name="mensaje" rows="6" style="width:100%;padding:11px;border:1.5px solid var(--linea);border-radius:8px"><?php echo e($v['mensaje']); ?></textarea></label>
      <button class="btn btn-naranja" type="submit" style="margin-top:14px">Enviar mensaje</button>
    </form>
    <aside class="cat">
      <b>Datos de contacto</b>
      <small>Teléfono: <?php echo TELF; ?></small>
      <small>WhatsApp: <?php echo WHATS; ?></small>
      <small>Correo: <?php echo CORREO; ?></small>
      <small><?php echo DIRECC; ?></small>
      <small>Lunes a sábado, 8:00 a 17:00</small>
    </aside>
  </div>
</div>
<?php pie_html(); ?>