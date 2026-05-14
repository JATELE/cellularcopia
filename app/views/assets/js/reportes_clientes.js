let clientesCache = [];
const BASE_URL = "/app/controllers/clientecontroller.php";
const BASE_UPLOADS = "/uploads/clientes/";

$(document).ready(function () {
  cargarClientes();

  $("#buscador_cliente").on("keyup", function () {
    const q = $(this).val().trim().toLowerCase();

    if (q === "") {
      renderTabla(clientesCache);
      return;
    }

    const filtrados = clientesCache.filter(c => {
      const dni = String(c.dni ?? "").toLowerCase();
      const nombres = String(c.nombres ?? "").toLowerCase();
      const dir = String(c.direccion_actual ?? "").toLowerCase();
      const wpp = String(c.numero_whatsapp ?? "").toLowerCase();
      const email = String(c.email ?? "").toLowerCase();
      const lic = String(c.licencia_numero ?? "").toLowerCase();
      const estado = String(c.estado ?? "").toLowerCase();

      return (
        dni.includes(q) ||
        nombres.includes(q) ||
        dir.includes(q) ||
        wpp.includes(q) ||
        email.includes(q) ||
        lic.includes(q) ||
        estado.includes(q)
      );
    });

    renderTabla(filtrados);
  });

  $("#btnLimpiarBusqueda").on("click", function () {
    $("#buscador_cliente").val("");
    renderTabla(clientesCache);
  });

  $("#btnConfirmarEliminar").on("click", function () {
    const id = $("#id_cliente_eliminar").val();

    $.post(BASE_URL + "?accion=eliminar", { id }, function (resp) {
      if (resp.trim() === "ok") {
        $("#modalEliminar").modal("hide");

        Swal.fire({
          icon: "success",
          title: "Eliminado",
          text: "Cliente eliminado correctamente",
          timer: 1800,
          showConfirmButton: false
        });

        cargarClientes();
      } else {
        Swal.fire({
          icon: "error",
          title: "Error",
          text: "No se pudo eliminar el cliente"
        });
      }
    }).fail(function (xhr) {
      console.log(xhr.responseText);
      Swal.fire({
        icon: "error",
        title: "Error",
        text: "Fall&oacute; la petici&oacute;n al eliminar"
      });
    });
  });

  $("#btnGuardarEdicion").on("click", function () {
    const formData = new FormData();

    formData.append("id", $("#id_cliente_editar").val());
    formData.append("nombres", $("#nombres_editar").val());
    formData.append("direccion_actual", $("#direccion_editar").val());
    formData.append("edad", $("#edad_editar").val());
    formData.append("numero_whatsapp", $("#whatsapp_editar").val());
    formData.append("email", $("#email_editar").val());
    formData.append("licencia_numero", $("#licencia_editar").val());
    formData.append("estado", $("#estado_editar").val());

    const dniFrontal = $("#dni_foto_frontal_editar")[0]?.files[0];
    const dniPosterior = $("#dni_foto_posterior_editar")[0]?.files[0];
    const licFrontal = $("#licencia_foto_frontal_editar")[0]?.files[0];
    const licPosterior = $("#licencia_foto_posterior_editar")[0]?.files[0];

    if (dniFrontal) formData.append("dni_foto_frontal", dniFrontal);
    if (dniPosterior) formData.append("dni_foto_posterior", dniPosterior);
    if (licFrontal) formData.append("licencia_foto_frontal", licFrontal);
    if (licPosterior) formData.append("licencia_foto_posterior", licPosterior);

    $.ajax({
      url: BASE_URL + "?accion=editar",
      type: "POST",
      data: formData,
      processData: false,
      contentType: false,
      success: function (resp) {
        if (resp.trim() === "ok") {
          $("#modalEditar").modal("hide");

          Swal.fire({
            icon: "success",
            title: "Actualizado",
            text: "Cliente actualizado correctamente",
            timer: 1800,
            showConfirmButton: false
          });

          cargarClientes();
        } else {
          Swal.fire({
            icon: "error",
            title: "Error",
            text: "No se pudo actualizar el cliente"
          });
        }
      },
      error: function (xhr) {
        console.log(xhr.responseText);
        Swal.fire({
          icon: "error",
          title: "Error",
          text: "Fall&oacute; la petici&oacute;n al editar"
        });
      }
    });
  });
});

