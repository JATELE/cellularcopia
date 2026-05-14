<?php
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quiénes somos - CarRentbit</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous" />
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
  <style>
.qs-page {
  background: var(--bg);
}

.qs-hero {
  padding: 80px 0 40px;
}

.qs-hero-card {
  background: var(--green-block);
  border-radius: 34px;
  padding: 56px;
  box-shadow: var(--shadow);
}

.qs-label {
  font-size: 12px;
  font-weight: 800;
  letter-spacing: .12em;
  text-transform: uppercase;
  color: #46512f;
  margin-bottom: 12px;
}

.qs-title {
  font-family: 'DM Serif Display', serif;
  font-size: clamp(3rem, 6vw, 5.5rem);
  line-height: .95;
  color: var(--text);
  max-width: 760px;
  margin-bottom: 20px;
}

.qs-desc {
  color: #3f4634;
  max-width: 680px;
  line-height: 1.8;
  font-size: 1rem;
}

.qs-actions {
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
  margin-top: 28px;
}

.qs-section {
  padding: 44px 0;
}

.qs-grid-2 {
  display: grid;
  grid-template-columns: 1.05fr .95fr;
  gap: 24px;
  align-items: stretch;
}

.qs-card {
  background: var(--surface);
  border: 1px solid var(--line);
  border-radius: 28px;
  padding: 34px;
  box-shadow: var(--shadow);
  height: 100%;
}

.qs-card.soft {
  background: var(--surface-soft);
}

.qs-card h2,
.qs-section-title {
  font-family: 'DM Serif Display', serif;
  color: var(--text);
  font-size: clamp(2rem, 3.5vw, 3.2rem);
  line-height: 1;
  margin-bottom: 16px;
}

.qs-card p {
  color: var(--text-soft);
  line-height: 1.85;
  margin-bottom: 12px;
}

.qs-list {
  list-style: none;
  padding: 0;
  margin: 0;
  display: grid;
  gap: 12px;
}

.qs-list li {
  background: var(--surface);
  border: 1px solid var(--line);
  border-radius: 18px;
  padding: 14px 16px;
  font-weight: 700;
  color: var(--text);
}

.qs-section-head {
  text-align: center;
  max-width: 720px;
  margin: 0 auto 28px;
}

.qs-section-head h2 {
  font-family: 'DM Serif Display', serif;
  font-size: clamp(2.4rem, 4vw, 3.8rem);
  color: var(--text);
  margin-bottom: 10px;
}

.qs-section-head p {
  color: var(--text-soft);
  line-height: 1.8;
}

.qs-grid-3 {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 18px;
}

.qs-mini {
  background: var(--surface);
  border: 1px solid var(--line);
  border-radius: 26px;
  padding: 28px;
  box-shadow: var(--shadow);
  min-height: 210px;
}

.qs-mini span {
  display: inline-flex;
  width: 38px;
  height: 38px;
  border-radius: 14px;
  background: var(--surface-soft);
  align-items: center;
  justify-content: center;
  font-weight: 900;
  color: var(--green-soft-dark);
  margin-bottom: 18px;
}

.qs-mini h3 {
  font-size: 1.05rem;
  font-weight: 900;
  color: var(--text);
  margin-bottom: 10px;
}

.qs-mini p {
  color: var(--text-soft);
  line-height: 1.75;
  margin: 0;
}

.qs-cta {
  background: #171717;
  color: #fff;
  border-radius: 34px;
  padding: 52px 34px;
  text-align: center;
  box-shadow: var(--shadow);
}

.qs-cta h2 {
  font-family: 'DM Serif Display', serif;
  font-size: clamp(2.4rem, 4vw, 3.8rem);
  margin-bottom: 12px;
}

.qs-cta p {
  color: #cfcfcf;
  max-width: 620px;
  margin: 0 auto 24px;
  line-height: 1.8;
}

.qs-cta .btn-soft-green {
  background: var(--green-block);
  border-color: var(--green-block);
}

