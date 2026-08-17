<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Google Store | Inicio</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400;500;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'header.php'; ?>

<main class="pagina-inicio">
    <h1 id="disclaimer">ESTA NO ES LA PÁGINA OFICIAL DE GOOGLE, ES UNA REPLICA CON FINES EDUCATIVOS Y APRENDIZAJE SOBRE SQL, PHP, HTML, JS, CSS</h1>
    <!-- HERO grande con foto de fondo -->
    <section class="hero-foto" style="background-image: url('img/1.hero-foto.png');">
        <div class="hero-foto-overlay">
            <span class="hero-eyebrow">Google Pixel</span>
            <h1>Pide más a tu teléfono.</h1>
            <a href="index.php?categoria=telefonos" class="btn btn-pill-claro">Google Pixel 11 pro</a>
        </div>
    </section>

    <p class="texto-bajo-hero">Tu nuevo teléfono con descuentos exclusivos. <a href="index.php?categoria=telefonos">Ver ofertas ›</a></p>

    <!-- CARRUSEL: Ver la nueva línea -->
    <section class="seccion-shelf" id="ofertas">
        <h2>Descubre toda la línea de Google</h2>

        <div class="shelf-scroll">
            <?php
            $productos = $pdo->query("SELECT * FROM productos ORDER BY destacado DESC, nombre")->fetchAll();
            $fondos = ['#fde8e4', '#e4ede8', '#e8e6fd', '#eaf1fb', '#fdf3e0', '#f0e8fd', '#e4f5ec', '#fdeaf3'];
            $i = 0;
            foreach ($productos as $p):
                $fondo = $fondos[$i % count($fondos)];
                $i++;
            ?>
            <a href="producto.php?id=<?= $p['id'] ?>" class="shelf-card">
                <div class="shelf-imagen" style="background:<?= $fondo ?>;">
                    <img src="<?= htmlspecialchars($p['imagen']) ?>" alt="<?= htmlspecialchars($p['nombre']) ?>">
                </div>
                <p class="shelf-categoria"><?= htmlspecialchars($p['descripcion_corta']) ?></p>
                <h3><?= htmlspecialchars($p['nombre']) ?></h3>
                <p class="shelf-precio">Desde $<?= number_format($p['precio'], 2) ?></p>
                <?php if ($p['destacado']): ?>
                    <p class="shelf-promo">Oferta por tiempo limitado</p>
                <?php endif; ?>
            </a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Tarjetas grandes tipo artículo -->
    <section class="seccion-articulos">
        <h2>Descubre el mundo Pixel</h2>
        <div class="grid-articulos">
            <a href="#" class="tarjeta-articulo">
                <img src="img/10.rendimiento.png" alt="Personaliza tu teléfono">
                <p>Rendimiento de ultima generación</p>
                <span>Leer artículo ›</span>
            </a>
            <a href="#" class="tarjeta-articulo">
                <img src="img/11.asistente.png" alt="Asistente inteligente">
                <p>Una bateria mas inteligente que dura y dura</p>
                <span>Leer artículo ›</span>
            </a>
            <a href="#" class="tarjeta-articulo">
                <img src="img/12.camara_nocturna.png" alt="Fotografía nocturna">
                <p>Consejos para sacarle el máximo partido a la cámara nocturna</p>
                <span>Leer artículo ›</span>
            </a>
        </div>
    </section>

    <!-- Banner dividido: texto + imagen -->
    <section class="banner-dividido">
        <div class="banner-texto">
            <h2>Descubre el Pixel 11 Pro en acción.</h2>
            <p>Conoce la nueva serie Phonex 9 y lo último en inteligencia integrada.</p>
            <a href="index.php?categoria=telefonos" class="btn btn-outline">Ver ahora</a>
        </div>
        <div class="banner-imagen">
            <img src="img/13.telefonos.png" alt="Línea de productos">
        </div>
    </section>

    <!-- Catálogo completo -->
    <section class="catalogo" id="catalogo">
        <h2 class="catalogo-titulo">
            <?php
            if (isset($_GET['categoria'])) {
                $slug = $_GET['categoria'];
                $stmt = $pdo->prepare("SELECT nombre FROM categorias WHERE slug = ?");
                $stmt->execute([$slug]);
                $catNombre = $stmt->fetchColumn();
                echo htmlspecialchars($catNombre ?: 'Productos');
            } else {
                echo 'Todos los productos';
            }
            ?>
        </h2>

        <div class="categorias-bar">
            <?php
            $categorias = $pdo->query("SELECT * FROM categorias ORDER BY nombre")->fetchAll();
            foreach ($categorias as $cat):
            ?>
                <a href="index.php?categoria=<?= htmlspecialchars($cat['slug']) ?>" class="chip">
                    <?= htmlspecialchars($cat['nombre']) ?>
                </a>
            <?php endforeach; ?>
            <a href="index.php" class="chip">Todos</a>
        </div>

        <div class="grid-productos">
            <?php
            if (isset($_GET['categoria'])) {
                $stmt = $pdo->prepare("
                    SELECT p.* FROM productos p
                    JOIN categorias c ON p.categoria_id = c.id
                    WHERE c.slug = ?
                    ORDER BY p.destacado DESC, p.nombre
                ");
                $stmt->execute([$_GET['categoria']]);
                $productosGrid = $stmt->fetchAll();
            } else {
                $productosGrid = $productos;
            }

            foreach ($productosGrid as $p):
            ?>
            <a href="producto.php?id=<?= $p['id'] ?>" class="tarjeta-producto">
                <?php if ($p['destacado']): ?>
                    <span class="badge">Destacado</span>
                <?php endif; ?>
                <img src="<?= htmlspecialchars($p['imagen']) ?>" alt="<?= htmlspecialchars($p['nombre']) ?>">
                <h3><?= htmlspecialchars($p['nombre']) ?></h3>
                <p class="descripcion-corta"><?= htmlspecialchars($p['descripcion_corta']) ?></p>
                <p class="precio">$<?= number_format($p['precio'], 2) ?></p>
            </a>
            <?php endforeach; ?>

            <?php if (empty($productosGrid)): ?>
                <p>No hay productos en esta categoría.</p>
            <?php endif; ?>
        </div>
    </section>

</main>

<?php include 'footer.php'; ?>

<script src="js/script.js"></script>
</body>
</html>
