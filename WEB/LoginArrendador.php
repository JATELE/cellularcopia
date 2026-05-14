<?php
session_name("RENTAOO_ARRENDADOR");
session_start();


if (!isset($_SESSION["arrendador_web"])) {
    header("Location: ../app/index.php?tipo=arrendador");
    exit;
}

$arrendador = $_SESSION["arrendador_web"];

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

function estadoClase($estado)
{
    $estado = strtoupper(trim($estado));

    if ($estado === "APROBADA") return "success";
    if ($estado === "RECHAZADA") return "danger";
    if ($estado === "FINALIZADA") return "secondary";

    return "warning";
}

$id_arrendador = (int)($arrendador["id_arrendador"] ?? 0);

$sql = "SELECT 
            r.id_reserva,
            r.id_cliente,
            r.id_producto,
            r.fecha_reserva,
            r.fecha_inicio,
            r.fecha_fin,
            r.tipo_reserva,
            r.monto_total,
            r.deposito,
            r.observaciones,
            r.estado_reserva,

            cc.id_calificacion AS id_calificacion_cliente,

            c.nombres AS cliente_nombres,
            c.dni AS cliente_dni,
            c.email AS cliente_email,
            c.numero_whatsapp AS cliente_whatsapp,

            p.nombre_producto,
            p.modelo,
            p.marca,
            p.placa,
            p.imagen,
            p.precio_dia,
            p.precio_hora
        FROM reserva r
        INNER JOIN producto p ON p.id_producto = r.id_producto
        INNER JOIN cliente c ON c.id_cliente = r.id_cliente
        LEFT JOIN calificaciones_cliente cc 
            ON cc.id_reserva = r.id_reserva
            AND cc.id_arrendador = p.id_arrendador
        WHERE p.id_arrendador = ?
        ORDER BY r.id_reserva DESC";

$stmt = $db->prepare($sql);

if (!$stmt) {
    die("Error en la consulta de reservas: " . $db->error);
}

$stmt->bind_param("i", $id_arrendador);
$stmt->execute();
$res = $stmt->get_result();

$reservas = [];

while ($fila = $res->fetch_assoc()) {
    $fila["imagen_url"] = !empty($fila["imagen"])
        ? "../uploads/productos/" . $fila["imagen"]
        : "img/no-car.webp";

    $reservas[] = $fila;
}

$total = count($reservas);
$pendientes = 0;
$aprobadas = 0;
$rechazadas = 0;
$finalizadas = 0;

