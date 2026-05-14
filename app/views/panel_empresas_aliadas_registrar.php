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
  <title>Registro de empresas aliadas</title>

  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />

  <?php include_once("default/links-head.php") ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">
    <?php require_once("default/navigation.php") ?>

    <div class="content-wrapper">

      <section class="content-header">
        <h1> Registro de empresas aliadas <small>Control panel</small> </h1>

        <ol class="breadcrumb">
          <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
          <li class="active">Registro Empresas Aliadas</li>
        </ol>
      </section>

      <section class="content">

        <div class="row">
          <div class="col-md-10 col-md-offset-1">

            <div class="box box-primary">
              <div class="box-header with-border">
                <h3 class="box-title">Datos de la Empresa Aliada</h3>
              </div>

              <form 
                action="../controllers/EmpresasAliadasController.php?accion=registrar" 
                method="POST"
                enctype="multipart/form-data"
              >

                <div class="box-body">

                  <div class="alert alert-info">
                    <strong>Importante:</strong> Estas empresas podrán ofrecer beneficios exclusivos a los arrendadores de Rentaoo.
                  </div>

                  <div class="row">

                    <div class="col-md-8">
                      <div class="form-group">
                        <label>Nombre de la empresa *</label>
                        <input 
                          type="text" 
                          class="form-control" 
                          name="nombre_empresa" 
                          placeholder="Ej: Lavadero Premium Wash"
                          required
                        >
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Tipo de empresa *</label>
                        <select name="tipo_empresa" class="form-control" required>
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
                        <input 
                          type="text" 
                          class="form-control" 
                          name="ruc" 
                          placeholder="RUC de la empresa"
                        >
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Teléfono / WhatsApp</label>
                        <input 
                          type="text" 
                          class="form-control" 
                          name="telefono" 
                          placeholder="Ej: 999999999"
                        >
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Email</label>
                        <input 
                          type="email" 
                          class="form-control" 
                          name="email" 
                          placeholder="correo@empresa.com"
                        >
                      </div>
                    </div>

                  </div>

                  <div class="row">

                    <div class="col-md-8">
                      <div class="form-group">
                        <label>Dirección</label>
                        <input 
                          type="text" 
                          class="form-control" 
                          name="direccion" 
                          placeholder="Dirección del local"
                        >
                      </div>
                    </div>

                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Ciudad</label>
                        <input 
                          type="text" 
                          class="form-control" 
                          name="ciudad" 
                          placeholder="Ej: Pucallpa"
                        >
                      </div>
                    </div>

                  </div>

                  <div class="form-group">
                    <label>Google Maps</label>
                    <input 
                      type="text" 
                      class="form-control" 
                      name="google_maps" 
                      placeholder="Pega aquí el enlace de Google Maps"
                    >
                  </div>

                  <div class="form-group">
                    <label>Descripción</label>
                    <textarea 
                      name="descripcion" 
                      class="form-control" 
                      rows="4"
                      placeholder="Describe brevemente qué ofrece esta empresa aliada"
                    ></textarea>
                  </div>

                  <div class="row">

                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Logo de la empresa</label>
                        <input 
                          type="file" 
                          class="form-control" 
                          name="logo" 
                          id="logo"
                          accept="image/*"
                        >
                        <p class="help-block">Formatos permitidos: JPG, PNG, WEBP.</p>

                        <img 
                          id="preview_logo" 
                          src="" 
                          alt="Vista previa logo"
                          style="display:none; max-width:100%; height:150px; object-fit:contain; border:1px solid #ddd; border-radius:8px; padding:4px; margin-top:10px; background:#fff;"
                        >
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Imagen del local</label>
                        <input 
                          type="file" 
                          class="form-control" 
                          name="imagen_local" 
                          id="imagen_local"
                          accept="image/*"
                        >
                        <p class="help-block">Puedes subir una foto del local, fachada o servicio.</p>

                        <img 
                          id="preview_imagen_local" 
                          src="" 
                          alt="Vista previa local"
                          style="display:none; max-width:100%; height:150px; object-fit:cover; border:1px solid #ddd; border-radius:8px; padding:4px; margin-top:10px;"
                        >
                      </div>
                    </div>

                  </div>

                  <div class="row">

                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Estado</label>
                        <select name="estado" class="form-control">
                          <option value="ACTIVO">ACTIVO</option>
                          <option value="INACTIVO">INACTIVO</option>
                        </select>
                      </div>
                    </div>

                  </div>

                  <div class="alert alert-warning">
                    <strong>Nota:</strong> Luego podrás crear beneficios asociados a esta empresa, como descuentos en lavados, mantenimiento, lubricantes, grúa o servicios especiales.
                  </div>

                </div>

                <div class="box-footer text-right">

                  <button type="reset" class="btn btn-default" id="btnLimpiarEmpresa">
                    Limpiar
                  </button>

                  <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> Registrar Empresa Aliada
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

  <script>
    function previewImagen(input, previewId) {
      const file = input.files[0];
      const preview = document.getElementById(previewId);

      if (!file) {
        preview.style.display = "none";
        preview.src = "";
        return;
      }

      const reader = new FileReader();

      reader.onload = function(e) {
        preview.src = e.target.result;
        preview.style.display = "block";
      };

      reader.readAsDataURL(file);
    }

    document.getElementById("logo").addEventListener("change", function() {
      previewImagen(this, "preview_logo");
    });

    document.getElementById("imagen_local").addEventListener("change", function() {
      previewImagen(this, "preview_imagen_local");
    });

    document.getElementById("btnLimpiarEmpresa").addEventListener("click", function() {
      setTimeout(function() {
        document.getElementById("preview_logo").style.display = "none";
        document.getElementById("preview_logo").src = "";

        document.getElementById("preview_imagen_local").style.display = "none";
        document.getElementById("preview_imagen_local").src = "";
      }, 50);
    });
  </script>

  <?php if (isset($_GET['ok'])): ?>
    <script>
      Swal.fire({
        icon: 'success',
        title: '¡Registrado!',
        text: 'Empresa aliada registrada correctamente',
        confirmButtonColor: '#3085d6'
      });
    </script>
  <?php endif; ?>

  <?php if (isset($_GET['error'])): ?>
    <script>
      <?php if ($_GET['error'] == 2): ?>
        Swal.fire('Campos incompletos', 'Ingrese el nombre de la empresa aliada.', 'warning');
      <?php elseif ($_GET['error'] == 3): ?>
        Swal.fire('Formato inválido', 'Solo se permiten imágenes JPG, PNG o WEBP.', 'warning');
      <?php else: ?>
        Swal.fire('Error', 'No se pudo registrar la empresa aliada.', 'error');
      <?php endif; ?>
    </script>
  <?php endif; ?>

</body>

</html>