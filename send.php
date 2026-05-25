<?php
require_once __DIR__ . '/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nombre = trim((string) ($_POST['nombre'] ?? ''));
$correo = trim((string) ($_POST['correo'] ?? ''));
$asunto = trim((string) ($_POST['asunto'] ?? ''));
$mensaje = trim((string) ($_POST['mensaje'] ?? ''));

if ($nombre === '' || $correo === '' || $asunto === '' || $mensaje === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    header('Location: index.php?error=1#contact');
    exit;
}

$pdo = get_pdo();
send_message($pdo, $nombre, $correo, $asunto, $mensaje);

header('Location: index.php?sent=1#contact');
exit;