@media (max-width: 991px) {
  .qs-hero-card {
    padding: 34px;
  }

  .qs-grid-2,
  .qs-grid-3 {
    grid-template-columns: 1fr;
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
                <li class="nav-item"><a class="nav-link active" href="ComoRegistrarse.php">Regístrate</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#nosotros">Nosotros</a></li>
            </ul>

            <div class="nav-actions d-flex align-items-center">
                <a href="../app/index.php" class="nav-login-link">Login</a>
                <a href="Autos.php" class="btn btn-search-now">Buscar ahora</a>
            </div>
        </div>
    </div>
</nav>

  <!-- ESPACIO POR NAVBAR FIJO -->
  <div style="height: 90px;"></div>

<main class="qs-page">

  <section class="qs-hero">
    <div class="container container-soft">
      <div class="qs-hero-card">
        <div class="qs-label">Rentaoo</div>

        <h1 class="qs-title">
          Movilidad simple para alquilar autos sin complicaciones
        </h1>

        <p class="qs-desc">
          Somos una plataforma moderna de renta de autos que conecta clientes con vehículos disponibles
          por horas o días, con una experiencia clara, rápida y confiable.
        </p>

        <div class="qs-actions">
          <a href="Autos.php" class="btn-soft-dark">Ver autos disponibles</a>
          <a href="ComoReservar.php" class="btn-soft-light">Cómo reservar</a>
        </div>
      </div>
    </div>
  </section>

  <section class="qs-section">
    <div class="container container-soft">
      <div class="qs-grid-2">
        <div class="qs-card">
          <h2>Nuestra historia</h2>
          <p>
            Rentaoo nace con el objetivo de ofrecer una alternativa práctica para quienes necesitan
            movilidad inmediata, sin procesos largos ni información confusa.
          </p>
          <p>
            Diseñamos una experiencia directa y flexible para que alquilar un auto sea más sencillo,
            tanto para clientes como para arrendadores.
          </p>
        </div>

        <div class="qs-card soft">
          <h2>¿Qué nos diferencia?</h2>
          <ul class="qs-list">
            <li>Reservas rápidas y simples.</li>
            <li>Autos disponibles por horas o días.</li>
            <li>Información clara antes de reservar.</li>
            <li>Atención enfocada en confianza.</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section class="qs-section">
    <div class="container container-soft">
      <div class="qs-section-head">
        <h2>Lo que guía a Rentaoo</h2>
        <p>
          Trabajamos para que cada reserva sea más clara, rápida y segura.
        </p>
      </div>

      <div class="qs-grid-3">
        <div class="qs-mini">
          <span>01</span>
          <h3>Misión</h3>
          <p>
            Brindar un servicio eficiente y seguro, facilitando la movilidad de nuestros clientes.
          </p>
        </div>

        <div class="qs-mini">
          <span>02</span>
          <h3>Visión</h3>
          <p>
            Ser una plataforma referente en alquiler de autos por confianza e innovación.
          </p>
        </div>

        <div class="qs-mini">
          <span>03</span>
          <h3>Valores</h3>
          <p>
            Transparencia, responsabilidad, seguridad y mejora continua.
          </p>
        </div>
      </div>
    </div>
  </section>

  <section class="qs-section">
    <div class="container container-soft">
      <div class="qs-section-head">
        <h2>¿Por qué elegir Rentaoo?</h2>
        <p>
          Porque tu tiempo y tranquilidad importan desde el primer contacto.
        </p>
      </div>

      <div class="qs-grid-3">
        <div class="qs-mini">
          <span>04</span>
          <h3>Flexibilidad</h3>
          <p>Alquila por horas o días según tu necesidad real.</p>
        </div>

        <div class="qs-mini">
          <span>05</span>
          <h3>Rapidez</h3>
          <p>Solicita reservas sin procesos largos ni complicados.</p>
        </div>

        <div class="qs-mini">
          <span>06</span>
          <h3>Atención</h3>
          <p>Acompañamiento antes, durante y después del alquiler.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="qs-section">
    <div class="container container-soft">
      <div class="qs-cta">
        <h2>Tu próximo viaje empieza aquí</h2>
        <p>
          Explora autos disponibles en Rentaoo y encuentra el vehículo ideal para tu próxima salida,
          compromiso o jornada de trabajo.
        </p>
        <a href="Autos.php" class="btn-soft-green">Explorar autos</a>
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

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq"
    crossorigin="anonymous"></script>
  <script src="animate/animaciones.js"></script>
</body>

</html>