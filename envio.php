<?php
require __DIR__ . '/config.php';

// Atrapando las variables del formulario
$nombres     = $_POST["nombres"] ?? '';
$direction   = $_POST["direction"] ?? '';
$correo      = $_POST["correo"] ?? '';
$comentarios = $_POST["comentarios"] ?? '';

// Sentencia SQL preparada (evita inyección SQL)
$stmt = mysqli_prepare($con, "INSERT INTO datos (nombres, direccion, correo, comentarios) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssss", $nombres, $direction, $correo, $comentarios);
$ejecutar = mysqli_stmt_execute($stmt);

// Redirección con JavaScript
if (!$ejecutar) {
    echo "<script>alert('Problemas al enviar');</script>";
    echo "<script>window.location.href='index.html';</script>";
} else {
    echo "<script>alert('Datos enviados correctamente');</script>";
    echo "<script>window.location.href='index.html';</script>";
}
