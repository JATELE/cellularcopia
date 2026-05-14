<?php
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cómo reservar - Rentaoo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            background: var(--bg);
            color: var(--text);
        }

        .reservar-page {
            padding-top: 120px;
        }

        .reservar-hero {
            padding: 70px 0 45px;
        }

        .hero-card-reserva {
            background:
                radial-gradient(circle at top right, rgba(145, 163, 123, .22), transparent 34%),
                var(--surface);
            border: 1px solid var(--line);
            border-radius: 34px;
            box-shadow: var(--shadow);
            padding: 42px;
            overflow: hidden;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
                background: var(--green-block);
    color: #fff;
            font-weight: 800;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .hero-card-reserva h1 {
            font-size: clamp(2.1rem, 4vw, 4rem);
            font-weight: 900;
            letter-spacing: -1.5px;
            margin-bottom: 18px;
            color: var(--text);
        }

        .hero-card-reserva p {
            color: var(--text-soft);
            line-height: 1.8;
            font-size: 1.05rem;
            max-width: 620px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 26px;
        }

        .btn-reserva-primary {
            border: 0;
            border-radius: 15px;
            padding: 13px 22px;
            font-weight: 800;
            background: var(--green-block);
            color: #fff;
            text-decoration: none;
            box-shadow: 0 14px 30px rgba(75, 92, 61, .18);
        }

        .btn-reserva-primary:hover {
            color: #fff;
            transform: translateY(-1px);
            opacity: .95;
        }

        .btn-reserva-secondary {
            border: 1px solid var(--line);
            border-radius: 15px;
            padding: 13px 22px;
            font-weight: 800;
            background: var(--surface-soft);
            color: var(--text);
            text-decoration: none;
        }

        .btn-reserva-secondary:hover {
            color: var(--text);
            background: var(--surface);
        }

        .hero-visual-card {
            background: var(--surface-soft);
            border: 1px solid var(--line);
            border-radius: 30px;
            padding: 18px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, .07);
        }

        .hero-visual-card img {
            width: 100%;
            height: 360px;
            object-fit: cover;
            border-radius: 24px;
        }

        .mini-status {
            margin-top: 16px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .mini-status div {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 14px;
            text-align: center;
        }

        .mini-status strong {
            display: block;
            font-size: 1.1rem;
            color: var(--text);
        }

        .mini-status span {
            color: var(--text-soft);
            font-size: .82rem;
        }

        .section-soft {
            padding: 45px 0;
        }

        .section-title {
            text-align: center;
            max-width: 760px;
            margin: 0 auto 34px;
        }

        .section-title .tag {
            display: inline-block;
                background: var(--green-block);
    color: #fff;
            border-radius: 999px;
            padding: 7px 13px;
            font-weight: 800;
            font-size: 13px;
            margin-bottom: 14px;
        }

        .section-title h2 {
            font-weight: 900;
            letter-spacing: -.7px;
            color: var(--text);
            margin-bottom: 12px;
        }

        .section-title p {
            color: var(--text-soft);
            line-height: 1.7;
            margin: 0;
        }

        .step-card {
            height: 100%;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 26px;
            padding: 28px;
            box-shadow: 0 18px 42px rgba(15, 23, 42, .055);
            transition: .25s ease;
            position: relative;
            overflow: hidden;
        }

        .step-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow);
        }

        .step-number {
            width: 48px;
            height: 48px;
            border-radius: 17px;
                background: var(--green-block);
    color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            margin-bottom: 20px;
        }

        .step-card h3 {
            font-size: 1.18rem;
            font-weight: 900;
            color: var(--text);
            margin-bottom: 12px;
        }

        .step-card p {
            color: var(--text-soft);
            line-height: 1.75;
            margin: 0;
        }

        .info-panel {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 30px;
            padding: 34px;
            box-shadow: var(--shadow);
            height: 100%;
        }

        .info-panel h2,
        .info-panel h3 {
            color: var(--text);
            font-weight: 900;
            letter-spacing: -.5px;
        }

        .info-panel p {
            color: var(--text-soft);
            line-height: 1.8;
        }

        .check-list {
            list-style: none;
            padding: 0;
            margin: 22px 0 0;
        }

        .check-list li {
            display: flex;
            gap: 12px;
            color: var(--text-soft);
            margin-bottom: 14px;
            line-height: 1.55;
        }

        .check-list li::before {
            content: "✓";
            flex: 0 0 26px;
            height: 26px;
            border-radius: 50%;
                background: var(--green-block);
    color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
        }

        .recommend-card {
            height: 100%;
            background:
                linear-gradient(135deg, rgba(145, 163, 123, .16), transparent),
                var(--surface-soft);
            border: 1px solid var(--line);
            border-radius: 30px;
            padding: 34px;
        }

        .recommend-item {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 22px;
            padding: 18px;
            margin-top: 14px;
        }

        .recommend-item strong {
            color: var(--text);
            display: block;
            margin-bottom: 6px;
        }

        .recommend-item span {
            color: var(--text-soft);
            line-height: 1.6;
            display: block;
        }

        .cta-reserva {
            margin: 35px 0 70px;
            background:
                radial-gradient(circle at top left, rgba(145, 163, 123, .24), transparent 36%),
                var(--surface);
            border: 1px solid var(--line);
            border-radius: 34px;
            padding: 42px;
            box-shadow: var(--shadow);
            text-align: center;
        }

        .cta-reserva h2 {
            font-weight: 900;
            color: var(--text);
            margin-bottom: 12px;
        }

        .cta-reserva p {
            color: var(--text-soft);
            max-width: 680px;
            margin: 0 auto 24px;
            line-height: 1.7;
        }

        @media (max-width: 991px) {
            .hero-card-reserva {
                padding: 30px;
            }

            .hero-visual-card img {
                height: 280px;
            }
        }

        @media (max-width: 575px) {
            .reservar-page {
                padding-top: 95px;
            }

            .reservar-hero {
                padding-top: 35px;
            }

            .hero-card-reserva,
            .info-panel,
            .recommend-card,
            .cta-reserva {
                border-radius: 24px;
                padding: 24px;
            }

            .mini-status {
                grid-template-columns: 1fr;
            }

            .hero-actions a {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg fixed-top navbar-clean">
    <div class="container container-soft navbar-custom-wrap">
        <a class="navbar-brand" href="index.php">
            <img src="img/rentaoo.png" alt="CarRentbit" class="logo-navbar">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav nav-center mx-auto">
                <li class="nav-item"><a class="nav-link" href="index.php#beneficios">Beneficios</a></li>
                
                <li class="nav-item"><a class="nav-link" href="ComoRegistrarse.php">Regístrate</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#nosotros">Nosotros</a></li>
            </ul>

            <div class="nav-actions d-flex align-items-center">
                <a href="../app/index.php" class="nav-login-link">Login</a>
                <a href="Autos.php" class="btn btn-search-now">Buscar ahora</a>
            </div>
        </div>
    </div>
</nav>

<main class="reservar-page">

    <section class="reservar-hero">
        <div class="container container-soft">
            <div class="hero-card-reserva">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <span class="eyebrow">Reserva simple y segura</span>

                        <h1>Cómo reservar tu auto en Rentaoo</h1>

                        <p>
                            En Rentaoo puedes elegir un vehículo, revisar sus datos principales y enviar tu solicitud
                            de reserva de forma clara, rápida y ordenada. El proceso está pensado para que encuentres
                            una opción disponible según tu ciudad, tienda o arrendador.
                        </p>

                        <div class="hero-actions">
                            <a href="Autos.php" class="btn-reserva-primary">Ver autos disponibles</a>
                            <a href="reservas.php" class="btn-reserva-secondary">Iniciar reserva</a>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="hero-visual-card">
                            <img src="img/Image.png" alt="Reserva de autos en Rentaoo">

                            <div class="mini-status">
                                <div>
                                    <strong>01</strong>
                                    <span>Elige</span>
                                </div>
                                <div>
                                    <strong>02</strong>
                                    <span>Solicita</span>
                                </div>
                                <div>
                                    <strong>03</strong>
                                    <span>Confirma</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-soft">
        <div class="container container-soft">
            <div class="section-title">
                <span class="tag">Proceso de reserva</span>
                <h2>Reserva en 5 pasos</h2>
                <p>
                    Sigue este proceso para alquilar tu auto de una forma más sencilla, sin confusiones
                    y con la información principal siempre visible.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <h3>Explora la flota</h3>
                        <p>
                            Ingresa a la sección de autos y revisa los vehículos disponibles,
                            sus precios por día u hora, características, ubicación y estado.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <h3>Elige tu vehículo</h3>
                        <p>
                            Selecciona el auto que mejor se adapte a tu necesidad, ya sea para trabajo,
                            viaje, uso personal, trámites o movilidad dentro de la ciudad.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <h3>Completa tus datos</h3>
                        <p>
                            Registra la información solicitada, el rango de fechas, el tipo de alquiler
                            y los datos de contacto para validar correctamente tu solicitud.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-6">
                    <div class="step-card">
                        <div class="step-number">4</div>
                        <h3>Espera la validación</h3>
                        <p>
                            Una vez enviada la solicitud, se revisa la disponibilidad del vehículo
                            y se confirma si la reserva puede continuar con el proceso.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-6">
                    <div class="step-card">
                        <div class="step-number">5</div>
                        <h3>Confirma y disfruta</h3>
                        <p>
                            Luego de la aprobación, podrás coordinar el pago, entrega del vehículo
                            y los detalles finales para usar tu auto reservado.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-soft">
        <div class="container container-soft">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-6">
                    <div class="info-panel">
                        <h2>Información importante antes de reservar</h2>
                        <p>
                            Para evitar errores en tu solicitud, revisa bien las fechas, el horario,
                            los datos del vehículo y tus datos de contacto antes de enviar la reserva.
                        </p>

                        <ul class="check-list">
                            <li>Verifica correctamente la fecha y hora de inicio y fin.</li>
                            <li>Revisa el precio por hora o por día antes de continuar.</li>
                            <li>Asegúrate de colocar un número de WhatsApp activo.</li>
                            <li>Confirma que el vehículo se ajuste a tu necesidad.</li>
                            <li>Mantente atento al estado de tu solicitud de reserva.</li>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="recommend-card">
                        <h3>Recomendaciones para una mejor experiencia</h3>
                        <p>
                            Reservar con anticipación ayuda a encontrar mejores opciones y evitar cruces
                            de disponibilidad, especialmente en fechas de alta demanda.
                        </p>

                        <div class="recommend-item">
                            <strong>Reserva con tiempo</strong>
                            <span>
                                Si ya tienes una fecha definida, envía tu solicitud lo antes posible para asegurar disponibilidad.
                            </span>
                        </div>

                        <div class="recommend-item">
                            <strong>Revisa los detalles del auto</strong>
                            <span>
                                Considera el tipo de vehículo, cantidad de pasajeros, transmisión, precio y ubicación.
                            </span>
                        </div>

                        <div class="recommend-item">
                            <strong>Coordina por canales oficiales</strong>
                            <span>
                                Usa los datos de contacto de Rentaoo para resolver dudas sobre pagos, entrega o condiciones.
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-soft">
        <div class="container container-soft">
            <div class="cta-reserva">
                <span class="eyebrow">¿Listo para empezar?</span>
                <h2>Encuentra tu próximo auto en Rentaoo</h2>
                <p>
                    Revisa la flota disponible, compara opciones y envía tu solicitud de reserva
                    desde una experiencia moderna, clara y pensada para usuarios reales.
                </p>

                <div class="hero-actions justify-content-center">
                    <a href="Autos.php" class="btn-reserva-primary">Ver flota</a>
                    <a href="reservas.php" class="btn-reserva-secondary">Reservar ahora</a>
                </div>
            </div>
        </div>
    </section>

</main>

<footer class="footer-clean">
    <div class="container container-soft">
        <div class="footer-grid">
            <div>
                <img src="img/rentaoo.png" alt="CarRentbit" class="footer-logo">
                <p class="footer-text">
                    Plataforma de renta de autos con experiencia moderna, pr&aacute;ctica y confiable.
                </p>
            </div>

            <div>
                <h4>Empresa</h4>
                <ul>
                    <li><a href="QuienesSomos.php">Qui&eacute;nes somos</a></li>
                    <li><a href="ComoReservar.php">C&oacute;mo reservar</a></li>
                    <li><a href="PreguntasFrecuentes.php">Preguntas frecuentes</a></li>
                    <li><a href="PoliticasServicio.php">Pol&iacute;ticas</a></li>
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
                    <li><a href="mailto:info@carrentbit.com">info@carrentbit.com</a></li>
                    <li><a href="tel:+51999999999">+51 999 999 999</a></li>
                    <li>Pucallpa - Per&uacute;</li>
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