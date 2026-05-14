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
    <title>Registro de Reservas</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />
    <?php include_once("default/links-head.php") ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />
    <style>
        .flatpickr-day.ocupado-dashboard {
            background: #f2dede !important;
            border-color: #ebccd1 !important;
            color: #a94442 !important;
            font-weight: bold !important;
            cursor: not-allowed !important;
        }

        .flatpickr-day.flatpickr-disabled {
            color: #999 !important;
            cursor: not-allowed !important;
        }

        .reserva-info-box {
            background: #f7fbff;
            border: 1px solid #d9edf7;
            padding: 12px;
            border-radius: 4px;
        }
    </style>
</head>

<body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">
        <?php require_once("default/navigation.php") ?>

        <div class="content-wrapper">
            <section class="content-header">
                <h1> Registro de Reservas <small>Control panel</small> </h1>
                <ol class="breadcrumb">
                    <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
                    <li class="active">Registro Reservas</li>
                </ol>
            </section>

            <section class="content">
                <div class="row">
                    <div class="col-md-10 col-md-offset-1">

                        <div class="box box-primary">
                            <div class="box-header with-border">
                                <h3 class="box-title">Datos de la Reserva</h3>
                            </div>

                            <form action="../controllers/ReservaController.php?accion=registrar" method="POST">
                                <div class="box-body">

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Cliente *</label>
                                                <select class="form-control" name="id_cliente" id="id_cliente" required>
                                                    <option value="">-- Seleccione --</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Vehículo / Producto *</label>
                                                <select class="form-control" name="id_producto" id="id_producto" required>
                                                    <option value="">-- Seleccione --</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="panel_info_producto" class="row" style="display:none; margin-bottom:15px;">
                                        <div class="col-md-12">
                                            <div class="alert alert-info" style="margin-bottom:0;">
                                                <strong>Vehículo seleccionado:</strong>
                                                <span id="info_producto_nombre">-</span> |
                                                <strong>Marca / Modelo:</strong>
                                                <span id="info_producto_marca_modelo">-</span> |
                                                <strong>Categoría:</strong>
                                                <span id="info_producto_categoria">-</span> |
                                                <strong>Pasajeros:</strong>
                                                <span id="info_producto_pasajeros">-</span> |
                                                <strong>Transmisión:</strong>
                                                <span id="info_producto_transmision">-</span> |
                                                <strong>Origen:</strong>
<span id="info_producto_origen">-</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Fecha de reserva *</label>
                                                <input type="datetime-local" class="form-control" name="fecha_reserva"
    id="fecha_reserva" required readonly>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Tipo reserva *</label>
                                                <select class="form-control" name="tipo_reserva" id="tipo_reserva" required>
                                                    <option value="DIA">DIA</option>
                                                    <option value="HORA">HORA</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="bloque_dias">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Rango de fechas *</label>
                                                    <input type="text" class="form-control" id="rango_fechas_dia"
                                                        placeholder="Seleccione rango de fechas" readonly>
                                                    <input type="hidden" name="fecha_inicio" id="fecha_inicio_real">
                                                    <input type="hidden" name="fecha_fin" id="fecha_fin_real">
                                                    <p class="help-block">
                                                        Los días pasados están bloqueados y los días ocupados aparecen en rojo.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="bloque_horas" style="display:none;">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Fecha *</label>
                                                    <input type="text" class="form-control" id="fecha_hora"
                                                        placeholder="Seleccione fecha" readonly>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Hora inicio *</label>
                                                    <input type="time" class="form-control" id="hora_inicio">
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Hora fin *</label>
                                                    <input type="time" class="form-control" id="hora_fin">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Monto estimado</label>
                                                <input type="text" class="form-control" id="monto_preview" value="S/ 0.00" readonly>
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Depósito (40%)</label>
                                                <input type="text" class="form-control" id="deposito_preview" value="S/ 0.00" readonly>
                                                <input type="hidden" name="deposito" id="deposito_hidden" value="0.00">
                                            </div>
                                        </div>

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Total referencial</label>
                                                <input type="text" class="form-control" id="total_preview" value="S/ 0.00" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="alert alert-warning" style="margin-top:15px;">
                                        <strong>Depósito de garantía:</strong> se calcula automáticamente como el 40% del monto estimado.
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>KM inicio</label>
                                                <input type="number" min="0" class="form-control" name="km_inicio">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Estado de reserva</label>
                                                <input type="text" class="form-control" value="PROCESO" disabled>
                                                <p class="help-block text-muted" style="margin:6px 0 0;">
                                                    Se registrará como <b>PROCESO</b>. Luego se aprueba/rechaza desde reportes.
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Estado del vehículo (salida)</label>
                                        <textarea class="form-control" name="estado_vehiculo_salida" rows="2"
                                            placeholder="Ej: Rayón leve, tanque 3/4, etc."></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label>Observaciones</label>
                                        <textarea class="form-control" name="observaciones" rows="3"></textarea>
                                    </div>

                                </div>

                                <div class="box-footer text-right">
                                    <button type="reset" class="btn btn-default">Limpiar</button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-save"></i> Registrar Reserva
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
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>
        let fpDias = null;
        let fpHora = null;
        let fechasBloqueadas = [];

        document.addEventListener("DOMContentLoaded", () => {
            cargarClientes();
            cargarProductos();
            colocarFechaReservaActual();

            document.getElementById("tipo_reserva").addEventListener("change", cambiarTipoReserva);
            document.getElementById("id_producto").addEventListener("change", async () => {
                actualizarInfoProducto();
                await cargarFechasOcupadas();
                calcularVistaPrevia();
            });

            document.getElementById("hora_inicio").addEventListener("change", sincronizarHoras);
            document.getElementById("hora_fin").addEventListener("change", sincronizarHoras);
        });

        function cargarClientes() {
            fetch("../controllers/ReservaController.php?accion=listar_clientes")
                .then(r => r.json())
                .then(data => {
                    const sel = document.getElementById("id_cliente");
                    sel.innerHTML = `<option value="">-- Seleccione --</option>`;

                    data.forEach(c => {
                        sel.innerHTML += `<option value="${c.id_cliente}">${escapeHtml(c.nombres)} (DNI: ${escapeHtml(c.dni)})</option>`;
                    });
                })
                .catch(() => {
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: "No se pudieron cargar los clientes"
                    });
                });
        }

