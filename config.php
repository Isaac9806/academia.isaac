<?php
$host     = 'sql201.infinityfree.com';
$user     = 'if0_43177848';
$password = '1MN79gZ2SfK';
$db       = 'if0_43177848_academia';
$port     = 3306;

$con = mysqli_connect($host, $user, $password, $db, $port)
    or die("Problemas al conectar");
mysqli_set_charset($con, "utf8mb4");