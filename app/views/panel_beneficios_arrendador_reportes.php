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
  <title>Reporte de beneficios arrendador</title>

  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />

  <?php include_once("default/links-head.php") ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">

    <?php require_once("default/navigation.php") ?>

    <div class="content-wrapper">

      <section class="content-header">
        <h1>Beneficios para arrendadores <small>Reportes</small></h1>

        <ol class="breadcrumb">
          <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
          <li class="active">Reporte Beneficios</li>
        </ol>
      </section>

      <section class="content">

        <div class="row">
          <div class="col-md-12">

            <div class="box box-primary">

              <div class="box-header with-border">
                <h3 class="box-title">
                  <i class="fa fa-gift"></i> Listado de beneficios
                </h3>

                <div class="box-tools">
                  <a href="panel_beneficios_arrendador_registrar.php" class="btn btn-primary btn-sm">
                    <i class="fa fa-plus"></i> Nuevo beneficio
                  </a>
                </div>
              </div>

              <div class="box-body">

                <div class="row" style="margin-bottom: 15px;">
                  <div class="col-md-6">
                    <input 
                      type="text" 
                      id="buscarBeneficioArrendador" 
                      class="form-control" 
                      placeholder="Buscar por empresa, título, tipo, nivel o estado..."
                    >
                  </div>

                  <div class="col-md-6 text-right">
                    <h4>Total: <span id="contadorBeneficiosArrendador" class="label label-primary">0</span></h4>
                  </div>
                </div>

                <div class="table-responsive">
                  <table class="table table-bordered table-hover">
                    <thead>
                      <tr>
                        <th>#</th>
                        <th>Empresa</th>
                        <th>Beneficio</th>
                        <th>Tipo</th>
                        <th>Valor</th>
                        <th>Nivel</th>
                        <th>Requisitos</th>
                        <th>Vigencia</th>
<th>Cupos</th>
<th>Estado</th>
                        <th width="190">Acciones</th>
                      </tr>
                    </thead>

                    <tbody id="tbodyBeneficiosArrendador">
                      <tr>
                        <td colspan="11" class="text-center">Cargando beneficios...</td>
                      </tr>
                    </tbody>
                  </table>
                </div>

              </div>

            </div>

          </div>
        </div>

      </section>

    </div>

    <?php require_once("default/footer.php"); ?>

  </div>

  <div class="modal fade" id="modalEditarBeneficioArrendador">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">

        <form id="formEditarBeneficioArrendador">

          <div class="modal-header bg-primary">
            <button type="button" class="close" data-dismiss="modal">&times;</button>
            <h4 class="modal-title">
              <i class="fa fa-edit"></i> Editar beneficio
            </h4>
          </div>

          <div class="modal-body">

            <input type="hidden" name="id_beneficio" id="edit_id_beneficio">

            <div class="row">

              <div class="col-md-6">
                <div class="form-group">
                  <label>Empresa aliada *</label>
                  <select name="id_empresa" id="edit_id_empresa" class="form-control" required>
                    <option value="">Cargando empresas...</option>
                  </select>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>Título *</label>
                  <input type="text" name="titulo" id="edit_titulo" class="form-control" required>
                </div>
              </div>

            </div>

            <div class="row">

              <div class="col-md-6">
                <div class="form-group">
                  <label>Tipo de beneficio *</label>
                  <select name="tipo_beneficio" id="edit_tipo_beneficio" class="form-control" required>
                    <option value="">Seleccione</option>
                    <option value="DESCUENTO">DESCUENTO</option>
                    <option value="SERVICIO_GRATIS">SERVICIO GRATIS</option>
                    <option value="PROMOCION">PROMOCIÓN</option>
                    <option value="CUPON">CUPÓN</option>
                    <option value="BONO">BONO</option>
                    <option value="OTRO">OTRO</option>
                  </select>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>Valor del beneficio</label>
                  <input type="text" name="valor_beneficio" id="edit_valor_beneficio" class="form-control">
                </div>
              </div>

            </div>

            <div class="row">

              <div class="col-md-4">
                <div class="form-group">
                  <label>Nivel requerido *</label>
                  <select name="nivel_requerido" id="edit_nivel_requerido" class="form-control" required>
                    <option value="">Seleccione</option>
                    <option value="BRONCE">BRONCE</option>
                    <option value="PLATA">PLATA</option>
                    <option value="ORO">ORO</option>
                    <option value="ELITE">ELITE</option>
                  </select>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label>Reservas mínimas *</label>
                  <input type="number" name="reservas_minimas" id="edit_reservas_minimas" class="form-control" min="0" required>
                </div>
              </div>

              <div class="col-md-4">
                <div class="form-group">
                  <label>Calificación mínima *</label>
                  <input type="number" name="calificacion_minima" id="edit_calificacion_minima" class="form-control" min="0" max="5" step="0.1" required>
                </div>
              </div>

            </div>

            <div class="row">

              <div class="col-md-6">
                <div class="form-group">
                  <label>Fecha inicio *</label>
                  <input type="date" name="fecha_inicio" id="edit_fecha_inicio" class="form-control" required>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <label>Fecha fin *</label>
                  <input type="date" name="fecha_fin" id="edit_fecha_fin" class="form-control" required>
                </div>
              </div>

            </div>
            <div class="col-md-4">
    <div class="row">

  <div class="col-md-4">
    <div class="form-group">
      <label>Cantidad de cupos *</label>
      <input 
        type="number"
        name="cantidad_total"
        id="edit_cantidad_total"
        class="form-control"
        min="1"
        required
      >
    </div>
  </div>

  <div class="col-md-4">
    <div class="form-group">
      <label>Estado</label>
      <select name="estado" id="edit_estado" class="form-control">
        <option value="ACTIVO">ACTIVO</option>
        <option value="INACTIVO">INACTIVO</option>
      </select>
    </div>
  </div>

</div>
</div>

            <div class="form-group">
              <label>Descripción</label>
              <textarea name="descripcion" id="edit_descripcion" class="form-control" rows="4"></textarea>
            </div>

          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">
              Cancelar
            </button>

            <button type="submit" class="btn btn-primary">
              <i class="fa fa-save"></i> Guardar cambios
            </button>
          </div>

        </form>

      </div>
    </div>
  </div>

  <?php require_once("default/links-script.php"); ?>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="assets/js/reportes_beneficios_arrendador.js"></script>

</body>
</html>