<?php
require_once("default/seguridad.php");

$nombre_usuario = $_SESSION["usuario_sesion"]["nombre"] ?? "Usuario";
$apellido_usuario = $_SESSION["usuario_sesion"]["apellido"] ?? "";
$privilegios_usuario = $_SESSION["usuario_sesion"]["id_rol"] ?? 0;

require_once("../models/conexion.php");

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

function obtenerTotal($db, $sql)
{
  $res = $db->query($sql);
  if ($res && $row = $res->fetch_assoc()) {
    return (int)$row['total'];
  }
  return 0;
}

$totalProductos = obtenerTotal($db, "SELECT COUNT(*) AS total FROM producto");
$totalClientes = obtenerTotal($db, "SELECT COUNT(*) AS total FROM cliente");
$totalProveedores = obtenerTotal($db, "SELECT COUNT(*) AS total FROM proveedor");
$totalCategorias = obtenerTotal($db, "SELECT COUNT(*) AS total FROM categoria");

$totalVentas = obtenerTotal($db, "SELECT COUNT(*) AS total FROM venta WHERE estado = 'REGISTRADA'");
$totalVentasAnuladas = obtenerTotal($db, "SELECT COUNT(*) AS total FROM venta WHERE estado = 'ANULADA'");

$totalServicios = obtenerTotal($db, "SELECT COUNT(*) AS total FROM servicio_tecnico");
$serviciosRecibidos = obtenerTotal($db, "SELECT COUNT(*) AS total FROM servicio_tecnico WHERE estado = 'RECIBIDO'");
$serviciosRevision = obtenerTotal($db, "SELECT COUNT(*) AS total FROM servicio_tecnico WHERE estado = 'EN_REVISION'");
$serviciosReparados = obtenerTotal($db, "SELECT COUNT(*) AS total FROM servicio_tecnico WHERE estado = 'REPARADO'");
$serviciosEntregados = obtenerTotal($db, "SELECT COUNT(*) AS total FROM servicio_tecnico WHERE estado = 'ENTREGADO'");
$serviciosCancelados = obtenerTotal($db, "SELECT COUNT(*) AS total FROM servicio_tecnico WHERE estado = 'CANCELADO'");

$productosDisponibles = obtenerTotal($db, "SELECT COUNT(*) AS total FROM producto WHERE estado = 'DISPONIBLE'");
$productosAgotados = obtenerTotal($db, "SELECT COUNT(*) AS total FROM producto WHERE estado = 'AGOTADO'");
$productosInactivos = obtenerTotal($db, "SELECT COUNT(*) AS total FROM producto WHERE estado = 'INACTIVO'");

$pagosRegistrados = obtenerTotal($db, "SELECT COUNT(*) AS total FROM pagos WHERE estado = 'REGISTRADO'");
$pagosAnulados = obtenerTotal($db, "SELECT COUNT(*) AS total FROM pagos WHERE estado = 'ANULADO'");

$totalIngresosVentas = 0;
$resIngresosVentas = $db->query("SELECT IFNULL(SUM(total), 0) AS total FROM venta WHERE estado = 'REGISTRADA'");
if ($resIngresosVentas && $row = $resIngresosVentas->fetch_assoc()) {
  $totalIngresosVentas = (float)$row["total"];
}

$totalIngresosPagos = 0;
$resIngresosPagos = $db->query("SELECT IFNULL(SUM(monto), 0) AS total FROM pagos WHERE estado = 'REGISTRADO'");
if ($resIngresosPagos && $row = $resIngresosPagos->fetch_assoc()) {
  $totalIngresosPagos = (float)$row["total"];
}

$labelsMes = [];
$dataMes = [];

$sqlMes = "
  SELECT DATE_FORMAT(fecha_venta, '%Y-%m') AS mes, COUNT(*) AS total
  FROM venta
  WHERE estado = 'REGISTRADA'
  GROUP BY DATE_FORMAT(fecha_venta, '%Y-%m')
  ORDER BY mes ASC
";

$resMes = $db->query($sqlMes);
if ($resMes) {
  while ($row = $resMes->fetch_assoc()) {
    $labelsMes[] = $row["mes"];
    $dataMes[] = (int)$row["total"];
  }
}

$ultimasVentas = [];
$sqlUltimasVentas = "
  SELECT 
    v.id_venta,
    v.fecha_venta,
    v.total,
    v.metodo_pago,
    v.estado,
    c.nombres AS cliente_nombre
  FROM venta v
  INNER JOIN cliente c ON c.id_cliente = v.id_cliente
  ORDER BY v.id_venta DESC
  LIMIT 6
";

$resUltimasVentas = $db->query($sqlUltimasVentas);
if ($resUltimasVentas) {
  while ($row = $resUltimasVentas->fetch_assoc()) {
    $ultimasVentas[] = $row;
  }
}

$ultimosProductos = [];
$sqlUltimosProductos = "
  SELECT 
    p.nombre_producto,
    p.marca,
    p.modelo,
    p.stock,
    p.precio_venta,
    p.estado,
    c.nombre_categoria
  FROM producto p
  INNER JOIN categoria c ON c.id_categoria = p.id_categoria
  ORDER BY p.id_producto DESC
  LIMIT 6
