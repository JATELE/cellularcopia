<?php
if (isset($_COOKIE["RENTAOO_CLIENTE"])) {
    session_name("RENTAOO_CLIENTE");
} elseif (isset($_COOKIE["RENTAOO_ARRENDADOR"])) {
    session_name("RENTAOO_ARRENDADOR");
}

session_start();

$cliente_logeado = $_SESSION["cliente_web"] ?? null;
$arrendador_logeado = $_SESSION["arrendador_web"] ?? null;

require_once("../app/models/conexion.php");

$cn = new Conexion();
$cn->conectar();
$db = $cn->getConexion();

$sql = "SELECT *
        FROM producto
        ORDER BY id_producto DESC
        LIMIT 6";

$res = $db->query($sql);

$productos_destacados = [];

if ($res) {
    while ($row = $res->fetch_assoc()) {
        $productos_destacados[] = $row;
    }
}

$BASE_IMG = "../uploads/productos/";
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JATELE | Tienda de tecnología</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">

    <link rel="stylesheet" href="css/style.css?v=3">
</head>

<body>

<nav class="navbar navbar-expand-lg fixed-top navbar-tech">
    <div class="container container-soft navbar-custom-wrap">

        <a class="navbar-brand" href="index.php">
            <img src="img/tecno2.png" alt="JATELE" class="logo-navbar">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Abrir navegación">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav nav-center mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#beneficios">Beneficios</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#productos">Productos</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#como-comprar">Cómo comprar</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#contacto">Contacto</a>
                </li>

                <?php if ($cliente_logeado): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="LoginUsuario.php">Mi panel</a>
                    </li>
                <?php elseif ($arrendador_logeado): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="LoginArrendador.php">Mi panel</a>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="nav-actions d-flex align-items-center">

                <?php if ($cliente_logeado): ?>

                    <span class="nav-login-link">
                        Hola, <?= htmlspecialchars($cliente_logeado["nombres"] ?? "") ?>
                    </span>

                    <a href="../app/controllers/cerrar_sesion_cliente.php" class="nav-login-link">
                        Salir
                    </a>

                <?php elseif ($arrendador_logeado): ?>

                    <span class="nav-login-link">
                        Hola, <?= htmlspecialchars($arrendador_logeado["nombres"] ?? "") ?>
                    </span>

                    <a href="../app/controllers/cerrar_sesion_arrendador.php" class="nav-login-link">
                        Salir
                    </a>

                <?php else: ?>

                    <a href="../app/index.php" class="nav-login-link">
                        Login
                    </a>

                <?php endif; ?>

                <a href="#productos" class="btn btn-tech-primary">
                    Ver productos
                </a>

            </div>

        </div>
    </div>
</nav>

<header class="hero-tech">
    <div class="container container-soft">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <div class="hero-copy">
                    <span class="hero-badge">JATELE Tecnología</span>

                    <h1>
                        Lo mejor en tecnología para estudiar, trabajar y crear.
                    </h1>

                    <p>
                        Encuentra laptops, celulares, audífonos, accesorios, periféricos y equipos tecnológicos
                        con atención confiable y asesoría personalizada.
                    </p>

                    <div class="hero-actions">
                        <a href="#productos" class="btn btn-tech-primary btn-lg-tech">
                            Explorar productos
                        </a>

                        <a href="#beneficios" class="btn btn-tech-outline btn-lg-tech">
                            Ver beneficios
                        </a>
                    </div>

                    <div class="hero-stats">
                        <div>
                            <strong>100%</strong>
                            <span>Atención personalizada</span>
                        </div>

                        <div>
                            <strong>24h</strong>
                            <span>Respuesta rápida</span>
                        </div>

                        <div>
                            <strong>+50</strong>
                            <span>Productos tecnológicos</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="hero-image-card">
                    <div class="hero-glow"></div>
                    <img src="img/tecno1.webp" alt="Productos tecnológicos JATELE" class="hero-image">
                </div>
            </div>

        </div>
    </div>
</header>

<section class="logos-strip">
    <div class="container container-soft">
        <p class="logos-label">Marcas y categorías tecnológicas</p>

        <div class="logos-row">
            <div class="logo-item">Laptops</div>
            <div class="logo-item">Celulares</div>
            <div class="logo-item">Audífonos</div>
            <div class="logo-item">Periféricos</div>
            <div class="logo-item">Accesorios</div>
        </div>
    </div>
</section>

<section id="beneficios" class="section-block">
    <div class="container container-soft">

        <div class="section-minihead">
            <span>Compra inteligente</span>
        </div>

        <div class="section-head-main">
            <h2>Beneficios de comprar en JATELE</h2>
            <p>
                Tecnología moderna, buena atención y productos pensados para tus necesidades diarias.
            </p>
        </div>

        <div class="features-grid">

            <div class="feature-card">
                <div class="feature-icon">💻</div>
                <h3>Equipos modernos</h3>
                <p>
                    Laptops, computadoras y accesorios ideales para estudio, trabajo, diseño o entretenimiento.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📱</div>
                <h3>Variedad tecnológica</h3>
                <p>
                    Celulares, audífonos, teclados, mouse, monitores y más artículos para tu día a día.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🛡️</div>
                <h3>Compra segura</h3>
                <p>
                    Atención clara, productos verificados y soporte para que compres con mayor confianza.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">⚡</div>
                <h3>Respuesta rápida</h3>
                <p>
                    Consulta disponibilidad, precios y características antes de tomar una decisión.
                </p>
            </div>

        </div>
    </div>
