<?php include 'includes/header.php'; ?>

<div class="grid-box">
    <?php
    // Consulta SQL para obtener todas las categorias de la base de datos
    $sql = "SELECT * FROM categorias";
    $result = $conn->query($sql);
    
    // Recorremos cada fila de resultados devuelta por la base de datos
    while ($row = $result->fetch_assoc()) {
        echo "<div class='card'>";
        // Generamos el enlace dinamico usando el ID de la categoria
        // Esto permite que al hacer clic se carguen los productos especificos de esa categoria
        echo "<a href='categoria.php?id={$row['id']}'>";
        echo "<img src='img/" . $row['imagen'] . "' alt='" . $row['nombre'] . "'>";
        echo "<h3>" . $row['nombre'] . "</h3>";
        echo "</a>";
        echo "</div>";
    }
    ?>
</div>