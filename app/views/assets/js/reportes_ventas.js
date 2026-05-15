let ventasCache = [];
const BASE_URL_VENTAS = "../controllers/VentaController.php";

$(document).ready(function () {
  cargarVentas();
});

$(document).on("keyup", "#buscador_venta", function () {
  const q = $(this).val().trim().toLowerCase();

  if (q === "") {
    $("#contador_ventas").text(ventasCache.length + " ventas");
    renderTablaVentas(ventasCache);
    return;
  }

  const filtradas = ventasCache.filter(v => {
    return (
      String(v.id_venta ?? "").toLowerCase().includes(q) ||
      String(v.cliente_nombre ?? "").toLowerCase().includes(q) ||
      String(v.cliente_dni ?? "").toLowerCase().includes(q) ||
      String(v.metodo_pago ?? "").toLowerCase().includes(q) ||
      String(v.estado ?? "").toLowerCase().includes(q) ||
      String(v.fecha_venta ?? "").toLowerCase().includes(q) ||
      String(v.observaciones ?? "").toLowerCase().includes(q)
    );
  });

  $("#contador_ventas").text(filtradas.length + " ventas");
  renderTablaVentas(filtradas);
});

$(document).on("click", "#btnLimpiarBusquedaVenta", function () {
  $("#buscador_venta").val("");
  $("#contador_ventas").text(ventasCache.length + " ventas");
  renderTablaVentas(ventasCache);
});

$(document).on("click", "#btnConfirmarAnularVenta", function () {
  const id_venta = $("#id_venta_anular").val();

  $.post(BASE_URL_VENTAS + "?accion=anular", { id_venta: id_venta }, function (resp) {
    resp = String(resp).trim();

    if (resp === "ok") {
      $("#modalAnularVenta").modal("hide");

      Swal.fire({
        icon: "success",
        title: "Venta anulada",
        text: "La venta fue anulada correctamente.",
        timer: 1800,
        showConfirmButton: false
      });

      cargarVentas();
      return;
    }

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "No se pudo anular la venta."
    });
  }).fail(function (xhr) {
    console.log(xhr.responseText);

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "Falló la petición al anular la venta."
    });
  });
});

function cargarVentas() {
  $.get(BASE_URL_VENTAS + "?accion=listar", function (data) {
    if (typeof data === "string") {
      try {
        data = JSON.parse(data);
      } catch (e) {
        console.log(data);
        data = [];
      }
    }

    ventasCache = Array.isArray(data) ? data : [];

    $("#contador_ventas").text(ventasCache.length + " ventas");
    renderTablaVentas(ventasCache);
  }).fail(function (xhr) {
    console.log(xhr.responseText);

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "No se pudieron cargar las ventas."
    });
  });
}

function renderTablaVentas(data) {
  let html = "";

  if (!data || data.length === 0) {
    $("#tabla_ventas").html(`
      <tr>
        <td colspan="11" class="text-center text-danger">
          Sin ventas registradas
        </td>
      </tr>
    `);
    return;
  }

  data.forEach((v, i) => {
    const estado = String(v.estado ?? "REGISTRADA").toUpperCase();

    const badgeEstado = estado === "REGISTRADA"
      ? `<span class="label label-success">REGISTRADA</span>`
      : `<span class="label label-danger">ANULADA</span>`;

    const botonAnular = estado === "REGISTRADA"
      ? `
        <button class="btn btn-xs bg-red-active"
                onclick="abrirAnularVenta(${parseInt(v.id_venta)})"
                title="Anular">
          <i class="fa fa-ban"></i>
        </button>
      `
      : `
        <button class="btn btn-xs btn-default" disabled title="Ya anulada">
          <i class="fa fa-ban"></i>
        </button>
      `;

    html += `
      <tr>
        <td>${i + 1}</td>

        <td>
          <b>Venta #${escapeHtml(v.id_venta ?? "")}</b>
        </td>

        <td>
          <b>${escapeHtml(v.cliente_nombre ?? "-")}</b><br>
          <small>DNI: ${escapeHtml(v.cliente_dni ?? "-")}</small>
        </td>

        <td>S/ ${escapeHtml(v.subtotal ?? "0.00")}</td>

        <td>S/ ${escapeHtml(v.descuento ?? "0.00")}</td>

        <td><b>S/ ${escapeHtml(v.total ?? "0.00")}</b></td>

        <td>${escapeHtml(v.metodo_pago ?? "-")}</td>

        <td>${escapeHtml(v.fecha_venta ?? "-")}</td>

        <td>${badgeEstado}</td>

        <td>${escapeHtml(v.observaciones ?? "-")}</td>

        <td>
  <button class="btn btn-xs btn-info"
          onclick="verDetalleVenta(${parseInt(v.id_venta)})"
          title="Ver detalle">
    <i class="fa fa-eye"></i>
  </button>

  ${botonAnular}
</td>
      </tr>
    `;
  });

  $("#tabla_ventas").html(html);
}

function abrirAnularVenta(id) {
  $("#id_venta_anular").val(id);
  $("#modalAnularVenta").modal("show");
}

function escapeHtml(text) {
  return String(text ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}
function verDetalleVenta(id_venta) {
  $("#titulo_detalle_venta").text("#" + id_venta);
  $("#tabla_detalle_modal").html(`
    <tr>
      <td colspan="6" class="text-center">Cargando detalle...</td>
    </tr>
  `);

  $.get(BASE_URL_VENTAS + "?accion=detalle_por_venta&id_venta=" + id_venta, function (data) {
    if (typeof data === "string") {
      try {
        data = JSON.parse(data);
      } catch (e) {
        data = [];
      }
    }

    if (!Array.isArray(data) || data.length === 0) {
      $("#tabla_detalle_modal").html(`
        <tr>
          <td colspan="6" class="text-center text-danger">
            Esta venta no tiene detalle registrado.
          </td>
        </tr>
      `);

      $("#modalDetalleVenta").modal("show");
      return;
    }

    let html = "";

    data.forEach(d => {
      html += `
        <tr>
          <td>
            <b>${escapeHtml(d.nombre_producto ?? "-")}</b>
          </td>

          <td>
            ${escapeHtml(d.marca ?? "-")} / ${escapeHtml(d.modelo ?? "-")}
          </td>

          <td>${escapeHtml(d.imei ?? "-")}</td>

          <td>${escapeHtml(d.cantidad ?? "0")}</td>

          <td>S/ ${escapeHtml(d.precio_unitario ?? "0.00")}</td>

          <td><b>S/ ${escapeHtml(d.total ?? "0.00")}</b></td>
        </tr>
      `;
    });

    $("#tabla_detalle_modal").html(html);
    $("#modalDetalleVenta").modal("show");
  });
}