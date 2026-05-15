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
  <title>Registro de clientes</title>

  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />
  <link rel="stylesheet" href="assets/css/dashboard-tech.css?v=1">
  <?php include_once("default/links-head.php") ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">
    <?php require_once("default/navigation.php") ?>

    <div class="content-wrapper">

      <section class="content-header">
        <h1>Registro de clientes <small>Control panel</small></h1>
        <ol class="breadcrumb">
          <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
          <li class="active">Registro Clientes</li>
        </ol>
      </section>

      <section class="content">

        <div class="row">
          <div class="col-md-10 col-md-offset-1">

            <div class="box box-primary">
              <div class="box-header with-border">
                <h3 class="box-title">Datos del Cliente</h3>
              </div>

              <form action="../controllers/ClienteController.php?accion=registrar" method="POST">

                <div class="box-body">

                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>DNI</label>
                        <input type="text" class="form-control" name="dni" required>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Nombres</label>
                        <input type="text" class="form-control" name="nombres" required>
                      </div>
                    </div>
                  </div>

                  <div class="form-group">
                    <label>Dirección</label>
                    <input type="text" class="form-control" name="direccion_actual">
                  </div>

                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Edad</label>
                        <input type="number" class="form-control" name="edad" min="0">
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="form-group">
                        <label>WhatsApp</label>
                        <input type="text" class="form-control" name="numero_whatsapp">
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" name="email">
                      </div>
                    </div>
                  </div>

                  <div class="form-group">
                    <label>Estado</label>
                    <select name="estado" class="form-control">
                      <option value="ACTIVO" selected>ACTIVO</option>
                      <option value="BLOQUEADO">BLOQUEADO</option>
                    </select>
                  </div>

                </div>

                <div class="box-footer text-right">
                  <button type="reset" class="btn btn-default">
                    Limpiar
                  </button>
                  <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> Registrar Cliente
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
        text: 'Cliente registrado correctamente',
        confirmButtonColor: '#3085d6'
      });
    </script>
  <?php endif; ?>

  <?php if (isset($_GET['error']) && $_GET['error'] === 'dni'): ?>
    <script>
      Swal.fire({
        icon: 'warning',
        title: 'DNI duplicado',
        text: 'Ya existe un cliente registrado con ese DNI',
        confirmButtonColor: '#3085d6'
      });
    </script>
  <?php endif; ?>

  <?php if (isset($_GET['error']) && $_GET['error'] === 'correo'): ?>
    <script>
      Swal.fire({
        icon: 'warning',
        title: 'Correo duplicado',
        text: 'Ya existe un cliente registrado con ese correo',
        confirmButtonColor: '#3085d6'
      });
    </script>
  <?php endif; ?>

  <?php if (isset($_GET['error']) && $_GET['error'] === 'campos'): ?>
    <script>
      Swal.fire({
        icon: 'warning',
        title: 'Campos incompletos',
        text: 'El DNI y los nombres son obligatorios',
        confirmButtonColor: '#3085d6'
      });
    </script>
  <?php endif; ?>

  <?php if (isset($_GET['error']) && $_GET['error'] === 'registro'): ?>
    <script>
      Swal.fire({
        icon: 'error',
        title: 'Error',
        text: 'No se pudo registrar el cliente',
        confirmButtonColor: '#3085d6'
      });
    </script>
  <?php endif; ?>
</body>

</html>