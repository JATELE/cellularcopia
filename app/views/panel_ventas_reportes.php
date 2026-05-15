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
  <title>Reporte de Ventas</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />
  <link rel="stylesheet" href="assets/css/dashboard-tech.css?v=1">
  <?php include_once("default/links-head.php") ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php require_once("default/navigation.php") ?>

  <div class="content-wrapper">

    <section class="content-header">
      <h1>Reporte de Ventas <small>Control panel</small></h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Reporte Ventas</li>
      </ol>
    </section>

    <section class="content">
      <div class="row">
        <div class="col-lg-12 table-responsive">

          <div class="row" style="margin-bottom:15px;">
            <div class="col-md-5">
              <div class="input-group">
                <input type="text"
                       id="buscador_venta"
                       class="form-control"
                       placeholder="Buscar por cliente, DNI, método, estado o fecha...">
                <span class="input-group-btn">
                  <button class="btn btn-default" id="btnLimpiarBusquedaVenta">
                    <i class="fa fa-eraser"></i>
                  </button>
                </span>
              </div>
            </div>

            <div class="col-md-3">
              <span class="label label-primary" id="contador_ventas" style="font-size:14px;">
                0 ventas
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
                <th>Subtotal</th>
                <th>Descuento</th>
                <th>Total</th>
                <th>Método</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Observaciones</th>
                <th>Opciones</th>
              </tr>
            </thead>
            <tbody id="tabla_ventas"></tbody>
          </table>

        </div>
      </div>
    </section>

  </div>

  <div class="modal fade" id="modalAnularVenta" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">

        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">
            <span>&times;</span>
          </button>
          <h4 class="modal-title">Anular Venta</h4>
        </div>

        <div class="modal-body text-center">
          <input type="hidden" id="id_venta_anular">
          <h3>¿Seguro que deseas anular esta venta?</h3>
          <p class="text-danger">La venta quedará como ANULADA.</p>
        </div>

        <div class="modal-footer">
          <button class="btn btn-default" data-dismiss="modal">Cancelar</button>
          <button class="btn btn-danger" id="btnConfirmarAnularVenta">Confirmar</button>
        </div>

      </div>
    </div>
  </div>
  <div class="modal fade" id="modalDetalleVenta" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
        <h4 class="modal-title">
          Detalle de Venta <span id="titulo_detalle_venta"></span>
        </h4>
      </div>

      <div class="modal-body">
        <table class="table table-bordered table-hover">
          <thead>
            <tr>
              <th>Producto</th>
              <th>Marca / Modelo</th>
              <th>IMEI</th>
              <th>Cantidad</th>
              <th>Precio Unit.</th>
              <th>Total</th>
            </tr>
          </thead>
          <tbody id="tabla_detalle_modal"></tbody>
        </table>
      </div>

    </div>
  </div>
</div>

  <?php require_once("default/footer.php"); ?>
</div>

<?php require_once("default/links-script.php"); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="assets/js/reportes_ventas.js?v=<?= time(); ?>"></script>

<script>
function exportarVentasExcel() {
  let buscar = document.getElementById("buscador_venta").value.trim();

  let url = "../controllers/ExportarExcelController.php?reporte=ventas";

  if (buscar !== "") {
    url += "&buscar=" + encodeURIComponent(buscar);
  }

  window.location.href = url;
}
</script>

</body>
</html>