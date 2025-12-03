<?php include 'includes/header.php'; 
$id = $_GET['id'];
$sql = "SELECT * FROM productos WHERE id = $id";
$producto = $conn->query($sql)->fetch_assoc();

if (isset($_POST['add'])) {
    agregarAlCarrito($id, $_POST['cantidad']);
    echo "<script>window.location.href='carrito.php';</script>";
}
?>

<div class="producto-detalle">
    <div class="producto-img">
        <img src="img/<?php echo $producto['imagen']; ?>" alt="<?php echo $producto['nombre']; ?>">
    </div>
    
    <div class="producto-info">
        <h1><?php echo $producto['nombre']; ?></h1>
        <p class="desc"><?php echo $producto['descripcion']; ?></p>
        <p class="price"><?php echo $producto['precio']; ?>€</p>
        
        <form method="post" style="margin-top: 20px;">
            <label>Cantidad:</label>
            <input type="number" name="cantidad" value="1" min="1" style="width: 60px; margin-right: 10px;">
            <button type="submit" name="add" class="btn-add">Add to cart</button>
        </form>
    </div>
</div>

<div style="text-align: center; margin-top: 50px;">
    <a href="admin_login.php" style="font-size: 12px; color: #999;">ADMIN</a>
</div>
</div>
</body></html>