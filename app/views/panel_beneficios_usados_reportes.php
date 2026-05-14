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
  <title>Reporte beneficios usados</title>

  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />

  <?php include_once("default/links-head.php") ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">

    <?php require_once("default/navigation.php") ?>

    <div class="content-wrapper">

      <section class="content-header">
        <h1>Beneficios usados <small>Reportes</small></h1>

        <ol class="breadcrumb">
          <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
          <li class="active">Beneficios Usados</li>
        </ol>
      </section>

      <section class="content">

        <div class="box box-primary">

          <div class="box-header with-border">
            <h3 class="box-title">
              <i class="fa fa-ticket"></i> Listado de beneficios usados
            </h3>
          </div>

          <div class="box-body">

            <div class="row" style="margin-bottom: 15px;">
              <div class="col-md-6">
                <input 
                  type="text" 
                  id="buscarBeneficioUsado" 
                  class="form-control" 
                  placeholder="Buscar por arrendador, empresa, beneficio, código o estado..."
                >
              </div>

              <div class="col-md-6 text-right">
                <h4>Total: <span id="contadorBeneficiosUsados" class="label label-primary">0</span></h4>
              </div>
            </div>

            <div class="table-responsive">
              <table class="table table-bordered table-hover">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Arrendador</th>
                    <th>Empresa</th>
                    <th>Beneficio</th>
                    <th>Código</th>
                    <th>Renovación</th>
                    <th>Vigencia</th>
                    <th>Veces usado</th>
                    <th>Estado</th>
                    <th width="210">Acciones</th>
                  </tr>
                </thead>

                <tbody id="tbodyBeneficiosUsados">
                  <tr>
                    <td colspan="10" class="text-center">Cargando beneficios usados...</td>
                  </tr>
                </tbody>
              </table>
            </div>

          </div>

        </div>

      </section>

    </div>

    <?php require_once("default/footer.php"); ?>

  </div>

  <div class="modal fade" id="modalDetalleBeneficioUsado">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">

        <div class="modal-header bg-primary">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">
            <i class="fa fa-eye"></i> Detalle del beneficio usado
          </h4>
        </div>

        <div class="modal-body" id="detalleBeneficioUsado">
          Cargando detalle...
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">
            Cerrar
          </button>
        </div>

      </div>
    </div>
  </div>

  <?php require_once("default/links-script.php"); ?>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="assets/js/reportes_beneficios_usados.js"></script>

</body>
</html>