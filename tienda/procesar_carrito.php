<?php
require 'config.php';
header('Content-Type: application/json');

$datos = json_decode(file_get_contents('php://input'), true);

$accion = $datos['accion'] ?? '';

if ($accion === 'agregar') {
    $id = (int)($datos['id'] ?? 0);
    $cantidad = max(1, (int)($datos['cantidad'] ?? 1));

    $stmt = $pdo->prepare("SELECT id, nombre, precio, imagen FROM productos WHERE id = ?");
    $stmt->execute([$id]);
    $producto = $stmt->fetch();

    if (!$producto) {
        echo json_encode(['ok' => false, 'error' => 'Producto no encontrado']);
        exit;
    }

    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
    }

    if (isset($_SESSION['carrito'][$id])) {
        $_SESSION['carrito'][$id]['cantidad'] += $cantidad;
    } else {
        $_SESSION['carrito'][$id] = [
            'nombre'   => $producto['nombre'],
            'precio'   => $producto['precio'],
            'imagen'   => $producto['imagen'],
            'cantidad' => $cantidad,
        ];
    }

    echo json_encode(['ok' => true, 'total_items' => contarCarrito()]);
    exit;
}

if ($accion === 'eliminar') {
    $id = (int)($datos['id'] ?? 0);
    unset($_SESSION['carrito'][$id]);
    echo json_encode(['ok' => true, 'total_items' => contarCarrito()]);
    exit;
}

if ($accion === 'actualizar') {
    $id = (int)($datos['id'] ?? 0);
    $cantidad = max(1, (int)($datos['cantidad'] ?? 1));
    if (isset($_SESSION['carrito'][$id])) {
        $_SESSION['carrito'][$id]['cantidad'] = $cantidad;
    }
    echo json_encode(['ok' => true, 'total_items' => contarCarrito()]);
    exit;
}

echo json_encode(['ok' => false, 'error' => 'Acción no válida']);
