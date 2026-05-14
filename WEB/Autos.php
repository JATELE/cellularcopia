<?php
if (isset($_COOKIE["RENTAOO_CLIENTE"])) {
    session_name("RENTAOO_CLIENTE");
} elseif (isset($_COOKIE["RENTAOO_ARRENDADOR"])) {
    session_name("RENTAOO_ARRENDADOR");
}

session_start();

$cliente_logeado = $_SESSION["cliente_web"] ?? null;
$arrendador_logeado = $_SESSION["arrendador_web"] ?? null;

$usuario_logeado = !empty($cliente_logeado) || !empty($arrendador_logeado);

$cliente_id = $cliente_logeado["id_cliente"] ?? "";
$cliente_nombre = $cliente_logeado["nombres"] ?? "";
$cliente_email = $cliente_logeado["email"] ?? "";
$cliente_whatsapp = $cliente_logeado["numero_whatsapp"] ?? "";
$cliente_dni = $cliente_logeado["dni"] ?? "";

require_once(__DIR__ . "/../app/models/conexion.php");

$cn = new Conexion();
$cn->conectar();
$db = $cn->getConexion();

if (!$db) {
    die("Error de conexión a la base de datos.");
}

function h($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

$BASE_IMG = "../uploads/productos/";
$NO_IMG = "img/no-car.webp";

/* =========================
   FILTROS
========================= */
$ciudades = [];
$resCiudades = $db->query("
    SELECT DISTINCT ciudad FROM (
        SELECT ciudad FROM tienda 
        WHERE ciudad IS NOT NULL AND ciudad <> ''

        UNION

        SELECT ciudad FROM arrendador
        WHERE ciudad IS NOT NULL AND ciudad <> ''
    ) ciudades
    ORDER BY ciudad ASC
");
if ($resCiudades) {
    while ($row = $resCiudades->fetch_assoc()) {
        $ciudades[] = $row['ciudad'];
    }
}

$tiendas = [];
$resTiendas = $db->query("SELECT id_tienda, nombre_tienda, ciudad FROM tienda ORDER BY ciudad ASC, nombre_tienda ASC");
if ($resTiendas) {
    while ($row = $resTiendas->fetch_assoc()) {
        $tiendas[] = $row;
    }
}

$categorias = [];
$resCategorias = $db->query("SELECT DISTINCT categoria FROM producto WHERE categoria IS NOT NULL AND categoria <> '' ORDER BY categoria ASC");
if ($resCategorias) {
    while ($row = $resCategorias->fetch_assoc()) {
        $categorias[] = $row['categoria'];
    }
}

$pasajerosList = [];
$resPasajeros = $db->query("SELECT DISTINCT pasajeros FROM producto WHERE pasajeros IS NOT NULL ORDER BY pasajeros ASC");
if ($resPasajeros) {
    while ($row = $resPasajeros->fetch_assoc()) {
        $pasajerosList[] = $row['pasajeros'];
    }
}

$transmisiones = [];
$resTrans = $db->query("SELECT DISTINCT transmision FROM producto WHERE transmision IS NOT NULL AND transmision <> '' ORDER BY transmision ASC");
if ($resTrans) {
    while ($row = $resTrans->fetch_assoc()) {
        $transmisiones[] = $row['transmision'];
    }
}

/* =========================
   AUTOS
========================= */
$resAutos = $db->query("
    SELECT 
        p.id_producto,
        p.id_tienda,
        p.id_arrendador,
        p.nombre_producto,
        p.modelo,
        p.anio,
        p.marca,
        p.categoria,
        p.pasajeros,
        p.transmision,
        p.color,
        p.placa,
        p.imagen,
        p.precio_dia,
        p.precio_hora,
        p.estado,

        t.nombre_tienda,

        a.nombres AS arrendador_nombres,
        a.apellidos AS arrendador_apellidos,

        -- CIUDAD CORRECTA
        CASE 
            WHEN p.id_arrendador IS NOT NULL THEN a.ciudad
            ELSE t.ciudad
        END AS ciudad,

        -- NOMBRE DEL PUBLICADOR
        CASE 
            WHEN p.id_arrendador IS NOT NULL 
            THEN CONCAT(a.nombres, ' ', a.apellidos)
            ELSE t.nombre_tienda
        END AS nombre_publicador,

        -- TIPO (ESTO TE FALTABA)
        CASE 
            WHEN p.id_arrendador IS NOT NULL THEN 'ARRENDADOR'
            ELSE 'TIENDA'
        END AS tipo_publicador

    FROM producto p
    LEFT JOIN tienda t ON t.id_tienda = p.id_tienda
    LEFT JOIN arrendador a ON a.id_arrendador = p.id_arrendador
    WHERE p.estado = 'DISPONIBLE'
    ORDER BY p.id_producto DESC
");
$autos = [];
if ($resAutos) {
    while ($row = $resAutos->fetch_assoc()) {
        $row['imagen_url'] = !empty($row['imagen']) ? $BASE_IMG . $row['imagen'] : $NO_IMG;
        $autos[] = $row;
    }
}

/* =========================
   FECHAS BLOQUEADAS
========================= */
$sqlBloqueadas = "SELECT id_producto, DATE(fecha_inicio) AS inicio, DATE(fecha_fin) AS fin
                  FROM reserva
                  WHERE estado_reserva IN ('PROCESO','APROBADA')";
$resBloqueadas = $db->query($sqlBloqueadas);

$bloqueadasPorProducto = [];

if ($resBloqueadas) {
    while ($row = $resBloqueadas->fetch_assoc()) {
        $pid = (int)$row['id_producto'];
        $inicio = strtotime($row['inicio']);
        $fin = strtotime($row['fin']);

        if (!isset($bloqueadasPorProducto[$pid])) {
            $bloqueadasPorProducto[$pid] = [];
        }

        while ($inicio <= $fin) {
            $bloqueadasPorProducto[$pid][] = date("Y-m-d", $inicio);
            $inicio = strtotime("+1 day", $inicio);
        }
    }
}

foreach ($bloqueadasPorProducto as $pid => $fechas) {
    $bloqueadasPorProducto[$pid] = array_values(array_unique($fechas));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autos disponibles - Rentaoo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=2">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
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

                <?php if (!$usuario_logeado): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Beneficios</a>
                    </li>
                <?php endif; ?>

                <?php if (!$arrendador_logeado): ?>
    <li class="nav-item">
        
    </li>
<?php endif; ?>

                <?php if ($cliente_logeado): ?>

                    <li class="nav-item">
                        <a class="nav-link" href="LoginUsuario.php">Mi panel</a>
                    </li>

                <?php elseif ($arrendador_logeado): ?>

                    <li class="nav-item">
                        <a class="nav-link" href="LoginArrendador.php">Panel arrendador</a>
                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a class="nav-link" href="ComoRegistrarse.php">Regístrate</a>
                    </li>

                <?php endif; ?>

                <?php if (!$usuario_logeado): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="QuienesSomos.php">Nosotros</a>
                    </li>
                <?php endif; ?>

            </ul>

            <div class="nav-actions d-flex align-items-center" style="gap:10px; flex-wrap:wrap;">

                <?php if ($cliente_logeado): ?>

                    <span class="nav-login-link" style="cursor:default;">
                        Hola, <?= h($cliente_nombre) ?>
                    </span>

                    <a href="../app/controllers/cerrar_sesion_cliente.php" class="nav-login-link">
                        Salir
                    </a>

                <?php elseif ($arrendador_logeado): ?>

                    <span class="nav-login-link" style="cursor:default;">
                        Hola, <?= h($arrendador_logeado["nombres"] ?? "") ?>
                    </span>

                    <a href="../app/controllers/cerrar_sesion_arrendador.php" class="nav-login-link">
                        Salir
                    </a>

                <?php else: ?>

                    <a href="../app/index.php" class="nav-login-link">
                        Login
                    </a>

                <?php endif; ?>

                <?php if (!$arrendador_logeado): ?>
    <a href="Autos.php" class="btn btn-search-now">
        Buscar ahora
    </a>
<?php endif; ?>

            </div>
        </div>
    </div>
</nav>

<main class="autos-shell">
    <section class="autos-hero-large">
        <div class="container container-soft">
            <div class="autos-hero-overlay">
                <h1 class="autos-hero-title">Buscar Vehículo</h1>
                <p class="autos-hero-sub">
                    Encuentra el auto ideal para tu próximo viaje, trabajo o necesidad personal.
                </p>

                <div class="autos-quick-search">
                    <div class="autos-quick-grid">
                        <select id="quickCiudad" class="autos-input-pill">
    <option value="">Todas las ciudades</option>
    <?php foreach ($ciudades as $c): ?>
        <option value="<?= h($c) ?>"><?= h($c) ?></option>
    <?php endforeach; ?>
</select>
                        <input type="date" id="quickFechaInicio" class="autos-input-pill">
                        <input type="date" id="quickFechaFin" class="autos-input-pill">
                        <button type="button" class="autos-btn-dark" id="btnBuscarRapido">Buscar</button>
                    </div>
                </div>

                <p class="autos-hero-mini">
                    Filtra el auto disponible según tu fecha, ciudad, tienda, arrendador o tipo de vehículo.
                </p>
            </div>
        </div>
    </section>

    <section class="container container-soft autos-section-block" id="filtros_avanzados">
    <div class="autos-box autos-filter-pro">
        <div class="autos-head">
            <h2>Búsqueda avanzada</h2>
            <p>Filtra por ciudad, tienda, arrendador, categoría, pasajeros, transmisión, precio y rango de fechas.</p>
        </div>

        <div class="autos-tabs" id="categoriaTabs">
            <button type="button" class="autos-tab active" data-categoria="">TODOS</button>
            <?php foreach ($categorias as $cat): ?>
                <button type="button" class="autos-tab" data-categoria="<?= h($cat) ?>">
                    <?= h($cat) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="autos-filter-grid-main">
            <div class="filter-field filter-search">
                <label class="autos-label">Buscar auto</label>
                <input type="text" id="filtroBuscar" class="autos-input" placeholder="Nombre, marca, modelo, placa, tienda o arrendador...">
            </div>

            <div class="filter-field">
                <label class="autos-label">Ciudad</label>
                <select id="filtroCiudad" class="autos-select">
                    <option value="">Todas</option>
                    <?php foreach ($ciudades as $c): ?>
                        <option value="<?= h($c) ?>"><?= h($c) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-field">
                <label class="autos-label">Tienda</label>
                <select id="filtroTienda" class="autos-select">
                    <option value="">Todas</option>
                    <?php foreach ($tiendas as $t): ?>
                        <option value="<?= h($t['nombre_tienda']) ?>" data-ciudad="<?= h($t['ciudad']) ?>">
                            <?= h($t['nombre_tienda']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-field">
                <label class="autos-label">Pasajeros</label>
                <select id="filtroPasajeros" class="autos-select">
                    <option value="">Todos</option>
                    <?php foreach ($pasajerosList as $p): ?>
                        <option value="<?= h($p) ?>"><?= h($p) ?> pasajeros</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-field">
                <label class="autos-label">Transmisión</label>
                <select id="filtroTransmision" class="autos-select">
                    <option value="">Todas</option>
                    <?php foreach ($transmisiones as $t): ?>
                        <option value="<?= h($t) ?>"><?= h($t) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-field">
                <label class="autos-label">Categoría</label>
                <select id="filtroCategoria" class="autos-select">
                    <option value="">Todas</option>
                    <?php foreach ($categorias as $cat): ?>
                        <option value="<?= h($cat) ?>"><?= h($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-field">
                <label class="autos-label">Fecha inicio</label>
                <input type="date" id="filtroFechaInicio" class="autos-input">
            </div>

            <div class="filter-field">
                <label class="autos-label">Fecha fin</label>
                <input type="date" id="filtroFechaFin" class="autos-input">
            </div>
        </div>

        <div class="autos-filter-bottom">
            <div class="price-panel">
                <div class="price-panel-left">
                    <label class="autos-label">Tipo precio</label>
                    <select id="filtroTipoPrecio" class="autos-select">
                        <option value="DIA">Por día</option>
                        <option value="HORA">Por hora</option>
                    </select>
                </div>

                <div class="price-panel-right">
                    <div class="precio-top">
                        <span id="labelTipoPrecio">Rango de precio</span>
                        <strong>S/ <span id="textoPrecioMin">0</span> - S/ <span id="textoPrecioMax">1000</span></strong>
                    </div>

                    <div class="precio-inputs">
                        <input type="number" id="precioMinTexto" class="autos-input precio-input" value="0" min="0">
                        <input type="number" id="precioMaxTexto" class="autos-input precio-input" value="1000" min="0">
                    </div>

                    <div class="price-ranges">
                        <input type="range" id="filtroPrecioMin" class="form-range precio-range" min="0" max="1000" step="10" value="0">
                        <input type="range" id="filtroPrecioMax" class="form-range precio-range" min="0" max="1000" step="10" value="1000">
                    </div>
                </div>
            </div>

            <button type="button" class="autos-btn-outline btn-limpiar-pro" id="btnLimpiarFiltros">
                Limpiar filtros
            </button>
        </div>
    </div>
</section>

    <section class="container container-soft autos-section-block" id="resultados_autos">
        <div class="autos-box">
            <div class="autos-head autos-head-results">
                <div>
                    <h2>Resultados de búsqueda</h2>
                    <p><span id="contadorAutos">0</span> autos encontrados.</p>
                </div>
            </div>

            <div id="gridAutos" class="autos-grid"></div>

            <div id="autosVacio" class="autos-empty" style="display:none;">
                <h4>No encontramos autos con esos filtros</h4>
                <p>Prueba cambiando la ciudad, tienda, categoría o el rango de fechas.</p>
            </div>
        </div>
    </section>
</main>

<div class="modal fade" id="modalSeleccionAuto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content autos-modal">
            <div class="modal-header autos-modal-header">
                <h5 class="modal-title">Vehículo seleccionado</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body autos-modal-body">
                <div class="autos-modal-grid-vehicle">

                    <div class="autos-modal-left">
                        <div class="autos-modal-main-image-wrap">
                            <img src="img/no-car.webp" id="modalImgAuto" class="autos-modal-main-image" alt="Auto">
                        </div>

                        <div class="autos-modal-price-list">

                            <div>
                                <i class="fa-solid fa-calendar-days autos-price-icon"></i>
                                <strong id="modalPrecioDia">S/ 0.00 / Día</strong>
                            </div>

                            <div>
                                <i class="fa-solid fa-clock autos-price-icon"></i>
                                <strong id="modalPrecioHora">S/ 0.00 / Hora</strong>
                            </div>

                        </div>
                    </div>

                    <div class="autos-modal-right">
                        <h2 id="modalNombreAuto">Vehículo</h2>

                        <div class="autos-stars mb-3" id="modalRatingAuto"></div>

                        <div class="autos-vehicle-lines" id="modalLineasAuto">
                            <div>5 Pasajeros / Carga máxima / dimensiones de tolva</div>
                            <div>Gasolina / Petroleo / Carga eléctrica</div>
                            <div>Automático / mecánico</div>
                            <div>Aire acondicionado</div>
                            <div>En Pucallpa</div>
                        </div>

                        <button type="button" class="btn-soft-green mt-4" id="btnContinuarReserva">
                            Reservar Ahora
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>



<div class="modal fade" id="modalReserva" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content autos-modal">

            <div class="modal-header autos-modal-header">
                <h5 class="modal-title">Registra tu reserva aquí</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body autos-modal-body">

                <div class="autos-reserva-layout-modal">

                    <div class="autos-reserva-car">

                        <h2 id="reservaNombreAuto">Vehículo</h2>

                        <div class="autos-stars mb-3" id="reservaRatingAuto"></div>

                        <div class="autos-reserva-car-image-wrap">
                            <img src="img/no-car.webp" id="reservaImgAuto" class="autos-reserva-car-image" alt="Auto">
                        </div>

                        <div class="autos-reserva-features" id="reservaSpecsAuto"></div>

                        <div class="autos-reserva-location" id="reservaUbicacionAuto">-</div>

                    </div>

                    <div class="autos-reserva-form-side">

                        <h3 class="autos-form-side-title">Solicitud de reserva</h3>

                        <p class="autos-step-sub">
                            Bríndenos sus datos. Sus datos serán resguardados durante la duración de su proceso de consulta y reserva.
                        </p>

                        <?php if ($cliente_logeado): ?>
                            <div class="alert alert-success" style="margin-bottom:15px;">
                                Ya iniciaste sesión como <strong><?= h($cliente_nombre) ?></strong>. Tus datos se usarán automáticamente.
                            </div>
                        <?php endif; ?>

                        <form id="formReserva" onsubmit="return false;">

                            <input type="hidden" name="id_producto" id="form_id_producto">
                            <input type="hidden" name="fecha_reserva" id="fecha_reserva">
                            <input type="hidden" name="fecha_inicio" id="fecha_inicio_real">
                            <input type="hidden" name="fecha_fin" id="fecha_fin_real">
                            <input type="hidden" name="id_cliente_logeado" id="id_cliente_logeado" value="<?= h($cliente_id) ?>">

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <input
                                        type="text"
                                        class="autos-input"
                                        name="nombres"
                                        placeholder="Nombres*"
                                        value="<?= h($cliente_nombre) ?>"
                                        <?= $cliente_logeado ? 'readonly' : 'required' ?>
                                    >
                                </div>

                                <div class="col-md-6">
                                    <input
                                        type="text"
                                        class="autos-input"
                                        name="apellidos_fake"
                                        placeholder="Apellidos*"
                                        value=""
                                    >
                                </div>

                                <div class="col-md-4">
                                    <input
                                        type="email"
                                        class="autos-input"
                                        name="email"
                                        placeholder="Email*"
                                        value="<?= h($cliente_email) ?>"
                                        <?= $cliente_logeado ? 'readonly' : 'required' ?>
                                    >
                                </div>

                                <div class="col-md-4">
                                    <input
                                        type="text"
                                        class="autos-input"
                                        name="numero_whatsapp"
                                        placeholder="Móvil*"
                                        value="<?= h($cliente_whatsapp) ?>"
                                        <?= $cliente_logeado ? 'readonly' : 'required' ?>
                                    >
                                </div>

                                <div class="col-md-4">
                                    <input
                                        type="text"
                                        class="autos-input"
                                        name="dni"
                                        placeholder="DNI*"
                                        value="<?= h($cliente_dni) ?>"
                                        <?= $cliente_logeado ? 'readonly' : 'required' ?>
                                    >
                                </div>

                                <div class="col-md-6">
                                    <input type="text" id="ciudadReserva" class="autos-input" placeholder="Ciudad" readonly>
                                </div>

                                <div class="col-md-6">
                                    <input type="text" id="origenReserva" class="autos-input" placeholder="Tienda / Arrendador" readonly>
                                </div>

                                <div class="col-12">
                                    <input type="text" id="vehiculoSeleccionadoTexto" class="autos-input" placeholder="Auto seleccionado" readonly>
                                </div>

                                <div class="col-md-4">
                                    <select name="tipo_reserva" id="tipo_reserva" class="autos-select" required>
                                        <option value="">Tipo</option>
                                        <option value="DIA">Por día</option>
                                        <option value="HORA">Por hora</option>
                                    </select>
                                </div>

                                <div class="col-md-8" id="bloque_dias" style="display:none;">
                                    <input type="text" id="rango_dias" class="autos-input" placeholder="Fecha inicio | Fecha final" readonly>
                                </div>

                                <div class="col-md-4" id="bloque_horas_fecha" style="display:none;">
                                    <input type="text" id="fecha_hora" class="autos-input" placeholder="Fecha" readonly>
                                </div>

                                <div class="col-md-4" id="bloque_horas_inicio" style="display:none;">
                                    <input type="time" name="hora_inicio" id="hora_inicio" class="autos-input">
                                </div>

                                <div class="col-md-4" id="bloque_horas_fin" style="display:none;">
                                    <input type="time" name="hora_fin" id="hora_fin" class="autos-input">
                                </div>

                                <div class="col-12">
                                    <div class="autos-terms">

                                        <label class="d-block mb-2">
                                            <input type="checkbox" class="form-check-input me-2" required>
                                            Acepto que Rentaoo utilice mi información para los fines contenidos en la cláusula.
                                        </label>

                                        <label class="d-block mb-2">
                                            <input type="checkbox" class="form-check-input me-2" required>
                                            Al enviar el formulario, acepto los términos y condiciones y la política de privacidad.
                                        </label>

                                        <p class="mb-0">
                                            (*) Todos los datos son obligatorios.
                                        </p>

                                    </div>
                                </div>

                                <div class="col-12 d-grid">
                                    <button type="button" id="btnEnviarReserva" class="autos-btn-submit" onclick="enviarReserva()" disabled>
                                        Enviar solicitud de reserva
                                    </button>
                                </div>

                            </div>

                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>



<div class="modal fade" id="modalExitoReserva" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">

        <div class="modal-content autos-modal">

            <div class="modal-header autos-modal-header">
                <h5 class="modal-title">Su solicitud de reserva ha sido enviada con éxito</h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body autos-modal-body">

                <div class="autos-success-grid">

                    <div class="autos-success-car">

                        <h3 id="exitoNombreAuto">Auto</h3>

                        <div class="autos-stars mb-3" id="exitoRatingAuto"></div>

                        <div class="autos-success-car-image-wrap">
                            <img src="img/no-car.webp" id="exitoImgAuto" class="autos-success-car-image" alt="Auto">
                        </div>

                        <div class="autos-success-icons" id="exitoSpecsAuto"></div>

                        <div class="autos-success-location" id="exitoUbicacionAuto">-</div>

                    </div>

                    <div class="autos-success-data">

                        <h3>Datos de su registro de solicitud</h3>

                        <div class="autos-success-text" id="exitoDetalleTexto"></div>

                        <div class="mt-4 d-flex flex-wrap gap-2">

                            <?php if ($cliente_logeado): ?>

                                <a href="LoginUsuario.php" class="btn-soft-green">
                                    Ir a mi panel
                                </a>

                            <?php else: ?>

                                <a href="../app/index.php?tipo=cliente" class="btn-soft-green">
                                    Ingresar a su Panel Rentaoo
                                </a>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!$usuario_logeado): ?>

<footer class="footer-clean">
    <div class="container container-soft">
        <div class="footer-grid">
            <div>
                <img src="img/rentaoo.png" alt="Rentaoo" class="footer-logo">
                <p class="footer-text">
                    Plataforma de renta de autos con experiencia moderna, práctica y confiable.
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
                    <li><a href="mailto:info@carrentbit.com">info@carrentbit.com</a></li>
                    <li><a href="tel:+51999999999">+51 999 999 999</a></li>
                    <li>Pucallpa - Perú</li>
                </ul>
            </div>
        </div>

        <div class="footer-copy">
            <p>© 2026 Rentaoo. Todos los derechos reservados.</p>
        </div>
    </div>
</footer>

<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let AUTOS = [];
const BLOQUEADAS = <?= json_encode($bloqueadasPorProducto, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;

let categoriaActiva = "";
let autoSeleccionado = null;
let fpDias = null;
let fpHora = null;

const modalSeleccion = new bootstrap.Modal(document.getElementById("modalSeleccionAuto"));
const modalReserva = new bootstrap.Modal(document.getElementById("modalReserva"));
const modalExito = new bootstrap.Modal(document.getElementById("modalExitoReserva"));
const filtroTipoPrecio = document.getElementById("filtroTipoPrecio");
const filtroPrecioMin = document.getElementById("filtroPrecioMin");
const textoPrecioMin = document.getElementById("textoPrecioMin");
const textoPrecioMax = document.getElementById("textoPrecioMax");
const precioMinTexto = document.getElementById("precioMinTexto");
const precioMaxTexto = document.getElementById("precioMaxTexto");

const quickCiudad = document.getElementById("quickCiudad");
const quickFechaInicio = document.getElementById("quickFechaInicio");
const quickFechaFin = document.getElementById("quickFechaFin");
const btnBuscarRapido = document.getElementById("btnBuscarRapido");

const filtroBuscar = document.getElementById("filtroBuscar");
const filtroCiudad = document.getElementById("filtroCiudad");
const filtroTienda = document.getElementById("filtroTienda");
const filtroPasajeros = document.getElementById("filtroPasajeros");
const filtroTransmision = document.getElementById("filtroTransmision");
const filtroCategoria = document.getElementById("filtroCategoria");
const filtroPrecioMax = document.getElementById("filtroPrecioMax");
const filtroFechaInicio = document.getElementById("filtroFechaInicio");
const filtroFechaFin = document.getElementById("filtroFechaFin");
const btnLimpiarFiltros = document.getElementById("btnLimpiarFiltros");
const categoriaTabs = document.querySelectorAll(".autos-tab");

const gridAutos = document.getElementById("gridAutos");
const contadorAutos = document.getElementById("contadorAutos");
const autosVacio = document.getElementById("autosVacio");

const formReserva = document.getElementById("formReserva");
const formIdProducto = document.getElementById("form_id_producto");
const fechaReserva = document.getElementById("fecha_reserva");
const fechaInicioReal = document.getElementById("fecha_inicio_real");
const fechaFinReal = document.getElementById("fecha_fin_real");

const ciudadReserva = document.getElementById("ciudadReserva");
const origenReserva = document.getElementById("origenReserva");
const vehiculoSeleccionadoTexto = document.getElementById("vehiculoSeleccionadoTexto");

const tipoReserva = document.getElementById("tipo_reserva");
const bloqueDias = document.getElementById("bloque_dias");
const bloqueHorasFecha = document.getElementById("bloque_horas_fecha");
const bloqueHorasInicio = document.getElementById("bloque_horas_inicio");
const bloqueHorasFin = document.getElementById("bloque_horas_fin");
const rangoDias = document.getElementById("rango_dias");
const fechaHora = document.getElementById("fecha_hora");
const horaInicio = document.getElementById("hora_inicio");
const horaFin = document.getElementById("hora_fin");
const btnEnviarReserva = document.getElementById("btnEnviarReserva");

fechaReserva.value = new Date().toISOString().slice(0, 16);

const hoy = new Date();
const yyyy = hoy.getFullYear();
const mm = String(hoy.getMonth() + 1).padStart(2, "0");
const dd = String(hoy.getDate()).padStart(2, "0");
const fechaHoy = `${yyyy}-${mm}-${dd}`;

quickFechaInicio.min = fechaHoy;
quickFechaFin.min = fechaHoy;

quickFechaInicio.addEventListener("change", function () {
    quickFechaFin.min = this.value || fechaHoy;

    if (quickFechaFin.value && quickFechaFin.value < this.value) {
        quickFechaFin.value = "";
    }

    cargarAutosDesdeServidor();
});

quickFechaFin.addEventListener("change", function () {
    if (quickFechaInicio.value && this.value < quickFechaInicio.value) {
        alertaError("Fecha inválida", "La fecha final no puede ser menor que la fecha inicial.");
        this.value = "";
    }

    cargarAutosDesdeServidor();
});


/* ==============================
   ACTIVAR BOTÓN SOLO SI ACEPTA TÉRMINOS
============================== */
const checksTerminosReserva = formReserva.querySelectorAll('.autos-terms input[type="checkbox"]');

function cargarAutosDesdeServidor() {
    const filtros = obtenerFiltros();

    const datos = new FormData();

    Object.keys(filtros).forEach(k => {
        datos.append(k, filtros[k]);
    });

    fetch("../app/controllers/BuscarAutosWebController.php", {
        method: "POST",
        body: datos
    })
    .then(res => res.json())
.then(data => {
    if (data.status === "ok") {
        AUTOS = data.autos;
        renderAutos(); // ✅ CORRECTO
    } else {
        console.error(data.msg);
    }
})
}

function validarTerminosReserva() {
    const aceptoTodo = Array.from(checksTerminosReserva).every(chk => chk.checked);

    btnEnviarReserva.disabled = !aceptoTodo;

    if (aceptoTodo) {
        btnEnviarReserva.classList.remove("disabled");
    } else {
        btnEnviarReserva.classList.add("disabled");
    }
}

checksTerminosReserva.forEach(chk => {
    chk.addEventListener("change", validarTerminosReserva);
});

validarTerminosReserva();

function normalizarTexto(v) {
    return (v || "").toString().toLowerCase().trim();
}

function filtrarTiendasPorCiudadEnBusqueda() {
    const ciudadSel = filtroCiudad.value;

    Array.from(filtroTienda.options).forEach(opt => {
        if (!opt.value) {
            opt.hidden = false;
            return;
        }

        opt.hidden = ciudadSel !== "" && opt.dataset.ciudad !== ciudadSel;
    });

    const selected = filtroTienda.options[filtroTienda.selectedIndex];

    if (selected && selected.hidden) {
        filtroTienda.value = "";
    }
}

function fechasDisponibles(auto, fechaInicio, fechaFin) {
    if (!fechaInicio || !fechaFin) return true;

    const bloqueadas = BLOQUEADAS[String(auto.id_producto)] || BLOQUEADAS[auto.id_producto] || [];
    if (!bloqueadas.length) return true;

    const inicio = new Date(fechaInicio + "T00:00:00");
    const fin = new Date(fechaFin + "T00:00:00");

    if (isNaN(inicio) || isNaN(fin) || fin < inicio) return true;

    for (let d = new Date(inicio); d <= fin; d.setDate(d.getDate() + 1)) {
        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, "0");
        const dd = String(d.getDate()).padStart(2, "0");
        const actual = `${yyyy}-${mm}-${dd}`;

        if (bloqueadas.includes(actual)) {
            return false;
        }
    }

    return true;
}

function obtenerFiltros() {
    return {
        tipoPrecio: filtroTipoPrecio.value,
        precioMin: filtroPrecioMin.value,
        precioMax: filtroPrecioMax.value,
        quickCiudad: quickCiudad.value,
        quickFechaInicio: quickFechaInicio.value,
        quickFechaFin: quickFechaFin.value,
        buscar: normalizarTexto(filtroBuscar.value),
        ciudad: filtroCiudad.value,
        tienda: filtroTienda.value,
        pasajeros: filtroPasajeros.value,
        transmision: filtroTransmision.value,
        categoria: filtroCategoria.value || categoriaActiva
    };
}

function autoCoincide(auto, filtros) {
    const texto = normalizarTexto([
        auto.nombre_producto,
        auto.marca,
        auto.modelo,
        auto.placa,
        auto.nombre_tienda,
        auto.nombre_publicador,
        auto.arrendador_nombres,
        auto.arrendador_apellidos,
        auto.ciudad,
        auto.categoria,
        auto.transmision
    ].join(" "));
    if (filtros.precioMin || filtros.precioMax) {
    const precio = filtros.tipoPrecio === "HORA"
        ? parseFloat(auto.precio_hora || 0)
        : parseFloat(auto.precio_dia || 0);

    const min = parseFloat(filtros.precioMin || 0);
    const max = parseFloat(filtros.precioMax || 1000);

    if (precio < min || precio > max) return false;
}
    

    if (filtros.buscar && !texto.includes(filtros.buscar)) return false;
    if (filtros.quickCiudad && auto.ciudad !== filtros.quickCiudad) return false;
    if (filtros.ciudad && auto.ciudad !== filtros.ciudad) return false;
    if (filtros.tienda && auto.nombre_tienda !== filtros.tienda) return false;
    if (filtros.pasajeros && String(auto.pasajeros) !== String(filtros.pasajeros)) return false;
    if (filtros.transmision && auto.transmision !== filtros.transmision) return false;
    if (filtros.categoria && auto.categoria !== filtros.categoria) return false;

    const fechaInicio = filtros.quickFechaInicio || filtroFechaInicio.value;
    const fechaFin = filtros.quickFechaFin || filtroFechaFin.value;

    if (fechaInicio && fechaFin && !fechasDisponibles(auto, fechaInicio, fechaFin)) return false;

    return true;
}
function sincronizarPrecios(origen) {
    let min = parseFloat(filtroPrecioMin.value || 0);
    let max = parseFloat(filtroPrecioMax.value || 1000);

    if (origen === "minTexto") {
        min = parseFloat(precioMinTexto.value || 0);
        filtroPrecioMin.value = min;
    }

    if (origen === "maxTexto") {
        max = parseFloat(precioMaxTexto.value || 1000);
        filtroPrecioMax.value = max;
    }

    if (min > max) {
        if (origen === "min" || origen === "minTexto") {
            min = max;
            filtroPrecioMin.value = max;
            precioMinTexto.value = max;
        } else {
            max = min;
            filtroPrecioMax.value = min;
            precioMaxTexto.value = min;
        }
    }

    textoPrecioMin.textContent = min;
    textoPrecioMax.textContent = max;
    precioMinTexto.value = min;
    precioMaxTexto.value = max;

    cargarAutosDesdeServidor();
}

filtroPrecioMin.addEventListener("input", () => sincronizarPrecios("min"));
filtroPrecioMax.addEventListener("input", () => sincronizarPrecios("max"));
precioMinTexto.addEventListener("input", () => sincronizarPrecios("minTexto"));
precioMaxTexto.addEventListener("input", () => sincronizarPrecios("maxTexto"));
filtroTipoPrecio.addEventListener("change", cargarAutosDesdeServidor);
function renderRatingAuto(auto) {
    const promedio = parseFloat(auto.promedio_calificacion || 0);
    const total = parseInt(auto.total_calificaciones || 0);
    const reservas = parseInt(auto.total_reservas || 0);

    if (total <= 0) {
        return `
            <span class="rating-empty">☆ Sin reseñas</span>
            <small>${reservas} reservas</small>
        `;
    }

    const estrellasLlenas = Math.round(promedio);
    let estrellas = "";

    for (let i = 1; i <= 5; i++) {
        estrellas += i <= estrellasLlenas ? "★" : "☆";
    }

    return `
        <span>${estrellas} ${promedio.toFixed(1)}</span>
        <small>${total} reseñas · ${reservas} reservas</small>
    `;
}
function tarjetaAuto(auto) {
    const precioDia = parseFloat(auto.precio_dia || 0).toFixed(2);
    const precioHora = parseFloat(auto.precio_hora || 0).toFixed(2);

    const tipoOrigen = auto.tipo_publicador === "ARRENDADOR" ? "Particular" : "Tienda";
    const nombreOrigen = auto.nombre_publicador || "No especificado";

    return `
        <div class="autos-card">
            <div class="autos-card-image-wrap">
                <img src="${auto.imagen_url || 'img/no-car.webp'}" class="autos-card-image" alt="${auto.nombre_producto}">
            </div>

            <div class="autos-card-body">
                <h3 class="autos-card-title">${auto.nombre_producto}</h3>
                <div class="autos-card-sub">${auto.marca} / ${auto.modelo} • ${auto.anio}</div>
               <div class="autos-rating">
    ${renderRatingAuto(auto)}
</div>

                <div class="autos-card-tags">
                    ${auto.categoria ? `<span>${auto.categoria}</span>` : ''}
                    ${auto.pasajeros ? `<span>${auto.pasajeros} pasajeros</span>` : ''}
                    ${auto.transmision ? `<span>${auto.transmision}</span>` : ''}
                </div>

                <div class="autos-card-info">
                    <div><b>Ciudad:</b> ${auto.ciudad || 'No especificada'}</div>
                    <div><b>Origen:</b> ${tipoOrigen} - ${nombreOrigen}</div>
                    <div><b>Placa:</b> ${auto.placa || '-'}</div>
                </div>

                <div class="autos-card-prices">
                    <div><span>Precio por día</span><strong>S/ ${precioDia}</strong></div>
                    <div><span>Precio por hora</span><strong>S/ ${precioHora}</strong></div>
                </div>

                <button type="button" class="btn-select-car" onclick="abrirModalAuto(${auto.id_producto})">
                    Seleccionar auto
                </button>
            </div>
        </div>
    `;
}

function renderAutos() {
    const filtros = obtenerFiltros();
    const filtrados = AUTOS
    .sort((a, b) => {
        const precioA = filtros.tipoPrecio === "HORA"
            ? parseFloat(a.precio_hora || 0)
            : parseFloat(a.precio_dia || 0);

        const precioB = filtros.tipoPrecio === "HORA"
            ? parseFloat(b.precio_hora || 0)
            : parseFloat(b.precio_dia || 0);

        return precioA - precioB;
    });

    contadorAutos.textContent = filtrados.length;

    if (!filtrados.length) {
        gridAutos.innerHTML = "";
        autosVacio.style.display = "block";
        return;
    }

    autosVacio.style.display = "none";
    gridAutos.innerHTML = filtrados.map(tarjetaAuto).join("");
}

function abrirModalAuto(idProducto) {
    const auto = AUTOS.find(a => String(a.id_producto) === String(idProducto));
    if (!auto) return;

    autoSeleccionado = auto;

    const tipoOrigen = auto.tipo_publicador === "ARRENDADOR" ? "Particular" : "Tienda";
    const nombreOrigen = auto.nombre_publicador || "No especificado";

    document.getElementById("modalImgAuto").src = auto.imagen_url || "img/no-car.webp";
    document.getElementById("modalNombreAuto").textContent = auto.nombre_producto;
    document.getElementById("modalRatingAuto").innerHTML = renderRatingAuto(auto);
    document.getElementById("modalPrecioDia").textContent = `S/ ${parseFloat(auto.precio_dia || 0).toFixed(2)} / Día`;
    document.getElementById("modalPrecioHora").textContent = `S/ ${parseFloat(auto.precio_hora || 0).toFixed(2)} / Hora`;

    document.getElementById("modalLineasAuto").innerHTML = `
        <div>${auto.pasajeros || 5} Pasajeros / Carga máxima / dimensiones de tolva</div>
        <div>Gasolina / Petroleo / Carga eléctrica</div>
        <div>${auto.transmision || 'Automático / mecánico'}</div>
        <div>Aire acondicionado</div>
        <div>En ${auto.ciudad || 'No especificada'} / ${tipoOrigen}: ${nombreOrigen}</div>
    `;

    modalSeleccion.show();
}

document.getElementById("btnContinuarReserva").addEventListener("click", function () {
    if (!autoSeleccionado) return;

    const tipoOrigen = autoSeleccionado.tipo_publicador === "ARRENDADOR" ? "Particular" : "Tienda";
    const nombreOrigen = autoSeleccionado.nombre_publicador || "No especificado";

    document.getElementById("reservaNombreAuto").textContent = autoSeleccionado.nombre_producto;
    document.getElementById("reservaRatingAuto").innerHTML = renderRatingAuto(autoSeleccionado);
    document.getElementById("reservaImgAuto").src = autoSeleccionado.imagen_url || "img/no-car.webp";

    document.getElementById("reservaSpecsAuto").innerHTML = `
        <div>A/C</div>
        <div>${autoSeleccionado.transmision || 'Mecánico'}</div>
        <div>Gasolina</div>
        <div>${autoSeleccionado.pasajeros || 5} pax</div>
    `;

    document.getElementById("reservaUbicacionAuto").textContent =
        `${autoSeleccionado.ciudad || 'No especificada'} / ${tipoOrigen}: ${nombreOrigen}`;

    formIdProducto.value = autoSeleccionado.id_producto;
    vehiculoSeleccionadoTexto.value = autoSeleccionado.nombre_producto;

    ciudadReserva.value = autoSeleccionado.ciudad || "";
    origenReserva.value = `${tipoOrigen}: ${nombreOrigen}`;

    reiniciarCalendarios();

    modalSeleccion.hide();
    modalReserva.show();
});

function obtenerFechasBloqueadasProducto() {
    const pid = formIdProducto.value;

    if (!pid || !BLOQUEADAS[pid]) {
        return BLOQUEADAS[String(pid)] || [];
    }

    return BLOQUEADAS[pid];
}

function reiniciarCalendarios() {
    fechaInicioReal.value = "";
    fechaFinReal.value = "";
    rangoDias.value = "";
    fechaHora.value = "";
    horaInicio.value = "";
    horaFin.value = "";

    if (fpDias) {
        fpDias.destroy();
        fpDias = null;
    }

    if (fpHora) {
        fpHora.destroy();
        fpHora = null;
    }

    const disabledDates = obtenerFechasBloqueadasProducto();

    fpDias = flatpickr("#rango_dias", {
        mode: "range",
        dateFormat: "Y-m-d",
        minDate: "today",
        disable: disabledDates,
        onChange: function(selectedDates) {
            if (selectedDates.length === 2) {
                const inicio = flatpickr.formatDate(selectedDates[0], "Y-m-d");
                const fin = flatpickr.formatDate(selectedDates[1], "Y-m-d");

                fechaInicioReal.value = inicio + "T00:00";
                fechaFinReal.value = fin + "T23:59";
            } else {
                fechaInicioReal.value = "";
                fechaFinReal.value = "";
            }
        }
    });

    fpHora = flatpickr("#fecha_hora", {
        dateFormat: "Y-m-d",
        minDate: "today",
        disable: disabledDates,
        onChange: function() {
            sincronizarHoras();
        }
    });
}

function sincronizarHoras() {
    if (tipoReserva.value !== "HORA") return;

    if (fechaHora.value && horaInicio.value) {
        fechaInicioReal.value = fechaHora.value + "T" + horaInicio.value;
    } else {
        fechaInicioReal.value = "";
    }

    if (fechaHora.value && horaFin.value) {
        fechaFinReal.value = fechaHora.value + "T" + horaFin.value;
    } else {
        fechaFinReal.value = "";
    }
}

function cambiarTipoReserva() {
    const esDia = tipoReserva.value === "DIA";
    const esHora = tipoReserva.value === "HORA";

    bloqueDias.style.display = esDia ? "block" : "none";
    bloqueHorasFecha.style.display = esHora ? "block" : "none";
    bloqueHorasInicio.style.display = esHora ? "block" : "none";
    bloqueHorasFin.style.display = esHora ? "block" : "none";

    fechaInicioReal.value = "";
    fechaFinReal.value = "";
    rangoDias.value = "";
    fechaHora.value = "";
    horaInicio.value = "";
    horaFin.value = "";
}

tipoReserva.addEventListener("change", cambiarTipoReserva);
horaInicio.addEventListener("change", sincronizarHoras);
horaFin.addEventListener("change", sincronizarHoras);

function alertaError(titulo, mensaje) {
    Swal.fire({
        icon: "error",
        title: titulo,
        text: mensaje,
        background: "#181b20",
        color: "#f5f5f5",
        confirmButtonText: "Entendido",
        confirmButtonColor: "#dc3545"
    });
}

function enviarReserva() {
        const aceptoTerminos = Array.from(checksTerminosReserva).every(chk => chk.checked);

    if (!aceptoTerminos) {
        alertaError(
            "Acepta los términos",
            "Debes aceptar la cláusula de uso de información y los términos y condiciones para enviar la reserva."
        );
        return;
    }
    if (!autoSeleccionado || !formIdProducto.value) {
        alertaError("Falta seleccionar un auto", "Selecciona un auto para continuar.");
        return;
    }

    if (!tipoReserva.value) {
        alertaError("Falta seleccionar el tipo de reserva", "Selecciona si la reserva es por días o por horas.");
        return;
    }

    sincronizarHoras();

    if (!fechaInicioReal.value || !fechaFinReal.value) {
        alertaError("Datos incompletos", "Completa correctamente la fecha de reserva.");
        return;
    }

    const tipoOrigen = autoSeleccionado.tipo_publicador === "ARRENDADOR" ? "Particular" : "Tienda";
    const nombreOrigen = autoSeleccionado.nombre_publicador || "No especificado";

    const datos = new FormData(formReserva);
    datos.set("ciudad", ciudadReserva.value || "");
    datos.set("concesionario", nombreOrigen);
    datos.set("origen", origenReserva.value || "");

    const textoOriginal = btnEnviarReserva.innerHTML;
    btnEnviarReserva.disabled = true;
    btnEnviarReserva.innerHTML = "⏳ Enviando solicitud...";

    fetch("../app/controllers/ReservaWebController.php", {
        method: "POST",
        body: datos
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === "ok") {
            document.getElementById("exitoNombreAuto").textContent = autoSeleccionado.nombre_producto;
            document.getElementById("exitoRatingAuto").innerHTML = renderRatingAuto(autoSeleccionado);
            document.getElementById("exitoImgAuto").src = autoSeleccionado.imagen_url || "img/no-car.webp";

            document.getElementById("exitoSpecsAuto").innerHTML = `
                <div>A/C</div>
                <div>${autoSeleccionado.transmision || 'Mecánico'}</div>
                <div>Gasolina</div>
                <div>${autoSeleccionado.pasajeros || 5} pax</div>
            `;

            document.getElementById("exitoUbicacionAuto").textContent =
                `${autoSeleccionado.ciudad || 'No especificada'} / ${tipoOrigen}: ${nombreOrigen}`;

            const nombres = formReserva.querySelector('[name="nombres"]').value || '-';
            const email = formReserva.querySelector('[name="email"]').value || '-';
            const movil = formReserva.querySelector('[name="numero_whatsapp"]').value || '-';
            const dni = formReserva.querySelector('[name="dni"]').value || '-';

            document.getElementById("exitoDetalleTexto").innerHTML = `
                <p><b>Bríndenos sus datos</b></p>
                <p>Sus datos serán resguardados durante la duración de su proceso de consulta y reserva.</p>
                <p><b>Nombres:</b> ${nombres} &nbsp;&nbsp; <b>DNI:</b> ${dni}</p>
                <p><b>Email:</b> ${email} &nbsp;&nbsp; <b>Móvil:</b> ${movil}</p>
                <p><b>Ciudad:</b> ${ciudadReserva.value || '-'} &nbsp;&nbsp; <b>Origen:</b> ${tipoOrigen} - ${nombreOrigen}</p>
                <p><b>Modelo:</b> ${autoSeleccionado.nombre_producto}</p>
                <p><b>Tipo de renta:</b> ${tipoReserva.value}</p>
                <p><b>Fecha de inicio:</b> ${fechaInicioReal.value.replace("T", " ")} &nbsp;&nbsp; <b>Fecha de fin:</b> ${fechaFinReal.value.replace("T", " ")}</p>
                <p>Esta información también ha sido enviada a su número consignado y a su correo.</p>
            `;

            modalReserva.hide();
            setTimeout(() => modalExito.show(), 300);

            formReserva.reset();

            <?php if ($cliente_logeado): ?>
            formReserva.querySelector('[name="nombres"]').value = <?= json_encode($cliente_nombre) ?>;
            formReserva.querySelector('[name="email"]').value = <?= json_encode($cliente_email) ?>;
            formReserva.querySelector('[name="numero_whatsapp"]').value = <?= json_encode($cliente_whatsapp) ?>;
            formReserva.querySelector('[name="dni"]').value = <?= json_encode($cliente_dni) ?>;
            <?php endif; ?>

            cambiarTipoReserva();
            reiniciarCalendarios();
        } else {
            alertaError("No se pudo registrar la reserva", data.msg || "Ocurrió un problema al procesar la solicitud.");
        }
    })
    .catch(() => {
        alertaError("Error", "No se pudo enviar la reserva.");
    })
    .finally(() => {
        btnEnviarReserva.disabled = false;
        btnEnviarReserva.innerHTML = textoOriginal;
    });
}

function aplicarBusquedaRapida() {
    filtroCiudad.value = quickCiudad.value;
filtrarTiendasPorCiudadEnBusqueda();
    filtroFechaInicio.value = quickFechaInicio.value;
    filtroFechaFin.value = quickFechaFin.value;

    cargarAutosDesdeServidor();

    document.getElementById("resultados_autos").scrollIntoView({
        behavior: "smooth",
        block: "start"
    });
}


btnBuscarRapido.addEventListener("click", function () {
    aplicarBusquedaRapida();
});

quickCiudad.addEventListener("change", function () {
    aplicarBusquedaRapida();
});

[
    filtroBuscar,
    filtroCiudad,
    filtroTienda,
    filtroPasajeros,
    filtroTransmision,
    filtroCategoria,
    filtroFechaInicio,
    filtroFechaFin,
    filtroPrecioMin,
    filtroPrecioMax,
    quickFechaInicio,
    quickFechaFin
].forEach(el => {
el.addEventListener("change", cargarAutosDesdeServidor);
});

filtroCiudad.addEventListener("change", function () {
    filtrarTiendasPorCiudadEnBusqueda();
    cargarAutosDesdeServidor();
});

filtroCategoria.addEventListener("change", function () {
    categoriaActiva = this.value || "";

    categoriaTabs.forEach(tab => {
        tab.classList.toggle("active", tab.dataset.categoria === categoriaActiva);
    });


    cargarAutosDesdeServidor();
});

categoriaTabs.forEach(tab => {
    tab.addEventListener("click", function () {
        categoriaTabs.forEach(t => t.classList.remove("active"));

        this.classList.add("active");
        categoriaActiva = this.dataset.categoria || "";
        filtroCategoria.value = categoriaActiva;

        cargarAutosDesdeServidor();
    });
});

btnLimpiarFiltros.addEventListener("click", function () {
    quickCiudad.value = "";
    quickFechaInicio.value = "";
    quickFechaFin.value = "";

    filtroBuscar.value = "";
    filtroCiudad.value = "";
    filtroTienda.value = "";
    filtroPasajeros.value = "";
    filtroTransmision.value = "";
    filtroCategoria.value = "";
    filtroFechaInicio.value = "";
    filtroFechaFin.value = "";
filtroTipoPrecio.value = "DIA";
filtroPrecioMin.value = "0";
filtroPrecioMax.value = "1000";
precioMinTexto.value = "0";
precioMaxTexto.value = "1000";
textoPrecioMin.textContent = "0";
textoPrecioMax.textContent = "1000";

    categoriaActiva = "";

    categoriaTabs.forEach(t => t.classList.remove("active"));
    if (categoriaTabs[0]) categoriaTabs[0].classList.add("active");

    filtrarTiendasPorCiudadEnBusqueda();
    cargarAutosDesdeServidor();
});

filtrarTiendasPorCiudadEnBusqueda();
cargarAutosDesdeServidor();
</script>
</body>
</html>