foreach ($reservas as $r) {
    $estado = strtoupper(trim($r["estado_reserva"] ?? ""));

    if ($estado === "PROCESO") $pendientes++;
    if ($estado === "APROBADA") $aprobadas++;
    if ($estado === "RECHAZADA") $rechazadas++;
    if ($estado === "FINALIZADA") $finalizadas++;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Arrendador - CarRentbit</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            background: #f5f7fb;
        }

        .panel-wrap {
            padding-top: 120px;
            padding-bottom: 60px;
        }

        .panel-hero {
            background: linear-gradient(135deg, #111827, #1f2937);
            color: #fff;
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 15px 40px rgba(0,0,0,.18);
        }

        .panel-hero h1 {
            font-size: 2rem;
            margin-bottom: 8px;
        }

        .tabs-arrendador .btn {
            border-radius: 999px;
            padding: 9px 18px;
            font-weight: 700;
        }

        .alert-recomendacion {
            background: #fff7ed;
            border: 1px solid #fed7aa;
            color: #7c2d12;
            border-radius: 20px;
            padding: 22px;
            box-shadow: 0 10px 25px rgba(0,0,0,.05);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .stat-box {
            background: #fff;
            border-radius: 18px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,.06);
        }

        .stat-box h3 {
            font-size: 2rem;
            margin: 0;
            font-weight: 800;
        }

        .stat-box p {
            margin: 0;
            color: #6c757d;
        }

        .reserva-card {
            background: #fff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 28px rgba(0,0,0,.07);
            border: 1px solid rgba(0,0,0,.05);
            height: 100%;
        }

        .reserva-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            background: #f2f2f2;
        }

        .reserva-body {
            padding: 18px;
        }

        .reserva-title {
            font-weight: 800;
            font-size: 1.15rem;
            margin-bottom: 6px;
        }

        .reserva-sub {
            color: #6c757d;
            font-size: .95rem;
            margin-bottom: 10px;
        }

        .cliente-box {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 12px;
            margin-bottom: 14px;
            font-size: .95rem;
        }

        .reserva-data {
            font-size: .95rem;
            color: #222;
            line-height: 1.7;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 16px;
        }

        .panel-empty {
            text-align: center;
            padding: 60px 20px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,.06);
        }

        .navbar-clean {
            background: #fff;
            box-shadow: 0 8px 25px rgba(0,0,0,.08);
        }

        .logo-navbar {
            height: 54px;
        }

        .nav-login-link {
            text-decoration: none;
            color: #111827;
            font-weight: 600;
        }

        .auto-toolbar {
            background: #fff;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,.06);
            margin-bottom: 22px;
        }

        .auto-card {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            height: 100%;
            box-shadow: 0 10px 28px rgba(0,0,0,.07);
            border: 1px solid rgba(0,0,0,.05);
        }

        .auto-img {
            width: 100%;
            height: 215px;
            object-fit: cover;
            background: #e5e7eb;
        }

        .auto-body {
            padding: 18px;
        }

        .auto-title {
            font-size: 1.1rem;
            font-weight: 800;
            color: #111827;
            margin-bottom: 4px;
        }

        .auto-sub {
            color: #6b7280;
            font-size: .95rem;
        }

        .auto-price-box {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            padding: 12px;
            margin-top: 12px;
        }

        .modal-content {
            border-radius: 20px;
            border: 0;
            overflow: hidden;
        }

        .modal-header {
            background: #111827;
            color: #fff;
        }

        .modal-header .btn-close {
            filter: invert(1);
        }

        .form-label {
            font-weight: 700;
            color: #111827;
        }

        .form-control,
        .form-select {
            border-radius: 12px;
            padding: 10px 12px;
        }

        @media (max-width: 992px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 576px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .panel-wrap {
                padding-top: 100px;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top navbar-clean">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="img/rentaoo.png" alt="CarRentbit" class="logo-navbar">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarArrendador">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarArrendador">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="LoginArrendador.php"></a>
                </li>
            </ul>

            <div class="d-flex align-items-center" style="gap:10px; flex-wrap:wrap;">
                <span class="nav-login-link" style="cursor:default;">
                    Hola, <?= h($arrendador["nombres"] ?? "") ?>
                </span>

                <a href="../app/controllers/cerrar_sesion_arrendador.php" class="nav-login-link">
                    Salir
                </a>
            </div>
        </div>
    </div>
</nav>

<div class="container panel-wrap">

    <div class="panel-hero mb-4">
        <div class="mb-4 d-flex gap-2 flex-wrap tabs-arrendador">
            <button id="btn_tab_reservas" class="btn btn-light" onclick="mostrarSeccion('reservas')">
                Reservas
            </button>

            <button id="btn_tab_autos" class="btn btn-outline-light" onclick="mostrarSeccion('autos')">
                Mis autos
            </button>
            <button id="btn_tab_beneficios" class="btn btn-outline-light" onclick="mostrarSeccion('beneficios')">
    Beneficios
</button>
<button id="btn_tab_calificaciones" class="btn btn-outline-light" onclick="mostrarSeccion('calificaciones')">
    Calificaciones
</button>
        </div>

        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <h1>Panel del arrendador</h1>
                <p class="mb-2">
                    Desde aquí puedes revisar tus solicitudes de reserva y gestionar los autos que publicas en Rentaoo.
                </p>

                <div>
                    <strong><?= h(($arrendador["nombres"] ?? "") . " " . ($arrendador["apellidos"] ?? "")) ?></strong><br>
                    <?= h($arrendador["email"] ?? "") ?><br>
                    DNI: <?= h($arrendador["dni"] ?? "") ?>
                </div>
            </div>

            <div class="col-lg-4 text-lg-end">
                <span class="badge bg-light text-dark fs-6">
                    Propietario particular
                </span>
            </div>
        </div>
    </div>

    <div class="alert-recomendacion mb-4">
        <h5 class="fw-bold mb-2">Recomendación importante antes de entregar tu vehículo</h5>

        <p class="mb-2">
            Recuerda que Rentaoo / CarRentbit funciona como un puente entre el arrendador y la persona interesada en alquilar el auto.
            Antes de entregar el vehículo, valida personalmente los documentos del cliente.
        </p>

        <ul class="mb-0">
            <li>Pide foto del DNI por ambos lados.</li>
            <li>Pide foto de la licencia de conducir vigente por ambos lados.</li>
            <li>Verifica que el nombre del DNI coincida con la licencia.</li>
            <li>Confirma el número de WhatsApp del cliente.</li>
            <li>Deja evidencia del estado del vehículo con fotos antes de entregarlo.</li>
            <li>Registra kilometraje inicial, combustible y observaciones.</li>
            <li>No entregues el vehículo si los datos no coinciden o si tienes dudas.</li>
        </ul>
    </div>

    <div id="seccion_reservas">

        <div class="stats-grid mb-4">
            <div class="stat-box">
                <h3><?= $total ?></h3>
                <p>Total reservas</p>
            </div>

            <div class="stat-box">
                <h3><?= $pendientes ?></h3>
                <p>En proceso</p>
            </div>

            <div class="stat-box">
                <h3><?= $aprobadas ?></h3>
                <p>Aprobadas</p>
            </div>

            <div class="stat-box">
                <h3><?= $rechazadas ?></h3>
                <p>Rechazadas</p>
            </div>
        </div>

        <?php if (empty($reservas)): ?>
            <div class="panel-empty">
                <h3>Aún no tienes reservas para tus autos</h3>
                <p class="text-muted">Cuando un cliente solicite uno de tus autos, aparecerá aquí.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($reservas as $r): ?>
                    <?php
                        $estado = strtoupper(trim($r["estado_reserva"] ?? "PROCESO"));
                        $clase = estadoClase($estado);

                        $clienteNombre = trim($r["cliente_nombres"] ?? "");
                        $whatsappRaw = trim($r["cliente_whatsapp"] ?? "");
                        $whatsapp = preg_replace('/\D+/', '', $whatsappRaw);

                        if ($whatsapp !== "" && strlen($whatsapp) === 9) {
                            $whatsapp = "51" . $whatsapp;
                        }

                        $mensajeWa = "Hola " . $clienteNombre .
                            ", soy el arrendador del vehículo " .
                            ($r["nombre_producto"] ?? "") . " " .
                            ($r["marca"] ?? "") .
                            ". Te escribo sobre tu reserva N° " .
                            ($r["id_reserva"] ?? "") .
                            ". Por favor envíame foto de tu DNI y licencia de conducir por ambos lados para validar la reserva.";

                        $urlWa = $whatsapp !== ""
                            ? "https://wa.me/" . $whatsapp . "?text=" . urlencode($mensajeWa)
                            : "";
                    ?>

                    <div class="col-lg-6">
                        <div class="reserva-card">
                            <img src="<?= h($r["imagen_url"]) ?>" alt="<?= h($r["nombre_producto"]) ?>" class="reserva-img">

                            <div class="reserva-body">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <div>
                                        <div class="reserva-title">
                                            <?= h($r["nombre_producto"]) ?>
                                        </div>

                                        <div class="reserva-sub">
                                            <?= h($r["marca"] ?? "") ?> / <?= h($r["modelo"] ?? "") ?>

                                            <?php if (!empty($r["placa"])): ?>
                                                - <?= h($r["placa"]) ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <span class="badge bg-<?= h($clase) ?>" style="font-size:.9rem;">
                                        <?= h($estado) ?>
                                    </span>
                                </div>

                                <div class="cliente-box">
                                    <strong>Cliente solicitante</strong><br>
                                    <?= h($clienteNombre) ?><br>
                                    DNI: <?= h($r["cliente_dni"] ?? "") ?><br>
                                    Correo: <?= h($r["cliente_email"] ?? "") ?><br>
                                    WhatsApp: <?= h($whatsappRaw) ?>
                                </div>

                                <div class="reserva-data">
                                    <div><strong>N° reserva:</strong> <?= h($r["id_reserva"]) ?></div>
                                    <div><strong>Fecha reserva:</strong> <?= h($r["fecha_reserva"]) ?></div>
                                    <div><strong>Inicio:</strong> <?= h($r["fecha_inicio"]) ?></div>
                                    <div><strong>Fin:</strong> <?= h($r["fecha_fin"]) ?></div>
                                    <div><strong>Tipo:</strong> <?= h($r["tipo_reserva"]) ?></div>
                                    <div><strong>Monto:</strong> S/ <?= h($r["monto_total"] ?? "0.00") ?></div>
                                    <div><strong>Depósito:</strong> S/ <?= h($r["deposito"] ?? "0.00") ?></div>

                                    <?php if (!empty($r["observaciones"])): ?>
                                        <div><strong>Observaciones:</strong> <?= h($r["observaciones"]) ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="action-buttons">
    <?php if ($estado === "PROCESO"): ?>

        <button type="button"
                class="btn btn-success btnCambiarEstado"
                data-id="<?= h($r["id_reserva"]) ?>"
                data-accion="aprobar">
            Aceptar reserva
        </button>

        <button type="button"
                class="btn btn-danger btnCambiarEstado"
                data-id="<?= h($r["id_reserva"]) ?>"
                data-accion="rechazar">
            Rechazar reserva
        </button>

    <?php elseif ($estado === "APROBADA"): ?>

        <button type="button"
                class="btn btn-primary btnCambiarEstado"
                data-id="<?= h($r["id_reserva"]) ?>"
                data-accion="finalizar">
            Finalizar reserva
        </button>

        <span class="badge bg-info text-dark" style="padding:10px;">
            Recuerda finalizar cuando el cliente devuelva el vehículo.
        </span>

    <?php elseif ($estado === "FINALIZADA"): ?>

        <button type="button" class="btn btn-secondary" disabled>
            Reserva FINALIZADA
        </button>

       <?php if (empty($r["id_calificacion_cliente"])): ?>

    <button type="button"
            class="btn btn-warning btnCalificarCliente"
            data-id-reserva="<?= h($r["id_reserva"]) ?>"
            data-id-cliente="<?= h($r["id_cliente"]) ?>"
            data-id-producto="<?= h($r["id_producto"]) ?>"
            data-cliente="<?= h($clienteNombre) ?>">
        Calificar cliente
    </button>

<?php else: ?>

    <button type="button" class="btn btn-success" disabled>
        Cliente calificado
    </button>

<?php endif; ?>

    <?php else: ?>

        <button type="button" class="btn btn-secondary" disabled>
            Reserva <?= h($estado) ?>
        </button>

    <?php endif; ?>

    <?php if ($urlWa !== ""): ?>
        <a href="<?= h($urlWa) ?>" class="btn btn-outline-success" target="_blank">
            Pedir documentos por WhatsApp
        </a>
    <?php endif; ?>
</div>
                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>

    <div id="seccion_autos" style="display:none;">
        <div class="auto-toolbar">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h3 class="mb-1">Mis autos</h3>
                    <p class="text-muted mb-0">
                        Gestiona tus vehículos publicados, edita información y bloquea fechas no disponibles.
                    </p>
                </div>

                <button class="btn btn-success" type="button" onclick="abrirModalNuevoAuto()">
                    + Nuevo auto
                </button>
            </div>
        </div>

        <div class="row g-4" id="grid_autos_arrendador"></div>
    </div>
    <div id="seccion_beneficios" style="display:none;">
    <div class="auto-toolbar">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h3 class="mb-1">Mis beneficios</h3>
                <p class="text-muted mb-0">
                    Aquí podrás ver los beneficios disponibles para ti según tu nivel, reservas y calificación.
                </p>
            </div>
        </div>
    </div>

    <div class="row g-4" id="grid_beneficios_arrendador">
        <div class="col-12">
            <div class="panel-empty">
                <h3>Beneficios próximamente</h3>
                <p class="text-muted">
                    En esta sección aparecerán los descuentos, cupones y promociones disponibles para arrendadores.
                </p>
            </div>
        </div>
    </div>
</div>
        <div id="seccion_calificaciones" style="display:none;">
    <div class="auto-toolbar">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h3 class="mb-1">Mis calificaciones</h3>
                <p class="text-muted mb-0">
                    Revisa el rendimiento de tus autos según las reseñas de los clientes.
                </p>
            </div>

            <div style="min-width:260px;">
                <label class="form-label mb-1">Ordenar por</label>
                <select id="orden_calificaciones" class="form-select" onchange="ordenarCalificacionesArrendador()">
                    <option value="altas">Calificaciones altas</option>
                    <option value="bajas">Calificaciones bajas</option>
                    <option value="nivel">Por nivel</option>
                </select>
            </div>
        </div>
    </div>

    <div id="resumen_calificaciones_arrendador" class="stats-grid mb-4"></div>

    <div class="row g-4" id="grid_calificaciones_arrendador">
</div>

</div>
</div> 

<div class="modal fade" id="modalAutoArrendador" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <form id="formAutoArrendador" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="tituloModalAuto">Registrar auto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="accion" id="accion_auto" value="registrar_mi_auto">
                    <input type="hidden" name="id_producto" id="id_producto">
                    <input type="hidden" name="imagen_actual" id="imagen_actual">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombre del auto</label>
                            <input type="text" class="form-control" name="nombre_producto" id="nombre_producto" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Marca</label>
                            <input type="text" class="form-control" name="marca" id="marca" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Modelo</label>
                            <input type="text" class="form-control" name="modelo" id="modelo" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Año</label>
                            <input type="number" class="form-control" name="anio" id="anio" min="1900" max="2100">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Categoría</label>
                            <input type="text" class="form-control" name="categoria" id="categoria" placeholder="Sedán, SUV, Hatchback" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Pasajeros</label>
                            <input type="number" class="form-control" name="pasajeros" id="pasajeros" min="1">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Transmisión</label>
                            <select class="form-select" name="transmision" id="transmision" required>
                                <option value="">Seleccionar</option>
                                <option value="Mecánica">Mecánica</option>
                                <option value="Automática">Automática</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Color</label>
                            <input type="text" class="form-control" name="color" id="color">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Placa</label>
                            <input type="text" class="form-control" name="placa" id="placa" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Precio por día</label>
                            <input type="number" step="0.01" class="form-control" name="precio_dia" id="precio_dia" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Precio por hora</label>
                            <input type="number" step="0.01" class="form-control" name="precio_hora" id="precio_hora" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Estado</label>
                            <select class="form-select" name="estado" id="estado">
                                <option value="DISPONIBLE">DISPONIBLE</option>
                                <option value="NO_DISPONIBLE">NO DISPONIBLE</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Imagen del auto</label>
                            <input type="file" class="form-control" name="imagen" id="imagen" accept="image/jpeg,image/png,image/webp">
                            <small class="text-muted">
                                Si editas y no seleccionas una nueva imagen, se conservará la imagen actual.
                            </small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Vista previa</label>
                            <div>
                                <img id="preview_auto" src="img/no-car.webp" style="width:100%; max-height:180px; object-fit:cover; border-radius:14px; border:1px solid #ddd;">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-success">
                        Guardar auto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="modalCalificarCliente" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="formCalificarCliente">
                <div class="modal-header">
                    <h5 class="modal-title">Calificar cliente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id_reserva" id="cal_id_reserva">
                    <input type="hidden" name="id_cliente" id="cal_id_cliente">
                    <input type="hidden" name="id_producto" id="cal_id_producto">

                    <div class="alert alert-info">
                        Vas a calificar a: <strong id="cal_nombre_cliente"></strong>
                    </div>

                    <label class="form-label">Puntuación</label>
                    <select class="form-select mb-3" name="puntuacion" id="cal_puntuacion" required>
                        <option value="">Seleccionar</option>
                        <option value="5">⭐⭐⭐⭐⭐ Excelente</option>
                        <option value="4">⭐⭐⭐⭐ Bueno</option>
                        <option value="3">⭐⭐⭐ Regular</option>
                        <option value="2">⭐⭐ Bajo</option>
                        <option value="1">⭐ Malo</option>
                    </select>

                    <label class="form-label">Comentario</label>
                    <textarea class="form-control" name="comentario" id="cal_comentario" rows="4"
                        placeholder="Ejemplo: El cliente devolvió el auto sucio, llegó tarde o cuidó muy bien el vehículo."></textarea>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-warning">
                        Guardar calificación
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
const modalCalificarCliente = new bootstrap.Modal(document.getElementById("modalCalificarCliente"));

document.querySelectorAll(".btnCalificarCliente").forEach(btn => {
    btn.addEventListener("click", function () {
        document.getElementById("cal_id_reserva").value = this.dataset.idReserva;
        document.getElementById("cal_id_cliente").value = this.dataset.idCliente;
        document.getElementById("cal_id_producto").value = this.dataset.idProducto;
        document.getElementById("cal_nombre_cliente").innerText = this.dataset.cliente || "Cliente";

        document.getElementById("cal_puntuacion").value = "";
        document.getElementById("cal_comentario").value = "";

        modalCalificarCliente.show();
    });
});

document.getElementById("formCalificarCliente").addEventListener("submit", function (e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch("../app/controllers/CalificacionClienteController.php", {
        method: "POST",
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.ok) {
            Swal.fire("Correcto", data.msg, "success").then(() => {
                modalCalificarCliente.hide();
                location.reload();
            });
        } else {
            Swal.fire("Error", data.msg || "No se pudo guardar la calificación.", "error");
        }
    })
    .catch(() => {
        Swal.fire("Error", "No se pudo conectar con el servidor.", "error");
    });
});
const modalAutoArrendador = new bootstrap.Modal(document.getElementById("modalAutoArrendador"));

document.querySelectorAll('.btnCambiarEstado').forEach(btn => {
    btn.addEventListener('click', function () {
        const idReserva = this.dataset.id;
        const accion = this.dataset.accion;

        let texto = '¿Deseas cambiar el estado de esta reserva?';
let confirmText = 'Sí, confirmar';

if (accion === 'aprobar') {
    texto = '¿Deseas aceptar esta reserva?';
    confirmText = 'Sí, aceptar';
}

if (accion === 'rechazar') {
    texto = '¿Deseas rechazar esta reserva?';
    confirmText = 'Sí, rechazar';
}

if (accion === 'finalizar') {
    texto = '¿Deseas finalizar esta reserva?';
    confirmText = 'Sí, finalizar';
}

        Swal.fire({
            title: texto,
            text: 'Esta acción cambiará el estado de la reserva.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: confirmText,
            cancelButtonText: 'Cancelar'
        }).then(result => {
            if (!result.isConfirmed) return;

            const formData = new FormData();
            formData.append('id_reserva', idReserva);
            formData.append('accion', accion);

            fetch('../app/controllers/ReservaArrendadorController.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.ok) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Correcto',
                        text: data.msg
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.msg
                    });
                }
            })
            .catch(() => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo procesar la solicitud.'
                });
            });
        });
    });
});


