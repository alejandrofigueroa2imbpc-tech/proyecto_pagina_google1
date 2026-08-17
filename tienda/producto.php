<?php
require 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
$stmt->execute([$id]);
$producto = $stmt->fetch();

if (!$producto) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($producto['nombre']) ?> | Tienda</title>
<link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="ficha-producto">
    <div class="ficha-imagen">
        <img src="<?= htmlspecialchars($producto['imagen']) ?>" alt="<?= htmlspecialchars($producto['nombre']) ?>">
    </div>

    <div class="ficha-info">
        <h1><?= htmlspecialchars($producto['nombre']) ?></h1>
        <p class="ficha-precio">$<?= number_format($producto['precio'], 2) ?></p>
        <p class="ficha-descripcion"><?= nl2br(htmlspecialchars($producto['descripcion_larga'])) ?></p>

        <form id="form-agregar" class="form-agregar" data-id="<?= $producto['id'] ?>">
            <label for="cantidad">Cantidad</label>
            <div class="selector-cantidad">
                <button type="button" id="btn-menos">−</button>
                <input type="number" id="cantidad" name="cantidad" value="1" min="1" max="<?= $producto['stock'] ?>">
                <button type="button" id="btn-mas">+</button>
            </div>

            <button type="submit" class="btn btn-primary">Añadir al carrito</button>
            <p id="mensaje-agregado" class="mensaje-agregado"></p>
        </form>

        <p class="ficha-stock"><?= $producto['stock'] ?> unidades disponibles</p>
    </div>
</main>

<?php include 'footer.php'; ?>

<script src="js/script.js"></script>
</body>
</html>
