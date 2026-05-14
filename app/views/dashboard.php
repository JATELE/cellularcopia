<?php
require_once("default/seguridad.php");

$nombre_usuario = $_SESSION["usuario_sesion"]["nombre"];
$apellido_usuario = $_SESSION["usuario_sesion"]["apellido"];
$privilegios_usuario = $_SESSION["usuario_sesion"]["id_rol"];

require_once("../models/conexion.php");

$cn = new Conexion();
$cn->conectar();
$db = $cn->getConexion();

if (!$db) {
  die("Error de conexión a la base de datos.");
}

function obtenerTotal($db, $sql)
{
  $res = $db->query($sql);
  if ($res && $row = $res->fetch_assoc()) {
    return (int)$row['total'];
  }
  return 0;
}

$totalAutos = obtenerTotal($db, "SELECT COUNT(*) AS total FROM producto");
$totalClientes = obtenerTotal($db, "SELECT COUNT(*) AS total FROM cliente");
$totalReservas = obtenerTotal($db, "SELECT COUNT(*) AS total FROM reserva");
$totalTiendas = obtenerTotal($db, "SELECT COUNT(*) AS total FROM tienda");
$totalPagos = obtenerTotal($db, "SELECT COUNT(*) AS total FROM pagos WHERE estado = 'REGISTRADO'");

$reservasProceso = obtenerTotal($db, "SELECT COUNT(*) AS total FROM reserva WHERE estado_reserva = 'PROCESO'");
$reservasAprobadas = obtenerTotal($db, "SELECT COUNT(*) AS total FROM reserva WHERE estado_reserva = 'APROBADA'");
$reservasRechazadas = obtenerTotal($db, "SELECT COUNT(*) AS total FROM reserva WHERE estado_reserva = 'RECHAZADA'");
$reservasFinalizadas = obtenerTotal($db, "SELECT COUNT(*) AS total FROM reserva WHERE estado_reserva = 'FINALIZADA'");

$autosDisponibles = obtenerTotal($db, "SELECT COUNT(*) AS total FROM producto WHERE estado = 'DISPONIBLE'");
$autosNoDisponibles = obtenerTotal($db, "SELECT COUNT(*) AS total FROM producto WHERE estado = 'NO_DISPONIBLE'");

/* Reservas por mes */
$labelsMes = [];
$dataMes = [];

$sqlMes = "
    SELECT DATE_FORMAT(fecha_reserva, '%Y-%m') AS mes, COUNT(*) AS total
    FROM reserva
    GROUP BY DATE_FORMAT(fecha_reserva, '%Y-%m')
    ORDER BY mes ASC
";
$resMes = $db->query($sqlMes);
if ($resMes) {
  while ($row = $resMes->fetch_assoc()) {
    $labelsMes[] = $row['mes'];
    $dataMes[] = (int)$row['total'];
  }
}

/* Últimas reservas */
$ultimasReservas = [];
$sqlUltimasReservas = "
    SELECT r.id_reserva, r.fecha_reserva, r.estado_reserva,
           c.nombres AS cliente_nombre,
           p.nombre_producto, p.placa,
           t.nombre_tienda
    FROM reserva r
    INNER JOIN cliente c ON c.id_cliente = r.id_cliente
    INNER JOIN producto p ON p.id_producto = r.id_producto
    LEFT JOIN tienda t ON t.id_tienda = p.id_tienda
    ORDER BY r.id_reserva DESC
    LIMIT 5
";
$resUltimasReservas = $db->query($sqlUltimasReservas);
if ($resUltimasReservas) {
  while ($row = $resUltimasReservas->fetch_assoc()) {
    $ultimasReservas[] = $row;
  }
}

/* Últimos autos */
$ultimosAutos = [];
$sqlUltimosAutos = "
    SELECT p.nombre_producto, p.marca, p.modelo, p.placa, p.estado, t.nombre_tienda
    FROM producto p
    LEFT JOIN tienda t ON t.id_tienda = p.id_tienda
    ORDER BY p.id_producto DESC
    LIMIT 5