function mostrarSeccion(seccion) {
    const reservas = document.getElementById("seccion_reservas");
    const autos = document.getElementById("seccion_autos");
    const beneficios = document.getElementById("seccion_beneficios");
    const calificaciones = document.getElementById("seccion_calificaciones");

    const btnReservas = document.getElementById("btn_tab_reservas");
    const btnAutos = document.getElementById("btn_tab_autos");
    const btnBeneficios = document.getElementById("btn_tab_beneficios");
    const btnCalificaciones = document.getElementById("btn_tab_calificaciones");

    reservas.style.display = "none";
    autos.style.display = "none";
    beneficios.style.display = "none";
    calificaciones.style.display = "none";

    btnReservas.className = "btn btn-outline-light";
    btnAutos.className = "btn btn-outline-light";
    btnBeneficios.className = "btn btn-outline-light";
    btnCalificaciones.className = "btn btn-outline-light";

    if (seccion === "reservas") {
        reservas.style.display = "block";
        btnReservas.className = "btn btn-light";
    }

    if (seccion === "autos") {
        autos.style.display = "block";
        btnAutos.className = "btn btn-light";
        cargarMisAutos();
    }

    if (seccion === "beneficios") {
        beneficios.style.display = "block";
        btnBeneficios.className = "btn btn-light";
        cargarBeneficiosArrendadorWeb();
    }

    if (seccion === "calificaciones") {
        calificaciones.style.display = "block";
        btnCalificaciones.className = "btn btn-light";
        cargarCalificacionesArrendador();
    }
}

