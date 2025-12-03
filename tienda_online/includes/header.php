<?php require_once 'db.php'; require_once 'funciones.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Tienda Online</title>
    <link rel="stylesheet" href="css/estilo.css">
    </head>
<body>
    <nav>
        <div class="nav-links">
            <a href="index.php">HOME</a>
            <span style="color:#ccc">|</span>
            <?php
            $cats = $conn->query("SELECT * FROM categorias");
            while($cat = $cats->fetch_assoc()) {
                echo "<a href='categoria.php?id={$cat['id']}'>{$cat['nombre']}</a>";
                echo "<span style='color:#ccc'>|</span> ";
            }
            ?>
        </div>
        <div class="nav-cart">
            <a href="carrito.php">
                &#128722; (<?php echo obtenerTotalItems(); ?>)
            </a>
        </div>
    </nav>
    <div class="container">