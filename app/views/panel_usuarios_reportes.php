<?php
session_name("RENTAOO_ADMIN");
session_start();

if (isset($_SESSION["usuario_sesion"])) {
  $nombre_usuario = $_SESSION["usuario_sesion"]["nombre"];
  $apellido_usuario = $_SESSION["usuario_sesion"]["apellido"];
  $privilegios_usuario = $_SESSION["usuario_sesion"]["id_rol"];
} else {
  header("location: ../index.php");
  exit();
}

require_once("../models/Usuario.php");
$um = new Usuario();
$roles = $um->listar_roles();
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>Reporte de Usuarios</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport"/>
  <link rel="stylesheet" href="assets/css/dashboard-tech.css?v=1">
  <?php include_once("default/links-head.php") ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php require_once("default/navigation.php") ?>

  <div class="content-wrapper">

    <section class="content-header">
      <h1> Reporte de Usuarios <small>Control panel</small> </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Reporte Usuarios</li>
      </ol>
    </section>

    <section class="content">
      <div class="row">

        <div class="col-lg-12 table-responsive">

          <div class="row" style="margin-bottom:15px;">
            <div class="col-md-5">
              <div class="input-group">
                <input type="text" id="buscador_usuario" class="form-control"
                       placeholder="Buscar por nombre, apellido, usuario, teléfono o rol...">
                <span class="input-group-btn">
                  <button class="btn btn-default" id="btnLimpiarBusquedaUsuario" type="button">
                    <i class="fa fa-eraser"></i>
                  </button>
                </span>
              </div>
            </div>

            <div class="col-md-3">
              <span class="label label-primary" id="contador_usuarios" style="font-size:14px;">
                0 usuarios
              </span>
            </div>

            <div class="col-md-4 text-right">
              <a href="panel_usuario_registrar.php" class="btn btn-primary">
                <i class="fa fa-plus"></i> Nuevo Usuario
              </a>
            </div>
          </div>

          <table class="table table-hover table-bordered" style="background:#fff;">
            <thead>
              <tr>
                <th>#</th>
                <th>Nombre completo</th>
                <th>Usuario</th>
                <th>Teléfono</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Registro</th>
                <th>Opciones</th>
              </tr>
            </thead>
            <tbody id="tabla_usuarios"></tbody>
          </table>

        </div>

      </div>
    </section>

  </div>

  <div class="modal fade" id="modalEliminarUsuario" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title">Eliminar Usuario</h4>
        </div>
        <div class="modal-body text-center">
          <input type="hidden" id="id_usuario_eliminar">
          <h3>¿Seguro que deseas eliminar este usuario?</h3>
          <p class="text-danger">Esta acción no es reversible.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-danger" id="btnConfirmarEliminarUsuario">Confirmar</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalEditarUsuario" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span></button>
          <h4 class="modal-title">Editar Usuario</h4>
        </div>

        <div class="modal-body">
          <input type="hidden" id="id_usuario_editar">

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Nombre *</label>
                <input type="text" class="form-control" id="nombre_editar">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>Apellido *</label>
                <input type="text" class="form-control" id="apellido_editar">
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label>Usuario *</label>
                <input type="text" class="form-control" id="usuario_editar">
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
                <label>Nueva contraseña</label>
                <input type="password" class="form-control" id="password_editar" placeholder="Solo si deseas cambiarla">
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Rol *</label>
                <select id="id_rol_editar" class="form-control">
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
                <select id="estado_editar" class="form-control">
                  <option value="1">ACTIVO</option>
                  <option value="0">INACTIVO</option>
                </select>
              </div>
            </div>
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-primary" id="btnGuardarEdicionUsuario">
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
<script src="assets/js/reportes_usuarios.js?v=1"></script>
</body>
</html>