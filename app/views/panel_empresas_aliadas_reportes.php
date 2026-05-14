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
  <title>Reporte de Empresas Aliadas</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />

  <?php include_once("default/links-head.php") ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php require_once("default/navigation.php") ?>

  <div class="content-wrapper">

    <section class="content-header">
      <h1> Reporte de empresas aliadas <small>Control panel</small> </h1>
      <ol class="breadcrumb">
        <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Reporte Empresas Aliadas</li>
      </ol>
    </section>

    <section class="content">
      <div class="row">

        <div class="col-lg-12 table-responsive">

          <div class="row" style="margin-bottom:15px;">
            <div class="col-md-5">
              <div class="input-group">
                <input type="text" id="buscador_empresa" class="form-control"
                       placeholder="Buscar por nombre, tipo, RUC, teléfono, ciudad o estado...">
                <span class="input-group-btn">
                  <button class="btn btn-default" id="btnLimpiarBusquedaEmpresa" type="button">
                    <i class="fa fa-eraser"></i>
                  </button>
                </span>
              </div>
            </div>

            <div class="col-md-3">
              <span class="label label-primary" id="contador_empresas" style="font-size:14px;">
                0 empresas
              </span>
            </div>

            <div class="col-md-4 text-right">
              <a href="panel_empresas_aliadas_registrar.php" class="btn btn-primary">
                <i class="fa fa-plus"></i> Nueva Empresa Aliada
              </a>
            </div>
          </div>

          <table class="table table-hover table-bordered" style="background:#fff;">
            <thead>
              <tr>
                <th>#</th>
                <th>Logo</th>
                <th>Empresa</th>
                <th>Tipo</th>
                <th>Contacto</th>
                <th>Ubicación</th>
                <th>Imagen Local</th>
                <th>Estado</th>
                <th>Opciones</th>
              </tr>
            </thead>

            <tbody id="tabla_empresas_aliadas"></tbody>
          </table>

        </div>

      </div>
    </section>

  </div>

  <div class="modal fade" id="modalImagenEmpresa" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">
            <span aria-hidden="true">&times;</span>
          </button>
          <h4 class="modal-title">Imagen empresa aliada</h4>
        </div>
        <div class="modal-body text-center">
          <img id="imagenEmpresaPreview" src="" style="max-width:100%; border-radius:8px;">
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalEliminarEmpresa" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <div class="modal-content">

        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">
            <span aria-hidden="true">&times;</span>
          </button>
          <h4 class="modal-title">Eliminar Empresa Aliada</h4>
        </div>

        <div class="modal-body text-center">
          <input type="hidden" id="id_empresa_eliminar">
          <h3>¿Seguro que deseas eliminar esta empresa aliada?</h3>
          <p class="text-danger">Esta acción no es reversible.</p>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">
            Cancelar
          </button>

          <button type="button" class="btn btn-danger" id="btnConfirmarEliminarEmpresa">
            Confirmar
          </button>
        </div>

      </div>
    </div>
  </div>

  <div class="modal fade" id="modalEditarEmpresa" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">

        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">
            <span aria-hidden="true">&times;</span>
          </button>
          <h4 class="modal-title">Editar Empresa Aliada</h4>
        </div>

        <div class="modal-body">

          <input type="hidden" id="id_empresa_editar">
          <input type="hidden" id="logo_actual_editar">
          <input type="hidden" id="imagen_local_actual_editar">

          <div class="row">
            <div class="col-md-8">
              <div class="form-group">
                <label>Nombre de la empresa *</label>
                <input type="text" class="form-control" id="nombre_empresa_editar">
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>Tipo de empresa *</label>
                <select id="tipo_empresa_editar" class="form-control">
                  <option value="OTRO">OTRO</option>
                  <option value="LAVADERO">LAVADERO</option>
                  <option value="TALLER">TALLER</option>
                  <option value="LUBRICENTRO">LUBRICENTRO</option>
                  <option value="DETAILING">DETAILING</option>
                  <option value="LLANTERIA">LLANTERIA</option>
                  <option value="SEGURO">SEGURO</option>
                  <option value="GRUA">GRUA</option>
                  <option value="REPUESTOS">REPUESTOS</option>
                </select>
              </div>
            </div>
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
                <label>Teléfono / WhatsApp</label>
                <input type="text" class="form-control" id="telefono_editar">
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>Email</label>
                <input type="email" class="form-control" id="email_editar">
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-8">
              <div class="form-group">
                <label>Dirección</label>
                <input type="text" class="form-control" id="direccion_editar">
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group">
                <label>Ciudad</label>
                <input type="text" class="form-control" id="ciudad_editar">
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Google Maps</label>
            <input type="text" class="form-control" id="google_maps_editar">
          </div>

          <div class="form-group">
            <label>Descripción</label>
            <textarea id="descripcion_editar" class="form-control" rows="4"></textarea>
          </div>

          <div class="form-group">
            <label>Estado</label>
            <select id="estado_editar" class="form-control">
              <option value="ACTIVO">ACTIVO</option>
              <option value="INACTIVO">INACTIVO</option>
            </select>
          </div>

          <hr>

          <div class="row">

            <div class="col-md-6">
              <div class="form-group">
                <label>Logo actual</label>
                <div class="text-center">
                  <img id="preview_logo_actual"
                       src=""
                       style="max-width:100%; height:160px; object-fit:contain; border:1px solid #ddd; border-radius:8px; padding:4px;">
                </div>
              </div>

              <div class="form-group">
                <label>Nuevo logo</label>
                <input type="file" class="form-control" id="logo_editar" accept="image/*">
              </div>
            </div>

            <div class="col-md-6">
              <div class="form-group">
                <label>Imagen actual del local</label>
                <div class="text-center">
                  <img id="preview_imagen_local_actual"
                       src=""
                       style="max-width:100%; height:160px; object-fit:cover; border:1px solid #ddd; border-radius:8px; padding:4px;">
                </div>
              </div>

              <div class="form-group">
                <label>Nueva imagen del local</label>
                <input type="file" class="form-control" id="imagen_local_editar" accept="image/*">
              </div>
            </div>

          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">
            Cancelar
          </button>

          <button type="button" class="btn btn-primary" id="btnGuardarEdicionEmpresa">
            <i class="fa fa-save"></i> Guardar cambios
          </button>
        </div>

      </div>
    </div>
  </div>

  <?php require_once("default/footer.php"); ?>
</div>

<?php require_once("default/links-script.php"); ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="assets/js/reportes_empresas_aliadas.js?v=<?= time(); ?>"></script>

</body>
</html>