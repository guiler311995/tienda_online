<?php include 'includes/header.php'; 

if (isset($_GET['remove'])) {
    unset($_SESSION['carrito'][$_GET['remove']]);
    echo "<script>window.location.href='carrito.php';</script>";
}
?>

<h1>Carrito de Compra</h1>

<?php if (empty($_SESSION['carrito'])): ?>
    <p>Tu carrito esta vacío.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th style="width:100px;">Cantidad</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $ids = implode(',', array_keys($_SESSION['carrito']));
            $result = $conn->query("SELECT * FROM productos WHERE id IN ($ids)");
            $total = 0;
            
            while($row = $result->fetch_assoc()) {
                $cant = $_SESSION['carrito'][$row['id']];
                $total += $row['precio'] * $cant;
                echo "<tr>
                    <td>
                        <div style='display:flex; align-items:center;'>
                            <img src='img/{$row['imagen']}' width='50' style='margin-right:10px;'>
                            <div>
                                <strong>{$row['nombre']}</strong><br>
                                {$row['precio']}€
                            </div>
                        </div>
                    </td>
                    <td>
                        <input type='number' value='$cant' readonly style='width:50px; text-align:center;'>
                    </td>
                    <td class='actions'>
                        <a href='carrito.php?remove={$row['id']}'>[x] Delete</a>
                    </td>
                </tr>";
            }
            ?>
        </tbody>
    </table>
    
    <div style="text-align: right; margin-top: 20px;">
        <h3>Total: <?php echo $total; ?>€</h3>
        <a href="checkout.php"><button>Checkout</button></a>
    </div>
<?php endif; ?>

</div>
</body></html>