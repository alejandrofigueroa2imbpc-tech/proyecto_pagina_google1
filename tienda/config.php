<?php
// =========================================
// config.php - Conexión a la base de datos
// =========================================
session_start();

$host = 'localhost';
$db   = 'tienda_google';
$user = 'root';   // usuario por defecto de XAMPP
$pass = '';       // contraseña por defecto de XAMPP (vacía)
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$opciones = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $opciones);
} catch (PDOException $e) {
    die('Error de conexión a la base de datos: ' . $e->getMessage());
}

// Función helper para saber cuántos artículos hay en el carrito
function contarCarrito() {
    if (!isset($_SESSION['carrito'])) return 0;
    $total = 0;
    foreach ($_SESSION['carrito'] as $item) {
        $total += $item['cantidad'];
    }
    return $total;
}
