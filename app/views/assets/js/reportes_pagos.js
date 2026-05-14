let pagosCache = [];

document.addEventListener("DOMContentLoaded", () => {
  cargarPagos();

  const buscador = document.getElementById("buscador_pago");
  const btnLimpiar = document.getElementById("btnLimpiarBusquedaPago");

  buscador.addEventListener("input", filtrar);
  btnLimpiar.addEventListener("click", () => {
    buscador.value = "";
    filtrar();
  });

  document.getElementById("btnConfirmarAnularPago").addEventListener("click", anularPago);
});

function cargarPagos() {
  fetch("../controllers/PagoController.php?accion=listar")
    .then(r => r.json())
    .then(data => {
      pagosCache = Array.isArray(data) ? data : [];
      renderTabla(pagosCache);
    })
    .catch(() => {
      pagosCache = [];
      renderTabla([]);
    });
}

function renderTabla(lista) {
  const tbody = document.getElementById("tabla_pagos");
  tbody.innerHTML = "";

  lista.forEach((p, i) => {
    const cliente = `${escapeHtml(p.cliente_nombre)} (DNI: ${escapeHtml(p.cliente_dni)})`;
    const vehiculo = `${escapeHtml(p.nombre_producto)} (${escapeHtml(p.placa)})`;

    const estado = (p.estado === "ANULADO")
      ? `<span class="label label-danger">ANULADO</span>`
      : `<span class="label label-success">REGISTRADO</span>`;

    const btn = (p.estado === "REGISTRADO")
      ? `<button class="btn btn-xs btn-danger" onclick="abrirAnular(${p.id_pago})" title="Anular pago">
           <i class="fa fa-ban"></i>
         </button>`
      : `<span class="text-muted">—</span>`;

    tbody.innerHTML += `
      <tr>
        <td>${i + 1}</td>
        <td>#${escapeHtml(p.id_reserva)}</td>
        <td>${cliente}</td>
        <td>${vehiculo}</td>
        <td>S/ ${num(p.monto)}</td>
        <td>${escapeHtml(p.tipo_pago)}</td>
        <td>${escapeHtml(p.metodo_pago)}</td>
        <td>${escapeHtml(p.fecha_pago)}</td>
        <td>${estado}</td>
        <td>${btn}</td>
      </tr>
    `;
  });

  document.getElementById("contador_pagos").textContent =
    `${lista.length} pago${lista.length === 1 ? "" : "s"}`;
}

function filtrar() {
  const q = (document.getElementById("buscador_pago").value || "").toLowerCase().trim();
  if (!q) return renderTabla(pagosCache);

  const filtrado = pagosCache.filter(p => {
    const texto = [
      p.id_reserva,
      p.cliente_nombre, p.cliente_dni,
      p.nombre_producto, p.placa,
      p.monto,
      p.tipo_pago, p.metodo_pago,
      p.estado, p.fecha_pago,
      p.descripcion
    ].join(" ").toLowerCase();

    return texto.includes(q);
  });

  renderTabla(filtrado);
}

function abrirAnular(id) {
  document.getElementById("id_pago_anular").value = id;
  $("#modalAnularPago").modal("show");
}

function anularPago() {
  const id = document.getElementById("id_pago_anular").value;

  const fd = new FormData();
  fd.append("accion", "anular");
  fd.append("id_pago", id);

  fetch("../controllers/PagoController.php", { method: "POST", body: fd })
    .then(r => r.text())
    .then(resp => {
      if (resp.trim() === "ok") {
        $("#modalAnularPago").modal("hide");
        Swal.fire({ icon: "success", title: "Anulado", text: "Pago anulado correctamente" });
        cargarPagos();
      } else {
        Swal.fire({ icon: "error", title: "Error", text: "No se pudo anular el pago" });
      }
    })
    .catch(() => Swal.fire({ icon: "error", title: "Error", text: "Error de conexión" }));
}


function escapeHtml(str) {
  return String(str ?? "")
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;")
    .replaceAll("'", "&#039;");
}

function num(v) {
  const n = parseFloat(v || "0");
  return n.toFixed(2);
}