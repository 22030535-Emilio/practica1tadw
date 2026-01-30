<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
}

include "config.php";

$id = $_GET['id'];

$conexion->query("DELETE FROM customer WHERE customer_id=$id");

header("Location: index.php");
?>
