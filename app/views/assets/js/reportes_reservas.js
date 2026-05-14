let reservasCache = [];

document.addEventListener("DOMContentLoaded", () => {
  cargarReservas();

  const buscador = document.getElementById("buscador_reserva");
  const btnLimpiar = document.getElementById("btnLimpiarBusquedaReserva");
  const formBloquearAuto = document.getElementById("formBloquearAuto");

  if (buscador) {
    buscador.addEventListener("input", filtrarReservas);
  }

  if (btnLimpiar) {
    btnLimpiar.addEventListener("click", () => {
      buscador.value = "";
      filtrarReservas();
    });
  }

  if (formBloquearAuto) {
    formBloquearAuto.addEventListener("submit", function (e) {
      e.preventDefault();
      guardarBloqueoAuto();
    });
  }
});

function cargarReservas() {
  fetch("../controllers/ReservaController.php?accion=listar_reporte")
    .then(r => r.json())
    .then(data => {
      reservasCache = Array.isArray(data) ? data : [];
      renderTabla(reservasCache);
    })
    .catch(error => {
      console.error("Error cargarReservas:", error);
      reservasCache = [];
      renderTabla([]);
    });
}

function renderTabla(lista) {
  const tbody = document.getElementById("tabla_reservas");
  tbody.innerHTML = "";

  if (!lista.length) {
    tbody.innerHTML = `
      <tr>
        <td colspan="10" class="text-center text-danger">
          Sin reservas registradas
        </td>
      </tr>
    `;
    actualizarContador(0);
    return;
  }

  lista.forEach((r, i) => {
    const idReserva = parseInt(r.id_reserva) || 0;
    const idProducto = parseInt(r.id_producto) || 0;
    const estado = String(r.estado_reserva || "PROCESO").toUpperCase();
    const estadoAuto = String(r.estado_auto || "DISPONIBLE").toUpperCase();
    const tienePago = parseInt(r.tiene_pago || 0) > 0;
    const tieneBloqueoActivo = parseInt(r.tiene_bloqueo_activo || 0) > 0;

    const cliente = `
      ${escapeHtml(r.cliente_nombre || "")}<br>
      <small>DNI: ${escapeHtml(r.cliente_dni || "")}</small>
      <br><small>${escapeHtml(r.numero_whatsapp || "Sin WhatsApp")}</small>
    `;

    const nombreAuto = `${r.nombre_producto || ""} ${r.placa ? "(" + r.placa + ")" : ""}`;

    const estadoAutoBadge =
      estadoAuto === "DISPONIBLE" && !tieneBloqueoActivo
        ? `<span class="label label-success">AUTO DISPONIBLE</span>`
        : `<span class="label label-danger">
            ${tieneBloqueoActivo ? "BLOQUEADO POR FECHA" : "AUTO NO DISPONIBLE"}
          </span>`;

    const vehiculo = `
      <b>${escapeHtml(nombreAuto)}</b><br>
      <small>${escapeHtml(r.marca || "")} / ${escapeHtml(r.modelo || "")}</small><br>
      ${estadoAutoBadge}
    `;

    const origen = construirOrigen(r);

    // 🔥 BOTONES COMPLETOS
const botonVer = `
  <button class="btn btn-xs btn-default"
    onclick="verDetalle(${idReserva})"
    title="Ver detalle de la reserva">
    <i class="fa fa-eye"></i>
  </button>
`;

const botonHistorial = `
  <button class="btn btn-xs btn-primary"
    onclick="verReservasAuto(${idProducto})"
    title="Ver reservas asociadas a este auto">
    <i class="fa fa-car"></i>
  </button>
`;

const botonBloquear = `
  <button class="btn btn-xs btn-warning"
    onclick="abrirBloqueoAuto(${idProducto}, '${escapeAttr(nombreAuto)}')"
    title="Bloquear auto por fechas">
    <i class="fa fa-calendar-times-o"></i>
  </button>
`;

const botonPago =
  (estado === "APROBADA" || estado === "FINALIZADA") && !tienePago
    ? `<a class="btn btn-xs btn-info"
          href="panel_pagos_registrar.php?id_reserva=${idReserva}"
          title="Registrar pago de esta reserva">
          <i class="fa fa-money"></i>
       </a>`
    : `<button class="btn btn-xs btn-info" disabled
          title="${tienePago ? "Pago ya registrado" : "Solo disponible para reservas aprobadas o finalizadas"}">
          <i class="fa fa-money"></i>
       </button>`;

const botonAprobar = `
  <button class="btn btn-xs btn-success"
    onclick="cambiarEstado(${idReserva}, 'APROBADA')"
    ${estado !== "PROCESO" ? "disabled" : ""}
    title="${estado !== "PROCESO" ? "Solo se puede aprobar una reserva en proceso" : "Aprobar reserva"}">
    <i class="fa fa-check"></i>
  </button>
`;

const botonRechazar = `
  <button class="btn btn-xs btn-danger"
    onclick="cambiarEstado(${idReserva}, 'RECHAZADA')"
    ${["APROBADA", "RECHAZADA", "FINALIZADA"].includes(estado) ? "disabled" : ""}
    title="${["APROBADA", "RECHAZADA", "FINALIZADA"].includes(estado) ? "No disponible para este estado" : "Rechazar reserva"}">
    <i class="fa fa-times"></i>
  </button>
`;

const botonFinalizar = `
  <button class="btn btn-xs btn-default"
    onclick="cambiarEstado(${idReserva}, 'FINALIZADA')"
    ${estado !== "APROBADA" ? "disabled" : ""}
    title="${estado !== "APROBADA" ? "Solo una reserva aprobada puede finalizarse" : "Finalizar reserva"}">
    <i class="fa fa-flag-checkered"></i>
  </button>
`;
    tbody.innerHTML += `
      <tr>
        <td>${i + 1}</td>
        <td>${cliente}</td>
        <td>${vehiculo}</td>
        <td>${origen}</td>
        <td>${escapeHtml(r.fecha_inicio || "")}</td>
        <td>${escapeHtml(r.fecha_fin || "")}</td>
        <td>${escapeHtml(r.tipo_reserva || "")}</td>
        <td>S/ ${escapeHtml(r.monto_total || "0.00")}</td>
        <td>
          <span class="label label-info">${estado}</span>
          ${tienePago ? '<br><span class="label label-success">PAGADO</span>' : ''}
        </td>
        <td>
          ${botonVer}
          ${botonHistorial}
          ${botonBloquear}
          ${botonPago}
          ${botonAprobar}
          ${botonRechazar}
          ${botonFinalizar}
        </td>
      </tr>
    `;
  });

  actualizarContador(lista.length);
}
function construirOrigen(r) {
  const idArrendador = parseInt(r.id_arrendador || 0);

  if (idArrendador > 0) {
    const nombre = `${r.arrendador_nombres || ""} ${r.arrendador_apellidos || ""}`.trim();

    return `
      <span class="label label-warning">Arrendador</span>
      <br>${escapeHtml(nombre || "No especificado")}
    `;
  }

  return `
    <span class="label label-primary">Tienda</span>
    <br>${escapeHtml(r.nombre_tienda || "—")}
  `;
}

