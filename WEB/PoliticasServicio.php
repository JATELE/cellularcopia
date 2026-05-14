<?php
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Políticas del servicio - CarRentbit</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous" />
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <style>
    body {
        background: var(--bg);
        color: var(--text);
    }

    .policy-page {
        padding-top: 115px;
    }

    .policy-hero,
    .policy-section {
        padding: 45px 0;
    }

    .policy-hero-card,
    .policy-bottom,
    .policy-large-card,
    .policy-side-card,
    .policy-card,
    .policy-mini-card {
        background: var(--surface);
        border: 1px solid var(--line);
        box-shadow: var(--shadow);
    }

    .policy-hero-card {
        border-radius: 34px;
        padding: 42px;
        background:
            radial-gradient(circle at top right, rgba(145,163,123,.22), transparent 34%),
            var(--surface);
    }

    .policy-eyebrow,
    .policy-mini-badge {
        display: inline-flex;
        background: var(--green-block);
        color: #fff;
        border-radius: 999px;
        padding: 8px 14px;
        font-size: 13px;
        font-weight: 900;
        margin-bottom: 18px;
    }

    .policy-hero-card h1 {
        font-size: clamp(2.2rem, 4vw, 4rem);
        font-weight: 950;
        letter-spacing: -1.3px;
        color: var(--text);
    }

    .policy-hero-card p,
    .policy-title p,
    .policy-card p,
    .policy-large-card p,
    .policy-side-card p,
    .policy-mini-card p,
    .policy-bottom p {
        color: var(--text-soft) !important;
        line-height: 1.75;
    }

    .policy-hero-img {
        border-radius: 28px;
        overflow: hidden;
        border: 1px solid var(--line);
        box-shadow: 0 18px 45px rgba(15,23,42,.08);
    }

    .policy-hero-img img {
        width: 100%;
        height: 360px;
        object-fit: cover;
    }

    .policy-title {
        text-align: center;
        max-width: 760px;
        margin: 0 auto 42px;
    }

    .policy-title h2,
    .policy-bottom h2,
    .policy-large-card h2 {
        color: var(--text);
        font-weight: 950;
        letter-spacing: -.7px;
    }

    .policy-card {
        border-radius: 28px;
        padding: 28px;
        transition: .22s ease;
    }

    .policy-card:hover,
    .policy-mini-card:hover {
        transform: translateY(-3px);
    }

    .policy-icon {
        width: 48px;
        height: 48px;
        border-radius: 16px;
        background: var(--green-block);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 950;
        margin-bottom: 18px;
    }

    .policy-card h3,
    .policy-side-card h3,
    .policy-mini-card h4 {
        color: var(--text);
        font-weight: 900;
        margin-bottom: 12px;
    }

    .policy-large-card,
    .policy-side-card {
        border-radius: 30px;
        padding: 34px;
        height: 100%;
    }

    .policy-list {
        list-style: none;
        padding: 0;
        margin: 24px 0 0;
    }

    .policy-list li {
        position: relative;
        padding-left: 38px;
        margin-bottom: 16px;
        color: var(--text-soft);
        line-height: 1.65;
    }

    .policy-list li::before {
        content: "✓";
        position: absolute;
        left: 0;
        top: 0;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: var(--green-block);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 900;
        font-size: 13px;
    }

    .policy-side-card {
        background:
            linear-gradient(135deg, rgba(145,163,123,.12), transparent),
            var(--surface);
    }

    .policy-mini-card {
        border-radius: 26px;
        padding: 28px;
        text-align: center;
    }

    .policy-mini-icon {
        width: 44px;
        height: 44px;
        margin: 0 auto 16px;
        border-radius: 50%;
        background: var(--green-block);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 950;
    }

    .policy-bottom {
        border-radius: 34px;
        padding: 42px;
        text-align: center;
        background:
            radial-gradient(circle at top left, rgba(145,163,123,.18), transparent 35%),
            var(--surface);
    }

    .policy-bottom p {
        max-width: 690px;
        margin: 0 auto 24px;
    }

    .btn-reserva {
        background: var(--green-block);
        color: #fff !important;
        border: 0;
        border-radius: 18px;
        padding: 14px 24px;
        font-weight: 900;
        box-shadow: 0 16px 35px rgba(75,92,61,.18);
        transition: .2s ease;
    }

    .btn-reserva:hover {
        opacity: .96;
        transform: translateY(-1px);
    }

    @media (max-width: 991px) {
        .policy-hero-card,
        .policy-large-card,
        .policy-side-card,
        .policy-bottom {
            padding: 28px;
        }

        .policy-hero-img img {
            height: 280px;
        }
    }

    @media (max-width: 575px) {
        .policy-page {
            padding-top: 95px;
        }

        .policy-hero-card,
        .policy-card,
        .policy-large-card,
        .policy-side-card,
        .policy-mini-card,
        .policy-bottom {
            border-radius: 24px;
            padding: 24px;
        }

        .policy-hero-img img {
            height: 220px;
        }
    }
