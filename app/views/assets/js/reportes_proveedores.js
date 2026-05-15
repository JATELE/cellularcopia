let proveedoresCache = [];
const BASE_URL_PROVEEDORES = "../controllers/ProveedorController.php";

$(document).ready(function () {
  cargarProveedores();
});

$(document).on("keyup", "#buscador_proveedor", function () {
  const q = $(this).val().trim().toLowerCase();

  if (q === "") {
    $("#contador_proveedores").text(proveedoresCache.length + " proveedores");
    renderTablaProveedores(proveedoresCache);
    return;
  }

  const filtrados = proveedoresCache.filter(p => {
    return (
      String(p.nombre_proveedor ?? "").toLowerCase().includes(q) ||
      String(p.ruc ?? "").toLowerCase().includes(q) ||
      String(p.telefono ?? "").toLowerCase().includes(q) ||
      String(p.email ?? "").toLowerCase().includes(q) ||
      String(p.ciudad ?? "").toLowerCase().includes(q) ||
      String(p.direccion ?? "").toLowerCase().includes(q) ||
      String(p.estado ?? "").toLowerCase().includes(q)
    );
  });

  $("#contador_proveedores").text(filtrados.length + " proveedores");
  renderTablaProveedores(filtrados);
});

$(document).on("click", "#btnLimpiarBusquedaProveedor", function () {
  $("#buscador_proveedor").val("");
  $("#contador_proveedores").text(proveedoresCache.length + " proveedores");
  renderTablaProveedores(proveedoresCache);
});

$(document).on("click", "#btnConfirmarEliminarProveedor", function () {
  const id = $("#id_proveedor_eliminar").val();

  $.post(BASE_URL_PROVEEDORES + "?accion=eliminar", { id: id }, function (resp) {
    resp = String(resp).trim();

    if (resp === "ok") {
      $("#modalEliminarProveedor").modal("hide");

      Swal.fire({
        icon: "success",
        title: "Eliminado",
        text: "Proveedor eliminado correctamente",
        timer: 1800,
        showConfirmButton: false
      });

      cargarProveedores();
      return;
    }

    if (resp === "relacion") {
      Swal.fire({
        icon: "warning",
        title: "No se puede eliminar",
        text: "Este proveedor tiene productos relacionados."
      });
      return;
    }

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "No se pudo eliminar el proveedor."
    });
  });
});

$(document).on("click", "#btnGuardarEdicionProveedor", function () {
  const datos = {
    id_proveedor: $("#id_proveedor_editar").val(),
    nombre_proveedor: $("#nombre_proveedor_editar").val(),
    ruc: $("#ruc_editar").val(),
    telefono: $("#telefono_editar").val(),
    email: $("#email_editar").val(),
    direccion: $("#direccion_editar").val(),
    ciudad: $("#ciudad_editar").val(),
    estado: $("#estado_editar").val()
  };

  $.post(BASE_URL_PROVEEDORES + "?accion=editar", datos, function (resp) {
    resp = String(resp).trim();

    if (resp === "ok") {
      $("#modalEditarProveedor").modal("hide");

      Swal.fire({
        icon: "success",
        title: "Actualizado",
        text: "Proveedor actualizado correctamente",
        timer: 1800,
        showConfirmButton: false
      });

      cargarProveedores();
      return;
    }

    if (resp === "campos") {
      Swal.fire({
        icon: "warning",
        title: "Campos incompletos",
        text: "El nombre del proveedor es obligatorio."
      });
      return;
    }

    if (resp === "ruc") {
      Swal.fire({
        icon: "warning",
        title: "RUC duplicado",
        text: "Ya existe otro proveedor con ese RUC."
      });
      return;
    }

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "No se pudo actualizar el proveedor."
    });
  });
});

function cargarProveedores() {
  $.get(BASE_URL_PROVEEDORES + "?accion=listar", function (data) {
    if (typeof data === "string") {
      try {
        data = JSON.parse(data);
      } catch (e) {
        console.log(data);
        data = [];
      }
    }

    proveedoresCache = Array.isArray(data) ? data : [];
    $("#contador_proveedores").text(proveedoresCache.length + " proveedores");
    renderTablaProveedores(proveedoresCache);
  }).fail(function (xhr) {
    console.log(xhr.responseText);

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "No se pudieron cargar los proveedores."
    });
  });
}

