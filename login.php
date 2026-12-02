<?php
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html', true, 303);
    exit;
}

$usuario = trim($_POST['usuario'] ?? '');
$clave = $_POST['password'] ?? '';

$stmt = mysqli_prepare($con, 'SELECT 1 FROM academia WHERE usuario = ? AND password = ? LIMIT 1');
if (!$stmt) {
    error_log('Could not prepare login query: ' . mysqli_error($con));
    http_response_code(500);
    exit('No se pudo procesar el inicio de sesión. Revisa la estructura de la base de datos.');
}

mysqli_stmt_bind_param($stmt, 'ss', $usuario, $clave);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
$authenticated = mysqli_stmt_num_rows($stmt) === 1;
mysqli_stmt_close($stmt);
mysqli_close($con);

if ($authenticated) {
    header('Location: pagina.html', true, 303);
    exit;
}

header('Location: login.html?error=1', true, 303);
exit;
