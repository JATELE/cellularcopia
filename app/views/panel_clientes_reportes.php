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
  <link rel="stylesheet" href="assets/css/dashboard-tech.css?v=1">
  <?php include_once("default/links-head.php") ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">

    <?php require_once("default/navigation.php") ?>

    <div class="content-wrapper">
      <section class="content-header">
        <h1>Reporte de clientes <small>Control panel</small></h1>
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
                    placeholder="Buscar por DNI, nombre, WhatsApp, email o estado">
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
            </div>

            <table class="table table-hover table-bordered" style="background:#fff;">
              <thead>
                <tr>
                  <th>#</th>
                  <th>DNI</th>
                  <th>Nombres</th>
                  <th>Dirección</th>
                  <th>Edad</th>
                  <th>WhatsApp</th>
                  <th>Email</th>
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

    <!-- MODAL ELIMINAR -->
    <div class="modal fade" id="modalEliminar" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">

          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">
              <span>&times;</span>
            </button>
            <h4 class="modal-title">Eliminar Cliente</h4>
          </div>

          <div class="modal-body text-center">
            <input type="hidden" id="id_cliente_eliminar">
            <h3>¿Seguro que deseas eliminar este cliente?</h3>
            <p class="text-danger">Esta acción no se puede deshacer.</p>
          </div>

          <div class="modal-footer">
            <button class="btn btn-default" data-dismiss="modal">
              Cancelar
            </button>
            <button class="btn btn-danger" id="btnConfirmarEliminar">
              Confirmar
            </button>
          </div>

        </div>
      </div>
    </div>

    <!-- MODAL EDITAR -->
    <div class="modal fade" id="modalEditar" tabindex="-1">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">

          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal">
              <span>&times;</span>
            </button>
            <h4 class="modal-title">Editar Cliente</h4>
          </div>

          <div class="modal-body">

            <input type="hidden" id="id_cliente_editar">

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>DNI</label>
                  <input type="text" class="form-control" id="dni_editar">
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>Nombres</label>
                  <input type="text" class="form-control" id="nombres_editar">
                </div>
              </div>
            </div>

            <div class="form-group">
              <label>Dirección</label>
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
              <label>Estado</label>
              <select id="estado_editar" class="form-control">
                <option value="ACTIVO">ACTIVO</option>
                <option value="BLOQUEADO">BLOQUEADO</option>
              </select>
            </div>

          </div>

          <div class="modal-footer">
            <button class="btn btn-default" data-dismiss="modal">
              Cancelar
            </button>

            <button class="btn btn-primary" id="btnGuardarEdicion">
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
  <script src="assets/js/reportes_clientes.js?v=999999999"></script>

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