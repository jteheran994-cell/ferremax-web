<?php
require __DIR__ . '/../config.php';
require __DIR__ . '/../inc/carrito.php';
require __DIR__ . '/../inc/datos.php';
require __DIR__ . '/../inc/head.php';
require __DIR__ . '/../inc/header.php';
require __DIR__ . '/../inc/tarjeta.php';
cabecera_html('Ofertas de la semana');
menu_html();
?>
<div class="contenedor">
  <div class="migas"><a href="../index.php">Inicio</a> › Ofertas</div>
  <div class="titulo-seccion"><h2>Ofertas de la semana</h2><span>Válidas hasta agotar existencia</span></div>
  <div class="rejilla productos">
    <?php foreach (PRODUCTOS as $id => $p) { if ($p['antes'] > 0) { tarjeta((string)$id, $p); } } ?>
  </div>
</div>
<?php pie_html(); ?>