<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
}

include "config.php";

$id = $_GET['id'];

$cliente = $conexion->query(
    "SELECT * FROM customer WHERE customer_id=$id"
)->fetch_assoc();
?>

<h2>Editar Cliente</h2>

<form method="POST">
    Nombre:
    <input type="text" name="nombre" value="<?= $cliente['first_name'] ?>" required><br><br>

    Apellido:
    <input type="text" name="apellido" value="<?= $cliente['last_name'] ?>" required><br><br>

    Email:
    <input type="email" name="email" value="<?= $cliente['email'] ?>"><br><br>

    <button type="submit">Actualizar</button>
</form>

<br>
<a href="index.php">Regresar</a>

<?php
if ($_POST) {
    $sql = "UPDATE customer SET
        first_name='{$_POST['nombre']}',
        last_name='{$_POST['apellido']}',
        email='{$_POST['email']}'
        WHERE customer_id=$id";

    $conexion->query($sql);
    header("Location: index.php");
}
?>
