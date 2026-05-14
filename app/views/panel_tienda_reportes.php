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
  <?php include_once("default/links-head.php") ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php require_once("default/navigation.php") ?>

  <div class="content-wrapper">

    <section class="content-header">
      <h1> Reporte de Tiendas <small>Control panel</small> </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Reporte Tiendas</li>
      </ol>
    </section>

    <section class="content">
      <div class="row">

        <div class="col-lg-12 table-responsive">

          <div class="row" style="margin-bottom:15px;">
            <div class="col-md-5">
              <div class="input-group">
                <input type="text" id="buscador_tienda" class="form-control"
                       placeholder="Buscar por nombre, ciudad, dirección, RUC, teléfono...">
                <span class="input-group-btn">
                  <button class="btn btn-default" id="btnLimpiarBusquedaTienda" type="button">
                    <i class="fa fa-eraser"></i>
                  </button>
                </span>
              </div>
            </div>

            <div class="col-md-3">
              <span class="label label-primary" id="contador_tiendas" style="font-size:14px;">
                0 tiendas
              </span>
            </div>

            <div class="col-md-4 text-right">
  <a href="#" class="btn btn-success" onclick="exportarTiendasExcel()">
    <i class="fa fa-file-excel-o"></i> Exportar Excel
  </a>

  <a href="panel_tienda_registrar.php" class="btn btn-primary">
    <i class="fa fa-plus"></i> Nueva Tienda
  </a>
</div>
          </div>

          <table class="table table-hover table-bordered" style="background:#fff;">
            <thead>
              <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Ciudad</th>
                <th>Dirección</th>
                <th>RUC</th>
                <th>Teléfono</th>
                <th>Google Maps</th>
                <th>Registro</th>
                <th>Opciones</th>
              </tr>
            </thead>
            <tbody id="tabla_tiendas"></tbody>
          </table>

        </div>

      </div>
    </section>

  </div>

  <div class="modal fade" id="modalEliminarTienda" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title">Eliminar Tienda</h4>
        </div>
        <div class="modal-body text-center">
          <input type="hidden" id="id_tienda_eliminar">
          <h3>¿Seguro que deseas eliminar esta tienda?</h3>
          <p class="text-danger">Esta acción no es reversible.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-danger" id="btnConfirmarEliminarTienda">Confirmar</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalEditarTienda" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title">Editar Tienda</h4>
        </div>

        <div class="modal-body">
          <input type="hidden" id="id_tienda_editar">

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Nombre *</label>
                <input type="text" class="form-control" id="nombre_tienda_editar">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>Ciudad *</label>
                <input type="text" class="form-control" id="ciudad_editar" placeholder="Ej: Pucallpa">
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Dirección *</label>
            <input type="text" class="form-control" id="direccion_editar">
          </div>

          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label>RUC</label>
                <input type="text" class="form-control" id="ruc_editar">
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>Teléfono</label>
                <input type="text" class="form-control" id="telefono_editar">
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>Google Maps (URL)</label>
                <input type="url" class="form-control" id="google_maps_editar" placeholder="https://maps.google.com/...">
              </div>
            </div>
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-primary" id="btnGuardarEdicionTienda">
            <i class="fa fa-save"></i> Guardar cambios
          </button>
        </div>
      </div>
    </div>
  </div>

  <?php require_once("default/footer.php");?>
</div>

<?php require_once("default/links-script.php");?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="assets/js/reportes_tienda.js?v=2"></script>
<script>
function exportarTiendasExcel() {
    let buscar = document.getElementById("buscador_tienda").value.trim();

    let url = "../controllers/ExportarExcelController.php?reporte=tiendas";

    if (buscar !== "") {
        url += "&buscar=" + encodeURIComponent(buscar);
    }

    window.location.href = url;
}
</script>
</body>
</html>