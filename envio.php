<?php
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contactos.html', true, 303);
    exit;
}

$nombres = trim($_POST['nombres'] ?? '');
$direccion = trim($_POST['direction'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$comentarios = trim($_POST['comentarios'] ?? '');

$stmt = mysqli_prepare($con, 'INSERT INTO datos (nombres, direccion, correo, comentarios) VALUES (?, ?, ?, ?)');
if (!$stmt) {
    error_log('Could not prepare contact insert: ' . mysqli_error($con));
    http_response_code(500);
    exit('No se pudo procesar el formulario. Revisa la estructura de la base de datos.');
}

mysqli_stmt_bind_param($stmt, 'ssss', $nombres, $direccion, $correo, $comentarios);
if (!mysqli_stmt_execute($stmt)) {
    error_log('Contact insert failed: ' . mysqli_stmt_error($stmt));
    http_response_code(500);
    exit('No se pudieron guardar tus datos. Inténtalo de nuevo más tarde.');
}

mysqli_stmt_close($stmt);
mysqli_close($con);
header('Location: contactos.html?enviado=1', true, 303);
exit;
