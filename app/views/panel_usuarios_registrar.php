<?php
header('Content-Type: text/html; charset=UTF-8');

require_once("default/seguridad.php");

$nombre_usuario = $_SESSION["usuario_sesion"]["nombre"];
$apellido_usuario = $_SESSION["usuario_sesion"]["apellido"];
$privilegios_usuario = $_SESSION["usuario_sesion"]["id_rol"];

require_once("../models/Usuario.php");
$um = new Usuario();
$roles = $um->listar_roles();
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Registrar Usuarios</title>

  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />
  <link rel="stylesheet" href="assets/css/dashboard-tech.css?v=1">
  <?php include_once("default/links-head.php") ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper"> 
    <?php require_once("default/navigation.php") ?>
    
    <div class="content-wrapper">
   
      <section class="content-header">
        <h1> Registrar Usuarios <small>Control panel</small> </h1>
        <ol class="breadcrumb">
          <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
          <li class="active">Registrar Usuarios</li>
        </ol>
      </section>

      <section class="content">
        <div class="row">
          <div class="col-md-10 col-md-offset-1">

            <div class="box box-primary">
              <div class="box-header with-border">
                <h3 class="box-title">Datos del Usuario</h3>
              </div>

              <form action="../controllers/UserController.php?accion=registrar" method="POST">
                <div class="box-body">

                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Nombre *</label>
                        <input type="text" class="form-control" name="nombre" required maxlength="50"
                          placeholder="Ej: Jeisson">
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Apellido *</label>
                        <input type="text" class="form-control" name="apellido" required maxlength="50"
                          placeholder="Ej: Pacaya">
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Usuario *</label>
                        <input type="text" class="form-control" name="usuario" required maxlength="20"
                          placeholder="Ej: jeisson123">
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Contraseña *</label>
                        <input type="password" class="form-control" name="password" required maxlength="100"
                          placeholder="********">
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Teléfono</label>
                        <input type="text" class="form-control" name="telefono" maxlength="15"
                          placeholder="Ej: 987654321">
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Rol *</label>
                        <select name="id_rol" class="form-control" required>
                          <option value="">-- Seleccionar rol --</option>
                          <?php while ($r = $roles->fetch_assoc()): ?>
                            <option value="<?= $r['id_rol'] ?>">
                              <?= htmlspecialchars($r['nombre_rol']) ?>
                            </option>
                          <?php endwhile; ?>
                        </select>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Estado</label>
                        <select name="estado" class="form-control">
                          <option value="1" selected>ACTIVO</option>
                          <option value="0">INACTIVO</option>
                        </select>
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
                    <i class="fa fa-save"></i> Registrar Usuario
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
        text: 'Usuario registrado correctamente',
        confirmButtonColor: '#3085d6'
      });
    </script>
  <?php endif; ?>

  <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
    <script>
      Swal.fire({
        icon: 'error',
        title: 'Error',
        text: 'No se pudo registrar el usuario. Verifica los datos.',
        confirmButtonColor: '#3085d6'
      });
    </script>
  <?php endif; ?>

  <?php if (isset($_GET['error']) && $_GET['error'] == 2): ?>
    <script>
      Swal.fire({
        icon: 'warning',
        title: 'Usuario duplicado',
        text: 'Ya existe un usuario con ese nombre de acceso.',
        confirmButtonColor: '#3085d6'
      });
    </script>
  <?php endif; ?>
</body>

</html>