<?php
session_start();

$usuario  = $_POST['usuario'];
$password = $_POST['password'];

// Credenciales fijas
if ($usuario === "admin" && $password === "1234") {
    $_SESSION['usuario'] = $usuario;
    header("Location: index.php");
} else {
    echo "❌ Usuario o contraseña incorrectos";
}
?>
