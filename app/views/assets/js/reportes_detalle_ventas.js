let detalleVentasCache = [];
const BASE_URL_DETALLE_VENTAS = "../controllers/VentaController.php";

$(document).ready(function () {
  cargarDetalleVentas();
});

$(document).on("keyup", "#buscador_detalle_venta", function () {
  const q = $(this).val().trim().toLowerCase();

  if (q === "") {
    $("#contador_detalle_ventas").text(detalleVentasCache.length + " detalles");
    renderTablaDetalleVentas(detalleVentasCache);
    return;
  }

  const filtrados = detalleVentasCache.filter(d => {
    return (
      String(d.id_detalle ?? "").toLowerCase().includes(q) ||
      String(d.id_venta ?? "").toLowerCase().includes(q) ||
      String(d.cliente_nombre ?? "").toLowerCase().includes(q) ||
      String(d.cliente_dni ?? "").toLowerCase().includes(q) ||
      String(d.nombre_producto ?? "").toLowerCase().includes(q) ||
      String(d.marca ?? "").toLowerCase().includes(q) ||
      String(d.modelo ?? "").toLowerCase().includes(q) ||
      String(d.imei ?? "").toLowerCase().includes(q) ||
      String(d.metodo_pago ?? "").toLowerCase().includes(q) ||
      String(d.estado_venta ?? "").toLowerCase().includes(q) ||
      String(d.fecha_venta ?? "").toLowerCase().includes(q)
    );
  });

  $("#contador_detalle_ventas").text(filtrados.length + " detalles");
  renderTablaDetalleVentas(filtrados);
});

$(document).on("click", "#btnLimpiarBusquedaDetalleVenta", function () {
  $("#buscador_detalle_venta").val("");
  $("#contador_detalle_ventas").text(detalleVentasCache.length + " detalles");
  renderTablaDetalleVentas(detalleVentasCache);
});

function cargarDetalleVentas() {
  $.get(BASE_URL_DETALLE_VENTAS + "?accion=listar_detalle", function (data) {
    if (typeof data === "string") {
      try {
        data = JSON.parse(data);
      } catch (e) {
        console.log(data);
        data = [];
      }
    }

    detalleVentasCache = Array.isArray(data) ? data : [];

    $("#contador_detalle_ventas").text(detalleVentasCache.length + " detalles");
    renderTablaDetalleVentas(detalleVentasCache);
  }).fail(function (xhr) {
    console.log(xhr.responseText);

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "No se pudo cargar el detalle de ventas."
    });
  });
}

function renderTablaDetalleVentas(data) {
  let html = "";

  if (!data || data.length === 0) {
    $("#tabla_detalle_ventas").html(`
      <tr>
        <td colspan="11" class="text-center text-danger">
          Sin detalle de ventas registrado
        </td>
      </tr>
    `);
    return;
  }

  data.forEach((d, i) => {
    const estado = String(d.estado_venta ?? "REGISTRADA").toUpperCase();

    const badgeEstado = estado === "REGISTRADA"
      ? `<span class="label label-success">REGISTRADA</span>`
      : `<span class="label label-danger">ANULADA</span>`;

    html += `
      <tr>
        <td>${i + 1}</td>

        <td>
          <b>Venta #${escapeHtml(d.id_venta ?? "")}</b><br>
          <small>Detalle #${escapeHtml(d.id_detalle ?? "")}</small>
        </td>

        <td>
          <b>${escapeHtml(d.cliente_nombre ?? "-")}</b><br>
          <small>DNI: ${escapeHtml(d.cliente_dni ?? "-")}</small>
        </td>

        <td>
          <b>${escapeHtml(d.nombre_producto ?? "-")}</b><br>
          <small>${escapeHtml(d.marca ?? "-")} / ${escapeHtml(d.modelo ?? "-")}</small>
        </td>

        <td>${escapeHtml(d.imei ?? "-")}</td>

        <td>${escapeHtml(d.cantidad ?? "0")}</td>

        <td>S/ ${escapeHtml(d.precio_unitario ?? "0.00")}</td>

        <td><b>S/ ${escapeHtml(d.total ?? "0.00")}</b></td>

        <td>${escapeHtml(d.metodo_pago ?? "-")}</td>

        <td>${escapeHtml(d.fecha_venta ?? "-")}</td>

        <td>${badgeEstado}</td>
      </tr>
    `;
  });

  $("#tabla_detalle_ventas").html(html);
}

function escapeHtml(text) {
  return String(text ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}