function cargarClientes() {
  $.ajax({
    url: BASE_URL + "?accion=listar",
    type: "GET",
    dataType: "json",
    success: function (data) {
      clientesCache = Array.isArray(data) ? data : [];
      $("#contador_clientes").text(clientesCache.length + " clientes");
      renderTabla(clientesCache);
    },
    error: function (xhr, status, error) {
      console.log("STATUS:", status);
      console.log("ERROR:", error);
      console.log("RESPUESTA:", xhr.responseText);

      $("#tabla_clientes").html(`
        <tr>
          <td colspan="6" class="text-center text-danger">
            Error al cargar clientes
          </td>
        </tr>
      `);
    }
  });
}

function renderTabla(lista) {
  let html = "";

  if (!lista || lista.length === 0) {
    $("#contador_clientes").text("0 clientes");
    $("#tabla_clientes").html(`
      <tr>
        <td colspan="6" class="text-center">No hay clientes registrados</td>
      </tr>
    `);
    return;
  }

  $("#contador_clientes").text(lista.length + " clientes");

  lista.forEach((c, i) => {
    const estado = String(c.estado ?? "ACTIVO").toUpperCase();
    const claseEstado = estado === "ACTIVO" ? "label label-success" : "label label-danger";

    const textoEstado = estado === "ACTIVO"
      ? "Cliente habilitado"
      : "Cliente bloqueado";

    const accionEstado = estado === "ACTIVO"
      ? "Bloquear"
      : "Desbloquear";

    const claseBotonEstado = estado === "ACTIVO"
      ? "btn btn-default btn-sm"
      : "btn btn-success btn-sm";

    const iconoEstado = estado === "ACTIVO"
      ? "fa fa-lock"
      : "fa fa-unlock";

    const promedioCliente = parseFloat(c.promedio_cliente || 0);
    const totalCalificaciones = parseInt(c.total_calificaciones || 0);

    let estrellasCliente = "";

    for (let s = 1; s <= 5; s++) {
      estrellasCliente += s <= Math.round(promedioCliente) ? "⭐" : "☆";
    }

    const bloqueCalificacion = totalCalificaciones > 0
      ? `
        <div title="Calificación del cliente según arrendadores">
          <b>Calificación:</b> ${estrellasCliente} ${promedioCliente}
          <span class="label label-info">
            ${totalCalificaciones} reseña(s)
          </span>
        </div>
      `
      : `
        <div title="Calificación del cliente según arrendadores">
          <b>Calificación:</b> Sin calificaciones
        </div>
      `;

    const detalles = `
      <div title="Direcci&oacute;n actual del cliente">
        <b>Direcci&oacute;n:</b> ${c.direccion_actual ?? "-"}
      </div>

      <div title="Edad registrada">
        <b>Edad:</b> ${c.edad ?? "-"}
      </div>

      <div title="N&uacute;mero de WhatsApp">
        <b>WhatsApp:</b> ${c.numero_whatsapp ?? "-"}
      </div>

      <div title="Correo electr&oacute;nico">
        <b>Email:</b> ${c.email ?? "-"}
      </div>

      <div title="N&uacute;mero de licencia">
        <b>Licencia:</b> ${c.licencia_numero ?? "-"}
      </div>

      ${bloqueCalificacion}

      <hr style="margin:6px 0;">

      <div title="Documento DNI frontal">
        <b>DNI Frontal:</b>
        ${
          c.dni_foto_frontal
            ? `<button class="btn btn-xs btn-info" onclick="mostrarImagen('${BASE_UPLOADS + c.dni_foto_frontal}')" title="Ver imagen DNI frontal">Ver</button>`
            : "No disponible"
        }
      </div>

      <div title="Documento DNI posterior">
        <b>DNI Posterior:</b>
        ${
          c.dni_foto_posterior
            ? `<button class="btn btn-xs btn-info" onclick="mostrarImagen('${BASE_UPLOADS + c.dni_foto_posterior}')" title="Ver imagen DNI posterior">Ver</button>`
            : "No disponible"
        }
      </div>

      <div title="Licencia frontal">
        <b>Licencia Frontal:</b>
        ${
          c.licencia_foto_frontal
            ? `<button class="btn btn-xs btn-info" onclick="mostrarImagen('${BASE_UPLOADS + c.licencia_foto_frontal}')" title="Ver imagen licencia frontal">Ver</button>`
            : "No disponible"
        }
      </div>

      <div title="Licencia posterior">
        <b>Licencia Posterior:</b>
        ${
          c.licencia_foto_posterior
            ? `<button class="btn btn-xs btn-info" onclick="mostrarImagen('${BASE_UPLOADS + c.licencia_foto_posterior}')" title="Ver imagen licencia posterior">Ver</button>`
            : "No disponible"
        }
      </div>
    `;

    html += `
      <tr>
        <td title="N&uacute;mero de fila">${i + 1}</td>

        <td title="DNI del cliente">
          ${c.dni ?? ""}
        </td>

        <td title="Nombre del cliente">
          ${c.nombres ?? ""}
        </td>

        <td title="Informaci&oacute;n detallada del cliente">
          ${detalles}
        </td>

        <td title="${textoEstado}">
          <span class="${claseEstado}">
            ${estado}
          </span>
        </td>

        <td>
          <button class="btn btn-warning btn-sm" onclick="abrirEditar(${c.id_cliente})">
            <i class="fa fa-pencil"></i>
          </button>

          <button class="btn btn-danger btn-sm" onclick="abrirEliminar(${c.id_cliente})">
            <i class="fa fa-trash"></i>
          </button>

          <button class="${claseBotonEstado}" onclick="toggleEstado(${c.id_cliente})">
            <i class="${iconoEstado}"></i> ${accionEstado}
          </button>
        </td>
      </tr>
    `;
  });

  $("#tabla_clientes").html(html);
}

