<?php
require __DIR__ . '/config.php';
require __DIR__ . '/inc/carrito.php';
require __DIR__ . '/inc/datos.php';
require __DIR__ . '/inc/head.php';
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/tarjeta.php';
cabecera_html('Inicio', 'Ferretería FerreMax en Caracas: taladros, herramientas manuales, medición, material eléctrico, plomería, pintura y seguridad industrial. Entrega el mismo día.');
menu_html();
?>
<div class="hero"><div class="contenedor">
  <div>
    <span class="etiqueta">Entrega el mismo día en Caracas</span>
    <h1>Herramientas que aguantan obra, no promesas</h1>
    <p>Más de 4.000 referencias en stock de Bosch, DeWalt, Makita, Stanley, Truper y 3M. Compra en línea y recibe hoy en tu obra o taller.</p>
    <a class="btn btn-naranja" href="catalogo.php">Ver catálogo</a>
    <a class="btn btn-borde" style="margin-left:8px;background:transparent;color:#fff;border-color:rgba(255,255,255,.35)" href="paginas/sucursales.php">Sucursales</a>
  </div>
  <div class="hero-caja">
    <b>Por qué comprar en FerreMax</b>
    <ul>
      <li>Factura fiscal y garantía escrita</li>
      <li>Envío gratis desde <?php echo precio(GRATIS_DESDE); ?></li>
      <li>Pago móvil, transferencia, Zelle y tarjeta</li>
      <li>Asesoría técnica por WhatsApp</li>
    </ul>
  </div>
</div></div>

<section style="border-bottom:1px solid rgba(255,255,255,.07)"><div class="contenedor"><div class="marcas"><span>Bosch</span><span>DeWalt</span><span>Makita</span><span>Stanley</span><span>Truper</span><span>3M</span><span>Schneider</span><span>Pavco</span></div></div></section>

<section class="bloque"><div class="contenedor">
  <div class="titulo-seccion"><h2>Categorías</h2><a href="catalogo.php">Ver todas</a></div>
  <div class="rejilla cats">
    <?php foreach (CATS as $k => $n) { $c = count(array_filter(PRODUCTOS, fn($x) => $x['cat'] === $k)); ?>
    <a class="cat" href="catalogo.php?cat=<?php echo e($k); ?>"><i>▸</i><b><?php echo e($n); ?></b><small><?php echo $c; ?> productos</small></a>
    <?php } ?>
  </div>
</div></section>

<section class="bloque" style="background:var(--fondo)"><div class="contenedor">
  <div class="titulo-seccion"><h2>Ofertas de la semana</h2><span>Precios válidos hasta agotar existencia</span></div>
  <div class="rejilla productos">
    <?php $i = 0; foreach (PRODUCTOS as $id => $p) { if ($p['antes'] > 0 && $i < 4) { tarjeta($id, $p); $i++; } } ?>
  </div>
</div></section>

<section class="bloque"><div class="contenedor">
  <div class="titulo-seccion"><h2>Más vendidos</h2><a href="catalogo.php?orden=vendidos">Ver más</a></div>
  <div class="rejilla productos">
    <?php $i = 0; foreach (['t1','m2','d1','e3','n2','s1','f1','p1'] as $id) { if ($i < 4) { tarjeta($id, PRODUCTOS[$id]); $i++; } } ?>
  </div>
</div></section>

<section class="bloque" style="background:var(--fondo)"><div class="contenedor">
  <div class="rejilla" style="grid-template-columns:repeat(4,1fr)">
    <div class="cat"><i>▸</i><b>Envío el mismo día</b><small>Caracas y Gran Caracas, pedidos antes de las 2 pm</small></div>
    <div class="cat"><i>▸</i><b>Garantía escrita</b><small>De 3 a 12 meses según el fabricante</small></div>
    <div class="cat"><i>▸</i><b>Factura fiscal</b><small>RIF <?php echo RIF; ?>, crédito a empresas</small></div>
    <div class="cat"><i>▸</i><b>Asesoría técnica</b><small>WhatsApp <?php echo WHATS; ?></small></div>
  </div>
</div></section>

<section class="bloque"><div class="contenedor">
  <div class="titulo-seccion"><h2>Lo que dicen nuestros clientes</h2></div>
  <div class="rejilla" style="grid-template-columns:repeat(3,1fr)">
    <div class="cat"><b>«Pedí un rotomartillo a las 9 am y lo tenía a la 1 pm.»</b><small>Luis M. · Contratista, Chacao</small></div>
    <div class="cat"><b>«Facturan y dan garantía, eso no lo hace cualquiera.»</b><small>Corporación Rivas · Los Ruices</small></div>
    <div class="cat"><b>«Me asesoraron con el calibre del cable, sin vender de más.»</b><small>Ana P. · El Hatillo</small></div>
  </div>
</div></section>

<section class="bloque" style="background:var(--tinta);color:#fff"><div class="contenedor" style="display:flex;gap:20px;align-items:center;flex-wrap:wrap;justify-content:space-between">
  <div><h2 style="margin:0 0 6px;font-size:22px">Recibe las ofertas por correo</h2><span style="color:#a9b1ba;font-size:13.5px">Un correo al mes, sin spam.</span></div>
  <form style="display:flex;gap:8px;flex-wrap:wrap" onsubmit="event.preventDefault();this.reset();alert('Listo, te suscribiste.');">
    <input type="email" required placeholder="tucorreo@dominio.com" style="padding:12px 14px;border-radius:10px;border:none;min-width:250px">
    <button class="btn btn-naranja" type="submit">Suscribirme</button>
  </form>
</div></section>
<?php pie_html(); ?>