function limpiarFormularioAuto() {
    document.getElementById("formAutoArrendador").reset();
    document.getElementById("accion_auto").value = "registrar_mi_auto";
    document.getElementById("id_producto").value = "";
    document.getElementById("imagen_actual").value = "";
    document.getElementById("preview_auto").src = "img/no-car.webp";
    document.getElementById("tituloModalAuto").innerText = "Registrar auto";
}

function abrirModalNuevoAuto() {
    limpiarFormularioAuto();
    modalAutoArrendador.show();
}

document.getElementById("imagen").addEventListener("change", function () {
    const file = this.files[0];

    if (!file) {
        return;
    }

    const reader = new FileReader();

    reader.onload = function (e) {
        document.getElementById("preview_auto").src = e.target.result;
    };

    reader.readAsDataURL(file);
});

document.getElementById("formAutoArrendador").addEventListener("submit", function (e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch("../app/controllers/ProductoArrendadorController.php", {
        method: "POST",
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.ok) {
            Swal.fire({
                icon: "success",
                title: "Correcto",
                text: data.msg
            });

            modalAutoArrendador.hide();
            cargarMisAutos();
        } else {
            Swal.fire("Error", data.msg || "No se pudo guardar el auto.", "error");
        }
    })
    .catch(() => {
        Swal.fire("Error", "No se pudo conectar con el servidor.", "error");
    });
});

