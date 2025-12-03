<?php
include 'includes/db.php';
session_start();

// Proteccion: Si no es admin se cierra
if (!isset($_SESSION['es_admin'])) {
    header("Location: admin_login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <nav>
        <h1>Panel de Control</h1>
        <a href="index.php" target="_blank">Ver Tienda</a> | 
        <a href="includes/logout.php">Cerrar Sesión</a>
    </nav>
    <hr>

    <h2>Listado de Pedidos</h2>
    <table border="1" cellpadding="10" style="width: 80%; margin: auto; text-align: left;">
        <thead>
            <tr>
                <th>ID Pedido</th>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Total</th>
                <th>Detalles</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Consulta para obtener todos los pedidos ordenados por fecha reciente
            $sql = "SELECT * FROM pedidos ORDER BY fecha DESC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>#" . $row['id'] . "</td>";
                    echo "<td>" . $row['fecha'] . "</td>";
                    echo "<td>" . $row['nombre_cliente'] . " (" . $row['email'] . ")</td>";
                    echo "<td>" . $row['total'] . "€</td>";
                    // Enlace a los detalles del pedido 
                    echo "<td><a href='admin_pedido.php?id=" . $row['id'] . "'>Ver Detalles +</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No hay pedidos registrados.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>