";
$resUltimosAutos = $db->query($sqlUltimosAutos);
if ($resUltimosAutos) {
  while ($row = $resUltimosAutos->fetch_assoc()) {
    $ultimosAutos[] = $row;
  }
}
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Dashboard | CarRentbit</title>

  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />
  <?php include_once("default/links-head.php") ?>

  <style>
    .dashboard-card {
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 3px 10px rgba(0,0,0,.08);
    }
    .dashboard-card .inner h3 {
      font-size: 30px;
      font-weight: bold;
    }
    .dashboard-card .inner p {
      font-size: 15px;
      margin: 0;
    }
    .box-dashboard {
      border-top: 3px solid #3c8dbc;
      border-radius: 8px;
    }
    .estado-badge {
      display: inline-block;
      padding: 4px 10px;
      border-radius: 12px;
      font-size: 12px;
      font-weight: bold;
      color: #fff;
    }
    .estado-PROCESO { background: #f39c12; }
    .estado-APROBADA { background: #00a65a; }
    .estado-RECHAZADA { background: #dd4b39; }
    .estado-FINALIZADA { background: #3c8dbc; }

    .estado-auto-DISPONIBLE { background: #00a65a; }
    .estado-auto-NO_DISPONIBLE { background: #dd4b39; }
  </style>
</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">
    <?php require_once("default/navigation.php") ?>

    <div class="content-wrapper">

      <section class="content-header">
        <h1>Dashboard <small>Panel principal</small></h1>
        <ol class="breadcrumb">
          <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
          <li class="active">Dashboard</li>
        </ol>
        <a href="../controllers/ExportarExcelController.php?reporte=general" class="btn btn-success">
    <i class="fa fa-file-excel-o"></i> Exportar reporte general
</a>
      </section>

      <section class="content">

        <!-- Resumen principal -->
        <div class="row">
          <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-aqua dashboard-card">
              <div class="inner">
                <h3><?= $totalAutos ?></h3>
                <p>Total de Autos</p>
              </div>
              <div class="icon">
                <i class="ion ion-model-s"></i>
              </div>
              <a href="panel_productos_reportes.php" class="small-box-footer">
                Ver autos <i class="fa fa-arrow-circle-right"></i>
              </a>
            </div>
          </div>

          <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-green dashboard-card">
              <div class="inner">
                <h3><?= $totalClientes ?></h3>
                <p>Total de Clientes</p>
              </div>
              <div class="icon">
                <i class="ion ion-person-stalker"></i>
              </div>
              <a href="panel_clientes_reportes.php" class="small-box-footer">
                Ver clientes <i class="fa fa-arrow-circle-right"></i>
              </a>
            </div>
          </div>

          <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-yellow dashboard-card">
              <div class="inner">
                <h3><?= $totalReservas ?></h3>
                <p>Total de Reservas</p>
              </div>
              <div class="icon">
                <i class="ion ion-calendar"></i>
              </div>
              <a href="panel_reservas_reportes.php" class="small-box-footer">
                Ver reservas <i class="fa fa-arrow-circle-right"></i>
              </a>
            </div>
          </div>

          <div class="col-lg-3 col-xs-6">
            <div class="small-box bg-red dashboard-card">
              <div class="inner">
                <h3><?= $totalTiendas ?></h3>
                <p>Total de Tiendas</p>
              </div>
              <div class="icon">
                <i class="ion ion-home"></i>
              </div>
              <a href="panel_tienda_reportes.php" class="small-box-footer">
                Ver tiendas <i class="fa fa-arrow-circle-right"></i>
              </a>
            </div>
          </div>
        </div>

        <!-- Resumen secundario -->
        <div class="row">
          <div class="col-md-3">
            <div class="info-box">
              <span class="info-box-icon bg-green"><i class="fa fa-check"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Reservas aprobadas</span>
                <span class="info-box-number"><?= $reservasAprobadas ?></span>
              </div>
            </div>
          </div>

          <div class="col-md-3">
            <div class="info-box">
              <span class="info-box-icon bg-yellow"><i class="fa fa-clock-o"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Reservas en proceso</span>
                <span class="info-box-number"><?= $reservasProceso ?></span>
              </div>
            </div>
          </div>

          <div class="col-md-3">
            <div class="info-box">
              <span class="info-box-icon bg-blue"><i class="fa fa-car"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Autos disponibles</span>
                <span class="info-box-number"><?= $autosDisponibles ?></span>
              </div>
            </div>
          </div>

          <div class="col-md-3">
            <div class="info-box">
              <span class="info-box-icon bg-red"><i class="fa fa-credit-card"></i></span>
              <div class="info-box-content">
                <span class="info-box-text">Pagos registrados</span>
                <span class="info-box-number"><?= $totalPagos ?></span>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <!-- Grafico -->
          <div class="col-md-8">
            <div class="box box-dashboard">
              <div class="box-header with-border">
                <h3 class="box-title">Reservas por mes</h3>
              </div>
              <div class="box-body">
                <canvas id="graficoReservas" height="110"></canvas>
              </div>
            </div>
          </div>

          <!-- Estado reservas -->
          <div class="col-md-4">
            <div class="box box-dashboard">
              <div class="box-header with-border">
                <h3 class="box-title">Resumen de estados</h3>
              </div>
              <div class="box-body">
                <p><strong>PROCESO:</strong> <?= $reservasProceso ?></p>
                <p><strong>APROBADA:</strong> <?= $reservasAprobadas ?></p>
                <p><strong>RECHAZADA:</strong> <?= $reservasRechazadas ?></p>
                <p><strong>FINALIZADA:</strong> <?= $reservasFinalizadas ?></p>
                <hr>
                <p><strong>Autos DISPONIBLES:</strong> <?= $autosDisponibles ?></p>
                <p><strong>Autos NO DISPONIBLES:</strong> <?= $autosNoDisponibles ?></p>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <!-- Últimas reservas -->
          <div class="col-md-7">
            <div class="box box-dashboard">
              <div class="box-header with-border">
                <h3 class="box-title">Últimas reservas</h3>
              </div>
              <div class="box-body table-responsive">
                <table class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Cliente</th>
                      <th>Vehículo</th>
                      <th>Tienda</th>
                      <th>Fecha</th>
                      <th>Estado</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (count($ultimasReservas) > 0): ?>
                      <?php foreach ($ultimasReservas as $r): ?>
                        <tr>
                          <td><?= $r['id_reserva'] ?></td>
                          <td><?= htmlspecialchars($r['cliente_nombre']) ?></td>
                          <td><?= htmlspecialchars($r['nombre_producto']) ?> (<?= htmlspecialchars($r['placa']) ?>)</td>
                          <td><?= htmlspecialchars($r['nombre_tienda']) ?></td>
                          <td><?= htmlspecialchars($r['fecha_reserva']) ?></td>
                          <td>
                            <span class="estado-badge estado-<?= $r['estado_reserva'] ?>">
                              <?= htmlspecialchars($r['estado_reserva']) ?>
                            </span>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <tr>
                        <td colspan="6" class="text-center text-muted">No hay reservas registradas</td>
                      </tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- Últimos autos -->
          <div class="col-md-5">
            <div class="box box-dashboard">
              <div class="box-header with-border">
                <h3 class="box-title">Últimos autos registrados</h3>
              </div>
              <div class="box-body table-responsive">
                <table class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th>Vehículo</th>
                      <th>Tienda</th>
                      <th>Estado</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (count($ultimosAutos) > 0): ?>
                      <?php foreach ($ultimosAutos as $a): ?>
                        <tr>
                          <td>
                            <?= htmlspecialchars($a['nombre_producto']) ?><br>
                            <small><?= htmlspecialchars($a['marca']) ?> / <?= htmlspecialchars($a['modelo']) ?> - <?= htmlspecialchars($a['placa']) ?></small>
                          </td>
                          <td><?= htmlspecialchars($a['nombre_tienda']) ?></td>
                          <td>
                            <span class="estado-badge estado-auto-<?= $a['estado'] ?>">
                              <?= htmlspecialchars($a['estado']) ?>
                            </span>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <tr>
                        <td colspan="3" class="text-center text-muted">No hay autos registrados</td>
                      </tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

      </section>
    </div>

    <?php require_once("default/footer.php"); ?>
  </div>

  <?php require_once("default/links-script.php"); ?>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <script>
    const ctx = document.getElementById('graficoReservas').getContext('2d');

    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: <?= json_encode($labelsMes) ?>,
        datasets: [{
          label: 'Reservas',
          data: <?= json_encode($dataMes) ?>,
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            display: true
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              precision: 0
            }
          }
        }
      }
    });
    function exportarGeneralExcel() {
    let buscar = "";

    let url = "../controllers/ExportarExcelController.php?reporte=general";

    if (buscar !== "") {
        url += "&buscar=" + encodeURIComponent(buscar);
    }

    window.location.href = url;
}
  </script>
  
</body>

</html>