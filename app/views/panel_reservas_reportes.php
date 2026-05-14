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
  <title>Reporte de Reservas</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport"/>
  <?php include_once("default/links-head.php") ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php require_once("default/navigation.php") ?>

  <div class="content-wrapper">

    <section class="content-header">
      <h1>Reporte de Reservas <small>Control panel</small></h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Reporte Reservas</li>
      </ol>
    </section>

    <section class="content">
      <div class="row">
        <div class="col-lg-12 table-responsive">

          <div class="row" style="margin-bottom:15px;">
            <div class="col-md-5">
              <div class="input-group">
                <input type="text" id="buscador_reserva" class="form-control"
                       placeholder="Buscar por cliente, DNI, auto, placa, tienda, arrendador, estado...">
                <span class="input-group-btn">
                  <button class="btn btn-default" id="btnLimpiarBusquedaReserva">
                    <i class="fa fa-eraser"></i>
                  </button>
                </span>
              </div>
            </div>

            <div class="col-md-3">
              <span class="label label-primary" id="contador_reservas" style="font-size:14px;">
                0 reservas
              </span>
            </div>

            <a href="#" class="btn btn-success" onclick="exportarReservasExcel()">
    <i class="fa fa-file-excel-o"></i> Exportar Excel
</a>
  <a href="panel_reservas_registrar.php" class="btn btn-primary">
    <i class="fa fa-plus"></i> Nueva Reserva
  </a>
</div>
          </div>

          <table class="table table-hover table-bordered" style="background:#fff;">
            <thead>
              <tr>
                <th>#</th>
                <th>Cliente</th>
                <th>Vehículo</th>
                <th>Origen</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th>Tipo</th>
                <th>Monto</th>
                <th>Estado</th>
                <th style="min-width:190px;">Opciones</th>
              </tr>
            </thead>
            <tbody id="tabla_reservas"></tbody>
          </table>

        </div>
      </div>
    </section>

  </div>

  <div class="modal fade" id="modalDetalleReserva" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
          <h4 class="modal-title">Detalle de Reserva</h4>
        </div>
        <div class="modal-body">
          <div id="detalle_reserva_html"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalReservasAuto" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header bg-primary">
          <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
          <h4 class="modal-title">Reservas asociadas al auto</h4>
        </div>
        <div class="modal-body">
          <div id="reservas_auto_html"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalBloquearAuto" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <form id="formBloquearAuto">
          <div class="modal-header bg-warning">
            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            <h4 class="modal-title">Bloquear auto por fechas</h4>
          </div>

          <div class="modal-body">
            <input type="hidden" id="bloqueo_id_producto" name="id_producto">

            <div class="alert alert-info">
              Este bloqueo sirve cuando el arrendador usará su auto o el vehículo no estará disponible temporalmente.
              Al terminar la fecha, el auto volverá a estar disponible automáticamente para nuevas fechas.
            </div>

            <div class="form-group">
              <label>Auto</label>
              <input type="text" id="bloqueo_auto_texto" class="form-control" readonly>
            </div>

            <div class="form-group">
              <label>Fecha inicio</label>
              <input type="datetime-local" id="bloqueo_fecha_inicio" name="fecha_inicio" class="form-control" required>
            </div>

            <div class="form-group">
              <label>Fecha fin</label>
              <input type="datetime-local" id="bloqueo_fecha_fin" name="fecha_fin" class="form-control" required>
            </div>

            <div class="form-group">
              <label>Motivo</label>
              <textarea id="bloqueo_motivo" name="motivo" class="form-control" rows="3"
                        placeholder="Ejemplo: el arrendador usará su vehículo del 10 al 15"></textarea>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-warning">
              <i class="fa fa-ban"></i> Guardar bloqueo
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <?php require_once("default/footer.php");?>
</div>

<?php require_once("default/links-script.php");?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="assets/js/reportes_reservas.js?v=5000"></script>
<script>
function exportarReservasExcel() {
    let buscar = document.getElementById("buscador_reserva").value.trim();

    let url = "../controllers/ExportarExcelController.php?reporte=reservas";

    if (buscar !== "") {
        url += "&buscar=" + encodeURIComponent(buscar);
    }

    window.location.href = url;
}
</script>
</body>
</html>