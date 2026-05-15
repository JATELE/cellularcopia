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
  <title>Reporte de Pagos</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport"/>
  <link rel="stylesheet" href="assets/css/dashboard-tech.css?v=1">
  <?php include_once("default/links-head.php") ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php require_once("default/navigation.php") ?>

  <div class="content-wrapper">

    <section class="content-header">
      <h1>Reporte de Pagos <small>Control panel</small></h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Reporte Pagos</li>
      </ol>
    </section>

    <section class="content">
      <div class="row">
        <div class="col-lg-12 table-responsive">

          <div class="row" style="margin-bottom:15px;">
            <div class="col-md-5">
              <div class="input-group">
                <input type="text"
                       id="buscador_pago"
                       class="form-control"
                       placeholder="Buscar por cliente, DNI, venta, servicio, tipo, método o estado...">

                <span class="input-group-btn">
                  <button class="btn btn-default" id="btnLimpiarBusquedaPago">
                    <i class="fa fa-eraser"></i>
                  </button>
                </span>
              </div>
            </div>

            <div class="col-md-3">
              <span class="label label-primary" id="contador_pagos" style="font-size:14px;">
                0 pagos
              </span>
            </div>

            <div class="col-md-4 text-right">
              <a href="panel_pagos_registrar.php" class="btn btn-primary">
                <i class="fa fa-plus"></i> Nuevo Pago
              </a>
            </div>
          </div>

          <table class="table table-hover table-bordered" style="background:#fff;">
            <thead>
              <tr>
                <th>#</th>
                <th>Referencia</th>
                <th>Cliente</th>
                <th>Detalle</th>
                <th>Monto</th>
                <th>Tipo</th>
                <th>Método</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Observaciones</th>
                <th>Opciones</th>
              </tr>
            </thead>
            <tbody id="tabla_pagos"></tbody>
          </table>

        </div>
      </div>
    </section>

  </div>

  <div class="modal fade" id="modalAnularPago" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">

        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">
            <span>&times;</span>
          </button>
          <h4 class="modal-title">Anular Pago</h4>
        </div>

        <div class="modal-body text-center">
          <input type="hidden" id="id_pago_anular">
          <h3>¿Seguro que deseas anular este pago?</h3>
          <p class="text-danger">El pago quedará con estado ANULADO.</p>
        </div>

        <div class="modal-footer">
          <button class="btn btn-default" data-dismiss="modal">
            Cancelar
          </button>

          <button class="btn btn-danger" id="btnConfirmarAnularPago">
            Confirmar
          </button>
        </div>

      </div>
    </div>
  </div>

  <?php require_once("default/footer.php"); ?>
</div>

<?php require_once("default/links-script.php"); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="assets/js/reportes_pagos.js?v=<?= time(); ?>"></script>

<script>
function exportarPagosExcel() {
    let buscar = document.getElementById("buscador_pago").value.trim();

    let url = "../controllers/ExportarExcelController.php?reporte=pagos";

    if (buscar !== "") {
        url += "&buscar=" + encodeURIComponent(buscar);
    }

    window.location.href = url;
}
</script>

</body>
</html>