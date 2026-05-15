<?php
header('Content-Type: text/html; charset=UTF-8');

require_once("default/seguridad.php");

$nombre_usuario = $_SESSION["usuario_sesion"]["nombre"];
$apellido_usuario = $_SESSION["usuario_sesion"]["apellido"];
$privilegios_usuario = $_SESSION["usuario_sesion"]["id_rol"];

require_once("../models/Productos.php");
$pm = new Productos();

$categoriasEditar = $pm->listar_categorias();
$proveedoresEditar = $pm->listar_proveedores();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Reporte de Productos</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport"/>
  <link rel="stylesheet" href="assets/css/dashboard-tech.css?v=1">
  <?php include_once("default/links-head.php") ?>
  <?php require_once("default/links-script.php"); ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php require_once("default/navigation.php") ?>

  <div class="content-wrapper">

    <section class="content-header">
      <h1>Reporte de Productos <small>Control panel</small></h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Reporte Productos</li>
      </ol>
    </section>

    <section class="content">
      <div class="row">
        <div class="col-lg-12 table-responsive">

          <div class="row" style="margin-bottom:15px;">
            <div class="col-md-5">
              <div class="input-group">
                <input type="text" id="buscador_producto" class="form-control"
                       placeholder="Buscar por nombre, marca, modelo, categoría, proveedor, IMEI o estado...">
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
                <th>Producto</th>
                <th>Categoría</th>
                <th>Proveedor</th>
                <th>Marca / Modelo</th>
                <th>Color</th>
                <th>Memoria</th>
                <th>IMEI</th>
                <th>Stock</th>
                <th>Precios</th>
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

  <div class="modal fade" id="modalImagen" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Imagen del producto</h4>
        </div>
        <div class="modal-body text-center">
          <img id="imagenDocumento" src="" style="max-width:100%; border-radius:8px;">
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalEliminarProducto" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">

        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">
            <span>&times;</span>
          </button>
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
          <button type="button" class="close" data-dismiss="modal">
            <span>&times;</span>
          </button>
          <h4 class="modal-title">Editar Producto</h4>
        </div>

        <div class="modal-body">
          <input type="hidden" id="id_producto_editar">
          <input type="hidden" id="imagen_actual_editar">

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Categoría *</label>
                <select id="id_categoria_editar" class="form-control">
                  <option value="">-- Seleccionar categoría --</option>
                  <?php while ($c = $categoriasEditar->fetch_assoc()): ?>
                    <option value="<?= $c['id_categoria'] ?>">
                      <?= htmlspecialchars($c['nombre_categoria']) ?>
                    </option>
                  <?php endwhile; ?>
                </select>
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>Proveedor</label>
                <select id="id_proveedor_editar" class="form-control">
                  <option value="">-- Sin proveedor --</option>
                  <?php while ($p = $proveedoresEditar->fetch_assoc()): ?>
                    <option value="<?= $p['id_proveedor'] ?>">
                      <?= htmlspecialchars($p['nombre_proveedor']) ?>
                    </option>
                  <?php endwhile; ?>
                </select>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Nombre del producto *</label>
            <input type="text" class="form-control" id="nombre_producto_editar">
          </div>

          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label>Marca</label>
                <input type="text" class="form-control" id="marca_editar">
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>Modelo</label>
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
                <label>Almacenamiento</label>
                <input type="text" class="form-control" id="almacenamiento_editar" placeholder="128GB">
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>RAM</label>
                <input type="text" class="form-control" id="ram_editar" placeholder="8GB">
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>IMEI</label>
                <input type="text" class="form-control" id="imei_editar">
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-3">
              <div class="form-group">
                <label>Precio compra</label>
                <input type="number" step="0.01" min="0" class="form-control" id="precio_compra_editar">
              </div>
            </div>

            <div class="col-md-3">
              <div class="form-group">
                <label>Precio venta</label>
                <input type="number" step="0.01" min="0" class="form-control" id="precio_venta_editar">
              </div>
            </div>

            <div class="col-md-3">
              <div class="form-group">
                <label>Stock</label>
                <input type="number" min="0" class="form-control" id="stock_editar">
              </div>
            </div>

            <div class="col-md-3">
              <div class="form-group">
                <label>Estado</label>
                <select id="estado_editar" class="form-control">
                  <option value="DISPONIBLE">DISPONIBLE</option>
                  <option value="AGOTADO">AGOTADO</option>
                  <option value="INACTIVO">INACTIVO</option>
                </select>
              </div>
            </div>
          </div>

          <hr>

          <div class="row">
            <div class="col-md-6">
              <label>Imagen actual</label>
              <div class="text-center">
                <img id="preview_imagen_actual" src=""
                     style="max-width:100%; height:180px; object-fit:cover; border:1px solid #ddd; border-radius:8px; padding:4px;">
              </div>
            </div>

            <div class="col-md-6">
              <label>Nueva imagen</label>
              <input type="file" class="form-control" id="imagen_editar" accept="image/*">
              <p class="help-block">Si no seleccionas una imagen, se mantendrá la actual.</p>

              <div class="text-center">
                <img id="preview_nueva_imagen" src=""
                     style="max-width:100%; height:180px; object-fit:cover; border:1px solid #ddd; border-radius:8px; padding:4px; display:none;">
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

  <?php require_once("default/footer.php"); ?>
</div>

<script src="assets/js/reportes_productos.js?v=<?= time(); ?>"></script>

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