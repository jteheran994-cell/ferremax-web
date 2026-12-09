<?php
require __DIR__ . '/config.php';
require __DIR__ . '/inc/carrito.php';
require __DIR__ . '/inc/datos.php';
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/tarjeta.php';

$cat = (string)($_GET['cat'] ?? '');
if ($cat !== '' && !isset(CATS[$cat])) { $cat = ''; }
$q = trim((string)($_GET['q'] ?? ''));
$orden = (string)($_GET['orden'] ?? '');
$pag = max(1, (int)($_GET['pag'] ?? 1));

$lista = $q !== '' ? buscar($q) : PRODUCTOS;
if ($cat !== '') { $lista = array_filter($lista, fn($x) => $x['cat'] === $cat); }
if ($orden === 'precio_asc') { uasort($lista, fn($a, $b) => $a['precio'] <=> $b['precio']); }
if ($orden === 'precio_desc') { uasort($lista, fn($a, $b) => $b['precio'] <=> $a['precio']); }
if ($orden === 'nombre') { uasort($lista, fn($a, $b) => strcmp($a['nombre'], $b['nombre'])); }

$total = count($lista);
$por = 12;
$pags = max(1, (int)ceil($total / $por));
$pag = min($pag, $pags);
$lista = array_slice($lista, ($pag - 1) * $por, $por, true);

$titulo = $cat !== '' ? CATS[$cat] : ($q !== '' ? 'Búsqueda: ' . $q : 'Catálogo completo');
cabecera_html($titulo);
menu_html();
?>
<div class="contenedor">
  <div class="migas"><a href="index.php">Inicio</a> › <a href="catalogo.php">Catálogo</a><?php if ($cat !== '') { echo ' › ' . e(CATS[$cat]); } ?></div>
  <div style="display:grid;grid-template-columns:230px 1fr;gap:24px;align-items:start">
    <aside>
      <div class="cat" style="margin-bottom:12px"><b>Categorías</b>
        <?php foreach (CATS as $k => $n) { echo '<a style="font-size:13px;color:' . ($k === $cat ? 'var(--naranja2)' : 'var(--gris)') . '" href="catalogo.php?cat=' . e($k) . '">' . e($n) . '</a>'; } ?>
        <a style="font-size:13px" href="catalogo.php">Ver todo</a>
      </div>
      <div class="cat"><b>Ordenar</b>
        <a style="font-size:13px" href="catalogo.php?cat=<?php echo e($cat); ?>&orden=precio_asc">Menor precio</a>
        <a style="font-size:13px" href="catalogo.php?cat=<?php echo e($cat); ?>&orden=precio_desc">Mayor precio</a>
        <a style="font-size:13px" href="catalogo.php?cat=<?php echo e($cat); ?>&orden=nombre">Nombre A-Z</a>
      </div>
      <div class="cat" style="margin-top:12px"><b>Ayuda</b><small>Ventas <?php echo TELF; ?></small><small>Lun a Sáb 8:00 a 17:00</small><small>Envío gratis desde <?php echo precio(GRATIS_DESDE); ?></small></div>
    </aside>
    <div>
      <div class="titulo-seccion"><h2><?php echo e($titulo); ?></h2><span><?php echo $total; ?> productos</span></div>
      <?php if ($total === 0) { ?>
        <div class="aviso info">No encontramos productos con ese criterio. Prueba con otra palabra o revisa el <a href="catalogo.php"><b>catálogo completo</b></a>.</div>
      <?php } else { ?>
        <div class="rejilla productos">
          <?php foreach ($lista as $id => $p) { tarjeta((string)$id, $p); } ?>
        </div>
        <?php if ($pags > 1) { ?>
        <div style="display:flex;gap:6px;justify-content:center;margin-top:24px">
          <?php for ($i = 1; $i <= $pags; $i++) { ?>
            <a class="btn <?php echo $i === $pag ? 'btn-oscuro' : 'btn-borde'; ?>" style="padding:8px 14px" href="catalogo.php?cat=<?php echo e($cat); ?>&q=<?php echo e(urlencode($q)); ?>&orden=<?php echo e($orden); ?>&pag=<?php echo $i; ?>"><?php echo $i; ?></a>
          <?php } ?>
        </div>
        <?php } ?>
      <?php } ?>
    </div>
  </div>
</div>
<?php pie_html(); ?>