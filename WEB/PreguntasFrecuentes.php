<?php
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Preguntas frecuentes - CarRentbit</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous" />
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <style>
    body {
        background: var(--bg);
        color: var(--text);
    }

    .faq-page {
        padding-top: 115px;
    }

    .faq-hero {
        padding: 45px 0 30px;
    }

    .faq-hero-card {
        background:
            radial-gradient(circle at top right, rgba(145,163,123,.22), transparent 34%),
            var(--surface);

        border: 1px solid var(--line);
        border-radius: 34px;
        padding: 42px;
        box-shadow: var(--shadow);
        overflow: hidden;
    }

    .faq-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border-radius: 999px;

        background: rgba(72,92,56,.12);
        border: 1px solid rgba(72,92,56,.16);

        color: #485c38;
        font-weight: 900;
        font-size: 13px;
        letter-spacing: .3px;
        margin-bottom: 18px;
    }

    .faq-hero-card h1 {
        font-size: clamp(2.2rem, 4vw, 4rem);
        font-weight: 950;
        letter-spacing: -1.3px;
        color: var(--text);
        margin-bottom: 18px;
    }

    .faq-hero-card .lead {
        color: var(--text-soft) !important;
        line-height: 1.8;
        font-size: 1.05rem;
    }

    .faq-hero-card .text-white-50 {
        color: var(--text-soft) !important;
        line-height: 1.7;
    }

    .faq-hero-img {
        border-radius: 28px;
        overflow: hidden;
        border: 1px solid var(--line);
        box-shadow: 0 18px 45px rgba(15,23,42,.08);
    }

    .faq-hero-img img {
        width: 100%;
        height: 360px;
        object-fit: cover;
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
        transform: translateY(-1px);
        opacity: .96;
    }

    .faq-section {
        padding: 70px 0;
    }

    .faq-title {
        text-align: center;
        max-width: 700px;
        margin: 0 auto 42px;
    }

    .faq-title h2 {
        color: var(--text);
        font-weight: 950;
        letter-spacing: -.6px;
        margin-bottom: 12px;
    }

    .faq-title p {
        color: var(--text-soft);
        margin: 0;
        line-height: 1.7;
    }

    .accordion {
        max-width: 950px;
        margin: 0 auto;
    }

    .accordion-item {
        background: transparent !important;
        border: 0 !important;
        margin-bottom: 16px;
    }

    .accordion-button {
        background:
            linear-gradient(
                135deg,
                rgba(145,163,123,.08),
                rgba(145,163,123,.03)
            ),
            var(--surface) !important;

        color: var(--text) !important;
        border: 1px solid var(--line) !important;
        border-radius: 24px !important;
        padding: 22px 24px !important;

        font-weight: 850;
        font-size: 1rem;

        box-shadow: 0 12px 30px rgba(15,23,42,.05);
    }

    .accordion-button:not(.collapsed) {
        background:
            linear-gradient(
                135deg,
                rgba(72,92,56,.13),
                rgba(72,92,56,.04)
            ),
            var(--surface) !important;

        color: #485c38 !important;
        box-shadow: 0 16px 38px rgba(15,23,42,.08);
    }

    .accordion-button:focus {
        box-shadow: 0 0 0 .2rem rgba(145,163,123,.14) !important;
        border-color: rgba(72,92,56,.16) !important;
    }

    .accordion-button::after {
        filter: grayscale(100%);
        opacity: .7;
    }

    .accordion-collapse {
        border: 0 !important;
    }

    .accordion-body {
        background: var(--surface-soft);
        border: 1px solid var(--line);
        border-top: 0;
        border-radius: 0 0 24px 24px;

        color: var(--text-soft);
        line-height: 1.8;

        padding: 24px;
        margin-top: -10px;
    }

    .faq-cta {
        margin-top: 20px;
    }

    .faq-bottom {
        background:
            radial-gradient(circle at top left, rgba(145,163,123,.18), transparent 35%),
            var(--surface);

        border: 1px solid var(--line);
        border-radius: 34px;

        padding: 42px;
        box-shadow: var(--shadow);

        text-align: center;
    }

    .faq-bottom h2 {
        color: var(--text);
        font-weight: 950;
        margin-bottom: 14px;
    }

    .faq-bottom p {
        color: var(--text-soft);
        line-height: 1.7;
        max-width: 650px;
        margin: 0 auto 24px;
    }

    @media (max-width: 991px) {

        .faq-hero-card {
            padding: 30px;
        }

        .faq-hero-img img {
            height: 280px;
        }
    }

    @media (max-width: 575px) {

        .faq-page {
            padding-top: 95px;
        }

        .faq-hero-card,
        .faq-bottom {
            border-radius: 24px;
            padding: 24px;
        }

        .accordion-button {
            padding: 18px !important;
            font-size: .95rem;
        }

        .accordion-body {
            padding: 18px;
        }

        .faq-hero-img img {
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

<main class="faq-page">

    <section class="faq-hero">
        <div class="container container-soft">

            <div class="faq-hero-card">
                <div class="row align-items-center g-4">

                    <div class="col-lg-6">

                        <span class="faq-eyebrow">
                            Preguntas frecuentes Rentaoo
                        </span>

                        <h1>
                            Resolvemos tus dudas antes de reservar
                        </h1>

                        <p class="lead">
                            Aquí encontrarás respuestas rápidas sobre reservas,
                            disponibilidad, pagos, estados de vehículos y el
                            proceso de alquiler dentro de Rentaoo.
                        </p>

                        <p class="text-white-50">
                            Nuestro objetivo es ofrecer una experiencia clara,
                            moderna y confiable para que puedas reservar con
                            tranquilidad y sin complicaciones.
                        </p>

                        <a href="Autos.php" class="btn btn-reserva mt-3">
                            Ver autos disponibles
                        </a>

                    </div>

                    <div class="col-lg-6">

                        <div class="faq-hero-img">
                            <img
                                src="img/Image.png"
                                alt="Preguntas frecuentes Rentaoo"
                                class="img-fluid"
                            >
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </section>

    <section class="faq-section">

        <div class="container container-soft">

            <div class="faq-title">
                <h2>Dudas más comunes</h2>

                <p>
                    Resolvemos las consultas principales de nuestros clientes
                    antes de realizar una reserva.
                </p>
            </div>

            <div class="accordion" id="faqAccordion">

                <div class="accordion-item">
                    <h2 class="accordion-header" id="faq1">
                        <button
                            class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#collapse1">

                            ¿Cómo puedo reservar un auto?

                        </button>
                    </h2>

                    <div
                        id="collapse1"
                        class="accordion-collapse collapse"
                        data-bs-parent="#faqAccordion">

                        <div class="accordion-body">
                            Puedes ingresar a la sección de autos,
                            elegir el vehículo que prefieras y completar
                            el formulario de reserva con tus datos,
                            fechas y tipo de alquiler.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="faq2">
                        <button
                            class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#collapse2">

                            ¿Puedo alquilar por horas y por días?

                        </button>
                    </h2>

                    <div
                        id="collapse2"
                        class="accordion-collapse collapse"
                        data-bs-parent="#faqAccordion">

                        <div class="accordion-body">
                            Sí. Rentaoo permite alquiler por horas
                            y también por días dependiendo del vehículo
                            y disponibilidad.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="faq3">
                        <button
                            class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#collapse3">

                            ¿Cómo sé si un auto está disponible?

                        </button>
                    </h2>

                    <div
                        id="collapse3"
                        class="accordion-collapse collapse"
                        data-bs-parent="#faqAccordion">

                        <div class="accordion-body">
                            El sistema muestra el estado del vehículo
                            y además bloquea automáticamente fechas
                            que ya tienen reservas en proceso o aprobadas.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="faq4">
                        <button
                            class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#collapse4">

                            ¿Cuándo se confirma mi reserva?

                        </button>
                    </h2>

                    <div
                        id="collapse4"
                        class="accordion-collapse collapse"
                        data-bs-parent="#faqAccordion">

                        <div class="accordion-body">
                            La solicitud se revisa primero y luego
                            se valida la disponibilidad del vehículo.
                            Después recibirás confirmación por WhatsApp.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="faq5">
                        <button
                            class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#collapse5">

                            ¿Qué métodos de pago manejan?

                        </button>
                    </h2>

                    <div
                        id="collapse5"
                        class="accordion-collapse collapse"
                        data-bs-parent="#faqAccordion">

                        <div class="accordion-body">
                            Rentaoo puede trabajar con pagos mediante
                            transferencia, tarjetas y otros métodos
                            habilitados dentro del sistema.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="faq6">
                        <button
                            class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#collapse6">

                            ¿Puedo ver el precio antes de reservar?

                        </button>
                    </h2>

                    <div
                        id="collapse6"
                        class="accordion-collapse collapse"
                        data-bs-parent="#faqAccordion">

                        <div class="accordion-body">
                            Sí. Cada auto muestra su precio por día
                            y por hora antes de iniciar la solicitud
                            de reserva.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="faq7">
                        <button
                            class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#collapse7">

                            ¿Qué significa que un auto esté en proceso?

                        </button>
                    </h2>

                    <div
                        id="collapse7"
                        class="accordion-collapse collapse"
                        data-bs-parent="#faqAccordion">

                        <div class="accordion-body">
                            Significa que otro cliente inició una solicitud
                            sobre ese vehículo. Si la reserva no continúa,
                            el auto volverá a estar disponible.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="faq8">
                        <button
                            class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#collapse8">

                            ¿Puedo resolver dudas antes de reservar?

                        </button>
                    </h2>

                    <div
                        id="collapse8"
                        class="accordion-collapse collapse"
                        data-bs-parent="#faqAccordion">

                        <div class="accordion-body">
                            Sí. Puedes comunicarte mediante WhatsApp
                            o nuestros canales oficiales antes de realizar
                            una reserva.
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </section>

    <section class="faq-section faq-cta">

        <div class="container container-soft">

            <div class="faq-bottom">

                <h2>¿Listo para encontrar tu próximo auto?</h2>

                <p>
                    Explora la flota disponible y realiza tu reserva
                    desde una experiencia moderna, visual y rápida.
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

                    <li>Pucallpa - Perú</li>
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