";

$resUltimosProductos = $db->query($sqlUltimosProductos);
if ($resUltimosProductos) {
  while ($row = $resUltimosProductos->fetch_assoc()) {
    $ultimosProductos[] = $row;
  }
}

$ultimosServicios = [];
$sqlUltimosServicios = "
  SELECT 
    s.id_servicio,
    s.equipo,
    s.marca,
    s.modelo,
    s.estado,
    s.fecha_ingreso,
    c.nombres AS cliente_nombre
  FROM servicio_tecnico s
  INNER JOIN cliente c ON c.id_cliente = s.id_cliente
  ORDER BY s.id_servicio DESC
  LIMIT 6
";

$resUltimosServicios = $db->query($sqlUltimosServicios);
if ($resUltimosServicios) {
  while ($row = $resUltimosServicios->fetch_assoc()) {
    $ultimosServicios[] = $row;
  }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Dashboard | Jatele</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />

 <?php include_once("default/links-head.php") ?>
<link rel="stylesheet" href="assets/css/dashboard-tech.css?v=1">
 
</head>

<body class="hold-transition skin-blue sidebar-mini jatele-body">
  <div class="wrapper">

    <?php require_once("default/navigation.php") ?>

    <div class="content-wrapper jatele-wrapper">

      <section class="content-header jatele-header">
        <div>
          <span class="jatele-label">Panel administrativo</span>
          <h1>Dashboard Jatele</h1>
          <p>Gestión tecnológica de productos, ventas, clientes, proveedores y servicio técnico.</p>
        </div>

        <div class="jatele-header-actions">
          <a href="#" class="jatele-btn-secondary">
            <i class="fa fa-refresh"></i> Actualizar
          </a>
        </div>
      </section>

      <section class="content jatele-content">

        <div class="jatele-hero">
          <div>
            <span>Sistema empresarial</span>
            <h2>Jatele Technology Control Center</h2>
            <p>
              Visualiza indicadores clave de inventario, ventas, pagos y soporte técnico desde un solo panel.
            </p>
          </div>

          <div class="jatele-hero-user">
            <div class="jatele-avatar">
              <?= strtoupper(substr($nombre_usuario, 0, 1)); ?>
            </div>
            <div>
              <small>Sesión activa</small>
              <strong><?= h($nombre_usuario . " " . $apellido_usuario) ?></strong>
            </div>
          </div>
        </div>

        <div class="jatele-grid jatele-grid-4">
          <a href="panel_productos_reportes.php" class="jatele-stat-card">
            <div class="jatele-stat-icon">
              <i class="fa fa-mobile"></i>
            </div>
            <span>Productos</span>
            <h2><?= $totalProductos ?></h2>
            <p>Equipos y accesorios registrados</p>
          </a>

          <a href="panel_clientes_reportes.php" class="jatele-stat-card">
            <div class="jatele-stat-icon">
              <i class="fa fa-users"></i>
            </div>
            <span>Clientes</span>
            <h2><?= $totalClientes ?></h2>
            <p>Clientes activos en el sistema</p>
          </a>

          <a href="panel_ventas_reportes.php" class="jatele-stat-card">
            <div class="jatele-stat-icon">
              <i class="fa fa-shopping-cart"></i>
            </div>
            <span>Ventas</span>
            <h2><?= $totalVentas ?></h2>
            <p>Ventas registradas correctamente</p>
          </a>

          <a href="panel_servicio_tecnico_reportes.php" class="jatele-stat-card">
            <div class="jatele-stat-icon">
              <i class="fa fa-wrench"></i>
            </div>
            <span>Servicio técnico</span>
            <h2><?= $totalServicios ?></h2>
            <p>Equipos ingresados a soporte</p>
          </a>
        </div>

        <div class="jatele-grid jatele-grid-4">
          <div class="jatele-mini-card">
            <span>Ingresos por ventas</span>
            <h3>S/ <?= number_format($totalIngresosVentas, 2) ?></h3>
            <p>Total de ventas registradas</p>
          </div>

          <div class="jatele-mini-card">
            <span>Pagos registrados</span>
            <h3>S/ <?= number_format($totalIngresosPagos, 2) ?></h3>
            <p><?= $pagosRegistrados ?> pagos válidos</p>
          </div>

          <div class="jatele-mini-card">
            <span>Stock disponible</span>
            <h3><?= $productosDisponibles ?></h3>
            <p><?= $productosAgotados ?> productos agotados</p>
          </div>

          <div class="jatele-mini-card">
            <span>Proveedores</span>
            <h3><?= $totalProveedores ?></h3>
            <p><?= $totalCategorias ?> categorías registradas</p>
          </div>
        </div>

        <div class="jatele-grid jatele-grid-main">
          <div class="jatele-panel">
            <div class="jatele-panel-header">
              <div>
                <span>Analítica comercial</span>
                <h3>Ventas por mes</h3>
              </div>
            </div>
            <div class="jatele-chart-box">
              <canvas id="graficoVentas"></canvas>
            </div>
          </div>

          <div class="jatele-panel">
            <div class="jatele-panel-header">
              <div>
                <span>Estado operativo</span>
                <h3>Resumen general</h3>
              </div>
            </div>

            <div class="jatele-status-list">
              <div>
                <span>Productos disponibles</span>
                <strong><?= $productosDisponibles ?></strong>
              </div>
              <div>
                <span>Productos agotados</span>
                <strong><?= $productosAgotados ?></strong>
              </div>
              <div>
                <span>Servicios en revisión</span>
                <strong><?= $serviciosRevision ?></strong>
              </div>
              <div>
                <span>Servicios reparados</span>
                <strong><?= $serviciosReparados ?></strong>
              </div>
              <div>
                <span>Ventas anuladas</span>
                <strong><?= $totalVentasAnuladas ?></strong>
              </div>
              <div>
                <span>Pagos anulados</span>
                <strong><?= $pagosAnulados ?></strong>
              </div>
            </div>
          </div>
        </div>

        <div class="jatele-grid jatele-grid-main">
          <div class="jatele-panel">
            <div class="jatele-panel-header">
              <div>
                <span>Actividad reciente</span>
                <h3>Últimas ventas</h3>
              </div>
              <a href="panel_ventas_reportes.php">Ver todo</a>
            </div>

            <div class="table-responsive">
              <table class="table jatele-table">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th>Método</th>
                    <th>Total</th>
                    <th>Estado</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (count($ultimasVentas) > 0): ?>
                    <?php foreach ($ultimasVentas as $v): ?>
                      <tr>
                        <td><?= h($v["id_venta"]) ?></td>
                        <td><?= h($v["cliente_nombre"]) ?></td>
                        <td><?= h($v["fecha_venta"]) ?></td>
                        <td><?= h($v["metodo_pago"]) ?></td>
                        <td>S/ <?= number_format((float)$v["total"], 2) ?></td>
                        <td>
                          <span class="jatele-badge estado-<?= h($v["estado"]) ?>">
                            <?= h($v["estado"]) ?>
                          </span>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="6" class="text-center text-muted">No hay ventas registradas.</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>

          <div class="jatele-panel">
            <div class="jatele-panel-header">
              <div>
                <span>Inventario</span>
                <h3>Últimos productos</h3>
              </div>
              <a href="panel_productos_reportes.php">Ver todo</a>
            </div>

            <div class="jatele-product-list">
              <?php if (count($ultimosProductos) > 0): ?>
                <?php foreach ($ultimosProductos as $p): ?>
                  <div class="jatele-product-item">
                    <div>
                      <strong><?= h($p["nombre_producto"]) ?></strong>
                      <small><?= h($p["marca"]) ?> / <?= h($p["modelo"]) ?> · <?= h($p["nombre_categoria"]) ?></small>
                    </div>
                    <div>
                      <span>S/ <?= number_format((float)$p["precio_venta"], 2) ?></span>
                      <small>Stock: <?= h($p["stock"]) ?></small>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <p class="text-muted">No hay productos registrados.</p>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <div class="jatele-panel">
          <div class="jatele-panel-header">
            <div>
              <span>Soporte técnico</span>
              <h3>Últimos servicios ingresados</h3>
            </div>
            <a href="panel_servicio_tecnico_reportes.php">Ver todo</a>
          </div>

          <div class="table-responsive">
            <table class="table jatele-table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Cliente</th>
                  <th>Equipo</th>
                  <th>Marca</th>
                  <th>Fecha ingreso</th>
                  <th>Estado</th>
                </tr>
              </thead>
              <tbody>
                <?php if (count($ultimosServicios) > 0): ?>
                  <?php foreach ($ultimosServicios as $s): ?>
                    <tr>
                      <td><?= h($s["id_servicio"]) ?></td>
                      <td><?= h($s["cliente_nombre"]) ?></td>
                      <td><?= h($s["equipo"]) ?> <?= h($s["modelo"]) ?></td>
                      <td><?= h($s["marca"]) ?></td>
                      <td><?= h($s["fecha_ingreso"]) ?></td>
                      <td>
                        <span class="jatele-badge estado-<?= h($s["estado"]) ?>">
                          <?= h($s["estado"]) ?>
                        </span>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="6" class="text-center text-muted">No hay servicios registrados.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

      </section>
    </div>

    <?php require_once("default/footer.php"); ?>
  </div>

  <?php require_once("default/links-script.php"); ?>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <script>
    const ctxVentas = document.getElementById('graficoVentas');

    if (ctxVentas) {
      new Chart(ctxVentas, {
        type: 'line',
        data: {
          labels: <?= json_encode($labelsMes) ?>,
          datasets: [{
            label: 'Ventas registradas',
            data: <?= json_encode($dataMes) ?>,
            borderWidth: 3,
            tension: 0.35,
            fill: true,
            pointRadius: 4
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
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
    }
  </script>

</body>
</html>