function filtrarReservas() {
  const buscador = document.getElementById("buscador_reserva");
  const q = (buscador.value || "").toLowerCase().trim();

  if (!q) {
    renderTabla(reservasCache);
    return;
  }

  const filtrado = reservasCache.filter(r => {
    const texto = [
      r.cliente_nombre || "",
      r.cliente_dni || "",
      r.nombre_producto || "",
      r.placa || "",
      r.nombre_tienda || "",
      r.arrendador_nombres || "",
      r.arrendador_apellidos || "",
      r.tipo_reserva || "",
      r.estado_reserva || "",
      r.estado_auto || "",
      r.fecha_inicio || "",
      r.fecha_fin || "",
      r.numero_whatsapp || ""
    ].join(" ").toLowerCase();

    return texto.includes(q);
  });

  renderTabla(filtrado);
}

function actualizarContador(n) {
  const contador = document.getElementById("contador_reservas");
  if (contador) {
    contador.textContent = `${n} reserva${n === 1 ? "" : "s"}`;
  }
}

function verDetalle(id) {
  fetch(`../controllers/ReservaController.php?accion=consultar_reserva&id=${id}`)
    .then(r => r.json())
    .then(data => {
      const x = Array.isArray(data) ? data[0] : null;

      if (!x) {
        Swal.fire("Error", "No se pudo cargar la reserva", "error");
        return;
      }

      const origen = construirOrigen(x);

      const html = `
        <p><b>Cliente:</b> ${escapeHtml(x.cliente_nombre || "")} (DNI: ${escapeHtml(x.cliente_dni || "")})</p>
        <p><b>Vehículo:</b> ${escapeHtml(x.nombre_producto || "")} ${x.placa ? "(" + escapeHtml(x.placa) + ")" : ""}</p>
        <p><b>Origen:</b><br>${origen}</p>
        <p><b>Estado del auto:</b> ${escapeHtml(x.estado_auto || "")}</p>
        <hr>
        <p><b>Reserva:</b> ${escapeHtml(x.fecha_reserva || "")}</p>
        <p><b>Inicio:</b> ${escapeHtml(x.fecha_inicio || "")}</p>
        <p><b>Fin:</b> ${escapeHtml(x.fecha_fin || "")}</p>
        <p><b>Tipo:</b> ${escapeHtml(x.tipo_reserva || "")}</p>
        <p><b>Monto:</b> S/ ${escapeHtml(x.monto_total || "0.00")}</p>
        <p><b>Depósito:</b> S/ ${escapeHtml(x.deposito || "0.00")}</p>
        <p><b>KM inicio:</b> ${escapeHtml(x.km_inicio || "")}</p>
        <p><b>Observaciones:</b> ${escapeHtml(x.observaciones || "")}</p>
        <p><b>Estado salida:</b> ${escapeHtml(x.estado_vehiculo_salida || "")}</p>
        <p><b>Estado retorno:</b> ${escapeHtml(x.estado_vehiculo_retorno || "")}</p>
        <hr>
        <p><b>Estado reserva:</b> ${escapeHtml(x.estado_reserva || "")}</p>
      `;

      document.getElementById("detalle_reserva_html").innerHTML = html;
      $("#modalDetalleReserva").modal("show");
    })
    .catch(error => {
      console.error("Error verDetalle:", error);
      Swal.fire("Error", "Error de conexión", "error");
    });
}

