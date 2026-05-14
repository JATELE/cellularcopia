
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

$id_producto = isset($_GET['id_producto']) ? (int)$_GET['id_producto'] : 0;

// Producto seleccionado desde Autos.php
$producto = null;
if ($id_producto > 0) {
    $sqlProducto = "SELECT p.*, t.nombre_tienda, t.ciudad
                    FROM producto p
                    INNER JOIN tienda t ON t.id_tienda = p.id_tienda
                    WHERE p.id_producto = ?";
    $stmt = $db->prepare($sqlProducto);
    $stmt->bind_param("i", $id_producto);
    $stmt->execute();
    $producto = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Ciudades
$resCiudad = $db->query("SELECT DISTINCT ciudad FROM tienda WHERE ciudad IS NOT NULL AND ciudad <> '' ORDER BY ciudad ASC");

// Tiendas
$resTienda = $db->query("SELECT id_tienda, nombre_tienda, ciudad
                         FROM tienda
                         ORDER BY ciudad ASC, nombre_tienda ASC");

// Autos
$resAutos = $db->query("
    SELECT p.id_producto, p.nombre_producto, p.modelo, p.anio, p.marca, p.color, p.placa, p.imagen,
           p.precio_dia, p.precio_hora, p.estado,
           t.nombre_tienda, t.ciudad
    FROM producto p
    INNER JOIN tienda t ON t.id_tienda = p.id_tienda
    ORDER BY t.ciudad ASC, t.nombre_tienda ASC, p.nombre_producto ASC
");

// Fechas bloqueadas por producto
$sqlBloqueadas = "SELECT id_producto, DATE(fecha_inicio) AS inicio, DATE(fecha_fin) AS fin
                  FROM reserva
                  WHERE estado_reserva IN ('PROCESO','APROBADA')";
$resBloqueadas = $db->query($sqlBloqueadas);

$bloqueadasPorProducto = [];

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

foreach ($bloqueadasPorProducto as $pid => $fechas) {
    $bloqueadasPorProducto[$pid] = array_values(array_unique($fechas));
}

$BASE_IMG = "../uploads/productos/";
$imgPreview = "img/no-car.webp";

if ($producto && !empty($producto['imagen'])) {
    $ruta = $BASE_IMG . $producto['imagen'];

    if (file_exists(__DIR__ . "/" . $ruta)) {
        $imgPreview = $ruta;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Reservar auto - CarRentbit</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />

    <style>
body {
    background: var(--bg) !important;
    color: var(--text) !important;
}

body.bg-dark {
    background: var(--bg) !important;
    color: var(--text) !important;
}

section.container.py-4 {
    padding-top: 40px !important;
    padding-bottom: 70px !important;
}

.card.bg-black {
    background: var(--surface) !important;
    border: 1px solid var(--line) !important;
    border-radius: 30px !important;
    box-shadow: var(--shadow) !important;
    overflow: hidden;
}

.card-body {
    padding: 32px !important;
}

.card-body h3 {
    color: var(--text) !important;
    font-size: 2rem;
    font-weight: 900;
    letter-spacing: -0.8px;
}

.card-body h5 {
    color: var(--text) !important;
    font-weight: 900;
    margin-top: 8px;
}

.alert.alert-info {
    background: var(--surface-soft) !important;
    border: 1px solid var(--line) !important;
    border-radius: 20px !important;
    color: var(--text-soft) !important;
    line-height: 1.6;
    padding: 18px 20px;
}

.alert.alert-info strong {
    color: var(--text) !important;
}

.form-label,
label {
    color: var(--text) !important;
    font-weight: 800;
    font-size: 0.92rem;
}

.form-control,
.form-select {
    background: var(--surface-soft) !important;
    border: 1px solid var(--line) !important;
    color: var(--text) !important;
    border-radius: 16px !important;
    padding: 13px 15px !important;
    min-height: 50px;
    box-shadow: none !important;
}

.form-control::placeholder {
    color: var(--text-soft) !important;
    opacity: 0.9;
}

.form-control:focus,
.form-select:focus {
    background: var(--surface) !important;
    color: var(--text) !important;
    border-color: var(--green-block) !important;
    box-shadow: 0 0 0 .22rem rgba(145, 163, 123, .18) !important;
}

.form-select option {
    background: var(--surface) !important;
    color: var(--text) !important;
}

.terms-box {
    background: var(--surface-soft);
    border: 1px solid var(--line);
    border-radius: 20px;
    padding: 18px;
    font-size: 14px;
    color: var(--text-soft) !important;
    line-height: 1.6;
}

.terms-box label,
.terms-box p {
    color: var(--text-soft) !important;
}

.terms-box a {
    color: var(--green-block) !important;
    font-weight: 800;
    text-decoration: none;
}

.terms-box a:hover {
    text-decoration: underline;
}

.form-check-input:checked {
    background-color: var(--green-block) !important;
    border-color: var(--green-block) !important;
}

#col_preview_auto {
    transition: all .25s ease;
}

.preview-box {
    min-height: 100%;
}

.preview-box img {
    width: 100%;
    height: 290px;
    object-fit: cover;
    border-bottom: 1px solid var(--line);
    background: var(--surface-soft);
}

#preview_nombre {
    color: var(--text) !important;
    font-size: 1.9rem;
    font-weight: 950;
    letter-spacing: -0.8px;
    margin-bottom: 10px !important;
    line-height: 1.1;
}

#preview_subtitulo,
.muted-soft {
    color: var(--text-soft) !important;
    font-size: 1rem;
    margin-bottom: 24px !important;
}

.border-secondary {
    border-color: var(--line) !important;
}

.small {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
    margin-top: 18px;
}

.info-line {
    background:
        linear-gradient(
            135deg,
            rgba(145,163,123,.08),
            rgba(145,163,123,.03)
        ),
        var(--surface-soft);

    border: 1px solid rgba(145,163,123,.14);
    border-radius: 20px;
    padding: 16px;
    display: flex;
    flex-direction: column;
    min-height: 88px;
    transition: .22s ease;
    position: relative;
    overflow: hidden;
}

.info-line::before {
    content: "";
    position: absolute;
    width: 70px;
    height: 70px;
    background: rgba(145,163,123,.08);
    border-radius: 50%;
    right: -18px;
    top: -18px;
}

.info-line:hover {
    transform: translateY(-2px);
    border-color: rgba(72,92,56,.20);
}

.info-line b {
    color: var(--text-soft) !important;
    font-size: .76rem;
    font-weight: 900;
    text-transform: uppercase;
    letter-spacing: .6px;
    margin-bottom: 10px;
    position: relative;
    z-index: 2;
}

.info-line span {
    color: var(--text) !important;
    font-size: 1rem;
    font-weight: 850;
    line-height: 1.3;
    position: relative;
    z-index: 2;
}

.preview-prices-box {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 16px;
    background: transparent !important;
    border: 0 !important;
    padding: 0 !important;
    margin-top: 24px;
}

.preview-price-line {
    display: flex;
    flex-direction: column;
    justify-content: center;

    background:
        linear-gradient(
            135deg,
            rgba(72,92,56,.18),
            rgba(72,92,56,.08)
        ),
        var(--surface-soft);

    border: 1px solid rgba(72,92,56,.16);
    border-radius: 24px;
    padding: 22px;
    min-height: 120px;
    position: relative;
    overflow: hidden;
}

.preview-price-line::before {
    content: "";
    position: absolute;
    width: 95px;
    height: 95px;
    background: rgba(72,92,56,.10);
    border-radius: 50%;
    top: -28px;
    right: -24px;
}

.preview-price-label {
    color: var(--text-soft) !important;
    font-size: .85rem;
    font-weight: 900;
    letter-spacing: .5px;
    text-transform: uppercase;
    margin-bottom: 14px;
    position: relative;
    z-index: 2;
}

.preview-price-value {
    color: #485c38 !important;
    font-size: 1.7rem;
    font-weight: 950;
    line-height: 1;
    position: relative;
    z-index: 2;
}

#preview_precio_dia,
#preview_precio_hora {
    color: #485c38 !important;
    font-weight: 950;
}

.preview-box img {
    width: 100%;
    height: 310px;
    object-fit: cover;
    border-bottom: 1px solid var(--line);
    background: var(--surface-soft);
}

.preview-box {
    overflow: hidden;
}

@media (max-width: 575px) {

    .small,
    .preview-prices-box {
        grid-template-columns: 1fr;
    }

    .info-line {
        min-height: 76px;
    }

    .preview-price-line {
        min-height: 95px;
    }

    .preview-price-value {
        font-size: 1.45rem;
    }

    .preview-box img {
        height: 230px;
    }
}
.btn-danger {
    background: var(--green-block) !important;
    border: 0 !important;
    color: #fff !important;
    border-radius: 18px !important;
    padding: 15px 22px !important;
    font-weight: 900 !important;
    box-shadow: 0 16px 35px rgba(75, 92, 61, .20);
    transition: .2s ease;
}

.btn-danger:hover {
    opacity: .95;
    transform: translateY(-1px);
}

.btn-danger:disabled {
    opacity: .65;
    cursor: not-allowed;
    transform: none;
}

.flatpickr-calendar {
    background: var(--surface) !important;
    border: 1px solid var(--line) !important;
    box-shadow: var(--shadow) !important;
    border-radius: 18px !important;
    overflow: hidden;
}

.flatpickr-months .flatpickr-month,
.flatpickr-weekdays,
.flatpickr-weekday,
.flatpickr-current-month input.cur-year,
.flatpickr-current-month .flatpickr-monthDropdown-months,
.flatpickr-day {
    color: var(--text) !important;
}

.flatpickr-day.today {
    border-color: var(--green-block) !important;
}

.flatpickr-day.selected,
.flatpickr-day.startRange,
.flatpickr-day.endRange {
    background: var(--green-block) !important;
    border-color: var(--green-block) !important;
    color: #fff !important;
}

.flatpickr-day.inRange {
    background: rgba(145, 163, 123, .20) !important;
    border-color: transparent !important;
    color: var(--text) !important;
}

.flatpickr-day.flatpickr-disabled,
.flatpickr-day.prevMonthDay.flatpickr-disabled,
.flatpickr-day.nextMonthDay.flatpickr-disabled {
    color: #b65b5b !important;
    opacity: .85 !important;
    text-decoration: line-through !important;
    cursor: not-allowed !important;
}

.swal-dark-popup {
    background: var(--surface) !important;
    color: var(--text) !important;
    border: 1px solid var(--line) !important;
    border-radius: 24px !important;
    box-shadow: var(--shadow) !important;
}

.swal-dark-title {
    color: var(--text) !important;
    font-weight: 900 !important;
}

.swal2-html-container {
    color: var(--text-soft) !important;
}

.swal2-confirm.swal-dark-btn {
    background: var(--green-block) !important;
    color: #fff !important;
    border: none !important;
    border-radius: 12px !important;
    font-weight: 800 !important;
    padding: 11px 28px !important;
    box-shadow: none !important;
}

@media (max-width: 991px) {
    #col_preview_auto {
        margin-bottom: 20px;
    }

    .card-body {
        padding: 26px !important;
    }

    .preview-box img {
        height: 250px;
    }
}

@media (max-width: 575px) {
    section.container.py-4 {
        padding-top: 25px !important;
    }

    .card.bg-black {
        border-radius: 24px !important;
    }

    .card-body {
        padding: 22px !important;
    }

    .card-body h3 {
        font-size: 1.55rem;
    }

    .preview-box img {
        height: 220px;
    }

    .btn-danger {
        padding: 14px 18px !important;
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

                <?php if (!$usuario_logeado): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php#beneficios">Beneficios</a>
                    </li>
                <?php endif; ?>

                <li class="nav-item">
                    <a class="nav-link active" href="reservas.php">Cotizar</a>
                </li>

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
                        <a class="nav-link" href="index.php#nosotros">Nosotros</a>
                    </li>
                <?php endif; ?>

            </ul>

            <div class="nav-actions d-flex align-items-center" style="gap:10px; flex-wrap:wrap;">

                <?php if ($cliente_logeado): ?>

                    <span class="nav-login-link" style="cursor:default;">
                        Hola, <?= htmlspecialchars($cliente_nombre) ?>
                    </span>
                    <a href="../app/controllers/cerrar_sesion_cliente.php" class="nav-login-link">
                        Salir
                    </a>

                <?php elseif ($arrendador_logeado): ?>

                    <span class="nav-login-link" style="cursor:default;">
                        Hola, <?= htmlspecialchars($arrendador_logeado["nombres"] ?? "") ?>
                    </span>

                    <a href="LoginArrendador.php" class="nav-login-link">
                        Panel arrendador
                    </a>

                    <a href="../app/controllers/cerrar_sesion_arrendador.php" class="nav-login-link">
                        Salir
                    </a>

                <?php else: ?>

                    <a href="../app/index.php" class="nav-login-link">
                        Login
                    </a>

                    <a href="Autos.php" class="btn btn-search-now">
                        Buscar ahora
                    </a>

                <?php endif; ?>

            </div>

        </div>
    </div>
</nav>

    <div style="height:90px;"></div>

    <section class="container py-4">
        <div class="row g-4">
            <div class="col-lg-5" id="col_preview_auto" style="<?= $producto ? '' : 'display:none;' ?>">
                <div class="card bg-black border-secondary preview-box" id="preview_box">
                    <img
                        id="preview_img"
                        src="<?= htmlspecialchars($imgPreview) ?>"
                        alt="Auto"
                    >

                    <div class="card-body">
                        <h3 class="mb-2" id="preview_nombre">
                            <?= $producto ? htmlspecialchars($producto['nombre_producto']) : 'Selecciona un auto' ?>
                        </h3>

                        <p class="mb-2 muted-soft" id="preview_subtitulo">
                            <?= $producto ? htmlspecialchars($producto['marca'] . ' / ' . $producto['modelo'] . ' • ' . $producto['anio']) : '-' ?>
                        </p>

                        <hr class="border-secondary">

                        <div class="small">
                            <div class="info-line"><b>Tienda:</b> <span id="preview_tienda"><?= $producto ? htmlspecialchars($producto['nombre_tienda']) : '-' ?></span></div>
                            <div class="info-line"><b>Ciudad:</b> <span id="preview_ciudad"><?= $producto ? htmlspecialchars($producto['ciudad']) : '-' ?></span></div>
                            <div class="info-line"><b>Placa:</b> <span id="preview_placa"><?= $producto ? htmlspecialchars($producto['placa']) : '-' ?></span></div>
                            <div class="info-line"><b>Color:</b> <span id="preview_color"><?= $producto ? htmlspecialchars($producto['color'] ?? '-') : '-' ?></span></div>
                        </div>

                        <div class="mt-3 p-3 rounded border border-secondary preview-prices-box">
                            <div class="preview-price-line">
                                <span class="preview-price-label">Precio día:</span>
                                <span class="preview-price-value">S/ <span id="preview_precio_dia"><?= $producto ? number_format((float)$producto['precio_dia'], 2) : '0.00' ?></span></span>
                            </div>

                            <div class="preview-price-line">
                                <span class="preview-price-label">Precio hora:</span>
                                <span class="preview-price-value">S/ <span id="preview_precio_hora"><?= $producto ? number_format((float)$producto['precio_hora'], 2) : '0.00' ?></span></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="<?= $producto ? 'col-lg-7' : 'col-lg-8 mx-auto' ?>" id="col_form_reserva">
                <div class="card bg-black border-secondary">
                    <div class="card-body">
                        <h3 class="mb-4">Solicitud de reserva</h3>

                        <div class="alert alert-info">
                            <strong>Importante:</strong> Completa este primer paso y nos pondremos en contacto contigo
                            para continuar con el proceso de arrendamiento.
                        </div>

                        <form id="formReserva" onsubmit="return false;">
                            <input type="hidden" name="fecha_reserva" id="fecha_reserva">
                            <input type="hidden" name="fecha_inicio" id="fecha_inicio_real">
                            <input type="hidden" name="fecha_fin" id="fecha_fin_real">

                            <h5 class="mb-3">Déjanos tus datos</h5>

                            <div class="row g-3">
                                <div class="col-12">
                                   <input 
    type="text" 
    class="form-control" 
    name="nombres" 
    placeholder="Nombre *" 
    value="<?= h($cliente_nombre) ?>"
    <?= $cliente_logeado ? 'readonly' : 'required' ?>
>
                                </div>

                                <div class="col-md-6">
                                    <input 
    type="email" 
    class="form-control" 
    name="email" 
    placeholder="Email *" 
    value="<?= h($cliente_email) ?>"
    <?= $cliente_logeado ? 'readonly' : 'required' ?>
>
                                </div>

                                <div class="col-md-6">
                                   <input 
    type="text" 
    class="form-control" 
    name="numero_whatsapp" 
    placeholder="Celular *" 
    value="<?= h($cliente_whatsapp) ?>"
    <?= $cliente_logeado ? 'readonly' : 'required' ?>
>
                                </div>

                                <div class="col-12">
                                    <input 
    type="text" 
    class="form-control" 
    name="dni" 
    placeholder="DNI *" 
    value="<?= h($cliente_dni) ?>"
    <?= $cliente_logeado ? 'readonly' : 'required' ?>
>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Ciudad *</label>
                                    <select id="ciudad" class="form-select" required>
                                        <option value="">Selecciona ciudad</option>
                                        <?php while ($c = $resCiudad->fetch_assoc()): ?>
                                            <option value="<?= htmlspecialchars($c['ciudad']) ?>">
                                                <?= htmlspecialchars($c['ciudad']) ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Concesionario *</label>
                                    <select id="concesionario" class="form-select" required disabled>
                                        <option value="">Selecciona concesionario</option>
                                        <?php while ($t = $resTienda->fetch_assoc()): ?>
                                            <option
                                                value="<?= htmlspecialchars($t['nombre_tienda']) ?>"
                                                data-ciudad="<?= htmlspecialchars($t['ciudad']) ?>">
                                                <?= htmlspecialchars($t['nombre_tienda']) ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Auto *</label>
                                    <select name="id_producto" id="vehiculo" class="form-select" required disabled>
                                        <option value="">Selecciona auto</option>
                                        <?php while ($a = $resAutos->fetch_assoc()):
                                            $imgAuto = !empty($a['imagen']) ? $BASE_IMG . $a['imagen'] : "img/no-car.webp";
                                        ?>
                                            <option
                                                value="<?= (int)$a['id_producto'] ?>"
                                                data-ciudad="<?= htmlspecialchars($a['ciudad']) ?>"
                                                data-tienda="<?= htmlspecialchars($a['nombre_tienda']) ?>"
                                                data-nombre="<?= htmlspecialchars($a['nombre_producto']) ?>"
                                                data-marca="<?= htmlspecialchars($a['marca']) ?>"
                                                data-modelo="<?= htmlspecialchars($a['modelo']) ?>"
                                                data-anio="<?= htmlspecialchars($a['anio']) ?>"
                                                data-placa="<?= htmlspecialchars($a['placa']) ?>"
                                                data-color="<?= htmlspecialchars($a['color'] ?? '-') ?>"
                                                data-precio-dia="<?= htmlspecialchars($a['precio_dia']) ?>"
                                                data-precio-hora="<?= htmlspecialchars($a['precio_hora']) ?>"
                                                data-imagen="<?= htmlspecialchars($imgAuto) ?>"
                                                <?= ($id_producto === (int)$a['id_producto']) ? 'selected' : '' ?>
                                            >
                                                <?= htmlspecialchars($a['nombre_producto']) ?> - <?= htmlspecialchars($a['placa']) ?>
                                            </option>
                                        <?php endwhile; ?>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">¿Cuánto tiempo lo quieres? *</label>
                                    <select name="tipo_reserva" id="tipo_reserva" class="form-select" required>
                                        <option value="">Selecciona una opción</option>
                                        <option value="DIA">Días</option>
                                        <option value="HORA">Horas</option>
                                    </select>
                                </div>

                                <div class="col-12" id="bloque_dias" style="display:none;">
                                    <label class="form-label">Selecciona rango de fechas *</label>
                                    <input type="text" id="rango_dias" class="form-control" placeholder="Selecciona fechas" readonly>
                                </div>

                                <div class="col-12" id="bloque_horas" style="display:none;">
                                    <label class="form-label">Selecciona fecha *</label>
                                    <input type="text" id="fecha_hora" class="form-control mb-2" placeholder="Selecciona fecha" readonly>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <input type="time" name="hora_inicio" id="hora_inicio" class="form-control">
                                        </div>
                                        <div class="col-md-6">
                                            <input type="time" name="hora_fin" id="hora_fin" class="form-control">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 terms-box mt-2">
                                    <label class="d-block">
                                        <input type="checkbox" class="form-check-input me-2" required>
                                        Acepto que CarRentbit utilice mi información para los fines contenidos en la cláusula.
                                        <a href="#">Ver detalle</a>
                                    </label>

                                    <label class="d-block mt-2">
                                        <input type="checkbox" class="form-check-input me-2" required>
                                        Al enviar el formulario, acepto los términos y condiciones y la política de privacidad. *
                                    </label>

                                    <p class="mt-2 mb-0">
                                        (*) Todos los datos son obligatorios, complétalos para obtener una cotización real.
                                    </p>
                                </div>
                            </div>

                            <div class="mt-4 d-grid">
                                <button type="button" onclick="enviarReserva()" class="btn btn-danger btn-lg">
                                    Enviar solicitud de reserva
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const bloqueadasPorProducto = <?= json_encode($bloqueadasPorProducto, JSON_UNESCAPED_UNICODE) ?>;

        const ciudad = document.getElementById("ciudad");
        const concesionario = document.getElementById("concesionario");
        const vehiculo = document.getElementById("vehiculo");
        const tipoReserva = document.getElementById("tipo_reserva");

        const bloqueDias = document.getElementById("bloque_dias");
        const bloqueHoras = document.getElementById("bloque_horas");

        const fechaReserva = document.getElementById("fecha_reserva");
        const fechaInicioReal = document.getElementById("fecha_inicio_real");
        const fechaFinReal = document.getElementById("fecha_fin_real");

        const horaInicio = document.getElementById("hora_inicio");
        const horaFin = document.getElementById("hora_fin");

        const previewImg = document.getElementById("preview_img");
        const previewNombre = document.getElementById("preview_nombre");
        const previewSubtitulo = document.getElementById("preview_subtitulo");
        const previewTienda = document.getElementById("preview_tienda");
        const previewCiudad = document.getElementById("preview_ciudad");
        const previewPlaca = document.getElementById("preview_placa");
        const previewColor = document.getElementById("preview_color");
        const previewPrecioDia = document.getElementById("preview_precio_dia");
        const previewPrecioHora = document.getElementById("preview_precio_hora");
        const colPreviewAuto = document.getElementById("col_preview_auto");
        const colFormReserva = document.getElementById("col_form_reserva");

        let fpDias = null;
        let fpHora = null;

        const now = new Date();
        fechaReserva.value = now.toISOString().slice(0, 16);

        function limpiarPreviewAuto() {
    if (colPreviewAuto) {
        colPreviewAuto.style.display = "none";
    }

    if (colFormReserva) {
        colFormReserva.className = "col-lg-8 mx-auto";
    }

    previewImg.src = "img/no-car.webp";
    previewNombre.textContent = "Selecciona un auto";
    previewSubtitulo.textContent = "-";
    previewTienda.textContent = "-";
    previewCiudad.textContent = "-";
    previewPlaca.textContent = "-";
    previewColor.textContent = "-";
    previewPrecioDia.textContent = "0.00";
    previewPrecioHora.textContent = "0.00";
}

        function obtenerFechasBloqueadasProducto() {
            const pid = vehiculo.value;
            if (!pid || !bloqueadasPorProducto[pid]) {
                return [];
            }
            return bloqueadasPorProducto[pid];
        }

        function reiniciarCalendarios() {
            fechaInicioReal.value = "";
            fechaFinReal.value = "";
            document.getElementById("rango_dias").value = "";
            document.getElementById("fecha_hora").value = "";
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
            const fechaHora = document.getElementById("fecha_hora").value;

            if (tipoReserva.value !== "HORA") {
                return;
            }

            if (fechaHora && horaInicio.value) {
                fechaInicioReal.value = fechaHora + "T" + horaInicio.value;
            } else {
                fechaInicioReal.value = "";
            }

            if (fechaHora && horaFin.value) {
                fechaFinReal.value = fechaHora + "T" + horaFin.value;
            } else {
                fechaFinReal.value = "";
            }
        }

        function filtrarConcesionarios() {
            const ciudadSeleccionada = ciudad.value;

            concesionario.value = "";
            vehiculo.value = "";
            vehiculo.disabled = true;
            limpiarPreviewAuto();
            reiniciarCalendarios();

            Array.from(concesionario.options).forEach(option => {
                if (!option.value) {
                    option.hidden = false;
                    return;
                }
                option.hidden = option.dataset.ciudad !== ciudadSeleccionada;
            });

            concesionario.disabled = !ciudadSeleccionada;
        }

        function filtrarVehiculos() {
            const ciudadSeleccionada = ciudad.value;
            const tiendaSeleccionada = concesionario.value;

            vehiculo.value = "";
            limpiarPreviewAuto();
            reiniciarCalendarios();

            Array.from(vehiculo.options).forEach(option => {
                if (!option.value) {
                    option.hidden = false;
                    return;
                }

                const coincideCiudad = option.dataset.ciudad === ciudadSeleccionada;
                const coincideTienda = option.dataset.tienda === tiendaSeleccionada;

                option.hidden = !(coincideCiudad && coincideTienda);
            });

            vehiculo.disabled = !(ciudadSeleccionada && tiendaSeleccionada);
        }

        function actualizarPreviewAuto() {
    const opt = vehiculo.options[vehiculo.selectedIndex];

    if (!opt || !opt.value) {
        limpiarPreviewAuto();
        reiniciarCalendarios();
        return;
    }

    if (colPreviewAuto) {
        colPreviewAuto.style.display = "";
    }

    if (colFormReserva) {
        colFormReserva.className = "col-lg-7";
    }

    previewImg.src = opt.dataset.imagen || "img/no-car.webp";
    previewNombre.textContent = opt.dataset.nombre || "-";
    previewSubtitulo.textContent = `${opt.dataset.marca || "-"} / ${opt.dataset.modelo || "-"} • ${opt.dataset.anio || "-"}`;
    previewTienda.textContent = opt.dataset.tienda || "-";
    previewCiudad.textContent = opt.dataset.ciudad || "-";
    previewPlaca.textContent = opt.dataset.placa || "-";
    previewColor.textContent = opt.dataset.color || "-";
    previewPrecioDia.textContent = parseFloat(opt.dataset.precioDia || 0).toFixed(2);
    previewPrecioHora.textContent = parseFloat(opt.dataset.precioHora || 0).toFixed(2);

    reiniciarCalendarios();
}

        function cambiarTipoReserva() {
            bloqueDias.style.display = tipoReserva.value === "DIA" ? "block" : "none";
            bloqueHoras.style.display = tipoReserva.value === "HORA" ? "block" : "none";

            fechaInicioReal.value = "";
            fechaFinReal.value = "";

            document.getElementById("rango_dias").value = "";
            document.getElementById("fecha_hora").value = "";
            horaInicio.value = "";
            horaFin.value = "";
        }

        ciudad.addEventListener("change", filtrarConcesionarios);
        concesionario.addEventListener("change", filtrarVehiculos);
        vehiculo.addEventListener("change", actualizarPreviewAuto);
        tipoReserva.addEventListener("change", cambiarTipoReserva);
        horaInicio.addEventListener("change", sincronizarHoras);
        horaFin.addEventListener("change", sincronizarHoras);

        reiniciarCalendarios();

        <?php if ($producto): ?>
            ciudad.value = <?= json_encode($producto['ciudad']) ?>;
            filtrarConcesionarios();
            concesionario.value = <?= json_encode($producto['nombre_tienda']) ?>;
            filtrarVehiculos();
            vehiculo.value = <?= json_encode((string)$producto['id_producto']) ?>;
            actualizarPreviewAuto();
        <?php endif; ?>

        function alertaError(titulo, mensaje) {
    Swal.fire({
        icon: "error",
        title: titulo,
        text: mensaje,
        background: "#181b20",
        color: "#f5f5f5",
        confirmButtonText: "Entendido",
        confirmButtonColor: "#dc3545",
        customClass: {
            popup: "swal-dark-popup",
            title: "swal-dark-title",
            confirmButton: "swal-dark-btn"
        }
    });
}

function enviarReserva() {

    if (!vehiculo.value) {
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

    const form = document.getElementById("formReserva");
    const datos = new FormData(form);

    // 👇 IMPORTANTE: enviamos ciudad y concesionario
    datos.set("ciudad", ciudad.value || "");
    datos.set("concesionario", concesionario.value || "");

    const boton = document.querySelector('button[onclick="enviarReserva()"]');
    const textoOriginal = boton.innerHTML;

    boton.disabled = true;
    boton.innerHTML = '⏳ Enviando solicitud...';

    fetch("../app/controllers/ReservaWebController.php", {
        method: "POST",
        body: datos
    })
    .then(res => res.json())
    .then(data => {

        if (data.status === "ok") {

            Swal.fire({
                icon: "success",
                title: "Reserva enviada",
                html: `
                    <div style="text-align:left; font-size:15px; line-height:1.6;">
                        
                        <p style="margin:0 0 10px 0; color:#e9ecef;">
                            Tu solicitud fue registrada correctamente.
                        </p>

                        <p style="margin:4px 0; color:#ffffff;">
                            <b>Auto:</b> ${data.auto}
                        </p>

                        <hr style="border:0; border-top:1px solid #3b4148; margin:14px 0;">

                        <p style="margin:0; color:#b0b8c1;">
                            📲 En breve recibirás un mensaje por WhatsApp
                            con los detalles y opciones de pago.
                        </p>

                    </div>
                `,
                background: "#181b20",
                color: "#f5f5f5",
                confirmButtonText: "Aceptar",
                confirmButtonColor: "#dc3545",
                customClass: {
                    popup: "swal-dark-popup",
                    title: "swal-dark-title",
                    confirmButton: "swal-dark-btn"
                }
            }).then(() => {

                form.reset();
                ciudad.value = "";
                concesionario.value = "";
                vehiculo.value = "";
                concesionario.disabled = true;
                vehiculo.disabled = true;

                limpiarPreviewAuto();
                cambiarTipoReserva();
                reiniciarCalendarios();
            });

        } else {
            alertaError(
                "No se pudo registrar la reserva",
                data.msg || "Ocurrió un problema al procesar la solicitud."
            );
        }
    })
    .catch(() => {
        alertaError("Error", "No se pudo enviar la reserva.");
    })
    .finally(() => {
        boton.disabled = false;
        boton.innerHTML = textoOriginal;
    });
}
    </script>
</body>
</html>