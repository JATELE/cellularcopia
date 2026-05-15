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
  <title>Registrar Productos</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />
  <link rel="stylesheet" href="assets/css/dashboard-tech.css?v=1">
  <?php include_once("default/links-head.php") ?>
  <?php require_once("default/links-script.php"); ?>
  

</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">

    <?php require_once("default/navigation.php") ?>

    <div class="content-wrapper">

      <section class="content-header">
        <h1>Registrar Productos <small>Jatele</small></h1>
        <ol class="breadcrumb">
          <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
          <li class="active">Registrar Producto</li>
        </ol>
      </section>

      <section class="content">
        <div class="row">
          <div class="col-md-10 col-md-offset-1">

            <div class="box box-primary">
              <div class="box-header with-border">
                <h3 class="box-title">
                  <i class="fa fa-mobile"></i> Datos del producto
                </h3>
              </div>

              <form id="formRegistrarProducto" enctype="multipart/form-data">
                <div class="box-body">

                  <?php
                  require_once("../models/Productos.php");
                  $pm = new Productos();

                  $categorias = $pm->listar_categorias();
                  $proveedores = $pm->listar_proveedores();
                  ?>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Categoría *</label>
                        <select name="id_categoria" class="form-control" required>
                          <option value="">-- Seleccionar categoría --</option>
                          <?php while ($c = $categorias->fetch_assoc()): ?>
                            <option value="<?= $c['id_categoria'] ?>">
                              <?= htmlspecialchars($c['nombre_categoria'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                          <?php endwhile; ?>
                        </select>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Proveedor</label>
                        <select name="id_proveedor" class="form-control">
                          <option value="">-- Sin proveedor --</option>
                          <?php while ($p = $proveedores->fetch_assoc()): ?>
                            <option value="<?= $p['id_proveedor'] ?>">
                              <?= htmlspecialchars($p['nombre_proveedor'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                          <?php endwhile; ?>
                        </select>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Nombre del producto *</label>
                        <input type="text" name="nombre_producto" class="form-control" required
                          placeholder="Ej: iPhone 13, Samsung Galaxy A55">
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Marca</label>
                        <input type="text" name="marca" class="form-control"
                          placeholder="Ej: Apple, Samsung, Xiaomi">
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Modelo</label>
                        <input type="text" name="modelo" class="form-control"
                          placeholder="Ej: 13, A55, Redmi Note">
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Color</label>
                        <input type="text" name="color" class="form-control" placeholder="Negro, Azul, Blanco">
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Almacenamiento</label>
                        <input type="text" name="almacenamiento" class="form-control" placeholder="128GB, 256GB">
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="form-group">
                        <label>RAM</label>
                        <input type="text" name="ram" class="form-control" placeholder="4GB, 8GB, 12GB">
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="form-group">
                        <label>IMEI</label>
                        <input type="text" name="imei" class="form-control" placeholder="IMEI del equipo">
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Precio compra</label>
                        <input type="number" step="0.01" min="0" name="precio_compra" class="form-control"
                          placeholder="0.00">
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Precio venta</label>
                        <input type="number" step="0.01" min="0" name="precio_venta" class="form-control"
                          placeholder="0.00">
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Stock</label>
                        <input type="number" min="0" name="stock" class="form-control" value="0">
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Estado</label>
                        <select name="estado" class="form-control">
                          <option value="DISPONIBLE" selected>DISPONIBLE</option>
                          <option value="AGOTADO">AGOTADO</option>
                          <option value="INACTIVO">INACTIVO</option>
                        </select>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-8">
                      <div class="form-group">
                        <label>Imagen del producto</label>
                        <input type="file" name="imagen" class="form-control" accept="image/*"
                          onchange="previewProducto(event)">
                        <p class="help-block">Formatos recomendados: JPG, PNG o WEBP.</p>
                      </div>
                    </div>

                    <div class="col-md-4 text-center">
                      <label>Vista previa</label>
                      <div style="border:1px solid #ddd; padding:10px; border-radius:6px; background:#fafafa;">
                        <img id="preview_img" src="" alt="Sin imagen" style="max-width:100%; display:none;">
                        <div id="preview_empty" style="color:#888; font-size:12px;">Sin imagen seleccionada</div>
                      </div>
                    </div>
                  </div>

                </div>

                <div class="box-footer">
                  <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> Registrar
                  </button>

                  <a href="panel_productos_reportes.php" class="btn btn-default">
                    <i class="fa fa-list"></i> Ver reportes
                  </a>
                </div>
              </form>

            </div>
          </div>
        </div>
      </section>

    </div>

    <?php require_once("default/footer.php"); ?>
  </div>
  

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    function previewProducto(event) {
      const file = event.target.files[0];
      if (!file) return;

      const img = document.getElementById("preview_img");
      const empty = document.getElementById("preview_empty");

      if (img && empty) {
        img.src = URL.createObjectURL(file);
        img.style.display = "block";
        empty.style.display = "none";
      }
    }

    if ($("#formRegistrarProducto").length) {
      $("#formRegistrarProducto").on("submit", function (e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
          url: "../controllers/ProductoController.php?accion=registrar",
          type: "POST",
          data: formData,
          processData: false,
          contentType: false,
          success: function (resp) {
            resp = resp.trim();

            if (resp === "ok") {
              Swal.fire({
                icon: "success",
                title: "Registrado",
                text: "Producto registrado correctamente",
                confirmButtonColor: "#3085d6"
              }).then(() => {
                location.reload();
              });
            } else {
              Swal.fire({
                icon: "error",
                title: "Error",
                text: resp.replace("error|", "") || "No se pudo registrar el producto"
              });
            }
          },
          error: function () {
            Swal.fire({
              icon: "error",
              title: "Error del servidor",
              text: "Ocurrió un problema inesperado"
            });
          }
        });
      });
    }
  </script>

</body>
</html>