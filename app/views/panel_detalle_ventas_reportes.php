<?php
header('Content-Type: text/html; charset=UTF-8');

require_once("default/seguridad.php");

$nombre_usuario = $_SESSION["usuario_sesion"]["nombre"];
$apellido_usuario = $_SESSION["usuario_sesion"]["apellido"];
$privilegios_usuario = $_SESSION["usuario_sesion"]["id_rol"];
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Detalle de Ventas</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />
  <link rel="stylesheet" href="assets/css/dashboard-tech.css?v=1">
  <?php include_once("default/links-head.php") ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php require_once("default/navigation.php") ?>

  <div class="content-wrapper">

    <section class="content-header">
      <h1>Detalle de Ventas <small>Control panel</small></h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Detalle de Ventas</li>
      </ol>
    </section>

    <section class="content">
      <div class="row">
        <div class="col-lg-12 table-responsive">

          <div class="row" style="margin-bottom:15px;">
            <div class="col-md-5">
              <div class="input-group">
                <input type="text"
                       id="buscador_detalle_venta"
                       class="form-control"
                       placeholder="Buscar por venta, cliente, DNI, producto, marca, modelo o IMEI...">
                <span class="input-group-btn">
                  <button class="btn btn-default" id="btnLimpiarBusquedaDetalleVenta">
                    <i class="fa fa-eraser"></i>
                  </button>
                </span>
              </div>
            </div>

            <div class="col-md-3">
              <span class="label label-primary" id="contador_detalle_ventas" style="font-size:14px;">
                0 detalles
              </span>
            </div>

            <div class="col-md-4 text-right">
              <a href="panel_ventas_registrar.php" class="btn btn-primary">
                <i class="fa fa-plus"></i> Nueva Venta
              </a>
            </div>
          </div>

          <table class="table table-hover table-bordered" style="background:#fff;">
            <thead>
              <tr>
                <th>#</th>
                <th>Venta</th>
                <th>Cliente</th>
                <th>Producto</th>
                <th>IMEI</th>
                <th>Cantidad</th>
                <th>Precio Unit.</th>
                <th>Total</th>
                <th>Método</th>
                <th>Fecha</th>
                <th>Estado Venta</th>
              </tr>
            </thead>
            <tbody id="tabla_detalle_ventas"></tbody>
          </table>

        </div>
      </div>
    </section>

  </div>

  <?php require_once("default/footer.php"); ?>
</div>

<?php require_once("default/links-script.php"); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="assets/js/reportes_detalle_ventas.js?v=<?= time(); ?>"></script>

<script>
function exportarDetalleVentasExcel() {
  let buscar = document.getElementById("buscador_detalle_venta").value.trim();

  let url = "../controllers/ExportarExcelController.php?reporte=detalle_ventas";

  if (buscar !== "") {
    url += "&buscar=" + encodeURIComponent(buscar);
  }

  window.location.href = url;
}
</script>

</body>
</html>