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
    <title>Registro de Ventas</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport" />
    <link rel="stylesheet" href="assets/css/dashboard-tech.css?v=1">
    <?php include_once("default/links-head.php") ?>
</head>

<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

    <?php require_once("default/navigation.php") ?>

    <div class="content-wrapper">

        <section class="content-header">
            <h1>Registro de Ventas <small>Control panel</small></h1>
            <ol class="breadcrumb">
                <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
                <li class="active">Registrar Venta</li>
            </ol>
        </section>

        <section class="content">
            <div class="row">
                <div class="col-md-12">

                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title">Nueva Venta</h3>
                        </div>

                        <form action="../controllers/VentaController.php?accion=registrar" method="POST" id="formVenta">

                            <div class="box-body">

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Cliente *</label>
                                            <select class="form-control" name="id_cliente" id="id_cliente" required>
                                                <option value="">Cargando clientes...</option>
                                            </select>
                                        </div>
                                    </div>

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
                                </div>

                                <hr>

                                <div class="row">
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label>Producto</label>
                                            <select id="id_producto" class="form-control">
                                                <option value="">Cargando productos...</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Cantidad</label>
                                            <input type="number" id="cantidad" class="form-control" min="1" value="1">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Precio</label>
                                            <input type="text" id="precio_producto" class="form-control" readonly>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <label>&nbsp;</label>
                                        <button type="button" class="btn btn-success btn-block" id="btnAgregarProducto">
                                            <i class="fa fa-plus"></i> Agregar
                                        </button>
                                    </div>
                                </div>

                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Producto</th>
                                            <th>Precio</th>
                                            <th>Cantidad</th>
                                            <th>Total</th>
                                            <th>Quitar</th>
                                        </tr>
                                    </thead>
                                    <tbody id="detalle_venta"></tbody>
                                </table>

                                <input type="hidden" name="productos_json" id="productos_json">

                                <div class="row">
                                    <div class="col-md-4 col-md-offset-8">
                                        <div class="form-group">
                                            <label>Subtotal</label>
                                            <input type="text" id="subtotal" class="form-control" readonly value="0.00">
                                        </div>

                                        <div class="form-group">
                                            <label>Descuento</label>
                                            <input type="number" step="0.01" min="0" id="descuento" name="descuento" class="form-control" value="0">
                                        </div>

                                        <div class="form-group">
                                            <label>Total</label>
                                            <input type="text" id="total" class="form-control" readonly value="0.00">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Observaciones</label>
                                    <textarea class="form-control" name="observaciones" rows="3"></textarea>
                                </div>

                            </div>

                            <div class="box-footer text-right">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-save"></i> Registrar Venta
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
    title: 'Venta registrada',
    text: 'Venta #' + <?= (int)($_GET['id_venta'] ?? 0) ?> + ' registrada correctamente'
});
</script>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Error',
    text: '<?= htmlspecialchars($_GET["msg"] ?? "No se pudo registrar") ?>'
});
</script>
<?php endif; ?>

<script>
let productosDisponibles = [];
let detalleVenta = [];

document.addEventListener("DOMContentLoaded", function () {
    cargarClientes();
    cargarProductos();

    document.getElementById("btnAgregarProducto").addEventListener("click", agregarProducto);
    document.getElementById("descuento").addEventListener("input", recalcularTotales);
    document.getElementById("id_producto").addEventListener("change", mostrarPrecioProducto);
    document.getElementById("formVenta").addEventListener("submit", prepararEnvio);
});

function cargarClientes() {
    fetch("../controllers/VentaController.php?accion=listar_clientes")
        .then(r => r.json())
        .then(data => {
            let sel = document.getElementById("id_cliente");
            sel.innerHTML = `<option value="">-- Seleccione cliente --</option>`;

            data.forEach(c => {
                sel.innerHTML += `
                    <option value="${c.id_cliente}">
                        ${c.nombres} - DNI: ${c.dni}
                    </option>
                `;
            });
        });
}

function cargarProductos() {
    fetch("../controllers/VentaController.php?accion=listar_productos")
        .then(r => r.json())
        .then(data => {
            productosDisponibles = data;

            let sel = document.getElementById("id_producto");
            sel.innerHTML = `<option value="">-- Seleccione producto --</option>`;

            data.forEach(p => {
                sel.innerHTML += `
                    <option value="${p.id_producto}">
                        ${p.nombre_producto} (${p.marca} ${p.modelo}) - Stock: ${p.stock}
                    </option>
                `;
            });
        });
}

function mostrarPrecioProducto() {
    let id = document.getElementById("id_producto").value;
    let producto = productosDisponibles.find(p => p.id_producto == id);

    document.getElementById("precio_producto").value =
        producto ? parseFloat(producto.precio_venta).toFixed(2) : "";
}

function agregarProducto() {
    let id = document.getElementById("id_producto").value;
    let cantidad = parseInt(document.getElementById("cantidad").value);

    if (!id || cantidad <= 0) {
        Swal.fire("Error", "Seleccione producto y cantidad válida", "warning");
        return;
    }

    let producto = productosDisponibles.find(p => p.id_producto == id);

    if (!producto) return;

    if (cantidad > parseInt(producto.stock)) {
        Swal.fire("Stock insuficiente", "No hay suficiente stock.", "warning");
        return;
    }

    let existente = detalleVenta.find(d => d.id_producto == id);

    if (existente) {
        existente.cantidad += cantidad;
    } else {
        detalleVenta.push({
            id_producto: producto.id_producto,
            nombre: producto.nombre_producto,
            precio: parseFloat(producto.precio_venta),
            cantidad: cantidad
        });
    }

    renderDetalle();
}

function renderDetalle() {
    let tbody = document.getElementById("detalle_venta");
    tbody.innerHTML = "";

    detalleVenta.forEach((item, index) => {
        let total = item.precio * item.cantidad;

        tbody.innerHTML += `
            <tr>
                <td>${item.nombre}</td>
                <td>S/ ${item.precio.toFixed(2)}</td>
                <td>${item.cantidad}</td>
                <td>S/ ${total.toFixed(2)}</td>
                <td>
                    <button type="button" class="btn btn-danger btn-xs"
                        onclick="quitarProducto(${index})">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });

    recalcularTotales();
}

function quitarProducto(index) {
    detalleVenta.splice(index, 1);
    renderDetalle();
}

function recalcularTotales() {
    let subtotal = detalleVenta.reduce((sum, i) => sum + (i.precio * i.cantidad), 0);
    let descuento = parseFloat(document.getElementById("descuento").value || 0);
    let total = subtotal - descuento;

    if (total < 0) total = 0;

    document.getElementById("subtotal").value = subtotal.toFixed(2);
    document.getElementById("total").value = total.toFixed(2);
}

function prepararEnvio(e) {
    if (detalleVenta.length === 0) {
        e.preventDefault();
        Swal.fire("Error", "Agregue productos a la venta.", "warning");
        return;
    }

    document.getElementById("productos_json").value = JSON.stringify(detalleVenta);
}
</script>

</body>
</html>