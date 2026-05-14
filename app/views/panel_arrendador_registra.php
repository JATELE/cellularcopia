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
  <title>Registro de arrendadores</title>

  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />

  <?php include_once("default/links-head.php") ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">
    <?php require_once("default/navigation.php") ?>

    <div class="content-wrapper">

      <section class="content-header">
        <h1> Registro de arrendadores <small>Control panel</small> </h1>
        <ol class="breadcrumb">
          <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
          <li class="active">Registro Arrendadores</li>
        </ol>
      </section>

      <section class="content">

        <div class="row">
          <div class="col-md-10 col-md-offset-1">

            <div class="box box-primary">
              <div class="box-header with-border">
                <h3 class="box-title">Datos del Arrendador</h3>
              </div>

              <form action="../controllers/ArrendadorController.php?accion=registrar" method="POST">

                <div class="box-body">

                  <div class="alert alert-info">
                    <strong>Importante:</strong> El arrendador podrá iniciar sesión con su correo y DNI.
                  </div>

                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>DNI</label>
                        <input type="text" class="form-control" name="dni" required>
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Nombres</label>
                        <input type="text" class="form-control" name="nombres" required>
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Apellidos</label>
                        <input type="text" class="form-control" name="apellidos" required>
                      </div>
                    </div>
                  </div>

                  <div class="form-group">
                    <label>Dirección</label>
                    <input type="text" class="form-control" name="direccion">
                  </div>

                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>WhatsApp</label>
                        <input type="text" class="form-control" name="numero_whatsapp">
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-control" name="email" required>
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Estado</label>
                        <select name="estado" class="form-control">
                          <option value="ACTIVO">ACTIVO</option>
                          <option value="BLOQUEADO">BLOQUEADO</option>
                        </select>
                      </div>
                    </div>
                  </div>

                  <hr>

                  <h4><b>Licencia de Conducir</b></h4>

                  <div class="form-group">
                    <label>Número de Licencia</label>
                    <input type="text" class="form-control" name="licencia_conducir">
                  </div>

                  <div class="alert alert-warning">
                    <strong>Nota:</strong> Para este registro inicial solo se guardará el número de licencia.
                    Más adelante se puede ampliar para subir fotos del DNI y licencia del arrendador si lo necesitas.
                  </div>

                </div>

                <div class="box-footer text-right">
                  <button type="reset" class="btn btn-default">
                    Limpiar
                  </button>

                  <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> Registrar Arrendador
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
        text: 'Arrendador registrado correctamente',
        confirmButtonColor: '#3085d6'
      });
    </script>
  <?php endif; ?>

  <?php if (isset($_GET['error'])): ?>
    <script>
      <?php if ($_GET['error'] == 1): ?>
        Swal.fire('Error', 'Completa los campos obligatorios', 'warning');
      <?php elseif ($_GET['error'] == 2): ?>
        Swal.fire('Correo inválido', 'Ingresa un correo válido', 'warning');
      <?php elseif ($_GET['error'] == 3): ?>
        Swal.fire('DNI duplicado', 'Ya existe un arrendador con ese DNI', 'error');
      <?php elseif ($_GET['error'] == 4): ?>
        Swal.fire('Correo duplicado', 'Ya existe un arrendador con ese correo', 'error');
      <?php else: ?>
        Swal.fire('Error', 'No se pudo registrar el arrendador', 'error');
      <?php endif; ?>
    </script>
  <?php endif; ?>

</body>

</html>