function cargarProductos() {
    fetch("../controllers/ReservaController.php?accion=listar_productos")
        .then(r => r.json())
        .then(data => {
            const sel = document.getElementById("id_producto");
            sel.innerHTML = `<option value="">-- Seleccione --</option>`;

            data.forEach(p => {
                const placa = p.placa ? ` (${escapeHtml(p.placa)})` : "";

                const tipoOrigen = p.tipo_publicador === "ARRENDADOR"
                    ? "Particular"
                    : "Tienda";

                const nombreOrigen = p.nombre_publicador
                    ? escapeHtml(p.nombre_publicador)
                    : "No especificado";

                sel.innerHTML += `
                    <option
                        value="${p.id_producto}"
                        data-precio-dia="${p.precio_dia}"
                        data-precio-hora="${p.precio_hora}"
                        data-nombre="${escapeHtml(p.nombre_producto)}"
                        data-placa="${escapeHtml(p.placa ?? '')}"
                        data-marca="${escapeHtml(p.marca ?? '')}"
                        data-modelo="${escapeHtml(p.modelo ?? '')}"
                        data-categoria="${escapeHtml(p.categoria ?? '')}"
                        data-pasajeros="${escapeHtml(p.pasajeros ?? '')}"
                        data-transmision="${escapeHtml(p.transmision ?? '')}"
                        data-origen="${escapeHtml(p.nombre_publicador ?? '')}"
                        data-tipo-publicador="${escapeHtml(p.tipo_publicador ?? '')}"
                    >
                        ${escapeHtml(p.nombre_producto)}${placa}
                        - ${tipoOrigen}: ${nombreOrigen}
                        - S/ ${p.precio_dia}/día
                        | S/ ${p.precio_hora}/hora
                    </option>
                `;
            });

            actualizarInfoProducto();
            cargarFechasOcupadas();
            cambiarTipoReserva();
        })
        .catch(() => {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: "No se pudieron cargar los vehículos"
            });
        });
}