function renderTablaProveedores(data) {
  let html = "";

  if (!data || data.length === 0) {
    $("#tabla_proveedores").html(`
      <tr>
        <td colspan="10" class="text-center text-danger">
          Sin proveedores registrados
        </td>
      </tr>
    `);
    return;
  }

  data.forEach((p, i) => {
    const estado = String(p.estado ?? "ACTIVO").toUpperCase();

    const badge = estado === "ACTIVO"
      ? `<span class="label label-success">ACTIVO</span>`
      : `<span class="label label-danger">INACTIVO</span>`;

    html += `
      <tr>
        <td>${i + 1}</td>
        <td><b>${escapeHtml(p.nombre_proveedor ?? "")}</b></td>
        <td>${escapeHtml(p.ruc ?? "-")}</td>
        <td>${escapeHtml(p.telefono ?? "-")}</td>
        <td>${escapeHtml(p.email ?? "-")}</td>
        <td>${escapeHtml(p.ciudad ?? "-")}</td>
        <td>${escapeHtml(p.direccion ?? "-")}</td>
        <td>${badge}</td>
        <td>${escapeHtml(p.created_at ?? "-")}</td>
        <td>
          <button class="btn btn-xs bg-light-blue-active"
                  onclick="abrirEditarProveedor(${parseInt(p.id_proveedor)})"
                  title="Editar">
            <i class="fa fa-fw fa-edit"></i>
          </button>

          <button class="btn btn-xs bg-red-active"
                  onclick="abrirEliminarProveedor(${parseInt(p.id_proveedor)})"
                  title="Eliminar">
            <i class="fa fa-fw fa-trash"></i>
          </button>

          <button class="btn btn-xs btn-warning"
                  onclick="toggleEstadoProveedor(${parseInt(p.id_proveedor)})"
                  title="Cambiar estado">
            <i class="fa fa-ban"></i>
          </button>
        </td>
      </tr>
    `;
  });

  $("#tabla_proveedores").html(html);
}

function abrirEditarProveedor(id) {
  $.get(BASE_URL_PROVEEDORES + "?accion=consultar&id=" + id, function (data) {
    if (typeof data === "string") {
      try {
        data = JSON.parse(data);
      } catch (e) {
        console.log(data);
        data = [];
      }
    }

    const p = data && data.length ? data[0] : null;

    if (!p) {
      Swal.fire({
        icon: "error",
        title: "Error",
        text: "No se encontró el proveedor."
      });
      return;
    }

    $("#id_proveedor_editar").val(p.id_proveedor);
    $("#nombre_proveedor_editar").val(p.nombre_proveedor ?? "");
    $("#ruc_editar").val(p.ruc ?? "");
    $("#telefono_editar").val(p.telefono ?? "");
    $("#email_editar").val(p.email ?? "");
    $("#direccion_editar").val(p.direccion ?? "");
    $("#ciudad_editar").val(p.ciudad ?? "");
    $("#estado_editar").val(p.estado ?? "ACTIVO");

    $("#modalEditarProveedor").modal("show");
  });
}

function abrirEliminarProveedor(id) {
  $("#id_proveedor_eliminar").val(id);
  $("#modalEliminarProveedor").modal("show");
}

function toggleEstadoProveedor(id) {
  const proveedor = proveedoresCache.find(p => parseInt(p.id_proveedor) === parseInt(id));

  if (!proveedor) return;

  const nuevoEstado = proveedor.estado === "ACTIVO" ? "INACTIVO" : "ACTIVO";

  $.post(BASE_URL_PROVEEDORES + "?accion=cambiar_estado", {
    id: id,
    estado: nuevoEstado
  }, function (resp) {
    resp = String(resp).trim();

    if (resp === "ok") {
      Swal.fire({
        icon: "success",
        title: "Estado actualizado",
        text: "El estado del proveedor fue modificado.",
        timer: 1500,
        showConfirmButton: false
      });

      cargarProveedores();
      return;
    }

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "No se pudo cambiar el estado."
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