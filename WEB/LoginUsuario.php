<?php
session_name("RENTAOO_CLIENTE");
session_start();

if (!isset($_SESSION["cliente_web"])) {
    header("Location: ../app/index.php?tipo=cliente");
    exit;
}

$cliente = $_SESSION["cliente_web"];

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

$id_cliente = (int)($cliente["id_cliente"] ?? 0);

$sql = "SELECT 
            r.id_reserva,
            r.id_producto,
            r.fecha_reserva,
            r.fecha_inicio,
            r.fecha_fin,
            r.tipo_reserva,
            r.monto_total,
            r.deposito,
            r.observaciones,
            r.estado_reserva,

            p.nombre_producto,
            p.modelo,
            p.marca,
            p.placa,
            p.imagen,

            t.nombre_tienda,
            t.ciudad,

            a.nombres AS arrendador_nombres,
            a.apellidos AS arrendador_apellidos,

            ca.id_calificacion,
            ca.puntuacion,
            ca.comentario AS comentario_calificacion

        FROM reserva r
        INNER JOIN producto p 
            ON p.id_producto = r.id_producto

        LEFT JOIN tienda t 
            ON t.id_tienda = p.id_tienda

        LEFT JOIN arrendador a 
            ON a.id_arrendador = p.id_arrendador

        LEFT JOIN calificaciones_auto ca
            ON ca.id_reserva = r.id_reserva
            AND ca.id_cliente = r.id_cliente
            AND ca.id_producto = r.id_producto

        WHERE r.id_cliente = ?

        ORDER BY r.id_reserva DESC";

$stmt = $db->prepare($sql);

if (!$stmt) {
    die("Error en la consulta de reservas: " . $db->error);
}

$stmt->bind_param("i", $id_cliente);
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

function estadoClase($estado)
{
    $estado = strtoupper(trim($estado));

    if ($estado === "APROBADA") return "success";
    if ($estado === "RECHAZADA") return "danger";
    if ($estado === "FINALIZADA") return "secondary";

    return "warning";
}

