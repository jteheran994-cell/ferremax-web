<?php
function pie_html(): void {
?>
<footer class="pie">
<div class="contenedor">
  <div class="pie-sup">
    <div>
      <a class="logo" href="index.php"><i>F</i><?php echo MARCA; ?></a>
      <p><?php echo ESLOGAN; ?>.<br>RIF <?php echo RIF; ?><br><?php echo DIRECC; ?><br><?php echo TELF; ?><br><?php echo CORREO; ?></p>
    </div>
    <div><h4>Categorías</h4><ul>
      <?php foreach (array_slice(CATS, 0, 5) as $k => $n) { echo '<li><a href="catalogo.php?cat=' . e($k) . '">' . e($n) . '</a></li>'; } ?>
    </ul></div>
    <div><h4>Ayuda</h4><ul>
      <li><a href="paginas/envios.php">Envíos y entregas</a></li>
      <li><a href="paginas/devoluciones.php">Devoluciones</a></li>
      <li><a href="paginas/garantia.php">Garantía</a></li>
      <li><a href="paginas/faq.php">Preguntas frecuentes</a></li>
      <li><a href="paginas/contacto.php">Contacto</a></li>
    </ul></div>
    <div><h4>La empresa</h4><ul>
      <li><a href="paginas/nosotros.php">Quiénes somos</a></li>
      <li><a href="paginas/terminos.php">Términos y condiciones</a></li>
      <li><a href="paginas/privacidad.php">Política de privacidad</a></li>
      <li><a href="paginas/pagos.php">Formas de pago</a></li>
      <li><a href="paginas/sucursales.php">Sucursales</a></li>
    </ul></div>
  </div>
  <div class="pie-inf">
    <div>© <?php echo date('Y'); ?> <?php echo MARCA; ?>. Todos los derechos reservados. RIF <?php echo RIF; ?>.</div>
    <div class="redes"><a href="https://www.instagram.com/ferremax.ve" target="_blank" rel="noopener">Instagram</a><a href="https://www.facebook.com/ferremaxve" target="_blank" rel="noopener">Facebook</a><a href="https://x.com/ferremax_ve" target="_blank" rel="noopener">X</a><a href="https://www.tiktok.com/@ferremax.ve" target="_blank" rel="noopener">TikTok</a></div><div class="pagos"><span>Pago Móvil</span><span>Transferencia</span><span>Zelle</span><span>Tarjeta</span><span>Efectivo</span></div>
  </div>
</div>
<a class="wa" href="https://wa.me/584125551234" target="_blank" rel="noopener">WhatsApp <?php echo WHATS; ?></a>
</footer>
<script src="assets/js/tienda.js"></script>
</body></html>
<?php
}