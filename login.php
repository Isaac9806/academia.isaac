<?php
require __DIR__ . '/config.php';

// Trabajando con las variables
$usuario = $_POST['usuario'] ?? '';
$clave   = $_POST['password'] ?? '';

// Consulta preparada (evita inyección SQL)
$stmt = mysqli_prepare($con, "SELECT 1 FROM academia WHERE usuario = ? AND password = ?");
mysqli_stmt_bind_param($stmt, "ss", $usuario, $clave);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
$nr = mysqli_stmt_num_rows($stmt);

// Uso de mi condicional
if ($nr == 1) {
    header("Location: pagina.html");
} else {
    echo "<script>alert('Usuario incorrecto');</script>";
    echo "<script>window.location.href=('login.html');</script>";
}
