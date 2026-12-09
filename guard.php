<?php
declare(strict_types=1);
session_start();
const FM_CLAVE = 'ferremax999333ñ';

if (($_GET['salir'] ?? '') === '1') { $_SESSION = []; session_destroy(); header('Location: panel.php'); exit; }

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (hash_equals(FM_CLAVE, (string)($_POST['clave'] ?? ''))) { $_SESSION['fm'] = 1; header('Location: panel.php'); exit; }
    $err = 'Clave incorrecta';
    usleep(500000);
}
if (!empty($_SESSION['fm'])) { return; }

http_response_code(401);
?>
<!DOCTYPE html><html lang="es"><head><meta charset="utf-8"><title>Panel</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>body{margin:0;height:100vh;display:flex;align-items:center;justify-content:center;background:#f5f6f8;font-family:Helvetica,Arial,sans-serif}
form{background:#fff;padding:26px;border-radius:12px;box-shadow:0 6px 22px rgba(0,0,0,.1);width:280px}
h1{margin:0 0 14px;font-size:.95rem}
input{width:100%;padding:10px;border:1px solid #e3e6ea;border-radius:8px;box-sizing:border-box}
button{margin-top:11px;width:100%;padding:11px;border:none;border-radius:8px;background:#f26522;color:#fff;font-weight:700;cursor:pointer}
p{margin:9px 0 0;color:#c0392b;font-size:.8rem}</style></head>
<body><form method="post"><h1>Pedidos FerreMax</h1>
<input type="password" name="clave" placeholder="clave" autofocus>
<button type="submit">Entrar</button>
<?php if ($err) { ?><p><?php echo $err; ?></p><?php } ?>
</form></body></html>
<?php
exit;