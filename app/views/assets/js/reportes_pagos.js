let pagosCache = [];
const BASE_URL_PAGOS = "../controllers/PagoController.php";

$(document).ready(function () {
  cargarPagos();
});

$(document).on("keyup", "#buscador_pago", function () {
  const q = $(this).val().trim().toLowerCase();

  if (q === "") {
    $("#contador_pagos").text(pagosCache.length + " pagos");
    renderTablaPagos(pagosCache);
    return;
  }

  const filtrados = pagosCache.filter(p => {
    return (
      String(p.id_pago ?? "").toLowerCase().includes(q) ||
      String(p.id_venta ?? "").toLowerCase().includes(q) ||
      String(p.id_servicio ?? "").toLowerCase().includes(q) ||
      String(p.cliente_nombre ?? "").toLowerCase().includes(q) ||
      String(p.cliente_dni ?? "").toLowerCase().includes(q) ||
      String(p.tipo_pago ?? "").toLowerCase().includes(q) ||
      String(p.metodo_pago ?? "").toLowerCase().includes(q) ||
      String(p.estado ?? "").toLowerCase().includes(q) ||
      String(p.equipo ?? "").toLowerCase().includes(q) ||
      String(p.servicio_marca ?? "").toLowerCase().includes(q) ||
      String(p.servicio_modelo ?? "").toLowerCase().includes(q) ||
      String(p.servicio_imei ?? "").toLowerCase().includes(q) ||
      String(p.observaciones ?? "").toLowerCase().includes(q)
    );
  });

  $("#contador_pagos").text(filtrados.length + " pagos");
  renderTablaPagos(filtrados);
});

$(document).on("click", "#btnLimpiarBusquedaPago", function () {
  $("#buscador_pago").val("");
  $("#contador_pagos").text(pagosCache.length + " pagos");
  renderTablaPagos(pagosCache);
});

$(document).on("click", "#btnConfirmarAnularPago", function () {
  const id_pago = $("#id_pago_anular").val();

  $.post(BASE_URL_PAGOS + "?accion=anular", { id_pago: id_pago }, function (resp) {
    resp = String(resp).trim();

    if (resp === "ok") {
      $("#modalAnularPago").modal("hide");

      Swal.fire({
        icon: "success",
        title: "Pago anulado",
        text: "El pago fue anulado correctamente.",
        timer: 1800,
        showConfirmButton: false
      });

      cargarPagos();
      return;
    }

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "No se pudo anular el pago."
    });
  }).fail(function (xhr) {
    console.log(xhr.responseText);

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "Falló la petición al anular el pago."
    });
  });
});

function cargarPagos() {
  $.get(BASE_URL_PAGOS + "?accion=listar", function (data) {
    if (typeof data === "string") {
      try {
        data = JSON.parse(data);
      } catch (e) {
        console.log(data);
        data = [];
      }
    }

    pagosCache = Array.isArray(data) ? data : [];

    $("#contador_pagos").text(pagosCache.length + " pagos");
    renderTablaPagos(pagosCache);
  }).fail(function (xhr) {
    console.log(xhr.responseText);

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "No se pudieron cargar los pagos."
    });
  });
}

function renderTablaPagos(data) {
  let html = "";

  if (!data || data.length === 0) {
    $("#tabla_pagos").html(`
      <tr>
        <td colspan="11" class="text-center text-danger">
          Sin pagos registrados
        </td>
      </tr>
    `);
    return;
  }

  data.forEach((p, i) => {
    const estado = String(p.estado ?? "REGISTRADO").toUpperCase();

    const badgeEstado = estado === "REGISTRADO"
      ? `<span class="label label-success">REGISTRADO</span>`
      : `<span class="label label-danger">ANULADO</span>`;

    const tipo = String(p.tipo_pago ?? "").toUpperCase();

    let referencia = "-";
    let detalle = "-";

    if (tipo === "VENTA") {
      referencia = `<span class="label label-primary">VENTA #${escapeHtml(p.id_venta ?? "")}</span>`;
      detalle = `
        <small>
          <b>Total venta:</b> S/ ${escapeHtml(p.venta_total ?? "0.00")}<br>
          <b>Fecha venta:</b> ${escapeHtml(p.fecha_venta ?? "-")}
        </small>
      `;
    }

    if (tipo === "SERVICIO" || tipo === "ADELANTO") {
      referencia = `<span class="label label-warning">SERVICIO #${escapeHtml(p.id_servicio ?? "")}</span>`;
      detalle = `
        <small>
          <b>Equipo:</b> ${escapeHtml(p.equipo ?? "-")}<br>
          <b>Marca/Modelo:</b> ${escapeHtml(p.servicio_marca ?? "-")} / ${escapeHtml(p.servicio_modelo ?? "-")}<br>
          <b>IMEI:</b> ${escapeHtml(p.servicio_imei ?? "-")}<br>
          <b>Estado servicio:</b> ${escapeHtml(p.servicio_estado ?? "-")}
        </small>
      `;
    }

    const botonAnular = estado === "REGISTRADO"
      ? `
        <button class="btn btn-xs bg-red-active"
                onclick="abrirAnularPago(${parseInt(p.id_pago)})"
                title="Anular">
          <i class="fa fa-ban"></i>
        </button>
      `
      : `
        <button class="btn btn-xs btn-default" disabled title="Ya anulado">
          <i class="fa fa-ban"></i>
        </button>
      `;

    html += `
      <tr>
        <td>${i + 1}</td>

        <td>
          ${referencia}<br>
          <small>Pago #${escapeHtml(p.id_pago ?? "")}</small>
        </td>

        <td>
          <b>${escapeHtml(p.cliente_nombre ?? "-")}</b><br>
          <small>DNI: ${escapeHtml(p.cliente_dni ?? "-")}</small>
        </td>

        <td>${detalle}</td>

        <td><b>S/ ${escapeHtml(p.monto ?? "0.00")}</b></td>

        <td>${escapeHtml(p.tipo_pago ?? "-")}</td>

        <td>${escapeHtml(p.metodo_pago ?? "-")}</td>

        <td>${escapeHtml(p.fecha_pago ?? "-")}</td>

        <td>${badgeEstado}</td>

        <td>${escapeHtml(p.observaciones ?? "-")}</td>

        <td>${botonAnular}</td>
      </tr>
    `;
  });

  $("#tabla_pagos").html(html);
}

function abrirAnularPago(id) {
  $("#id_pago_anular").val(id);
  $("#modalAnularPago").modal("show");
}

function escapeHtml(text) {
  return String(text ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}