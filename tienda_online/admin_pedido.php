<?php
include 'includes/db.php';
session_start();

if (!isset($_SESSION['es_admin'])) {
    header("Location: admin_login.php");
    exit;
}

$id_pedido = $_GET['id'];

// Obtener datos generales del pedido
$sql_pedido = "SELECT * FROM pedidos WHERE id = $id_pedido";
$pedido = $conn->query($sql_pedido)->fetch_assoc();

if (!$pedido) {
    die("Pedido no encontrado.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle Pedido #<?php echo $id_pedido; ?></title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <div style="width: 80%; margin: auto;">
        <p><a href="admin.php">← Volver al listado</a></p>
        
        <h1>Pedido #<?php echo $pedido['id']; ?></h1>
        
        <div style="border: 1px solid #333; padding: 15px; margin-bottom: 20px;">
            <h3>Información del Cliente</h3>
            <p><strong>Nombre:</strong> <?php echo $pedido['nombre_cliente']; ?></p>
            <p><strong>Email:</strong> <?php echo $pedido['email']; ?></p>
            <p><strong>Dirección:</strong> <?php echo $pedido['direccion']; ?></p>
            <p><strong>Fecha:</strong> <?php echo $pedido['fecha']; ?></p>
        </div>

        <h3>Productos Comprados</h3>
        <table border="1" cellpadding="10" width="100%">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Consulta JOIN para obtener nombre del producto y datos de la línea
                $sql_lineas = "SELECT l.*, p.nombre 
                               FROM lineas_pedido l 
                               JOIN productos p ON l.producto_id = p.id 
                               WHERE l.pedido_id = $id_pedido";
                
                $lineas = $conn->query($sql_lineas);
                
                while($item = $lineas->fetch_assoc()) {
                    $subtotal = $item['cantidad'] * $item['precio_unitario'];
                    echo "<tr>";
                    echo "<td>" . $item['nombre'] . "</td>";
                    echo "<td>" . $item['cantidad'] . "</td>";
                    echo "<td>" . $item['precio_unitario'] . "€</td>";
                    echo "<td>" . $subtotal . "€</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
        
        <h2 style="text-align: right;">Total Pagado: <?php echo $pedido['total']; ?>€</h2>
    </div>
</body>
</html>