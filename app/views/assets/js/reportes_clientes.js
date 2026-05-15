let clientesCache = [];
const BASE_URL_CLIENTES = "../controllers/clientecontroller.php";

$(document).ready(function () {
  cargarClientes();
});

$(document).on("keyup", "#buscador_cliente", function () {
  const q = $(this).val().trim().toLowerCase();

  if (q === "") {
    $("#contador_clientes").text(clientesCache.length + " clientes");
    renderTablaClientes(clientesCache);
    return;
  }

  const filtrados = clientesCache.filter(c => {
    return (
      String(c.dni ?? "").toLowerCase().includes(q) ||
      String(c.nombres ?? "").toLowerCase().includes(q) ||
      String(c.direccion_actual ?? "").toLowerCase().includes(q) ||
      String(c.edad ?? "").toLowerCase().includes(q) ||
      String(c.numero_whatsapp ?? "").toLowerCase().includes(q) ||
      String(c.email ?? "").toLowerCase().includes(q) ||
      String(c.estado ?? "").toLowerCase().includes(q)
    );
  });

  $("#contador_clientes").text(filtrados.length + " clientes");
  renderTablaClientes(filtrados);
});

$(document).on("click", "#btnLimpiarBusqueda", function () {
  $("#buscador_cliente").val("");
  $("#contador_clientes").text(clientesCache.length + " clientes");
  renderTablaClientes(clientesCache);
});

$(document).on("click", "#btnConfirmarEliminar", function () {
  const id = $("#id_cliente_eliminar").val();

  $.post(BASE_URL_CLIENTES + "?accion=eliminar", { id: id }, function (resp) {
    resp = String(resp).trim();

    if (resp === "ok") {
      $("#modalEliminar").modal("hide");

      Swal.fire({
        icon: "success",
        title: "Eliminado",
        text: "Cliente eliminado correctamente",
        timer: 1800,
        showConfirmButton: false
      });

      cargarClientes();
      return;
    }

    if (resp === "relacion") {
      Swal.fire({
        icon: "warning",
        title: "No se puede eliminar",
        text: "Este cliente tiene ventas o servicios técnicos relacionados."
      });
      return;
    }

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "No se pudo eliminar el cliente."
    });
  }).fail(function (xhr) {
    console.log(xhr.responseText);

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "Falló la petición al eliminar."
    });
  });
});

$(document).on("click", "#btnGuardarEdicion", function () {
  const datos = {
    id: $("#id_cliente_editar").val(),
    dni: $("#dni_editar").val(),
    nombres: $("#nombres_editar").val(),
    direccion_actual: $("#direccion_editar").val(),
    edad: $("#edad_editar").val(),
    numero_whatsapp: $("#whatsapp_editar").val(),
    email: $("#email_editar").val(),
    estado: $("#estado_editar").val()
  };

  $.post(BASE_URL_CLIENTES + "?accion=editar", datos, function (resp) {
    resp = String(resp).trim();

    if (resp === "ok") {
      $("#modalEditar").modal("hide");

      Swal.fire({
        icon: "success",
        title: "Actualizado",
        text: "Cliente actualizado correctamente",
        timer: 1800,
        showConfirmButton: false
      });

      cargarClientes();
      return;
    }

    if (resp === "campos") {
      Swal.fire({
        icon: "warning",
        title: "Campos incompletos",
        text: "El DNI y los nombres son obligatorios."
      });
      return;
    }

    if (resp === "dni") {
      Swal.fire({
        icon: "warning",
        title: "DNI duplicado",
        text: "Ya existe otro cliente con ese DNI."
      });
      return;
    }

    if (resp === "correo") {
      Swal.fire({
        icon: "warning",
        title: "Correo duplicado",
        text: "Ya existe otro cliente con ese correo."
      });
      return;
    }

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "No se pudo actualizar el cliente."
    });
  }).fail(function (xhr) {
    console.log(xhr.responseText);

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "Falló la petición al editar."
    });
  });
});

function cargarClientes() {
  $.get(BASE_URL_CLIENTES + "?accion=listar", function (data) {
    if (typeof data === "string") {
      try {
        data = JSON.parse(data);
      } catch (e) {
        console.log(data);
        data = [];
      }
    }

    clientesCache = Array.isArray(data) ? data : [];

    $("#contador_clientes").text(clientesCache.length + " clientes");
    renderTablaClientes(clientesCache);
  }).fail(function (xhr) {
    console.log(xhr.responseText);

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "No se pudieron cargar los clientes."
    });
  });
}