</style>
</head>

<body>

<nav class="navbar navbar-expand-lg fixed-top navbar-clean">
    <div class="container container-soft navbar-custom-wrap">
        <a class="navbar-brand" href="index.php">
            <img src="img/rentaoo.png" alt="Rentaoo" class="logo-navbar">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav nav-center mx-auto">

                <li class="nav-item">
                    <a class="nav-link" href="index.php#beneficios">Beneficios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="ComoRegistrarse.php">Regístrate</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php#nosotros">Nosotros</a>
                </li>

            </ul>

            <div class="nav-actions d-flex align-items-center">

                <a href="../app/index.php" class="nav-login-link">
                    Login
                </a>

                <a href="Autos.php" class="btn btn-search-now">
                    Buscar ahora
                </a>

            </div>

        </div>
    </div>
</nav>

<main class="policy-page">

    <section class="policy-hero">

        <div class="container container-soft">

            <div class="policy-hero-card">

                <div class="row align-items-center g-4">

                    <div class="col-lg-6">

                        <span class="policy-eyebrow">
                            Políticas del servicio Rentaoo
                        </span>

                        <h1>
                            Transparencia y seguridad en cada reserva
                        </h1>

                        <p class="lead">
                            Estas políticas permiten mantener una experiencia
                            ordenada, clara y confiable para todos los clientes
                            que utilizan la plataforma Rentaoo.
                        </p>

                        <p class="text-white-50">
                            Nuestro objetivo es brindar un proceso seguro,
                            moderno y profesional tanto para clientes como
                            para arrendadores.
                        </p>

                        <a href="Autos.php" class="btn btn-reserva mt-3">
                            Ver autos disponibles
                        </a>

                    </div>

                    <div class="col-lg-6">

                        <div class="policy-hero-img">

                            <img
                                src="img/Image.png"
                                alt="Políticas Rentaoo"
                                class="img-fluid"
                            >

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <section class="policy-section">

        <div class="container container-soft">

            <div class="policy-title">

                <h2>Condiciones generales</h2>

                <p>
                    Información importante que todo cliente debe considerar
                    antes de realizar una reserva.
                </p>

            </div>

            <div class="row g-4">

                <div class="col-md-6">

                    <div class="policy-card h-100">

                        <div class="policy-icon">
                            01
                        </div>

                        <h3>
                            Disponibilidad de vehículos
                        </h3>

                        <p>
                            Todas las reservas están sujetas a la disponibilidad
                            real del vehículo. Un auto puede encontrarse
                            disponible, en proceso o no disponible según
                            su estado actual.
                        </p>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="policy-card h-100">

                        <div class="policy-icon">
                            02
                        </div>

                        <h3>
                            Validación de reservas
                        </h3>

                        <p>
                            El envío del formulario no garantiza automáticamente
                            la confirmación final del alquiler. Toda solicitud
                            pasa por un proceso de validación.
                        </p>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="policy-card h-100">

                        <div class="policy-icon">
                            03
                        </div>

                        <h3>
                            Información del cliente
                        </h3>

                        <p>
                            El cliente debe proporcionar información verídica,
                            completa y actualizada durante el proceso de reserva
                            para evitar observaciones o rechazos.
                        </p>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="policy-card h-100">

                        <div class="policy-icon">
                            04
                        </div>

                        <h3>
                            Uso responsable
                        </h3>

                        <p>
                            El vehículo debe utilizarse de manera responsable,
                            respetando las condiciones del servicio y conservando
                            el buen estado del auto durante el alquiler.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <section class="policy-section">

        <div class="container container-soft">

            <div class="row g-4 align-items-start">

                <div class="col-lg-7">

                    <div class="policy-large-card">

                        <span class="policy-mini-badge">
                            Reservas y pagos
                        </span>

                        <h2>
                            Políticas de reserva y validación
                        </h2>

                        <ul class="policy-list">

                            <li>
                                Las reservas deben registrarse indicando
                                correctamente las fechas y el tipo de alquiler.
                            </li>

                            <li>
                                Los precios mostrados corresponden a la tarifa
                                configurada por hora o por día de cada vehículo.
                            </li>

                            <li>
                                Rentaoo podrá solicitar validación del proceso
                                de pago antes de continuar la atención.
                            </li>

                            <li>
                                Las reservas en proceso pueden liberarse si no
                                completan el flujo establecido dentro del tiempo permitido.
                            </li>

                            <li>
                                Cualquier observación detectada durante la validación
                                puede generar ajustes o anulación de la solicitud.
                            </li>

                        </ul>

                    </div>

                </div>

                <div class="col-lg-5">

                    <div class="policy-side-card">

                        <span class="policy-mini-badge">
                            Compromiso del cliente
                        </span>

                        <h3>
                            Experiencia transparente
                        </h3>

                        <p>
                            El cliente se compromete a revisar cuidadosamente
                            la información ingresada antes de enviar la solicitud.
                        </p>

                        <p>
                            Además, se recomienda mantener comunicación mediante
                            los canales oficiales ante cualquier duda,
                            modificación o inconveniente relacionado con la reserva.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <section class="policy-section">

        <div class="container container-soft">

            <div class="policy-title">

                <h2>Restricciones y observaciones</h2>

                <p>
                    Estas condiciones ayudan a mantener el orden y la seguridad
                    del servicio.
                </p>

            </div>

            <div class="row g-4">

                <div class="col-md-4">

                    <div class="policy-mini-card h-100">

                        <div class="policy-mini-icon">
                            ✓
                        </div>

                        <h4>
                            Uso adecuado
                        </h4>

                        <p>
                            El vehículo debe utilizarse únicamente para fines
                            permitidos y bajo responsabilidad del cliente.
                        </p>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="policy-mini-card h-100">

                        <div class="policy-mini-icon">
                            ✓
                        </div>

                        <h4>
                            Estado del vehículo
                        </h4>

                        <p>
                            El cliente debe respetar las condiciones de entrega
                            y devolución definidas por la empresa.
                        </p>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="policy-mini-card h-100">

                        <div class="policy-mini-icon">
                            ✓
                        </div>

                        <h4>
                            Cumplimiento
                        </h4>

                        <p>
                            El incumplimiento de las políticas puede afectar
                            futuras reservas dentro de la plataforma.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <section class="policy-section policy-cta">

        <div class="container container-soft">

            <div class="policy-bottom">

                <h2>
                    Revisa nuestras políticas antes de reservar
                </h2>

                <p>
                    Queremos que cada reserva dentro de Rentaoo sea más clara,
                    segura y transparente para todos los usuarios.
                </p>

                <a href="Autos.php" class="btn btn-reserva">
                    Ir a autos
                </a>

            </div>

        </div>

    </section>

