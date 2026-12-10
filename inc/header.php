<?php
require_once __DIR__ . '/footer.php';
function menu_html(): void {
?>
<div class="topbar"><div class="contenedor">
  <div>Entrega el mismo día en Caracas · <b>Envío gratis desde <?php echo precio(GRATIS_DESDE); ?></b></div>
  <div>Ventas <b><?php echo TELF; ?></b> · Lun a Sáb 8:00 a 17:00</div>
</div></div>
<header class="cabecera"><div class="contenedor">
  <a class="logo" href="index.php"><i>F</i><?php echo MARCA; ?></a>
  <form class="busca" action="catalogo.php" method="get">
    <input type="search" name="q" placeholder="Buscar taladro, llave, cable, pintura..." aria-label="Buscar">
    <button type="submit">Buscar</button>
  </form>
  <div class="acciones">
    <a class="icono-btn" href="cuenta.php">Mi cuenta</a>
    <a class="icono-btn" href="carrito.php">Carrito <span class="pill"><?php echo carrito_total(); ?></span></a>
  </div>
</div></header>
<nav class="nav"><div class="contenedor">
  <a href="catalogo.php">Todo el catálogo</a>
<?php foreach (CATS as $k => $n) { echo '<a href="catalogo.php?cat=' . e($k) . '">' . e($n) . '</a>'; } ?>
  <a href="paginas/ofertas.php">Ofertas</a>
  <a href="paginas/contacto.php">Contacto</a>
</div></nav>
<?php
}