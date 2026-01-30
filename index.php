<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
}

include "config.php";
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Clientes</h3>
        <div>
            <a href="crear.php" class="btn btn-success btn-sm">+ Nuevo</a>
            <a href="logout.php" class="btn btn-danger btn-sm">Salir</a>
        </div>
    </div>

    <table class="table table-bordered table-hover shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th style="width:150px">Acciones</th>
            </tr>
        </thead>
        <tbody>
<?php
$resultado = $conexion->query("SELECT * FROM customer");

while ($row = $resultado->fetch_assoc()) {
    echo "<tr>
        <td>{$row['customer_id']}</td>
        <td>{$row['first_name']} {$row['last_name']}</td>
        <td>{$row['email']}</td>
        <td>
            <a href='editar.php?id={$row['customer_id']}'>Editar</a> |
            <a href='eliminar.php?id={$row['customer_id']}'>Eliminar</a>
        </td>
    </tr>";
}
?>
 </tbody>
    </table>
</div>