</section>

<section class="section-block banner-section">
    <div class="container container-soft">
        <div class="wide-banner">
            <div class="banner-content">
                <span>Ofertas tecnológicas</span>
                <h2>Renueva tus equipos con productos modernos y confiables.</h2>
                <p>
                    En JATELE encuentras artículos tecnológicos para mejorar tu productividad,
                    comunicación y entretenimiento.
                </p>
                <a href="#productos" class="btn btn-tech-light">
                    Ver catálogo
                </a>
            </div>
        </div>
    </div>
</section>

<section id="productos" class="section-block products-section">
    <div class="container container-soft">

        <div class="section-minihead">
            <span>Catálogo</span>
        </div>

        <div class="section-head-main d-flex justify-content-between align-items-end gap-3 flex-wrap">
            <div>
                <h2>Productos destacados</h2>
                <p>
                    Estos son algunos productos registrados en el sistema.
                </p>
            </div>

            <a href="Productos.php" class="btn btn-tech-outline">
                Ver todos
            </a>
        </div>

        <?php if (!empty($productos_destacados)): ?>

            <div class="products-grid">

                <?php foreach ($productos_destacados as $producto): ?>

                    <?php
                    $nombre = htmlspecialchars($producto["nombre_producto"] ?? "Producto tecnológico");
                    $marca = htmlspecialchars($producto["marca"] ?? "Marca no especificada");
                    $modelo = htmlspecialchars($producto["modelo"] ?? "Modelo no especificado");
                    $precio = $producto["precio_dia"] ?? 0;
                    $imagen = !empty($producto["imagen"])
                        ? $BASE_IMG . $producto["imagen"]
                        : "img/tecno1.webp";
                    ?>

                    <div class="product-card">

                        <div class="product-image-wrap">
                            <img src="<?= htmlspecialchars($imagen) ?>" alt="<?= $nombre ?>" class="product-image">
                        </div>

                        <div class="product-body">
                            <span class="product-category">Tecnología</span>

                            <h3><?= $nombre ?></h3>

                            <p class="product-sub">
                                <?= $marca ?> · <?= $modelo ?>
                            </p>

                            <div class="product-info">
                                <span>Disponible para consulta</span>
                                <strong>S/ <?= number_format((float)$precio, 2) ?></strong>
                            </div>

                            <a href="Productos.php" class="btn btn-tech-primary w-100">
                                Consultar producto
                            </a>
                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="empty-box">
                <h3>No hay productos registrados todavía</h3>
                <p>
                    Cuando registres productos en tu sistema, aparecerán automáticamente en esta sección.
                </p>
            </div>

        <?php endif; ?>

    </div>
</section>

<section id="como-comprar" class="section-block steps-section">
    <div class="container container-soft">

        <div class="row g-5 align-items-center">

            <div class="col-lg-6">
                <div class="steps-copy">
                    <span class="hero-badge">Proceso de compra</span>

                    <h2>Cómo comprar en JATELE</h2>

                    <p>
                        Compra productos tecnológicos de forma sencilla, segura y con asesoría personalizada.
                    </p>

                    <ul class="steps-list">
                        <li>
                            <span>01</span>
                            Explora los productos disponibles en nuestra tienda.
                        </li>

                        <li>
                            <span>02</span>
                            Selecciona el equipo o accesorio que necesitas.
                        </li>

                        <li>
                            <span>03</span>
                            Consulta precio, disponibilidad y garantía.
                        </li>

                        <li>
                            <span>04</span>
                            Coordina tu compra, pago y entrega con nuestro equipo.
                        </li>
                    </ul>

                    <a href="#productos" class="btn btn-tech-primary">
                        Ver productos
                    </a>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="steps-image-box">
                    <img src="img/tecno2.png" alt="JATELE tienda tecnológica" class="steps-image">
                </div>
            </div>

        </div>

    </div>
</section>

<footer id="contacto" class="footer-tech">
    <div class="container container-soft">

        <div class="footer-grid">

            <div>
                <img src="img/tecno2.png" alt="JATELE" class="footer-logo">

                <p class="footer-text">
                    JATELE es una tienda de tecnología enfocada en ofrecer productos modernos,
                    confiables y accesibles.
                </p>
            </div>

            <div>
                <h4>Empresa</h4>
                <ul>
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="#beneficios">Beneficios</a></li>
                    <li><a href="#productos">Productos</a></li>
                    <li><a href="#como-comprar">Cómo comprar</a></li>
                </ul>
            </div>

            <div>
                <h4>Categorías</h4>
                <ul>
                    <li><a href="Productos.php">Laptops</a></li>
                    <li><a href="Productos.php">Celulares</a></li>
                    <li><a href="Productos.php">Accesorios</a></li>
                    <li><a href="Productos.php">Periféricos</a></li>
                </ul>
            </div>

            <div>
                <h4>Contacto</h4>
                <ul>
                    <li><a href="mailto:contacto@jatele.com">contacto@jatele.com</a></li>
                    <li><a href="tel:+51999999999">+51 999 999 999</a></li>
                    <li>Pucallpa - Perú</li>
                </ul>
            </div>

        </div>

        <div class="footer-copy">
            <p>© 2026 JATELE. Todos los derechos reservados.</p>
        </div>

    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq"
    crossorigin="anonymous"></script>

</body>
</html>