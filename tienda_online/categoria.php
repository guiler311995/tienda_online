<?php include 'includes/header.php'; 
$cat_id = isset($_GET['id']) ? $_GET['id'] : 1;
$cat_sql = "SELECT * FROM categorias WHERE id = $cat_id";
$categoria = $conn->query($cat_sql)->fetch_assoc();
?>

<h1><?php echo $categoria['nombre']; ?></h1>

<?php
$prod_sql = "SELECT * FROM productos WHERE categoria_id = $cat_id";
$productos = $conn->query($prod_sql);
?>

<div class="grid-box">
    <?php while($prod = $productos->fetch_assoc()): ?>
        <div class="card">
            <a href="producto.php?id=<?php echo $prod['id']; ?>">
                <img src="img/<?php echo $prod['imagen']; ?>" alt="<?php echo $prod['nombre']; ?>">
                <h3><?php echo $prod['nombre']; ?></h3>
                <p class="price"><?php echo $prod['precio']; ?>€</p>
                <span style="font-size:14px; text-decoration:underline;">Ver detalles</span>
            </a>
        </div>
    <?php endwhile; ?>
</div>

<div style="text-align: center; margin-top: 50px;">
    <a href="admin_login.php" style="font-size: 12px; color: #999;">ADMIN</a>
</div>
</div>
</body></html>