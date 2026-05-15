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
    <title>Registro de Pagos</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />
    <link rel="stylesheet" href="assets/css/dashboard-tech.css?v=1">
    <?php include_once("default/links-head.php") ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">
    <?php require_once("default/navigation.php") ?>

    <div class="content-wrapper">
      <section class="content-header">
        <h1>Registro de Pagos <small>Control panel</small></h1>
        <ol class="breadcrumb">
          <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
          <li class="active">Registro Pagos</li>
        </ol>
      </section>

      <section class="content">
        <div class="row">
          <div class="col-md-10 col-md-offset-1">

            <div class="box box-primary">
              <div class="box-header with-border">
                <h3 class="box-title">Datos del Pago</h3>
              </div>

              <form action="../controllers/PagoController.php?accion=registrar" method="POST">
                <div class="box-body">

                  <div class="form-group">
                    <label>Tipo de pago *</label>
                    <select class="form-control" name="tipo_pago" id="tipo_pago" required>
                      <option value="VENTA">VENTA</option>
                      <option value="SERVICIO">SERVICIO</option>
                      <option value="ADELANTO">ADELANTO</option>
                    </select>
                  </div>

                  <div class="form-group" id="grupo_venta">
                    <label>Venta *</label>
                    <select class="form-control" name="id_venta" id="id_venta"></select>
                    <p class="help-block text-muted">
                      Selecciona una venta registrada.
                    </p>
                  </div>

                  <div class="form-group" id="grupo_servicio" style="display:none;">
                    <label>Servicio técnico *</label>
                    <select class="form-control" name="id_servicio" id="id_servicio"></select>
                    <p class="help-block text-muted">
                      Selecciona un servicio técnico pendiente o en revisión.
                    </p>
                  </div>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Método de pago *</label>
                        <select class="form-control" name="metodo_pago" required>
                          <option value="Efectivo">Efectivo</option>
                          <option value="Tarjeta">Tarjeta</option>
                          <option value="Transferencia">Transferencia</option>
                          <option value="Yape">Yape</option>
                          <option value="Plin">Plin</option>
                        </select>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Monto (S/.) *</label>
                        <input type="number" step="0.01" min="0.01" class="form-control"
                               name="monto" id="monto" required>
                      </div>
                    </div>
                  </div>

                  <div class="form-group">
                    <label>Observaciones</label>
                    <textarea class="form-control" name="observaciones" rows="3"></textarea>
                  </div>

                </div>

                <div class="box-footer text-right">
                  <button type="reset" class="btn btn-default">Limpiar</button>
                  <button type="submit" class="btn btn-primary">
                    <i class="fa fa-save"></i> Registrar Pago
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
      document.addEventListener("DOMContentLoaded", () => {
        Swal.fire({
          icon: 'success',
          title: '¡Registrado!',
          text: 'Pago registrado correctamente'
        });
      });
    </script>
  <?php endif; ?>

  <?php if (isset($_GET['error'])): ?>
    <script>
      document.addEventListener("DOMContentLoaded", () => {
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: '<?= htmlspecialchars($_GET["msg"] ?? "No se pudo registrar el pago.") ?>'
        });
      });
    </script>
  <?php endif; ?>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      cargarVentas();
      cargarServicios();

      document.getElementById("tipo_pago").addEventListener("change", cambiarTipoPago);
      document.getElementById("id_venta").addEventListener("change", autocompletarMontoVenta);
      document.getElementById("id_servicio").addEventListener("change", autocompletarMontoServicio);

      cambiarTipoPago();
    });

    function cargarVentas() {
      fetch("../controllers/PagoController.php?accion=listar_ventas")
        .then(r => r.json())
        .then(data => {
          const sel = document.getElementById("id_venta");
          sel.innerHTML = `<option value="">-- Seleccione venta --</option>`;

          data.forEach(v => {
            const option = document.createElement("option");
            option.value = v.id_venta;
            option.textContent = `#${v.id_venta} - ${v.cliente_nombre} (DNI: ${v.cliente_dni}) - Total S/ ${v.total}`;
            option.dataset.total = v.total;
            sel.appendChild(option);
          });
        });
    }

    function cargarServicios() {
      fetch("../controllers/PagoController.php?accion=listar_servicios")
        .then(r => r.json())
        .then(data => {
          const sel = document.getElementById("id_servicio");
          sel.innerHTML = `<option value="">-- Seleccione servicio --</option>`;

          data.forEach(s => {
            const costo = parseFloat(s.costo_final || s.costo_estimado || 0).toFixed(2);

            const option = document.createElement("option");
            option.value = s.id_servicio;
            option.textContent = `#${s.id_servicio} - ${s.cliente_nombre} - ${s.equipo} ${s.marca || ''} ${s.modelo || ''} - S/ ${costo}`;
            option.dataset.costo = costo;
            sel.appendChild(option);
          });
        });
    }

    function cambiarTipoPago() {
      const tipo = document.getElementById("tipo_pago").value;
      const grupoVenta = document.getElementById("grupo_venta");
      const grupoServicio = document.getElementById("grupo_servicio");
      const idVenta = document.getElementById("id_venta");
      const idServicio = document.getElementById("id_servicio");
      const monto = document.getElementById("monto");

      monto.value = "";

      if (tipo === "VENTA") {
        grupoVenta.style.display = "block";
        grupoServicio.style.display = "none";

        idVenta.disabled = false;
        idServicio.disabled = true;
        idServicio.value = "";

        autocompletarMontoVenta();
      } else {
        grupoVenta.style.display = "none";
        grupoServicio.style.display = "block";

        idVenta.disabled = true;
        idVenta.value = "";
        idServicio.disabled = false;

        autocompletarMontoServicio();
      }
    }

    function autocompletarMontoVenta() {
      const tipo = document.getElementById("tipo_pago").value;
      if (tipo !== "VENTA") return;

      const sel = document.getElementById("id_venta");
      const opt = sel.options[sel.selectedIndex];
      const monto = document.getElementById("monto");

      if (!opt || !opt.value) {
        monto.value = "";
        return;
      }

      monto.value = parseFloat(opt.dataset.total || 0).toFixed(2);
    }

    function autocompletarMontoServicio() {
      const tipo = document.getElementById("tipo_pago").value;
      if (tipo !== "SERVICIO" && tipo !== "ADELANTO") return;

      const sel = document.getElementById("id_servicio");
      const opt = sel.options[sel.selectedIndex];
      const monto = document.getElementById("monto");

      if (!opt || !opt.value) {
        monto.value = "";
        return;
      }

      if (tipo === "SERVICIO") {
        monto.value = parseFloat(opt.dataset.costo || 0).toFixed(2);
      }

      if (tipo === "ADELANTO") {
        monto.value = "";
      }
    }
  </script>

</body>

</html>