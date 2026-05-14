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
  <title>Registro de Tienda</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />
  <?php include_once("default/links-head.php") ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">
    <?php require_once("default/navigation.php") ?>

    <div class="content-wrapper">
      <section class="content-header">
        <h1> Registro de Tienda <small>Control panel</small> </h1>
        <ol class="breadcrumb">
          <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
          <li class="active">Registro Tienda</li>
        </ol>
      </section>

      <section class="content">

        <div class="row">
          <div class="col-md-10 col-md-offset-1">

            <div class="box box-primary">
              <div class="box-header with-border">
                <h3 class="box-title">Datos de la Tienda</h3>
              </div>

              <form action="../controllers/TiendaController.php?accion=registrar" method="POST">

                <div class="box-body">

                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Nombre de la tienda *</label>
                        <input type="text" class="form-control" name="nombre_tienda" required maxlength="150"
                          placeholder="Ej: CarRentbit Pucallpa Centro">
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Ciudad *</label>
                        <input type="text" class="form-control" name="ciudad" required maxlength="100"
                          placeholder="Ej: Pucallpa">
                      </div>
                    </div>
                  </div>

                  <div class="form-group">
                    <label>Dirección *</label>
                    <input type="text" class="form-control" name="direccion" required maxlength="200"
                      placeholder="Ej: Jr. 7 de Junio 123">
                  </div>

                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Teléfono</label>
                        <input type="text" class="form-control" name="telefono" maxlength="20"
                          placeholder="Ej: 961234567">
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="form-group">
                        <label>RUC</label>
                        <input type="text" class="form-control" name="ruc" maxlength="20"
                          placeholder="Ej: 20123456789">
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Google Maps (URL)</label>
                        <input type="url" class="form-control" name="google_maps" maxlength="255"
                          placeholder="https://maps.google.com/...">
                      </div>
                    </div>
                  </div>

                  <p class="text-muted">(*) Campos obligatorios</p>

                </div>

                <div class="box-footer text-right">
                  <button type="reset" class="btn btn-default">
                    Limpiar
                  </button>
                  <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> Registrar Tienda
                  </button>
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

  <?php if (isset($_GET['ok'])): ?>
    <script>
      Swal.fire({
        icon: 'success',
        title: '¡Registrado!',
        text: 'Tienda registrada correctamente',
        confirmButtonColor: '#3085d6'
      });
    </script>
  <?php endif; ?>

  <?php if (isset($_GET['error'])): ?>
    <script>
      Swal.fire({
        icon: 'error',
        title: 'Error',
        text: 'No se pudo registrar la tienda. Verifica los datos.',
        confirmButtonColor: '#3085d6'
      });
    </script>
  <?php endif; ?>

</body>
</html>