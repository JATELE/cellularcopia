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
  <title>Registrar Beneficio Arrendador</title>

  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />

  <?php include_once("default/links-head.php") ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">

    <?php require_once("default/navigation.php") ?>

    <div class="content-wrapper">

      <section class="content-header">
        <h1>Registrar beneficio <small>Beneficios para arrendadores</small></h1>

        <ol class="breadcrumb">
          <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
          <li class="active">Registrar Beneficio</li>
        </ol>
      </section>

      <section class="content">

        <div class="row">
          <div class="col-md-10 col-md-offset-1">

            <div class="box box-primary">

              <div class="box-header with-border">
                <h3 class="box-title">
                  <i class="fa fa-gift"></i> Datos del beneficio
                </h3>
              </div>

              <form id="formRegistrarBeneficioArrendador">

                <div class="box-body">

                  <div class="alert alert-info">
                    <strong>Importante:</strong> Estos beneficios estarán asociados a empresas aliadas y luego podrán mostrarse en el panel del arrendador.
                  </div>

                  <div class="row">

                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Empresa aliada *</label>
                        <select name="id_empresa" id="id_empresa" class="form-control" required>
                          <option value="">Cargando empresas...</option>
                        </select>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Título *</label>
                        <input type="text" name="titulo" id="titulo" class="form-control" placeholder="Ej: 20% de descuento en lavado premium" required>
                      </div>
                    </div>

                  </div>

                  <div class="row">

                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Tipo de beneficio *</label>
                        <select name="tipo_beneficio" id="tipo_beneficio" class="form-control" required>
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
                        <input type="text" name="valor_beneficio" id="valor_beneficio" class="form-control" placeholder="Ej: 20%, S/ 50, 1 lavado gratis">
                      </div>
                    </div>
                    <div class="col-md-6">
  <div class="form-group">
    <label>Cantidad de cupos *</label>
    <input
      type="number"
      name="cantidad_total"
      id="cantidad_total"
      class="form-control"
      min="1"
      value="1"
      required
      placeholder="Ej: 50"
    >
    <small class="text-muted">
      Número máximo de veces que este beneficio podrá ser usado.
    </small>
  </div>
</div>

                  </div>

                  <div class="row">

                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Nivel requerido *</label>
                        <select name="nivel_requerido" id="nivel_requerido" class="form-control" required>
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
                        <input type="number" name="reservas_minimas" id="reservas_minimas" class="form-control" min="0" value="0" required>
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Calificación mínima *</label>
                        <input type="number" name="calificacion_minima" id="calificacion_minima" class="form-control" min="0" max="5" step="0.1" value="0" required>
                      </div>
                    </div>

                  </div>

                  <div class="row">

                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Fecha inicio *</label>
                        <input type="date" name="fecha_inicio" id="fecha_inicio" class="form-control" required>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Fecha fin *</label>
                        <input type="date" name="fecha_fin" id="fecha_fin" class="form-control" required>
                      </div>
                    </div>

                  </div>

                  <div class="row">

                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Estado</label>
                        <select name="estado" id="estado" class="form-control">
                          <option value="ACTIVO">ACTIVO</option>
                          <option value="INACTIVO">INACTIVO</option>
                        </select>
                      </div>
                    </div>

                  </div>

                  <div class="form-group">
                    <label>Descripción</label>
                    <textarea name="descripcion" id="descripcion" class="form-control" rows="4" placeholder="Describe las condiciones del beneficio..."></textarea>
                  </div>

                  <div class="alert alert-warning">
                    <strong>Nota:</strong> Luego este beneficio podrá validarse según reservas, calificación y nivel del arrendador.
                  </div>

                </div>

                <div class="box-footer text-right">
                  <button type="reset" class="btn btn-default">
                    Limpiar
                  </button>

                  <a href="panel_beneficios_arrendador_reportes.php" class="btn btn-default">
                    <i class="fa fa-list"></i> Ver beneficios
                  </a>

                  <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> Guardar beneficio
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
  <script src="assets/js/reportes_beneficios_arrendador.js"></script>

</body>
</html>