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
    <?php include_once("default/links-head.php") ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">
        <?php require_once("default/navigation.php") ?>

        <div class="content-wrapper">
            <section class="content-header">
                <h1> Registro de Pagos <small>Control panel</small> </h1>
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
                                        <label>Reserva *</label>
                                        <select class="form-control" name="id_reserva" id="id_reserva"
                                            required></select>
                                        <p class="help-block text-muted" style="margin:6px 0 0;">
                                            Selecciona la reserva (cliente y vehículo).
                                        </p>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Tipo de pago *</label>
                                                <select class="form-control" name="tipo_pago" id="tipo_pago" required>
                                                    <option value="PAGO_UNICO">PAGO_UNICO</option>
                                                    <option value="DEPOSITO">DEPOSITO</option>
                                                    <option value="PENALIDAD">PENALIDAD</option>
                                                    <option value="DEVOLUCION_DEPOSITO">DEVOLUCION_DEPOSITO</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Método *</label>
                                                <select class="form-control" name="metodo_pago" required>
                                                    <option value="Efectivo">Efectivo</option>
                                                    <option value="Tarjeta">Tarjeta</option>
                                                    <option value="Transferencia">Transferencia</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Monto (S/.) *</label>
                                                <input type="number" step="0.01" min="0.00" class="form-control"
                                                    name="monto" id="monto" required>
                                                <p class="help-block text-muted" style="margin:6px 0 0;">
                                                    Para <b>PAGO_UNICO</b> y <b>DEPOSITO</b> se autocompleta.
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Descripción</label>
                                        <textarea class="form-control" name="descripcion" rows="3"></textarea>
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
        text: '<?= htmlspecialchars($_GET["msg"] ?? "No se pudo registrar el pago. Verifica los datos.") ?>'
    });
});
</script>
<?php endif; ?>

<script>
const reservaPreseleccionada = "<?= isset($_GET['id_reserva']) ? htmlspecialchars($_GET['id_reserva']) : '' ?>";

document.addEventListener("DOMContentLoaded", () => {
    cargarReservas();

    document.getElementById("id_reserva").addEventListener("change", autocompletarMonto);
    document.getElementById("tipo_pago").addEventListener("change", autocompletarMonto);
});

function cargarReservas() {
    fetch("../controllers/PagoController.php?accion=listar_reservas")
        .then(r => r.json())
        .then(data => {

            const sel = document.getElementById("id_reserva");
            sel.innerHTML = `<option value="">-- Seleccione --</option>`;

            data.forEach(x => {
                const texto = `#${x.id_reserva} - ${x.cliente_nombre} (DNI: ${x.cliente_dni}) - ${x.nombre_producto} (${x.placa}) - ${x.estado_reserva}`;

                const option = document.createElement("option");
                option.value = x.id_reserva;
                option.textContent = texto;
                option.dataset.monto = x.monto_total;
                option.dataset.deposito = x.deposito;
                option.dataset.estado = x.estado_reserva;

                sel.appendChild(option);
            });

            if (reservaPreseleccionada) {
                sel.value = reservaPreseleccionada;
                autocompletarMonto();
            }

        })
        .catch(() => {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "No se pudieron cargar las reservas"
            });
        });
}

function autocompletarMonto() {
    const sel = document.getElementById("id_reserva");
    const tipo = document.getElementById("tipo_pago").value;
    const montoInput = document.getElementById("monto");

    const opt = sel.options[sel.selectedIndex];

    if (!opt || !opt.value) {
        montoInput.value = "";
        montoInput.readOnly = false;
        return;
    }

    const montoTotal = parseFloat(opt.dataset.monto || "0");
    const deposito = parseFloat(opt.dataset.deposito || "0");
    const estado = (opt.dataset.estado || "").trim();

    // 🔴 VALIDACIÓN DE ESTADO
    if (!["PROCESO", "APROBADA"].includes(estado)) {
        montoInput.value = "";
        montoInput.readOnly = true;

        Swal.fire({
            icon: "warning",
            title: "Reserva no válida",
            text: "Solo se pueden registrar pagos para reservas en estado PROCESO o APROBADA."
        });
        return;
    }

    // 💰 AUTOCOMPLETADO
    if (tipo === "PAGO_UNICO") {
        montoInput.value = montoTotal.toFixed(2);
        montoInput.readOnly = true;
    } else if (tipo === "DEPOSITO") {
        montoInput.value = deposito.toFixed(2);
        montoInput.readOnly = true;
    } else if (tipo === "DEVOLUCION_DEPOSITO") {
        montoInput.value = deposito.toFixed(2);
        montoInput.readOnly = false;
    } else {
        montoInput.value = "0.00";
        montoInput.readOnly = false;
    }
}
</script>

</body>

</html>