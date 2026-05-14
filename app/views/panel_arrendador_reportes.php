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
  <title>Reporte de Arrendadores</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />
  <?php include_once("default/links-head.php") ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">

    <?php require_once("default/navigation.php") ?>

    <div class="content-wrapper">
      <section class="content-header">
        <h1> Reporte de arrendadores <small>Control panel</small> </h1>
        <ol class="breadcrumb">
          <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
          <li class="active">Reporte Arrendadores</li>
        </ol>
      </section>

      <section class="content">
        <div class="row">
          <div class="col-lg-12 table-responsive">

            <div class="row" style="margin-bottom:15px;">
              <div class="col-md-5">
                <div class="input-group">
                  <input type="text" id="buscador_arrendador" class="form-control"
                    placeholder="Buscar por DNI, nombres, apellidos, WhatsApp, Email o Estado...">
                  <span class="input-group-btn">
                    <button class="btn btn-default" id="btnLimpiarBusqueda">
                      <i class="fa fa-eraser"></i>
                    </button>
                  </span>
                </div>
              </div>

              <div class="col-md-3">
                <span class="label label-primary" id="contador_arrendadores" style="font-size:14px;">
                  0 arrendadores
                </span>
              </div>
              <div class="col-md-4 text-right">
  <a href="#" class="btn btn-success" onclick="exportarArrendadoresExcel()">
    <i class="fa fa-file-excel-o"></i> Exportar Excel
  </a>
</div>
            </div>

            <table class="table table-hover table-bordered" style="background:#fff;">
              <thead>
                <tr>
                  <th>#</th>
                  <th>DNI</th>
                  <th>Arrendador</th>
                  <th>Detalles</th>
                  <th>Estado</th>
                  <th>Opciones</th>
                </tr>
              </thead>
              <tbody id="tabla_arrendadores"></tbody>
            </table>

          </div>
        </div>
      </section>
    </div>

    <!-- MODAL ELIMINAR -->
    <div class="modal fade" id="modalEliminarArrendador" tabindex="-1" role="dialog">
      <div class="modal-dialog" role="document">
        <div class="modal-content">

          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">
              <span aria-hidden="true">&times;</span>
            </button>
            <h4 class="modal-title">Eliminar Arrendador</h4>
          </div>

          <div class="modal-body text-center">
            <input type="hidden" id="id_arrendador_eliminar">
            <h3>&iquest;Seguro que deseas eliminar al arrendador?</h3>
            <p class="text-danger">Esta acci&oacute;n no es reversible.</p>
            <p class="text-muted">Si el arrendador tiene autos registrados, no se podr&aacute; eliminar.</p>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
            <button type="button" class="btn btn-danger" id="btnConfirmarEliminarArrendador">
              Confirmar
            </button>
          </div>

        </div>
      </div>
    </div>

    <!-- MODAL EDITAR -->
    <div class="modal fade" id="modalEditarArrendador" tabindex="-1" role="dialog">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">

          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">
              <span aria-hidden="true">&times;</span>
            </button>
            <h4 class="modal-title">Editar Arrendador</h4>
          </div>

          <div class="modal-body">
            <input type="hidden" id="id_arrendador_editar">

            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label>DNI</label>
                  <input type="text" class="form-control" id="dni_editar">
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label>Nombres</label>
                  <input type="text" class="form-control" id="nombres_editar">
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label>Apellidos</label>
                  <input type="text" class="form-control" id="apellidos_editar">
                </div>
              </div>
            </div>

            <div class="form-group">
              <label>Direcci&oacute;n</label>
              <input type="text" class="form-control" id="direccion_editar">
            </div>

            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label>WhatsApp</label>
                  <input type="text" class="form-control" id="whatsapp_editar">
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label>Email</label>
                  <input type="email" class="form-control" id="email_editar">
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label>Estado</label>
                  <select id="estado_editar" class="form-control">
                    <option value="ACTIVO">ACTIVO</option>
                    <option value="BLOQUEADO">BLOQUEADO</option>
                  </select>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label>N&uacute;mero de Licencia</label>
              <input type="text" class="form-control" id="licencia_editar">
            </div>

          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
            <button type="button" class="btn btn-primary" id="btnGuardarEdicionArrendador">
              <i class="fa fa-save"></i> Guardar cambios
            </button>
          </div>

        </div>
      </div>
    </div>

    <?php require_once("default/footer.php"); ?>
  </div>

  <?php require_once("default/links-script.php"); ?>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="assets/js/reportes_arrendadores.js?v=<?= time(); ?>"></script>
  <script>
function exportarArrendadoresExcel() {
    let buscar = document.getElementById("buscador_arrendador").value.trim();

    let url = "../controllers/ExportarExcelController.php?reporte=arrendadores";

    if (buscar !== "") {
        url += "&buscar=" + encodeURIComponent(buscar);
    }

    window.location.href = url;
}
</script>
</body>

</html>