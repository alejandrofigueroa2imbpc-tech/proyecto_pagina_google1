<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tu carrito | Tienda</title>
<link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="pagina-carrito">
    <h1>Tu carrito</h1>

    <?php if (empty($_SESSION['carrito'])): ?>
        <p class="carrito-vacio">Tu carrito está vacío. <a href="index.php">Ir a la tienda</a></p>
    <?php else: ?>
        <div class="tabla-carrito" id="tabla-carrito">
            <?php
            $total = 0;
            foreach ($_SESSION['carrito'] as $id => $item):
                $subtotal = $item['precio'] * $item['cantidad'];
                $total += $subtotal;
            ?>
            <div class="fila-carrito" data-id="<?= $id ?>">
                <img src="<?= htmlspecialchars($item['imagen']) ?>" alt="<?= htmlspecialchars($item['nombre']) ?>">
                <div class="fila-info">
                    <h3><?= htmlspecialchars($item['nombre']) ?></h3>
                    <p>$<?= number_format($item['precio'], 2) ?> c/u</p>
                </div>
                <input type="number" class="input-cantidad" value="<?= $item['cantidad'] ?>" min="1">
                <p class="subtotal">$<?= number_format($subtotal, 2) ?></p>
                <button class="btn-eliminar" title="Eliminar">✕</button>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="resumen-carrito">
            <p>Total: <span id="total-carrito">$<?= number_format($total, 2) ?></span></p>
            <button class="btn btn-primary">Finalizar compra</button>
        </div>
    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>

<script src="js/script.js"></script>
</body>
</html>
