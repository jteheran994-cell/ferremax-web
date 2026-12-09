<?php
require __DIR__ . '/config.php';
require __DIR__ . '/inc/carrito.php';
require __DIR__ . '/inc/datos.php';
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim((string)($_POST['correo'] ?? ''));
    if (filter_var($correo, FILTER_VALIDATE_EMAIL)) { $msg = 'Si el correo está registrado, enviamos un enlace de acceso a ' . e($correo) . '.'; }
    else { $msg = 'Correo inválido.'; }
}
cabecera_html('Mi cuenta');
menu_html();
?>
<div class="contenedor" style="max-width:820px">
  <div class="migas"><a href="index.php">Inicio</a> › Mi cuenta</div>
  <div class="titulo-seccion"><h2>Mi cuenta</h2><span>Acceso con correo</span></div>
  <?php if ($msg !== '') { ?><div class="aviso info"><?php echo $msg; ?></div><?php } ?>
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
    <form method="post" style="border:1px solid var(--linea);border-radius:var(--radio);padding:18px">
      <h3 style="margin:0 0 10px;font-size:16px">Entrar</h3>
      <label style="display:block;font-size:13px">Correo electrónico<input name="correo" type="email" required style="width:100%;padding:11px;border:1.5px solid var(--linea);border-radius:8px;margin-top:5px"></label>
      <button class="btn btn-naranja btn-bloque" type="submit" style="margin-top:12px">Enviar enlace de acceso</button>
      <div style="font-size:12px;color:var(--gris);margin-top:10px">Sin contraseñas: te enviamos un enlace de un solo uso.</div>
    </form>
    <div class="cat">
      <b>¿Por qué registrarte?</b>
      <small>Historial de pedidos y facturas descargables</small>
      <small>Reposición rápida de tus consumibles</small>
      <small>Ofertas solo para clientes registrados</small>
      <small>Garantías y devoluciones sin papeleo</small>
      <small>¿Problema con tu acceso? <?php echo TELF; ?></small>
    </div>
  </div>
</div>
<?php pie_html(); ?>