let calificacionesArrendadorData = [];

function cargarCalificacionesArrendador() {
    const grid = document.getElementById("grid_calificaciones_arrendador");
    const resumen = document.getElementById("resumen_calificaciones_arrendador");

    if (!grid || !resumen) return;

    grid.innerHTML = `
        <div class="col-12">
            <div class="panel-empty">
                <h3>Cargando calificaciones...</h3>
            </div>
        </div>
    `;

    fetch("../app/controllers/CalificacionesArrendadorController.php")
        .then(r => r.json())
        .then(data => {
            if (!data.ok) {
                resumen.innerHTML = "";
                grid.innerHTML = `
                    <div class="col-12">
                        <div class="panel-empty">
                            <h3>No se pudieron cargar las calificaciones</h3>
                            <p class="text-muted">${escaparHTML(data.msg || "Intenta nuevamente.")}</p>
                        </div>
                    </div>
                `;
                return;
            }

            resumen.innerHTML = `
                <div class="stat-box">
                    <h3>⭐ ${escaparHTML(data.promedio || "0.0")}</h3>
                    <p>Promedio general</p>
                </div>

                <div class="stat-box">
                    <h3>${escaparHTML(data.total || "0")}</h3>
                    <p>Total reseñas</p>
                </div>

                <div class="stat-box">
                    <h3>${escaparHTML(data.autos_calificados || "0")}</h3>
                    <p>Autos calificados</p>
                </div>

                <div class="stat-box">
                    <h3>${nivelGeneralTexto(parseFloat(data.promedio || 0))}</h3>
                    <p>Nivel general</p>
                </div>
            `;

            calificacionesArrendadorData = data.data || [];
            ordenarCalificacionesArrendador();
        })
        .catch(() => {
            resumen.innerHTML = "";
            grid.innerHTML = `
                <div class="col-12">
                    <div class="panel-empty">
                        <h3>Error cargando calificaciones</h3>
                        <p class="text-muted">No se pudo conectar con el servidor.</p>
                    </div>
                </div>
            `;
        });
}

function ordenarCalificacionesArrendador() {
    const select = document.getElementById("orden_calificaciones");
    const orden = select ? select.value : "altas";

    let lista = [...calificacionesArrendadorData];

    if (orden === "altas") {
        lista.sort((a, b) => parseFloat(b.promedio || 0) - parseFloat(a.promedio || 0));
    }

    if (orden === "bajas") {
        lista.sort((a, b) => parseFloat(a.promedio || 0) - parseFloat(b.promedio || 0));
    }

    if (orden === "nivel") {
        const niveles = {
            EXCELENTE: 1,
            BUENO: 2,
            REGULAR: 3,
            BAJO: 4
        };

        lista.sort((a, b) => (niveles[a.nivel] || 9) - (niveles[b.nivel] || 9));
    }

    renderCalificacionesArrendador(lista);
}

function renderCalificacionesArrendador(lista) {
    const grid = document.getElementById("grid_calificaciones_arrendador");

    if (!grid) return;

    if (!lista || lista.length === 0) {
        grid.innerHTML = `
            <div class="col-12">
                <div class="panel-empty">
                    <h3>Aún no tienes autos calificados</h3>
                    <p class="text-muted">Cuando los clientes califiquen tus autos aparecerán aquí.</p>
                </div>
            </div>
        `;
        return;
    }

    grid.innerHTML = "";

    lista.forEach(auto => {
        const img = auto.imagen
            ? `../uploads/productos/${auto.imagen}`
            : `img/no-car.webp`;

        const promedio = parseFloat(auto.promedio || 0);
        const estrellas = generarEstrellas(promedio);

        let comentariosHtml = "";

        if (auto.comentarios && auto.comentarios.length > 0) {
            auto.comentarios.forEach(c => {
                comentariosHtml += `
                    <div class="cliente-box">
                        <div class="d-flex justify-content-between">
                            <strong>${escaparHTML(c.nombres || "Cliente")}</strong>
                            <span>${generarEstrellas(parseFloat(c.puntuacion || 0))}</span>
                        </div>

                        <p class="mb-1 mt-2">“${escaparHTML(c.comentario || "Sin comentario.")}”</p>

                        <small class="text-muted">
                            ${escaparHTML(c.created_at || "-")}
                        </small>
                    </div>
                `;
            });
        } else {
            comentariosHtml = `
                <div class="cliente-box">
                    <p class="mb-0 text-muted">Sin comentarios recientes.</p>
                </div>
            `;
        }

        grid.innerHTML += `
            <div class="col-lg-6">
                <div class="auto-card">
                    <img src="${escaparHTML(img)}" class="auto-img">

                    <div class="auto-body">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div>
                                <div class="auto-title">
                                    ${escaparHTML(auto.nombre_producto || "Auto")}
                                </div>

                                <div class="auto-sub">
                                    ${escaparHTML(auto.marca || "")} / ${escaparHTML(auto.modelo || "")}
                                    ${auto.placa ? " - " + escaparHTML(auto.placa) : ""}
                                </div>
                            </div>

                            <span class="badge ${claseNivelCalificacion(auto.nivel)}">
                                ${escaparHTML(auto.nivel || "SIN NIVEL")}
                            </span>
                        </div>

                        <div class="auto-price-box">
                            <div><strong>Promedio:</strong> ${estrellas} ${escaparHTML(auto.promedio || "0.0")}</div>
                            <div><strong>Total reseñas:</strong> ${escaparHTML(auto.total_resenas || "0")}</div>
                            <div><strong>Categoría:</strong> ${escaparHTML(auto.categoria || "-")}</div>
                            <div><strong>Pasajeros:</strong> ${escaparHTML(auto.pasajeros || "-")}</div>
                            <div><strong>Transmisión:</strong> ${escaparHTML(auto.transmision || "-")}</div>
                            <div><strong>Precio día:</strong> S/ ${escaparHTML(auto.precio_dia || "0.00")}</div>
                        </div>

                        <h6 class="fw-bold mt-3 mb-2">Últimos comentarios</h6>

                        ${comentariosHtml}
                    </div>
                </div>
            </div>
        `;
    });
}

