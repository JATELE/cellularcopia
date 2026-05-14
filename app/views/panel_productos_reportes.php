<?php
header('Content-Type: text/html; charset=UTF-8');

require_once("default/seguridad.php");

$nombre_usuario = $_SESSION["usuario_sesion"]["nombre"];
$apellido_usuario = $_SESSION["usuario_sesion"]["apellido"];
$privilegios_usuario = $_SESSION["usuario_sesion"]["id_rol"];

require_once("../models/Productos.php");
$pm = new Productos();
$tiendasEditar = $pm->listar_tiendas();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Reporte de Productos</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport"/>
  <?php include_once("default/links-head.php") ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php require_once("default/navigation.php") ?>

  <div class="content-wrapper">

    <section class="content-header">
      <h1> Reporte de Productos <small>Control panel</small> </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Reporte Productos</li>
      </ol>
    </section>

    <div class="modal fade" id="modalImagen" tabindex="-1">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Documento</h4>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
          </div>
          <div class="modal-body text-center">
            <img id="imagenDocumento" src="" style="max-width:100%;">
          </div>
        </div>
      </div>
    </div>

    <section class="content">
      <div class="row">

        <div class="col-lg-12 table-responsive">
          <div class="row" style="margin-bottom:15px;">
            <div class="col-md-5">
              <div class="input-group">
                <input type="text" id="buscador_producto" class="form-control"
                       placeholder="Buscar por nombre, placa, marca, modelo, categoría, transmisión, estado...">
                <span class="input-group-btn">
                  <button class="btn btn-default" id="btnLimpiarBusquedaProducto" type="button">
                    <i class="fa fa-eraser"></i>
                  </button>
                </span>
              </div>
            </div>

            <div class="col-md-3">
              <span class="label label-primary" id="contador_productos" style="font-size:14px;">
                0 productos
              </span>
            </div>

<div class="col-md-4 text-right">
  <a href="#" class="btn btn-success" onclick="exportarProductosExcel()">
    <i class="fa fa-file-excel-o"></i> Exportar Excel
  </a>

  <a href="panel_productos_registrar.php" class="btn btn-primary">
    <i class="fa fa-plus"></i> Nuevo Producto
  </a>
</div>
          </div>

          <table class="table table-hover table-bordered" style="background:#fff;">
            <thead>
              <tr>
                <th>#</th>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Tienda</th>
                <th>Marca / Modelo</th>
                <th>Categoría</th>
                <th>Pasajeros</th>
                <th>Transmisión</th>
                <th>Año</th>
                <th>Placa</th>
                <th>Precios</th>
                <th>Calificación</th>
                <th>Estado</th>
                <th>Opciones</th>
              </tr>
            </thead>
            <tbody id="tabla_productos"></tbody>
          </table>

        </div>

      </div>
    </section>

  </div>

  <div class="modal fade" id="modalEliminarProducto" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title">Eliminar Producto</h4>
        </div>
        <div class="modal-body text-center">
          <input type="hidden" id="id_producto_eliminar">
          <h3>¿Seguro que deseas eliminar este producto?</h3>
          <p class="text-danger">Esta acción no es reversible.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-danger" id="btnConfirmarEliminarProducto">Confirmar</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalEditarProducto" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title">Editar Producto</h4>
        </div>

        <div class="modal-body">
          <input type="hidden" id="id_producto_editar">
          <input type="hidden" id="imagen_actual_editar">

          <div class="row">
            <div class="col-md-8">
              <div class="form-group">
                <label>Nombre *</label>
                <input type="text" class="form-control" id="nombre_producto_editar">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>A&ntilde;o *</label>
                <input type="number" class="form-control" id="anio_editar" min="1970" max="2100">
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label>Marca *</label>
                <input type="text" class="form-control" id="marca_editar">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>Modelo *</label>
                <input type="text" class="form-control" id="modelo_editar">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label>Color</label>
                <input type="text" class="form-control" id="color_editar">
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label>Categoría *</label>
                <select id="categoria_editar" class="form-control">
                  <option value="">-- Seleccionar categoría --</option>
                  <option value="HATCHBACK">HATCHBACK</option>
                  <option value="SEDAN">SEDAN</option>
                  <option value="SUV">SUV</option>
                  <option value="PICKUP">PICKUP</option>
                </select>
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>Pasajeros *</label>
                <input type="number" class="form-control" id="pasajeros_editar" min="1" max="20">
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>Transmisión *</label>
                <select id="transmision_editar" class="form-control">
                  <option value="">-- Seleccionar transmisión --</option>
                  <option value="MECANICA">MECANICA</option>
                  <option value="AUTOMATICA">AUTOMATICA</option>
                </select>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label>Placa *</label>
                <input type="text" class="form-control" id="placa_editar">
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>Precio D&iacute;a (S/.) *</label>
                <input type="number" step="0.01" min="0" class="form-control" id="precio_dia_editar">
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>Precio Hora (S/.) *</label>
                <input type="number" step="0.01" min="0" class="form-control" id="precio_hora_editar">
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Tienda *</label>
                <select id="id_tienda_editar" class="form-control">
                  <option value="">-- Seleccionar tienda --</option>
                  <?php while ($t = $tiendasEditar->fetch_assoc()): ?>
                    <option value="<?= $t['id_tienda'] ?>">
                      <?= htmlspecialchars($t['nombre_tienda']) ?>
                    </option>
                  <?php endwhile; ?>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>Estado</label>
                <select id="estado_editar" class="form-control">
                  <option value="DISPONIBLE">DISPONIBLE</option>
                  <option value="NO_DISPONIBLE">NO_DISPONIBLE</option>
                </select>
              </div>
            </div>
          </div>

          <hr>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Imagen actual</label>
                <div class="text-center">
                  <img id="preview_imagen_actual"
                       src=""
                       alt="Imagen actual"
                       style="max-width:100%; height:180px; object-fit:cover; border:1px solid #ddd; border-radius:8px; padding:4px;">
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>Nueva imagen</label>
                <input type="file" class="form-control" id="imagen_editar" accept="image/*">
                <p class="help-block">Si no seleccionas una imagen, se mantendr&aacute; la actual.</p>
              </div>

              <div class="form-group">
                <label>Vista previa nueva imagen</label>
                <div class="text-center">
                  <img id="preview_nueva_imagen"
                       src=""
                       alt="Vista previa"
                       style="max-width:100%; height:180px; object-fit:cover; border:1px solid #ddd; border-radius:8px; padding:4px; display:none;">
                </div>
              </div>
            </div>
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-primary" id="btnGuardarEdicionProducto">
            <i class="fa fa-save"></i> Guardar cambios
          </button>
        </div>
      </div>
    </div>
  </div>

  <?php require_once("default/footer.php");?>
</div>

<?php require_once("default/links-script.php");?>
<script src="assets/js/reportes_productos.js?v=2"></script>
<script>
function exportarProductosExcel() {
    let buscar = document.getElementById("buscador_producto").value.trim();

    let url = "../controllers/ExportarExcelController.php?reporte=productos";

    if (buscar !== "") {
        url += "&buscar=" + encodeURIComponent(buscar);
    }

    window.location.href = url;
}
</script>
</body>
</html>