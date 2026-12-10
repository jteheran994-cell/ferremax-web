<?php
function tarjeta(string $id, array $p): void {
    $oferta = $p['antes'] > 0;
    $sin = $p['stock'] <= 0;
    echo '<article class="prod">';
    if ($sin) { echo '<span class="badge rojo">Agotado</span>'; }
    elseif ($oferta) { echo '<span class="badge">Oferta</span>'; }
    elseif ($p['stock'] < 10) { echo '<span class="badge verde">Últimas ' . (int)$p['stock'] . '</span>'; }
    echo '<a class="prod-img" href="producto.php?id=' . e($id) . '"><img src="assets/img/' . e($id) . '.jpg" alt="' . e($p['nombre']) . '" loading="lazy"></a>';
    echo '<div class="prod-cuerpo">';
    echo '<span class="prod-marca">' . e($p['marca']) . '</span>';
    if ($sin) { echo '<span class="prod-disp agotado">Agotado</span>'; } elseif ($p['stock'] < 10) { echo '<span class="prod-disp bajo">Quedan ' . (int)$p['stock'] . '</span>'; } else { echo '<span class="prod-disp">Disponible</span>'; }
    echo '<a class="prod-nombre" href="producto.php?id=' . e($id) . '">' . e($p['nombre']) . '</a>';
    echo '<div class="prod-precio"><strong>' . precio((float)$p['precio']) . '</strong>';
    if ($oferta) { echo '<small><s>' . precio((float)$p['antes']) . '</s> · Ahorras ' . precio((float)$p['antes'] - (float)$p['precio']) . '</small>'; }
    else { echo '<small>' . bs((float)$p['precio']) . '</small>'; }
    echo '</div></div></article>';
}