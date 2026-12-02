<?php
// Railway provides MYSQLHOST, MYSQLPORT, MYSQLUSER, MYSQLPASSWORD and MYSQLDATABASE.
// DB_* aliases are also supported for local development or other hosts.
$host = getenv('MYSQLHOST') ?: getenv('DB_HOST');
$user = getenv('MYSQLUSER') ?: getenv('DB_USER');
$password = getenv('MYSQLPASSWORD') ?: getenv('DB_PASSWORD');
$db = getenv('MYSQLDATABASE') ?: getenv('DB_NAME');
$port = (int) (getenv('MYSQLPORT') ?: getenv('DB_PORT') ?: 3306);

if (!$host || !$user || $password === false || $password === '' || !$db) {
    error_log('Database configuration is incomplete. Set MYSQLHOST, MYSQLUSER, MYSQLPASSWORD and MYSQLDATABASE.');
    http_response_code(500);
    exit('Falta configurar la conexión a la base de datos. Revisa las variables de Railway.');
}

mysqli_report(MYSQLI_REPORT_OFF);
$con = mysqli_connect($host, $user, $password, $db, $port);
if (!$con) {
    error_log('MySQL connection failed: ' . mysqli_connect_error());
    http_response_code(500);
    exit('No se pudo conectar a la base de datos. Revisa los logs del servicio en Railway.');
}

mysqli_set_charset($con, 'utf8mb4');
