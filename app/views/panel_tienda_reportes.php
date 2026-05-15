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
  <title>Reporte de Tiendas</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport"/>
  <link rel="stylesheet" href="assets/css/dashboard-tech.css?v=1">
  <?php include_once("default/links-head.php") ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php require_once("default/navigation.php") ?>

  <div class="content-wrapper">

    <section class="content-header">
      <h1>Reporte de Proveedores <small>Control panel</small></h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Reporte Proveedores</li>
      </ol>
    </section>

    <section class="content">
      <div class="row">

        <div class="col-lg-12 table-responsive">

          <div class="row" style="margin-bottom:15px;">
            <div class="col-md-5">
              <div class="input-group">
                <input type="text"
                       id="buscador_proveedor"
                       class="form-control"
                       placeholder="Buscar por nombre, RUC, teléfono, email, ciudad o estado...">

                <span class="input-group-btn">
                  <button class="btn btn-default" id="btnLimpiarBusquedaProveedor" type="button">
                    <i class="fa fa-eraser"></i>
                  </button>
                </span>
              </div>
            </div>

            <div class="col-md-3">
              <span class="label label-primary"
                    id="contador_proveedores"
                    style="font-size:14px;">
                0 proveedores
              </span>
            </div>

            <div class="col-md-4 text-right">
              <a href="panel_proveedores_registrar.php"
                 class="btn btn-primary">
                <i class="fa fa-plus"></i> Nuevo Proveedor
              </a>
            </div>
          </div>

          <table class="table table-hover table-bordered" style="background:#fff;">
            <thead>
              <tr>
                <th>#</th>
                <th>Proveedor</th>
                <th>RUC</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Ciudad</th>
                <th>Dirección</th>
                <th>Estado</th>
                <th>Registro</th>
                <th>Opciones</th>
              </tr>
            </thead>

            <tbody id="tabla_proveedores"></tbody>
          </table>

        </div>

      </div>
    </section>

  </div>

  <!-- MODAL ELIMINAR -->
  <div class="modal fade" id="modalEliminarProveedor" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">

        <div class="modal-header">
          <button type="button"
                  class="close"
                  data-dismiss="modal">
            <span>&times;</span>
          </button>
          <h4 class="modal-title">Eliminar Proveedor</h4>
        </div>

        <div class="modal-body text-center">
          <input type="hidden" id="id_proveedor_eliminar">
          <h3>¿Seguro que deseas eliminar este proveedor?</h3>
          <p class="text-danger">Esta acción no es reversible.</p>
        </div>

        <div class="modal-footer">
          <button type="button"
                  class="btn btn-default"
                  data-dismiss="modal">
            Cancelar
          </button>

          <button type="button"
                  class="btn btn-danger"
                  id="btnConfirmarEliminarProveedor">
            Confirmar
          </button>
        </div>

      </div>
    </div>
  </div>

  <!-- MODAL EDITAR -->
  <div class="modal fade" id="modalEditarProveedor" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">

        <div class="modal-header">
          <button type="button"
                  class="close"
                  data-dismiss="modal">
            <span>&times;</span>
          </button>
          <h4 class="modal-title">Editar Proveedor</h4>
        </div>

        <div class="modal-body">

          <input type="hidden" id="id_proveedor_editar">

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Nombre del proveedor *</label>
                <input type="text"
                       class="form-control"
                       id="nombre_proveedor_editar">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>RUC</label>
                <input type="text"
                       class="form-control"
                       id="ruc_editar">
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label>Teléfono</label>
                <input type="text"
                       class="form-control"
                       id="telefono_editar">
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>Email</label>
                <input type="email"
                       class="form-control"
                       id="email_editar">
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>Ciudad</label>
                <input type="text"
                       class="form-control"
                       id="ciudad_editar">
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Dirección</label>
            <input type="text"
                   class="form-control"
                   id="direccion_editar">
          </div>

          <div class="form-group">
            <label>Estado</label>
            <select id="estado_editar" class="form-control">
              <option value="ACTIVO">ACTIVO</option>
              <option value="INACTIVO">INACTIVO</option>
            </select>
          </div>

        </div>

        <div class="modal-footer">
          <button type="button"
                  class="btn btn-default"
                  data-dismiss="modal">
            Cancelar
          </button>

          <button type="button"
                  class="btn btn-primary"
                  id="btnGuardarEdicionProveedor">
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
<script src="assets/js/reportes_proveedores.js?v=<?= time(); ?>"></script>

<script>
function exportarProveedoresExcel() {
    let buscar = document.getElementById("buscador_proveedor").value.trim();

    let url = "../controllers/ExportarExcelController.php?reporte=proveedores";

    if (buscar !== "") {
        url += "&buscar=" + encodeURIComponent(buscar);
    }

    window.location.href = url;
}
</script>

</body>
</html>