function verReservasAuto(idProducto) {
  fetch(`../controllers/ReservaController.php?accion=reservas_producto&id_producto=${idProducto}`)
    .then(r => r.json())
    .then(data => {
      const reservas = data.reservas || [];
      const bloqueos = data.bloqueos || [];

      let html = `<h4>Reservas del auto</h4>`;

      if (!reservas.length) {
        html += `<div class="alert alert-info">Este auto no tiene reservas registradas.</div>`;
      } else {
        html += `
          <table class="table table-bordered table-hover">
            <thead>
              <tr>
                <th>#</th>
                <th>Cliente</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th>Estado</th>
              </tr>
            </thead>
            <tbody>
        `;

        reservas.forEach((r, i) => {
          html += `
            <tr>
              <td>${i + 1}</td>
              <td>
                ${escapeHtml(r.cliente_nombre || "")}
                <br><small>DNI: ${escapeHtml(r.cliente_dni || "")}</small>
              </td>
              <td>${escapeHtml(r.fecha_inicio || "")}</td>
              <td>${escapeHtml(r.fecha_fin || "")}</td>
              <td><span class="label label-info">${escapeHtml(r.estado_reserva || "")}</span></td>
            </tr>
          `;
        });

        html += `</tbody></table>`;
      }

      html += `<hr><h4>Bloqueos manuales del auto</h4>`;

      if (!bloqueos.length) {
        html += `<div class="alert alert-success">Este auto no tiene bloqueos manuales activos.</div>`;
      } else {
        html += `
          <table class="table table-bordered table-hover">
            <thead>
              <tr>
                <th>#</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th>Motivo</th>
                <th>Estado</th>
              </tr>
            </thead>
            <tbody>
        `;

        bloqueos.forEach((b, i) => {
          html += `
            <tr>
              <td>${i + 1}</td>
              <td>${escapeHtml(b.fecha_inicio || "")}</td>
              <td>${escapeHtml(b.fecha_fin || "")}</td>
              <td>${escapeHtml(b.motivo || "")}</td>
              <td><span class="label label-warning">${escapeHtml(b.estado || "")}</span></td>
            </tr>
          `;
        });

        html += `</tbody></table>`;
      }

      document.getElementById("reservas_auto_html").innerHTML = html;
      $("#modalReservasAuto").modal("show");
    })
    .catch(error => {
      console.error("Error verReservasAuto:", error);
      Swal.fire("Error", "No se pudieron cargar las reservas del auto.", "error");
    });
}

function abrirBloqueoAuto(idProducto, nombreAuto) {
  document.getElementById("bloqueo_id_producto").value = idProducto;
  document.getElementById("bloqueo_auto_texto").value = nombreAuto || "Auto seleccionado";
  document.getElementById("bloqueo_fecha_inicio").value = "";
  document.getElementById("bloqueo_fecha_fin").value = "";
  document.getElementById("bloqueo_motivo").value = "";

  $("#modalBloquearAuto").modal("show");
}