function renderTablaClientes(data) {
  let html = "";

  if (!data || data.length === 0) {
    $("#tabla_clientes").html(`
      <tr>
        <td colspan="9" class="text-center text-danger">Sin clientes registrados</td>
      </tr>
    `);
    return;
  }

  data.forEach((c, i) => {
    const estado = String(c.estado ?? "ACTIVO");

    const badge = estado === "ACTIVO"
      ? `<span class="label label-success">ACTIVO</span>`
      : `<span class="label label-danger">BLOQUEADO</span>`;

    html += `
      <tr>
        <td>${i + 1}</td>
        <td><b>${escapeHtml(c.dni ?? "")}</b></td>
        <td>${escapeHtml(c.nombres ?? "")}</td>
        <td>${escapeHtml(c.direccion_actual ?? "-")}</td>
        <td>${escapeHtml(c.edad ?? "-")}</td>
        <td>${escapeHtml(c.numero_whatsapp ?? "-")}</td>
        <td>${escapeHtml(c.email ?? "-")}</td>
        <td>${badge}</td>
        <td>
          <button class="btn btn-xs bg-light-blue-active"
                  onclick="abrirEditarCliente(${parseInt(c.id_cliente)})"
                  title="Editar">
            <i class="fa fa-fw fa-edit"></i>
          </button>

          <button class="btn btn-xs bg-red-active"
                  onclick="abrirEliminarCliente(${parseInt(c.id_cliente)})"
                  title="Eliminar">
            <i class="fa fa-fw fa-trash"></i>
          </button>

          <button class="btn btn-xs btn-warning"
                  onclick="toggleEstadoCliente(${parseInt(c.id_cliente)})"
                  title="Cambiar estado">
            <i class="fa fa-ban"></i>
          </button>
        </td>
      </tr>
    `;
  });

  $("#tabla_clientes").html(html);
}

function abrirEditarCliente(id) {
  $.get(BASE_URL_CLIENTES + "?accion=consultar&id=" + id, function (data) {
    if (typeof data === "string") {
      try {
        data = JSON.parse(data);
      } catch (e) {
        console.log(data);
        data = [];
      }
    }

    const c = data && data.length ? data[0] : null;

    if (!c) {
      Swal.fire({
        icon: "error",
        title: "Error",
        text: "No se encontró el cliente."
      });
      return;
    }

    $("#id_cliente_editar").val(c.id_cliente);
    $("#dni_editar").val(c.dni ?? "");
    $("#nombres_editar").val(c.nombres ?? "");
    $("#direccion_editar").val(c.direccion_actual ?? "");
    $("#edad_editar").val(c.edad ?? "");
    $("#whatsapp_editar").val(c.numero_whatsapp ?? "");
    $("#email_editar").val(c.email ?? "");
    $("#estado_editar").val(c.estado ?? "ACTIVO");

    $("#modalEditar").modal("show");
  }).fail(function (xhr) {
    console.log(xhr.responseText);

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "Falló la petición al consultar."
    });
  });
}

function abrirEliminarCliente(id) {
  $("#id_cliente_eliminar").val(id);
  $("#modalEliminar").modal("show");
}

function toggleEstadoCliente(id) {
  const cliente = clientesCache.find(c => parseInt(c.id_cliente) === parseInt(id));

  if (!cliente) return;

  const nuevoEstado = cliente.estado === "ACTIVO" ? "BLOQUEADO" : "ACTIVO";

  $.post(BASE_URL_CLIENTES + "?accion=cambiar_estado", {
    id: id,
    estado: nuevoEstado
  }, function (resp) {
    resp = String(resp).trim();

    if (resp === "ok") {
      Swal.fire({
        icon: "success",
        title: "Estado actualizado",
        text: "El estado del cliente fue modificado.",
        timer: 1500,
        showConfirmButton: false
      });

      cargarClientes();
      return;
    }

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "No se pudo cambiar el estado."
    });
  }).fail(function (xhr) {
    console.log(xhr.responseText);

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "Falló la petición al cambiar estado."
    });
  });
}

function escapeHtml(text) {
  return String(text ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}