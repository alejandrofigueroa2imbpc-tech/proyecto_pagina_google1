<header class="site-header">
    <div class="header-inner">
        <div class="header-left">
            <a href="index.php" class="logo-icono" aria-label="Inicio">G</a>
            <nav class="nav-desktop">
                <a href="index.php?categoria=telefonos">Teléfonos</a>
                <a href="index.php?categoria=portatiles">Portátiles</a>
                <a href="index.php?categoria=auriculares">Auriculares</a>
                <a href="index.php?categoria=relojes">Relojes</a>
                <a href="index.php?categoria=altavoces">Altavoces</a>
                <a href="index.php#ofertas">Ofertas</a>
                <a href="#">Soporte</a>
            </nav>
        </div>

        <div class="header-actions">
            <button class="icono-header" aria-label="Buscar">🔍</button>
            <button class="icono-header solo-desktop" aria-label="Tiendas">📍 <span>Tiendas</span></button>
            <a href="carrito.php" class="icono-header carrito-link" aria-label="Carrito">
                🛒 <span id="contador-carrito"><?= contarCarrito() ?></span>
            </a>
            <a href="#" class="btn-sesion solo-desktop">Iniciar sesión</a>
            <button id="btn-menu-movil" aria-label="Abrir menú">☰</button>
        </div>
    </div>

    <nav id="nav-movil" class="nav-movil">
        <a href="index.php?categoria=telefonos">Teléfonos</a>
        <a href="index.php?categoria=portatiles">Portátiles</a>
        <a href="index.php?categoria=auriculares">Auriculares</a>
        <a href="index.php?categoria=relojes">Relojes</a>
        <a href="index.php?categoria=altavoces">Altavoces</a>
        <a href="#">Iniciar sesión</a>
    </nav>
</header>
