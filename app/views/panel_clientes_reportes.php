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
  <title>Reporte de Clientes</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />
  <?php include_once("default/links-head.php") ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">

    <?php require_once("default/navigation.php") ?>

    <div class="content-wrapper">
      <section class="content-header">
        <h1> Reporte de clientes <small>Control panel</small> </h1>
        <ol class="breadcrumb">
          <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
          <li class="active">Reporte Clientes</li>
        </ol>
      </section>

      <section class="content">
        <div class="row">
          <div class="col-lg-12 table-responsive">
            <div class="row" style="margin-bottom:15px;">
              <div class="col-md-5">
                <div class="input-group">
                  <input type="text" id="buscador_cliente" class="form-control"
                    placeholder="Buscar por DNI, nombres, WhatsApp, Email o Estado...">
                  <span class="input-group-btn">
                    <button class="btn btn-default" id="btnLimpiarBusqueda">
                      <i class="fa fa-eraser"></i>
                    </button>
                  </span>
                </div>
              </div>

              <div class="col-md-3">
                <span class="label label-primary" id="contador_clientes" style="font-size:14px;">
                  0 clientes
                </span>
              </div>
              <a href="#" class="btn btn-success" onclick="exportarClientesExcel()">
    <i class="fa fa-file-excel-o"></i> Exportar Excel
</a>
            </div>
            <table class="table table-hover table-bordered" style="background:#fff;">
              <thead>
                <tr>
                  <th>#</th>
                  <th>DNI</th>
                  <th>Nombres</th>
                  <th>Detalles</th>
                  <th>Estado</th>
                  <th>Opciones</th>
                </tr>
              </thead>
              <tbody id="tabla_clientes"></tbody>
            </table>
          </div>

        </div>
      </section>
    </div>

    <div class="modal fade" id="modalEliminar" tabindex="-1" role="dialog">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">Eliminar Cliente</h4>
          </div>
          <div class="modal-body text-center">
            <input type="hidden" id="id_cliente_eliminar">
            <h3>&iquest;Seguro que deseas eliminar al cliente?</h3>
            <p class="text-danger">Esta acci&oacute;n no es reversible.</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
            <button type="button" class="btn btn-danger" id="btnConfirmarEliminar">Confirmar</button>
          </div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="modalEditar" tabindex="-1" role="dialog">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">Editar Cliente</h4>
          </div>

          <div class="modal-body">
            <input type="hidden" id="id_cliente_editar">

            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label>DNI</label>
                  <input type="text" class="form-control" id="dni_editar" disabled>
                </div>
              </div>

              <div class="col-md-8">
                <div class="form-group">
                  <label>Nombres</label>
                  <input type="text" class="form-control" id="nombres_editar">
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
                  <label>Edad</label>
                  <input type="number" class="form-control" id="edad_editar">
                </div>
              </div>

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
            </div>

            <div class="form-group">
              <label>N&uacute;mero de Licencia</label>
              <input type="text" class="form-control" id="licencia_editar">
            </div>

            <div class="form-group">
              <label>Estado</label>
              <select id="estado_editar" class="form-control">
                <option value="ACTIVO">ACTIVO</option>
                <option value="BLOQUEADO">BLOQUEADO</option>
              </select>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>DNI Frontal</label>
                  <input type="file" id="dni_foto_frontal_editar" name="dni_foto_frontal" class="form-control" accept="image/*">
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>DNI Posterior</label>
                  <input type="file" id="dni_foto_posterior_editar" name="dni_foto_posterior" class="form-control" accept="image/*">
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Licencia Frontal</label>
                  <input type="file" id="licencia_foto_frontal_editar" name="licencia_foto_frontal" class="form-control" accept="image/*">
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>Licencia Posterior</label>
                  <input type="file" id="licencia_foto_posterior_editar" name="licencia_foto_posterior" class="form-control" accept="image/*">
                </div>
              </div>
            </div>

          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
            <button type="button" class="btn btn-primary" id="btnGuardarEdicion">
              <i class="fa fa-save"></i> Guardar cambios
            </button>
          </div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="modalImagen" tabindex="-1" role="dialog">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">
              <span aria-hidden="true">&times;</span>
            </button>
            <h4 class="modal-title">Documento</h4>
          </div>
          <div class="modal-body text-center">
            <img id="imagenDocumento" src="" style="max-width:100%; border-radius:8px;">
          </div>
        </div>
      </div>
    </div>

    <?php require_once("default/footer.php"); ?>
  </div>

  <?php require_once("default/links-script.php"); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="assets/js/reportes_clientes.js?v=<?= time(); ?>"></script>
<script>
function exportarClientesExcel() {
    let buscar = document.getElementById("buscador_cliente").value.trim();

    let url = "../controllers/ExportarExcelController.php?reporte=clientes";

    if (buscar !== "") {
        url += "&buscar=" + encodeURIComponent(buscar);
    }

    window.location.href = url;
}
</script>
</body>

</html>