function guardarBloqueoAuto() {
  const idProducto = document.getElementById("bloqueo_id_producto").value;
  const fechaInicio = document.getElementById("bloqueo_fecha_inicio").value;
  const fechaFin = document.getElementById("bloqueo_fecha_fin").value;
  const motivo = document.getElementById("bloqueo_motivo").value;

  if (!idProducto || !fechaInicio || !fechaFin) {
    Swal.fire("Datos incompletos", "Selecciona la fecha de inicio y fin del bloqueo.", "warning");
    return;
  }

  if (Date.parse(fechaInicio) >= Date.parse(fechaFin)) {
    Swal.fire("Fechas inválidas", "La fecha de inicio debe ser menor que la fecha fin.", "warning");
    return;
  }

  Swal.fire({
    icon: "question",
    title: "¿Bloquear auto?",
    text: "El auto no estará disponible durante ese rango de fechas.",
    showCancelButton: true,
    confirmButtonText: "Sí, bloquear",
    cancelButtonText: "Cancelar"
  }).then(result => {
    if (!result.isConfirmed) return;

    const formData = new FormData();
    formData.append("accion", "bloquear_auto");
    formData.append("id_producto", idProducto);
    formData.append("fecha_inicio", fechaInicio);
    formData.append("fecha_fin", fechaFin);
    formData.append("motivo", motivo);

    fetch("../controllers/ReservaController.php", {
      method: "POST",
      body: formData
    })
      .then(r => r.text())
      .then(resp => {
        const texto = resp.trim();

        if (texto === "ok") {
          $("#modalBloquearAuto").modal("hide");

          Swal.fire("Auto bloqueado", "El bloqueo fue registrado correctamente.", "success");
          cargarReservas();
        } else {
          let msg = texto;

          if (texto.includes("|")) {
            msg = texto.split("|")[1] || "No se pudo registrar el bloqueo.";
          }

          Swal.fire("Error", msg, "error");
        }
      })
      .catch(error => {
        console.error("Error guardarBloqueoAuto:", error);
        Swal.fire("Error", "No se pudo conectar con el servidor.", "error");
      });
  });
}

function cambiarEstado(id, nuevoEstado) {
  let mensaje = "";

  if (nuevoEstado === "APROBADA") {
    mensaje = "La reserva será aprobada.";
  } else if (nuevoEstado === "RECHAZADA") {
    mensaje = "La reserva será rechazada.";
  } else if (nuevoEstado === "FINALIZADA") {
    mensaje = "La reserva será finalizada.";
  }

  Swal.fire({
    icon: "question",
    title: `¿Cambiar estado a ${nuevoEstado}?`,
    text: mensaje,
    showCancelButton: true,
    confirmButtonText: "Sí, continuar",
    cancelButtonText: "Cancelar"
  }).then(result => {
    if (!result.isConfirmed) return;

    const formData = new FormData();
    formData.append("accion", "cambiar_estado");
    formData.append("id_reserva", id);
    formData.append("estado_reserva", nuevoEstado);

    fetch("../controllers/ReservaController.php", {
      method: "POST",
      body: formData
    })
      .then(response => response.text())
      .then(resp => {
        const texto = resp.trim();

        if (texto === "ok") {
          Swal.fire("Correcto", "Estado actualizado correctamente", "success");
          cargarReservas();
        } else {
          let mensajeError = texto;

          if (texto.includes("|")) {
            mensajeError = texto.split("|")[1] || "No se pudo actualizar";
          }

          Swal.fire("Error", mensajeError, "error");
        }
      })
      .catch(error => {
        console.error("Error cambiarEstado:", error);
        Swal.fire("Error", "No se pudo conectar con el servidor", "error");
      });
  });
}

function limpiarNumeroWhatsapp(numero) {
  if (!numero) return "";

  let limpio = String(numero).trim().replace(/\D/g, "");

  if (limpio.length === 9) {
    limpio = "51" + limpio;
  }

  if (limpio.startsWith("0051")) {
    limpio = limpio.substring(2);
  } else if (limpio.startsWith("051") && limpio.length > 11) {
    limpio = limpio.substring(1);
  }

  return limpio.length >= 11 ? limpio : "";
}

function generarLinkWhatsapp(numero, cliente, auto, placa, inicio, fin) {
  const numeroLimpio = limpiarNumeroWhatsapp(numero);

  if (!numeroLimpio) return "";

  let mensaje = `Hola ${cliente}, te escribimos de CarRentbit.\n\n`;
  mensaje += `Sobre tu solicitud de reserva:\n`;
  mensaje += `Vehículo: ${auto} ${placa ? "(" + placa + ")" : ""}\n`;
  mensaje += `Inicio: ${inicio}\n`;
  mensaje += `Fin: ${fin}\n\n`;
  mensaje += `Nos comunicamos para continuar con el proceso y coordinar los documentos restantes.`;

  return `https://wa.me/${numeroLimpio}?text=${encodeURIComponent(mensaje)}`;
}

function escapeHtml(str) {
  return String(str ?? "")
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;")
    .replaceAll("'", "&#039;");
}

function escapeAttr(str) {
  return String(str ?? "")
    .replaceAll("\\", "\\\\")
    .replaceAll("'", "\\'")
    .replaceAll('"', "&quot;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;");
}