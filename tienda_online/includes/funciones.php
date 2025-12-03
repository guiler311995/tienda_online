<?php
// Iniciamos la sesion. Es obligatorio para usar $_SESSION y guardar datos entre paginas
session_start();

// Si el carrito no existe aun en la sesion, lo creamos como un array vacio
// Esto evita errores al intentar leer una variable que no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

/**
 * Funcion para anadir productos al carrito
 * Recibe el ID del producto y la cantidad
 */
function agregarAlCarrito($id, $cantidad = 1) {
    // Si el producto ya esta en el carrito, sumamos la cantidad a la existente
    if (isset($_SESSION['carrito'][$id])) {
        $_SESSION['carrito'][$id] += $cantidad;
    } else {
        // Si es un producto nuevo, lo sumamos al array con su cantidad inicial
        $_SESSION['carrito'][$id] = $cantidad;
    }
}

/**
 * Calcula el numero total de articulos sumando los valores del array
 * Sirve para mostrar el contador en el icono del carrito del menu
 */
function obtenerTotalItems() {
    return array_sum($_SESSION['carrito']);
}
?>