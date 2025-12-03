<?php
// includes/db.php
$host = 'localhost';
$user = 'root'; // Usuario por defecto de XAMPP
$password = ''; // Contraseña por defecto vacia en XAMPP
$db = 'tienda_online';

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>