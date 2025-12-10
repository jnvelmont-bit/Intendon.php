<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);

$file_with_ips = 'ips.json';
$contenido = array();

// Cargar archivo si existe
if (file_exists($file_with_ips)) {
    $ips = file_get_contents($file_with_ips);
    if ($ips !== false) {
        $decoded = json_decode($ips, true);
        if ($decoded !== null && is_array($decoded)) {
            $contenido = $decoded;
        }
    }
}

// Lógica principal
if (isset($_GET["k"]) && isset($_GET["mostrar"])) {
    if (isset($contenido[$_GET["k"]])) {
        $ip = htmlspecialchars($contenido[$_GET["k"]]);
    } else {
        $ip = "No registrada.";
    }
} elseif (isset($_GET["k"])) {
    $contenido[$_GET["k"]] = $_SERVER['REMOTE_ADDR'];

    // Intentar guardar el archivo
    file_put_contents($file_with_ips, json_encode($contenido));

    $mensaje = "Buenos días IP.";
}
?>
<!DOCTYPE html>
<html>
<body>
<?php if (isset($ip)): ?>
    <p>IP: <b><?= $ip ?></b></p>
<?php endif; ?>

<?php if (isset($mensaje)): ?>
    <p><?= $mensaje ?></p>
<?php endif; ?>

<p>Esta página la diseñé para trackear las IPs de mi negocio de viajes.</p>
</body>
</html>