function estadoMensaje($estado)
{
    $estado = strtoupper(trim($estado));

    if ($estado === "APROBADA") {
        return "Tu reserva fue aprobada. Pronto podrás continuar con el proceso.";
    }

    if ($estado === "RECHAZADA") {
        return "Tu solicitud fue rechazada. Puedes intentar con otra fecha o vehículo.";
    }

    if ($estado === "FINALIZADA") {
        return "Esta reserva ya fue finalizada correctamente. Puedes calificar tu experiencia.";
    }

    return "Tu solicitud sigue en revisión.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Panel - Rentaoo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            background: var(--bg);
            color: var(--text);
        }

        .panel-wrap {
            padding-top: 120px;
            padding-bottom: 70px;
        }

        .panel-hero {
            background:
                radial-gradient(circle at top right, rgba(145, 163, 123, .22), transparent 34%),
                var(--surface);
            border: 1px solid var(--line);
            border-radius: 30px;
            padding: 34px;
            box-shadow: var(--shadow);
        }

        .panel-hero h1 {
            font-size: 2.15rem;
            font-weight: 950;
            letter-spacing: -.8px;
            color: var(--text);
            margin-bottom: 8px;
        }

        .panel-hero p,
        .panel-hero div {
            color: var(--text-soft);
            line-height: 1.7;
        }

        .panel-hero strong {
            color: var(--text);
        }

        .btn-panel-main,
        .btn-success {
            background: var(--green-block) !important;
            border: 0 !important;
            color: #fff !important;
            border-radius: 16px !important;
            padding: 12px 18px !important;
            font-weight: 900 !important;
            box-shadow: 0 14px 28px rgba(75, 92, 61, .18);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .stat-box {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 22px;
            padding: 22px;
            text-align: center;
            box-shadow: 0 14px 32px rgba(15, 23, 42, .055);
        }

        .stat-box h3 {
            color: var(--text);
            font-size: 2rem;
            font-weight: 950;
            margin: 0;
        }

        .stat-box p {
            margin: 0;
            color: var(--text-soft);
            font-weight: 700;
        }

        .reserva-card {
            background: var(--surface);
            border-radius: 26px;
            overflow: hidden;
            box-shadow: var(--shadow);
            border: 1px solid var(--line);
            height: 100%;
        }

        .reserva-img {
            width: 100%;
            height: 230px;
            object-fit: cover;
            background: var(--surface-soft);
            border-bottom: 1px solid var(--line);
        }

        .reserva-body {
            padding: 22px;
        }

        .reserva-title {
            color: var(--text);
            font-weight: 950;
            font-size: 1.22rem;
            margin-bottom: 6px;
        }

        .reserva-sub {
            color: var(--text-soft);
            font-size: .95rem;
            margin-bottom: 10px;
        }

        .reserva-data {
            font-size: .95rem;
            color: var(--text-soft);
            line-height: 1.75;
        }

        .reserva-data strong {
            color: var(--text);
        }

        .panel-empty {
            text-align: center;
            padding: 60px 20px;
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 26px;
            box-shadow: var(--shadow);
        }

        .panel-empty h3 {
            color: var(--text);
            font-weight: 900;
        }

        .panel-empty p {
            color: var(--text-soft) !important;
        }

        .alert {
            border-radius: 18px;
            line-height: 1.6;
        }

        .calificacion-box {
            background: var(--green-soft);
            border: 1px solid rgba(72, 92, 56, .18);
            border-radius: 18px;
            padding: 14px 16px;
            margin-top: 16px;
            color: var(--text);
            font-weight: 750;
        }

        .calificacion-box strong {
            color: #485c38;
        }

        .btn-calificar {
            background: #485c38;
            color: #fff;
            border: 0;
            border-radius: 16px;
            padding: 12px 18px;
            font-weight: 900;
            margin-top: 16px;
            width: 100%;
        }

        .btn-calificar:hover {
            opacity: .95;
            color: #fff;
        }

        .modal-content {
            border: 0;
            border-radius: 26px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .modal-header {
            background: var(--surface);
            border-bottom: 1px solid var(--line);
            padding: 24px 28px;
        }

        .modal-title {
            color: var(--text);
            font-weight: 950;
        }

        .modal-body,
        .modal-footer {
            background: var(--surface);
            border-color: var(--line);
            padding: 24px 28px;
        }

        .modal-body label {
            color: var(--text);
            font-weight: 800;
        }

        .modal-body textarea {
            background: var(--surface-soft);
            border: 1px solid var(--line);
            border-radius: 16px;
            color: var(--text);
            padding: 13px 15px;
        }

        .modal-body textarea:focus {
            border-color: var(--green-block);
            box-shadow: 0 0 0 .22rem rgba(145, 163, 123, .18);
        }

        .stars-rate span {
            font-size: 36px;
            cursor: pointer;
            transition: .15s ease;
            margin-right: 4px;
        }

        .stars-rate span:hover {
            transform: translateY(-2px);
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

            .panel-hero {
                padding: 24px;
                border-radius: 24px;
            }

            .reserva-img {
                height: 210px;
            }
            btn-search-now {
    background: #111;
    color: #fff;
    border: 1px solid #111;
    border-radius: 12px;
    padding: 10px 16px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    white-space: nowrap;
    transition: .2s ease;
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

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCliente">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarCliente">
            <ul class="navbar-nav nav-center mx-auto">
                
                <li class="nav-item"><a class="nav-link active" href="LoginUsuario.php">Mi panel</a></li>
            </ul>

            <div class="nav-actions d-flex align-items-center" style="gap:10px; flex-wrap:wrap;">
                <span class="nav-login-link" style="cursor:default;">
                    Hola, <?= h($cliente["nombres"] ?? "") ?>
                </span>
                <a href="../app/controllers/cerrar_sesion_cliente.php" class="nav-login-link">Salir</a>

                <a href="Autos.php" class="btn btn-search-now">
    Buscar ahora
</a>

            </div>
        </div>
    </div>
</nav>

<div class="container container-soft panel-wrap">

    <div class="panel-hero mb-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <h1>Bienvenido a tu panel</h1>

                <p class="mb-2">
                    Desde aquí puedes revisar el estado de tus reservas y calificar tu experiencia cuando el alquiler haya finalizado.
                </p>

                <div>
                    <strong><?= h($cliente["nombres"] ?? "") ?></strong><br>
                    <?= h($cliente["email"] ?? "") ?><br>
                    DNI: <?= h($cliente["dni"] ?? "") ?>
                </div>
            </div>

            <div class="col-lg-4 text-lg-end">
                <a href="Autos.php" class="btn btn-panel-main btn-lg">
                    Ir a buscar autos
                </a>
            </div>
        </div>
    </div>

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
            <h3><?= $finalizadas ?></h3>
            <p>Finalizadas</p>
        </div>
    </div>

    <?php if (empty($reservas)): ?>

        <div class="panel-empty">
            <h3>Aún no tienes reservas registradas</h3>
            <p>Puedes ir a la sección de autos y realizar tu primera solicitud.</p>
            <a href="Autos.php" class="btn btn-success">Buscar autos</a>
        </div>

    <?php else: ?>

        <div class="row g-4">
            <?php foreach ($reservas as $r): ?>
                <?php
                    $estado = strtoupper(trim($r["estado_reserva"] ?? "PROCESO"));
                    $clase = estadoClase($estado);
                    $mensaje = estadoMensaje($estado);

                    $origenAuto = "";

                    if (!empty($r["nombre_tienda"])) {
                        $origenAuto = $r["nombre_tienda"] . " - " . ($r["ciudad"] ?? "");
                    } else {
                        $nombreArrendador = trim(($r["arrendador_nombres"] ?? "") . " " . ($r["arrendador_apellidos"] ?? ""));
                        $origenAuto = "Arrendador particular: " . ($nombreArrendador !== "" ? $nombreArrendador : "No especificado");
                    }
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

                                <span class="badge bg-<?= $clase ?>" style="font-size:.9rem;">
                                    <?= h($estado) ?>
                                </span>
                            </div>

                            <div class="alert alert-<?= $clase === 'warning' ? 'warning' : $clase ?>" style="margin-bottom:14px;">
                                <?= h($mensaje) ?>
                            </div>

                            <div class="reserva-data">
                                <div><strong>Origen:</strong> <?= h($origenAuto) ?></div>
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

                            <?php if ($estado === "FINALIZADA"): ?>

                                <?php if (!empty($r["id_calificacion"])): ?>

                                    <div class="calificacion-box">
                                        Ya calificaste este auto con
                                        <strong><?= h($r["puntuacion"]) ?> estrella(s)</strong>.

                                        <?php if (!empty($r["comentario_calificacion"])): ?>
                                            <br>
                                            <span><?= h($r["comentario_calificacion"]) ?></span>
                                        <?php endif; ?>
                                    </div>

                                <?php else: ?>

                                    <button
                                        type="button"
                                        class="btn-calificar"
                                        onclick="abrirModalCalificacion(
                                            <?= (int)$r['id_reserva'] ?>,
                                            <?= (int)$r['id_producto'] ?>,
                                            '<?= h($r['nombre_producto']) ?>'
                                        )">
                                        Calificar auto
                                    </button>

                                <?php endif; ?>

                            <?php endif; ?>
                        </div>
                    </div>
                </div>

            <?php endforeach; ?>
        </div>

    <?php endif; ?>
</div>

<div class="modal fade" id="modalCalificacion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" id="formCalificacion">
            <div class="modal-header">
                <h5 class="modal-title">Calificar auto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="id_reserva" id="cal_id_reserva">
                <input type="hidden" name="id_producto" id="cal_id_producto">
                <input type="hidden" name="puntuacion" id="cal_puntuacion" value="0">

                <h5 id="cal_nombre_auto" class="mb-3"></h5>

                <div class="mb-3">
                    <label class="form-label">Puntuación</label>

                    <div id="estrellasCalificacion" class="stars-rate">
                        <span data-value="1">☆</span>
                        <span data-value="2">☆</span>
                        <span data-value="3">☆</span>
                        <span data-value="4">☆</span>
                        <span data-value="5">☆</span>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Comentario</label>

                    <textarea
                        name="comentario"
                        class="form-control"
                        rows="4"
                        placeholder="Cuéntanos cómo fue tu experiencia..."></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Cancelar
                </button>

                <button type="submit" class="btn btn-success">
                    Enviar calificación
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
const modalCalificacion = new bootstrap.Modal(document.getElementById("modalCalificacion"));
const formCalificacion = document.getElementById("formCalificacion");
const inputPuntuacion = document.getElementById("cal_puntuacion");
const estrellas = document.querySelectorAll("#estrellasCalificacion span");

function abrirModalCalificacion(idReserva, idProducto, nombreAuto) {
    formCalificacion.reset();

    document.getElementById("cal_id_reserva").value = idReserva;
    document.getElementById("cal_id_producto").value = idProducto;
    document.getElementById("cal_nombre_auto").textContent = nombreAuto;

    inputPuntuacion.value = 0;
    pintarEstrellas(0);

    modalCalificacion.show();
}

function pintarEstrellas(valor) {
    estrellas.forEach(estrella => {
        const v = parseInt(estrella.dataset.value);
        estrella.textContent = v <= valor ? "★" : "☆";
        estrella.style.color = v <= valor ? "#485c38" : "#9ca3af";
    });
}

estrellas.forEach(estrella => {
    estrella.addEventListener("click", function () {
        const valor = parseInt(this.dataset.value);
        inputPuntuacion.value = valor;
        pintarEstrellas(valor);
    });
});

formCalificacion.addEventListener("submit", async function(e) {
    e.preventDefault();

    if (parseInt(inputPuntuacion.value) <= 0) {
        Swal.fire("Falta puntuación", "Selecciona una cantidad de estrellas.", "warning");
        return;
    }

    const datos = new FormData(formCalificacion);

    try {
        const res = await fetch("../app/controllers/CalificacionAutoController.php", {
            method: "POST",
            body: datos
        });

        const data = await res.json();

        if (data.status === "ok") {
            Swal.fire("Gracias", data.msg, "success").then(() => {
                location.reload();
            });
        } else {
            Swal.fire("Aviso", data.msg, "warning");
        }

    } catch (error) {
        Swal.fire("Error", "No se pudo enviar la calificación.", "error");
    }
});
</script>

</body>
</html>