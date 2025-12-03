<?php
session_start();

$usuario_correcto = "admin";
$password_correcto = "1234";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_POST['usuario'] === $usuario_correcto && $_POST['password'] === $password_correcto) {
        $_SESSION['es_admin'] = true;
        header("Location: admin.php"); 
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link rel="stylesheet" href="css/estilo.css">
    <style>
        .login-box { width: 300px; margin: 100px auto; padding: 20px; border: 1px solid #ccc; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Acceso Administrador</h2>
        <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>
        <form method="post">
            <label>Usuario:</label><br>
            <input type="text" name="usuario" required><br><br>
            <label>Contraseña:</label><br>
            <input type="password" name="password" required><br><br>
            <button type="submit">Entrar</button>
        </form>
        <p><a href="index.php">← Volver a la tienda</a></p>
    </div>
</body>
</html>