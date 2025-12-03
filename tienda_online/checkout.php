<?php include 'includes/header.php'; 

// Verificamos si el formulario se ha enviado mediante el metodo POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // 1. Recogida de datos del formulario
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $direccion = $_POST['direccion'];
    $total = 0; // Iniciamos el total a 0, se calculara mas adelante
    
    // 2. Insercion segura del pedido en la base de datos
    // Usamos 'prepare' para evitar inyecciones SQL
    $stmt = $conn->prepare("INSERT INTO pedidos (nombre_cliente, email, direccion, total) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssd", $nombre, $email, $direccion, $total);
    $stmt->execute();
    
    // Obtenemos el ID que la base de datos acaba de crear para este pedido
    // Es necesario para vincular los productos en la tabla lineas_pedido
    $pedido_id = $conn->insert_id;

    // 3. Procesamiento de los productos del carrito
    // Convertimos las claves del array (IDs) en un string (ej: "1,2") para la consulta SQL
    $ids = implode(',', array_keys($_SESSION['carrito']));
    
    // Consultamos solo los productos que el usuario tiene en el carrito
    $sql = "SELECT * FROM productos WHERE id IN ($ids)";
    $result = $conn->query($sql);
    
    while($prod = $result->fetch_assoc()) {
        $cantidad = $_SESSION['carrito'][$prod['id']];
        $precio = $prod['precio'];
        
        // Calculamos subtotal y sumamos al total general
        $subtotal = $precio * $cantidad;
        $total += $subtotal;

        // Guardamos cada linea de pedido con el precio que tenia el producto en ese momento
        $linea_sql = "INSERT INTO lineas_pedido (pedido_id, producto_id, cantidad, precio_unitario) 
                      VALUES ($pedido_id, {$prod['id']}, $cantidad, $precio)";
        $conn->query($linea_sql);
    }

    // 4. Actualizacion del total final
    // Ahora que tenemos la suma real, actualizamos la tabla pedidos
    $conn->query("UPDATE pedidos SET total = $total WHERE id = $pedido_id");

    // 5. Finalizacion
    // Vaciamos el carrito de la sesion porque la compra se ha completado
    unset($_SESSION['carrito']);
    
    // Mostramos mensaje de exito y terminamos la ejecucion
    echo "<h1>Gracias por tu compra. Pedido #$pedido_id registrado.</h1>";
    exit;
}
?>
