<?php
// Detectar entorno
if ($_SERVER['SERVER_NAME'] == 'localhost') {
    // XAMPP (local)
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "sakila";
} else {
    // VPS (Ubuntu + Apache2)
    $host = "IP_DEL_VPS";
    $user = "USUARIO_VPS";
    $pass = "PASSWORD_VPS";
    $db   = "sakila";
}

$conexion = new mysqli($host, $user, $pass, $db);

if ($conexion->connect_error) {
    die("Error de conexión");
}
?>
