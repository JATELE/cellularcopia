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
  <?php include_once("default/links-head.php") ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">

    <?php require_once("default/navigation.php") ?>

    <div class="content-wrapper">

      <section class="content-header">
        <h1> Registrar Productos <small>Control panel</small> </h1>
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
                <h3 class="box-title"><i class="fa fa-car"></i> Datos del vehículo</h3>
              </div>

              <form id="formRegistrarProducto" enctype="multipart/form-data">
                <div class="box-body">

                  <?php
                  require_once("../models/Productos.php");
                  $pm = new Productos();
                  $tiendas = $pm->listar_tiendas();
                  $arrendadores = $pm->listar_arrendadores();
                  ?>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Nombre del Producto / Vehículo *</label>
                        <input type="text" name="nombre_producto" class="form-control" required
                          placeholder="Ej: Toyota Yaris, Hyundai Tucson">
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Modelo *</label>
                        <input type="text" name="modelo" class="form-control" required
                          placeholder="Ej: GLI, Premium, Full">
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Año *</label>
                        <input type="number" name="anio" class="form-control" required min="1970" max="2100"
                          placeholder="2024">
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Marca *</label>
                        <input type="text" name="marca" class="form-control" required placeholder="Toyota, Kia, etc.">
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Categoría *</label>
                        <select name="categoria" class="form-control" required>
                          <option value="">-- Seleccionar categoría --</option>
                          <option value="HATCHBACK">HATCHBACK</option>
                          <option value="SEDAN">SEDAN</option>
                          <option value="SUV">SUV</option>
                          <option value="PICKUP">PICKUP</option>
                        </select>
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Pasajeros *</label>
                        <input type="number" name="pasajeros" class="form-control" required min="1" max="20"
                          placeholder="Ej: 4">
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Transmisión *</label>
                        <select name="transmision" class="form-control" required>
                          <option value="">-- Seleccionar transmisión --</option>
                          <option value="MECANICA">MECANICA</option>
                          <option value="AUTOMATICA">AUTOMATICA</option>
                        </select>
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Color</label>
                        <input type="text" name="color" class="form-control" placeholder="Rojo, Blanco, Negro...">
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Placa *</label>
                        <input type="text" name="placa" class="form-control" required placeholder="ABC-123">
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Tipo de propietario *</label>
                        <select name="tipo_propietario" id="tipo_propietario" class="form-control" required>
                          <option value="TIENDA">Tienda</option>
                          <option value="ARRENDADOR">Arrendador particular</option>
                        </select>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6" id="box_tienda">
                      <div class="form-group">
                        <label>Tienda *</label>
                        <select name="id_tienda" id="id_tienda" class="form-control" required>
                          <option value="">-- Seleccionar tienda --</option>
                          <?php while ($t = $tiendas->fetch_assoc()): ?>
                            <option value="<?= $t['id_tienda'] ?>">
                              <?= htmlspecialchars($t['nombre_tienda'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                          <?php endwhile; ?>
                        </select>
                      </div>
                    </div>

                    <div class="col-md-6" id="box_arrendador" style="display:none;">
                      <div class="form-group">
                        <label>Arrendador particular *</label>
                        <select name="id_arrendador" id="id_arrendador" class="form-control">
                          <option value="">-- Seleccionar arrendador --</option>
                          <?php while ($a = $arrendadores->fetch_assoc()): ?>
                            <option value="<?= $a['id_arrendador'] ?>">
                              <?= htmlspecialchars($a['nombres'] . ' ' . $a['apellidos'] . ' - DNI: ' . $a['dni'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                          <?php endwhile; ?>
                        </select>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Precio por día (S/.) *</label>
                        <input type="number" step="0.01" min="0" name="precio_dia" class="form-control" required
                          placeholder="150.00">
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Precio por hora (S/.) *</label>
                        <input type="number" step="0.01" min="0" name="precio_hora" class="form-control" required
                          placeholder="20.00">
                      </div>
                    </div>

                    <div class="col-md-3">
                      <div class="form-group">
                        <label>Estado</label>
                        <select name="estado" class="form-control">
                          <option value="DISPONIBLE" selected>DISPONIBLE</option>
                          <option value="NO_DISPONIBLE">NO_DISPONIBLE</option>
                        </select>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-8">
                      <div class="form-group">
                        <label>Imagen del vehículo (JPG/PNG/WEBP)</label>
                        <input type="file" name="imagen" class="form-control" accept="image/*"
                          onchange="previewProducto(event)">
                        <p class="help-block">Recomendado: imagen horizontal, buena calidad.</p>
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
                    <i class="fa fa-list"></i> Ver Reportes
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

  <?php require_once("default/links-script.php"); ?>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    function previewProducto(event) {
      const file = event.target.files[0];
      if (!file) return;

      const img = document.getElementById("preview_img");
      const empty = document.getElementById("preview_empty");

      img.src = URL.createObjectURL(file);
      img.style.display = "block";
      empty.style.display = "none";
    }

    document.getElementById("tipo_propietario").addEventListener("change", function () {
      const tipo = this.value;
      const boxTienda = document.getElementById("box_tienda");
      const boxArrendador = document.getElementById("box_arrendador");
      const idTienda = document.getElementById("id_tienda");
      const idArrendador = document.getElementById("id_arrendador");

      if (tipo === "ARRENDADOR") {
        boxTienda.style.display = "none";
        boxArrendador.style.display = "block";

        idTienda.value = "";
        idTienda.removeAttribute("required");

        idArrendador.setAttribute("required", "required");
      } else {
        boxTienda.style.display = "block";
        boxArrendador.style.display = "none";

        idArrendador.value = "";
        idArrendador.removeAttribute("required");

        idTienda.setAttribute("required", "required");
      }
    });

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
              icon: 'success',
              title: 'Registrado',
              text: 'Producto registrado correctamente',
              confirmButtonColor: '#3085d6'
            }).then(() => {
              location.reload();
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: resp.replace("error|", "") || 'No se pudo registrar el producto'
            });
          }
        },
        error: function () {
          Swal.fire({
            icon: 'error',
            title: 'Error del servidor',
            text: 'Ocurrió un problema inesperado'
          });
        }
      });
    });
  </script>

</body>
</html>