function actualizarInfoProducto() {
    const selProd = document.getElementById("id_producto");
    const opt = selProd.options[selProd.selectedIndex];
    const panel = document.getElementById("panel_info_producto");

    if (!opt || !opt.value) {
        panel.style.display = "none";
        return;
    }

    document.getElementById("info_producto_nombre").textContent =
        `${opt.dataset.nombre || '-'} ${opt.dataset.placa ? '(' + opt.dataset.placa + ')' : ''}`;

    document.getElementById("info_producto_marca_modelo").textContent =
        `${opt.dataset.marca || '-'} / ${opt.dataset.modelo || '-'}`;

    document.getElementById("info_producto_categoria").textContent =
        opt.dataset.categoria || '-';

    document.getElementById("info_producto_pasajeros").textContent =
        opt.dataset.pasajeros || '-';

    document.getElementById("info_producto_transmision").textContent =
        opt.dataset.transmision || '-';

    const tipoPublicador =
        opt.dataset.tipoPublicador === "ARRENDADOR"
            ? "Arrendador particular"
            : "Tienda";

    document.getElementById("info_producto_origen").textContent =
        `${tipoPublicador}: ${opt.dataset.origen || '-'}`;

    panel.style.display = "block";
}

        async function cargarFechasOcupadas() {
            const idProducto = document.getElementById("id_producto").value;

            fechasBloqueadas = [];
            destruirCalendarios();

            if (!idProducto) {
                inicializarCalendarios();
                return;
            }

            try {
                const res = await fetch(`../controllers/ReservaController.php?accion=fechas_ocupadas&id_producto=${idProducto}`);
                fechasBloqueadas = await res.json();
            } catch (e) {
                fechasBloqueadas = [];
            }

            inicializarCalendarios();
        }

        function destruirCalendarios() {
            if (fpDias) {
                fpDias.destroy();
                fpDias = null;
            }
            if (fpHora) {
                fpHora.destroy();
                fpHora = null;
            }

            document.getElementById("rango_fechas_dia").value = "";
            document.getElementById("fecha_hora").value = "";
            document.getElementById("hora_inicio").value = "";
            document.getElementById("hora_fin").value = "";
            document.getElementById("fecha_inicio_real").value = "";
            document.getElementById("fecha_fin_real").value = "";
        }

        function inicializarCalendarios() {
            const ocupadasSet = new Set(fechasBloqueadas);

            fpDias = flatpickr("#rango_fechas_dia", {
                mode: "range",
                dateFormat: "Y-m-d",
                minDate: "today",
                disable: [
                    function(date) {
                        const ymd = date.toISOString().split("T")[0];
                        return ocupadasSet.has(ymd);
                    }
                ],
                onDayCreate: function(dObj, dStr, fp, dayElem) {
                    const dateStr = dayElem.dateObj.toISOString().split("T")[0];
                    if (ocupadasSet.has(dateStr)) {
                        dayElem.classList.add("ocupado-dashboard");
                        dayElem.title = "Día ocupado";
                    }
                },
                onChange: function(selectedDates) {
                    if (selectedDates.length === 2) {
                        const inicio = flatpickr.formatDate(selectedDates[0], "Y-m-d");
                        const fin = flatpickr.formatDate(selectedDates[1], "Y-m-d");
                        document.getElementById("fecha_inicio_real").value = inicio + " 00:00:00";
                        document.getElementById("fecha_fin_real").value = fin + " 23:59:00";
                    } else {
                        document.getElementById("fecha_inicio_real").value = "";
                        document.getElementById("fecha_fin_real").value = "";
                    }
                    calcularVistaPrevia();
                }
            });

            fpHora = flatpickr("#fecha_hora", {
                dateFormat: "Y-m-d",
                minDate: "today",
                disable: [
                    function(date) {
                        const ymd = date.toISOString().split("T")[0];
                        return ocupadasSet.has(ymd);
                    }
                ],
                onDayCreate: function(dObj, dStr, fp, dayElem) {
                    const dateStr = dayElem.dateObj.toISOString().split("T")[0];
                    if (ocupadasSet.has(dateStr)) {
                        dayElem.classList.add("ocupado-dashboard");
                        dayElem.title = "Día ocupado";
                    }
                },
                onChange: function() {
                    sincronizarHoras();
                }
            });
        }

        function cambiarTipoReserva() {
            const tipo = document.getElementById("tipo_reserva").value;
            const bloqueDias = document.getElementById("bloque_dias");
            const bloqueHoras = document.getElementById("bloque_horas");

            if (tipo === "HORA") {
                bloqueDias.style.display = "none";
                bloqueHoras.style.display = "block";
            } else {
                bloqueDias.style.display = "block";
                bloqueHoras.style.display = "none";
            }

            document.getElementById("fecha_inicio_real").value = "";
            document.getElementById("fecha_fin_real").value = "";
            document.getElementById("rango_fechas_dia").value = "";
            document.getElementById("fecha_hora").value = "";
            document.getElementById("hora_inicio").value = "";
            document.getElementById("hora_fin").value = "";

            calcularVistaPrevia();
        }

        function sincronizarHoras() {
            const fechaHora = document.getElementById("fecha_hora").value;
            const horaInicio = document.getElementById("hora_inicio").value;
            const horaFin = document.getElementById("hora_fin").value;

            if (fechaHora && horaInicio) {
                document.getElementById("fecha_inicio_real").value = `${fechaHora} ${horaInicio}:00`;
            } else {
                document.getElementById("fecha_inicio_real").value = "";
            }

            if (fechaHora && horaFin) {
                document.getElementById("fecha_fin_real").value = `${fechaHora} ${horaFin}:00`;
            } else {
                document.getElementById("fecha_fin_real").value = "";
            }

            calcularVistaPrevia();
        }

        function colocarFechaReservaActual() {
            const fechaReserva = document.getElementById("fecha_reserva");
            if (!fechaReserva) return;

            const now = new Date();
            const yyyy = now.getFullYear();
            const mm = String(now.getMonth() + 1).padStart(2, "0");
            const dd = String(now.getDate()).padStart(2, "0");
            const hh = String(now.getHours()).padStart(2, "0");
            const mi = String(now.getMinutes()).padStart(2, "0");

            fechaReserva.value = `${yyyy}-${mm}-${dd}T${hh}:${mi}`;
        }

        function calcularVistaPrevia() {
            const selProd = document.getElementById("id_producto");
            const opt = selProd.options[selProd.selectedIndex];

            const tipo = document.getElementById("tipo_reserva").value;
            const inicioVal = document.getElementById("fecha_inicio_real").value;
            const finVal = document.getElementById("fecha_fin_real").value;

            const montoPreview = document.getElementById("monto_preview");
            const depositoPreview = document.getElementById("deposito_preview");
            const depositoHidden = document.getElementById("deposito_hidden");
            const totalPreview = document.getElementById("total_preview");

            if (!opt || !opt.value || !inicioVal || !finVal) {
                montoPreview.value = "S/ 0.00";
                depositoPreview.value = "S/ 0.00";
                depositoHidden.value = "0.00";
                totalPreview.value = "S/ 0.00";
                return;
            }

            const t0 = new Date(inicioVal.replace(" ", "T"));
            const t1 = new Date(finVal.replace(" ", "T"));

            if (isNaN(t0.getTime()) || isNaN(t1.getTime()) || t1 <= t0) {
                montoPreview.value = "Fechas inválidas";
                depositoPreview.value = "S/ 0.00";
                depositoHidden.value = "0.00";
                totalPreview.value = "S/ 0.00";
                return;
            }

            const precioDia = parseFloat(opt.dataset.precioDia || "0");
            const precioHora = parseFloat(opt.dataset.precioHora || "0");

            let monto = 0;

            if (tipo === "HORA") {
                const horas = (t1 - t0) / (1000 * 60 * 60);
                monto = horas * precioHora;
            } else {
                const dias = Math.ceil((t1 - t0) / (1000 * 60 * 60 * 24));
                monto = dias * precioDia;
            }

            const deposito = monto * 0.40;
            const total = monto + deposito;

            montoPreview.value = "S/ " + monto.toFixed(2);
            depositoPreview.value = "S/ " + deposito.toFixed(2);
            depositoHidden.value = deposito.toFixed(2);
            totalPreview.value = "S/ " + total.toFixed(2);
        }

        function escapeHtml(str) {
            return String(str ?? "")
                .replaceAll("&", "&amp;")
                .replaceAll("<", "&lt;")
                .replaceAll(">", "&gt;")
                .replaceAll('"', "&quot;")
                .replaceAll("'", "&#039;");
        }
    </script>

    <?php if (isset($_GET['ok'])): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: '¡Registrado!',
                text: 'Reserva registrada. Monto total: S/ <?= htmlspecialchars($_GET["monto"] ?? "0.00") ?>'
            });
        </script>
    <?php endif; ?>

    <?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudo registrar la reserva. Verifica los datos.'
            });
        </script>
    <?php endif; ?>

    <?php if (isset($_GET['error']) && $_GET['error'] == 2): ?>
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Fechas inválidas',
                text: 'La fecha de inicio debe ser menor que la fecha fin.'
            });
        </script>
    <?php endif; ?>

    <?php if (isset($_GET['error']) && $_GET['error'] == 3): ?>
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'No se pudo registrar',
                text: '<?= htmlspecialchars($_GET["msg"] ?? "Vehículo no disponible o con cruce de fechas.") ?>'
            });
        </script>
    <?php endif; ?>

</body>
</html>