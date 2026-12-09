<?php
require __DIR__ . '/_marco.php';
pagina('Formas de pago', <<<'HTML'
<p>Puedes pagar de las siguientes maneras. El pedido se despacha cuando el pago queda confirmado.</p>
<h3>Pago Móvil</h3>
<p>Banesco, 0134. Cédula o RIF J-40123456-7. Teléfono 0412-5551234. Titular FerreMax, C.A. Debes colocar el número de referencia al confirmar.</p>
<h3>Transferencia bancaria</h3>
<p>Banco Nacional de Crédito, cuenta corriente 0191-0042-21-0123456789, a nombre de FerreMax, C.A., RIF J-40123456-7.</p>
<h3>Zelle</h3>
<p>Correo pagos@ferremax.com.ve, titular FerreMax C.A. Se coloca el correo del titular que envía.</p>
<h3>Tarjeta de débito o crédito</h3>
<p>Se procesa al confirmar el pedido. Aceptamos Visa y Mastercard nacional e internacional.</p>
<h3>Efectivo</h3>
<p>Contra entrega, con monto exacto. También en el mostrador de la tienda.</p>
<h3>Crédito a empresas</h3>
<p>Previa aprobación de ficha de cliente, con plazo de 15 o 30 días según evaluación.</p>
<h3>Seguridad</h3>
<p>No pedimos clave de tarjeta por teléfono ni por WhatsApp. La pasarela opera sobre conexión cifrada.</p>
HTML);