</main>

<footer class="footer-clean">

    <div class="container container-soft">

        <div class="footer-grid">

            <div>

                <img src="img/rentaoo.png" alt="Rentaoo" class="footer-logo">

                <p class="footer-text">
                    Plataforma de renta de autos con experiencia moderna,
                    práctica y confiable.
                </p>

            </div>

            <div>

                <h4>Empresa</h4>

                <ul>
                    <li><a href="QuienesSomos.php">Quiénes somos</a></li>
                    <li><a href="ComoReservar.php">Cómo reservar</a></li>
                    <li><a href="PreguntasFrecuentes.php">Preguntas frecuentes</a></li>
                    <li><a href="PoliticasServicio.php">Políticas</a></li>
                </ul>

            </div>

            <div>

                <h4>Servicios</h4>

                <ul>

                    <li><a href="reservas.php">Reservar</a></li>
                    <li><a href="Autos.php">Cotizar</a></li>
                </ul>

            </div>

            <div>

                <h4>Contacto</h4>

                <ul>

                    <li>
                        <a href="mailto:info@rentaoo.com">
                            info@rentaoo.com
                        </a>
                    </li>

                    <li>
                        <a href="tel:+51999999999">
                            +51 999 999 999
                        </a>
                    </li>

                    <li>
                        Pucallpa - Perú
                    </li>

                </ul>

            </div>

        </div>

        <div class="footer-copy">
            <p>© 2026 Rentaoo. Todos los derechos reservados.</p>
        </div>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>