function generarEstrellas(valor) {
    let html = "";

    for (let i = 1; i <= 5; i++) {
        html += i <= Math.round(valor) ? "⭐" : "☆";
    }

    return html;
}

function nivelGeneralTexto(promedio) {
    if (promedio >= 4.5) return "Excelente";
    if (promedio >= 4.0) return "Bueno";
    if (promedio >= 3.0) return "Regular";
    if (promedio > 0) return "Bajo";
    return "Sin nivel";
}

function claseNivelCalificacion(nivel) {
    if (nivel === "EXCELENTE") return "bg-success";
    if (nivel === "BUENO") return "bg-primary";
    if (nivel === "REGULAR") return "bg-warning text-dark";
    if (nivel === "BAJO") return "bg-danger";
    return "bg-secondary";
}

function cargarMisAutos() {
    fetch("../app/controllers/ProductoArrendadorController.php?accion=listar_mis_autos")
        .then(r => r.json())
        .then(data => {
            if (!data.ok) {
                Swal.fire("Error", data.msg || "No se pudieron cargar tus autos.", "error");
                return;
            }

            const grid = document.getElementById("grid_autos_arrendador");
            grid.innerHTML = "";

            if (!data.data || data.data.length === 0) {
                grid.innerHTML = `
                    <div class="col-12">
                        <div class="panel-empty">
                            <h3>Aún no tienes autos registrados</h3>
                            <p class="text-muted">Cuando registres tu primer auto, aparecerá aquí.</p>
                            <button class="btn btn-success mt-2" onclick="abrirModalNuevoAuto()">Registrar mi primer auto</button>
                        </div>
                    </div>
                `;
                return;
            }

            data.data.forEach(auto => {
                const img = auto.imagen
                    ? `../uploads/productos/${auto.imagen}`
                    : `img/no-car.webp`;

                const estado = String(auto.estado || "DISPONIBLE").toUpperCase();

                const estadoBadge = estado === "DISPONIBLE"
                    ? `<span class="badge bg-success">DISPONIBLE</span>`
                    : `<span class="badge bg-danger">NO DISPONIBLE</span>`;

                const idProducto = auto.id_producto || auto.id || 0;

                grid.innerHTML += `
                    <div class="col-lg-4 col-md-6">
                        <div class="auto-card">
                            <img src="${escaparHTML(img)}" class="auto-img" alt="${escaparHTML(auto.nombre_producto || 'Auto')}">

                            <div class="auto-body">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <div>
                                        <div class="auto-title">${escaparHTML(auto.nombre_producto || '')}</div>
                                        <div class="auto-sub">
                                            ${escaparHTML(auto.marca || '')} / ${escaparHTML(auto.modelo || '')}
                                            ${auto.placa ? '- ' + escaparHTML(auto.placa) : ''}
                                        </div>
                                    </div>
                                    ${estadoBadge}
                                </div>

                                <div class="reserva-data">
                                    <div><strong>Año:</strong> ${escaparHTML(auto.anio || '-')}</div>
                                    <div><strong>Categoría:</strong> ${escaparHTML(auto.categoria || '-')}</div>
                                    <div><strong>Pasajeros:</strong> ${escaparHTML(auto.pasajeros || '-')}</div>
                                    <div><strong>Transmisión:</strong> ${escaparHTML(auto.transmision || '-')}</div>
                                    <div><strong>Color:</strong> ${escaparHTML(auto.color || '-')}</div>
                                </div>

                                <div class="auto-price-box">
                                    <div><strong>Precio día:</strong> S/ ${escaparHTML(auto.precio_dia || '0.00')}</div>
                                    <div><strong>Precio hora:</strong> S/ ${escaparHTML(auto.precio_hora || '0.00')}</div>
                                </div>

                                <div class="action-buttons">
                                    <button class="btn btn-primary btn-sm" type="button" onclick="editarAutoArrendador(${idProducto})">
                                        Editar
                                    </button>

                                    <button class="btn btn-danger btn-sm" type="button" onclick="eliminarAutoArrendador(${idProducto})">
                                        Eliminar
                                    </button>

                                    <button class="btn btn-warning btn-sm" type="button" onclick="bloquearFechasAuto(${idProducto})">
                                        Bloquear fechas
                                    </button>

                                    <button class="btn btn-outline-secondary btn-sm" type="button" onclick="cambiarEstadoAuto(${idProducto}, '${estado === "DISPONIBLE" ? "NO_DISPONIBLE" : "DISPONIBLE"}')">
                                        ${estado === "DISPONIBLE" ? "Pausar" : "Activar"}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
        })
        .catch(() => {
            Swal.fire("Error", "No se pudo conectar con el servidor.", "error");
        });
}

function editarAutoArrendador(idProducto) {
    const formData = new FormData();
    formData.append("accion", "consultar_mi_auto");
    formData.append("id_producto", idProducto);

    fetch("../app/controllers/ProductoArrendadorController.php", {
        method: "POST",
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (!data.ok) {
            Swal.fire("Error", data.msg || "No se pudo consultar el auto.", "error");
            return;
        }

        const a = data.data || {};

        limpiarFormularioAuto();

        document.getElementById("tituloModalAuto").innerText = "Editar auto";
        document.getElementById("accion_auto").value = "editar_mi_auto";
        document.getElementById("id_producto").value = a.id_producto || "";
        document.getElementById("imagen_actual").value = a.imagen || "";

        document.getElementById("nombre_producto").value = a.nombre_producto || "";
        document.getElementById("marca").value = a.marca || "";
        document.getElementById("modelo").value = a.modelo || "";
        document.getElementById("anio").value = a.anio || "";
        document.getElementById("categoria").value = a.categoria || "";
        document.getElementById("pasajeros").value = a.pasajeros || "";
        document.getElementById("transmision").value = a.transmision || "";
        document.getElementById("color").value = a.color || "";
        document.getElementById("placa").value = a.placa || "";
        document.getElementById("precio_dia").value = a.precio_dia || "";
        document.getElementById("precio_hora").value = a.precio_hora || "";
        document.getElementById("estado").value = a.estado || "DISPONIBLE";

        document.getElementById("preview_auto").src = a.imagen
            ? `../uploads/productos/${a.imagen}`
            : "img/no-car.webp";

        modalAutoArrendador.show();
    })
    .catch(() => {
        Swal.fire("Error", "No se pudo conectar con el servidor.", "error");
    });
}

function eliminarAutoArrendador(idProducto) {
    Swal.fire({
        title: "¿Eliminar auto?",
        text: "Esta acción eliminará el auto de tu panel. Si tiene reservas asociadas, la base de datos puede impedir la eliminación.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar"
    }).then(result => {
        if (!result.isConfirmed) return;

        const formData = new FormData();
        formData.append("accion", "eliminar_mi_auto");
        formData.append("id_producto", idProducto);

        fetch("../app/controllers/ProductoArrendadorController.php", {
            method: "POST",
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            if (data.ok) {
                Swal.fire("Eliminado", data.msg, "success");
                cargarMisAutos();
            } else {
                Swal.fire("Error", data.msg || "No se pudo eliminar el auto.", "error");
            }
        })
        .catch(() => {
            Swal.fire("Error", "No se pudo conectar con el servidor.", "error");
        });
    });
}

function cambiarEstadoAuto(idProducto, nuevoEstado) {
    const texto = nuevoEstado === "DISPONIBLE"
        ? "¿Deseas activar este auto?"
        : "¿Deseas pausar este auto?";

    Swal.fire({
        title: texto,
        text: "Este cambio afectará la disponibilidad general del vehículo.",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Sí, confirmar",
        cancelButtonText: "Cancelar"
    }).then(result => {
        if (!result.isConfirmed) return;

        const formData = new FormData();
        formData.append("accion", "cambiar_estado_mi_auto");
        formData.append("id_producto", idProducto);
        formData.append("estado", nuevoEstado);

        fetch("../app/controllers/ProductoArrendadorController.php", {
            method: "POST",
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            if (data.ok) {
                Swal.fire("Correcto", data.msg, "success");
                cargarMisAutos();
            } else {
                Swal.fire("Error", data.msg || "No se pudo cambiar el estado.", "error");
            }
        })
        .catch(() => {
            Swal.fire("Error", "No se pudo conectar con el servidor.", "error");
        });
    });
}

function bloquearFechasAuto(idProducto) {
    Swal.fire({
        title: "Bloquear fechas del auto",
        html: `
            <div class="text-start">
                <label class="form-label">Fecha y hora de inicio</label>
                <input type="datetime-local" id="bloqueo_inicio" class="form-control mb-3">

                <label class="form-label">Fecha y hora de fin</label>
                <input type="datetime-local" id="bloqueo_fin" class="form-control mb-3">

                <label class="form-label">Motivo</label>
                <textarea id="bloqueo_motivo" class="form-control" rows="3" placeholder="Ejemplo: mantenimiento, uso personal, revisión técnica"></textarea>

                <div class="alert alert-warning mt-3 mb-0">
                    Durante este rango el vehículo no debería estar disponible para reservas.
                </div>
            </div>
        `,
        width: 650,
        icon: "info",
        showCancelButton: true,
        confirmButtonText: "Bloquear fechas",
        cancelButtonText: "Cancelar",
        preConfirm: () => {
            const fechaInicio = document.getElementById("bloqueo_inicio").value;
            const fechaFin = document.getElementById("bloqueo_fin").value;
            const motivo = document.getElementById("bloqueo_motivo").value;

            if (!fechaInicio || !fechaFin) {
                Swal.showValidationMessage("Selecciona la fecha de inicio y la fecha de fin.");
                return false;
            }

            if (new Date(fechaInicio) >= new Date(fechaFin)) {
                Swal.showValidationMessage("La fecha de inicio debe ser menor que la fecha fin.");
                return false;
            }

            return {
                fechaInicio,
                fechaFin,
                motivo
            };
        }
    }).then(result => {
        if (!result.isConfirmed) return;

        const formData = new FormData();
        formData.append("accion", "bloquear_mi_auto");
        formData.append("id_producto", idProducto);
        formData.append("fecha_inicio", result.value.fechaInicio);
        formData.append("fecha_fin", result.value.fechaFin);
        formData.append("motivo", result.value.motivo);

        fetch("../app/controllers/ProductoArrendadorController.php", {
            method: "POST",
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            if (data.ok) {
                Swal.fire("Correcto", data.msg, "success");
            } else {
                Swal.fire("Error", data.msg || "No se pudo bloquear el auto.", "error");
            }
        })
        .catch(() => {
            Swal.fire("Error", "No se pudo conectar con el servidor.", "error");
        });
    });
}

function escaparHTML(valor) {
    return String(valor ?? "")
        .replaceAll("&", "&amp;")
        .replaceAll("<", "&lt;")
        .replaceAll(">", "&gt;")
        .replaceAll('"', "&quot;")
        .replaceAll("'", "&#039;");
}
const inputPlaca = document.getElementById("placa");

if (inputPlaca) {
    inputPlaca.addEventListener("blur", function () {
        let placa = this.value.trim();

        if (!placa) return;

        let form = new FormData();
        form.append("accion", "validar_placa");
        form.append("placa", placa);

        fetch("../app/controllers/ProductoArrendadorController.php", {
            method: "POST",
            body: form
        })
        .then(r => r.json())
        .then(data => {
            if (!data.ok) {
                Swal.fire("Error", data.msg, "error");
                inputPlaca.value = "";
            }
        });
    });
}
function cargarBeneficiosArrendadorWeb() {
    const grid = document.getElementById("grid_beneficios_arrendador");

    if (!grid) return;

    fetch("../app/controllers/BeneficiosArrendadorWebController.php")
        .then(r => r.json())
        .then(data => {
            if (!data.ok) {
                grid.innerHTML = `
                    <div class="col-12">
                        <div class="panel-empty">
                            <h3>No se pudieron cargar los beneficios</h3>
                            <p class="text-muted">${escaparHTML(data.msg || "Intenta nuevamente.")}</p>
                        </div>
                    </div>
                `;
                return;
            }

            if (!data.data || data.data.length === 0) {
                grid.innerHTML = `
                    <div class="col-12">
                        <div class="panel-empty">
                            <h3>No tienes beneficios disponibles todavía</h3>
                            <p class="text-muted">
                                Nivel actual: ${escaparHTML(data.nivel_actual)} | Reservas: ${escaparHTML(data.reservas)} | Calificación: ${escaparHTML(data.calificacion)}
                            </p>
                        </div>
                    </div>
                `;
                return;
            }

            grid.innerHTML = "";

            data.data.forEach(b => {
                const imgEmpresa = b.imagen_local
                    ? `../uploads/empresas_aliadas/${b.imagen_local}`
                    : (b.logo ? `../uploads/empresas_aliadas/${b.logo}` : `img/no-car.webp`);

                const fechaInicio = b.fecha_inicio && b.fecha_inicio !== "0000-00-00"
                    ? b.fecha_inicio
                    : "Desde hoy";

                const fechaFin = b.fecha_fin && b.fecha_fin !== "0000-00-00"
                    ? b.fecha_fin
                    : "Sin fecha límite";

                const yaUsado = b.id_uso !== null && b.id_uso !== undefined && b.id_uso !== "";

                let botonBeneficio = `
                    <button class="btn btn-success btn-sm" type="button" onclick="usarBeneficioArrendador(${b.id_beneficio})">
                        Usar beneficio
                    </button>
                `;

                if (yaUsado) {
                    botonBeneficio = `
                        <button class="btn btn-secondary btn-sm" disabled>
                            Ya usado
                        </button>
                    `;
                }

                const maps = b.google_maps
                    ? `<a href="${escaparHTML(b.google_maps)}" target="_blank" class="btn btn-outline-primary btn-sm">Ver ubicación</a>`
                    : "";

                grid.innerHTML += `
                    <div class="col-lg-4 col-md-6">
                        <div class="auto-card">
                            <img src="${escaparHTML(imgEmpresa)}" class="auto-img">

                            <div class="auto-body">
                                <span class="badge bg-success mb-2">${escaparHTML(b.nivel_requerido)}</span>

                                <div class="auto-title">${escaparHTML(b.titulo)}</div>

                                <div class="auto-sub mb-2">
                                    ${escaparHTML(b.nombre_empresa)} / ${escaparHTML(b.tipo_empresa)}
                                </div>

                                <div class="cliente-box">
                                    <div><strong>Ciudad:</strong> ${escaparHTML(b.ciudad || "-")}</div>
                                    <div><strong>Dirección:</strong> ${escaparHTML(b.direccion || "-")}</div>
                                    <div><strong>Teléfono:</strong> ${escaparHTML(b.telefono || "-")}</div>
                                </div>

                                <div class="auto-price-box">
                                    <div><strong>Tipo:</strong> ${escaparHTML(b.tipo_beneficio)}</div>
<div><strong>Valor:</strong> ${escaparHTML(b.valor_beneficio || "-")}</div>
<div><strong>Vigencia:</strong> ${escaparHTML(fechaInicio)} al ${escaparHTML(fechaFin)}</div>
<div><strong>Cupos disponibles:</strong> ${escaparHTML(b.cantidad_disponible || 0)}</div>
                                </div>

                                <p class="mt-3 text-muted">
                                    ${escaparHTML(b.descripcion || "")}
                                </p>

                                <div class="action-buttons">
                                    ${botonBeneficio}
                                    ${maps}
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
        })
        .catch(() => {
            grid.innerHTML = `
                <div class="col-12">
                    <div class="panel-empty">
                        <h3>Error cargando beneficios</h3>
                        <p class="text-muted">No se pudo conectar con el servidor.</p>
                    </div>
                </div>
            `;
        });
}
function usarBeneficioArrendador(idBeneficio) {
    Swal.fire({
        title: "¿Usar beneficio?",
        text: "Se registrará este beneficio como usado y se abrirá WhatsApp de la empresa aliada.",
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Sí, usar",
        cancelButtonText: "Cancelar"
    }).then(result => {
        if (!result.isConfirmed) return;

        const formData = new FormData();
        formData.append("accion", "usar_beneficio");
        formData.append("id_beneficio", idBeneficio);

        fetch("../app/controllers/BeneficiosArrendadorWebController.php", {
            method: "POST",
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            if (!data.ok) {
                Swal.fire("Error", data.msg || "No se pudo usar el beneficio.", "error");
                return;
            }

            Swal.fire({
                icon: "success",
                title: "Beneficio usado",
                html: `
                    <p>${data.msg}</p>
                    <p><strong>Código:</strong> ${data.codigo}</p>
                `
            }).then(() => {
                if (data.whatsapp) {
                    window.open(data.whatsapp, "_blank");
                }

                cargarBeneficiosArrendadorWeb();
            });
        })
        .catch(() => {
            Swal.fire("Error", "No se pudo conectar con el servidor.", "error");
        });
    });
}
</script>

</body>
</html>