function abrirEliminar(id) {
  $("#id_cliente_eliminar").val(id);
  $("#modalEliminar").modal("show");
}

function abrirEditar(id) {
  $.ajax({
    url: BASE_URL + "?accion=consultar&id=" + id,
    type: "GET",
    dataType: "json",
    success: function (data) {
      const c = data && data.length ? data[0] : null;

      if (!c) {
        Swal.fire({
          icon: "error",
          title: "Error",
          text: "No se encontr&oacute; el cliente"
        });
        return;
      }

      $("#id_cliente_editar").val(c.id_cliente);
      $("#dni_editar").val(c.dni);
      $("#nombres_editar").val(c.nombres ?? "");
      $("#direccion_editar").val(c.direccion_actual ?? "");
      $("#edad_editar").val(c.edad ?? "");
      $("#whatsapp_editar").val(c.numero_whatsapp ?? "");
      $("#email_editar").val(c.email ?? "");
      $("#licencia_editar").val(c.licencia_numero ?? "");
      $("#estado_editar").val(c.estado ?? "ACTIVO");

      $("#modalEditar").modal("show");
    }
  });
}

function toggleEstado(id) {
  const c = clientesCache.find(x => parseInt(x.id_cliente) === parseInt(id));
  if (!c) return;

  const nuevo = String(c.estado).toUpperCase() === "ACTIVO" ? "BLOQUEADO" : "ACTIVO";

  Swal.fire({
    title: "&iquest;Est&aacute;s seguro?",
    icon: "question",
    showCancelButton: true,
    confirmButtonText: "S&iacute;, continuar",
    cancelButtonText: "Cancelar"
  }).then((result) => {
    if (!result.isConfirmed) return;

    $.post(BASE_URL + "?accion=cambiar_estado", { id, estado: nuevo }, function (resp) {
      if (resp.trim() === "ok") {
        Swal.fire({
          icon: "success",
          title: "Estado actualizado",
          text: "El estado del cliente fue modificado",
          timer: 1500,
          showConfirmButton: false
        });

        cargarClientes();
      }
    });
  });
}

function mostrarImagen(ruta) {
  $("#imagenDocumento").attr("src", ruta);
  $("#modalImagen").modal("show");
}