<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
}

include "config.php";

// Si no hay direcciones, crear una
$dir = $conexion->query("SELECT address_id FROM address LIMIT 1");

if ($dir->num_rows == 0) {
    // Crear datos mínimos obligatorios
    $conexion->query("
        INSERT INTO country (country) VALUES ('Mexico')
    ");
    $country_id = $conexion->insert_id;

    $conexion->query("
        INSERT INTO city (city, country_id)
        VALUES ('Celaya', $country_id)
    ");
    $city_id = $conexion->insert_id;

    $conexion->query("
        INSERT INTO address (address, district, city_id, phone)
        VALUES ('Direccion Generica', 'Guanajuato', $city_id, '0000000000')
    ");
    $address_id = $conexion->insert_id;
} else {
    $address_id = $dir->fetch_assoc()['address_id'];
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h4 class="mb-3">Formulario de Cliente</h4>

        <form method="POST">
            <div class="mb-3">
                <input type="text" name="nombre" class="form-control" placeholder="Nombre" required>
            </div>

            <div class="mb-3">
                <input type="text" name="apellido" class="form-control" placeholder="Apellido" required>
            </div>

            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email">
            </div>

            <button type="submit" class="btn btn-primary">Guardar</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php
if ($_POST) {
    $sql = "INSERT INTO customer
        (store_id, first_name, last_name, email, address_id, create_date)
        VALUES
        (1,
        '{$_POST['nombre']}',
        '{$_POST['apellido']}',
        '{$_POST['email']}',
        $address_id,
        NOW())";

    $conexion->query($sql);
    header("Location: index.php");
}
?>
