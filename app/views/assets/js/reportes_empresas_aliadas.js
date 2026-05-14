let empresasCache = [];

const BASE_URL_EMPRESAS = "../controllers/EmpresasAliadasController.php";
const BASE_UPLOADS_EMPRESAS = "../../uploads/empresas_aliadas/";

$(document).ready(function () {
  cargarEmpresasAliadas();
});

function cargarEmpresasAliadas() {
  $.get(BASE_URL_EMPRESAS + "?accion=listar", function (data) {
    if (typeof data === "string") {
      try {
        data = JSON.parse(data);
      } catch (e) {
        data = [];
      }
    }

    empresasCache = Array.isArray(data) ? data : [];

    $("#contador_empresas").text(empresasCache.length + " empresas");
    renderTablaEmpresas(empresasCache);
  }).fail(function (xhr) {
    console.log(xhr.responseText);

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "No se pudieron cargar las empresas aliadas"
    });
  });
}

function renderTablaEmpresas(data) {
  let html = "";

  if (!data || data.length === 0) {
    $("#tabla_empresas_aliadas").html(`
      <tr>
        <td colspan="9" class="text-center text-danger">Sin registros</td>
      </tr>
    `);
    return;
  }

  data.forEach((e, i) => {
    const logo = e.logo
      ? `${BASE_UPLOADS_EMPRESAS}${e.logo}`
      : "https://via.placeholder.com/80x50?text=Logo";

    const imagenLocal = e.imagen_local
      ? `${BASE_UPLOADS_EMPRESAS}${e.imagen_local}`
      : "https://via.placeholder.com/80x50?text=Local";

    const badgeEstado = e.estado === "ACTIVO"
      ? `<span class="label label-success">ACTIVO</span>`
      : `<span class="label label-danger">INACTIVO</span>`;

    html += `
      <tr>
        <td>${i + 1}</td>

        <td class="text-center">
          <img src="${escapeHtml(logo)}"
               onclick="mostrarImagenEmpresa('${escapeAttr(logo)}')"
               style="width:80px;height:50px;object-fit:contain;border-radius:6px;border:1px solid #ddd;cursor:pointer;background:#fff;">
        </td>

        <td>
          <b>${escapeHtml(e.nombre_empresa ?? "")}</b><br>
          <small>ID: ${escapeHtml(e.id_empresa ?? "")}</small><br>
          <small>${escapeHtml(e.descripcion ?? "")}</small>
        </td>

        <td>
          <span class="label label-primary">${escapeHtml(e.tipo_empresa ?? "OTRO")}</span>
        </td>

        <td>
          <small>
            <b>RUC:</b> ${escapeHtml(e.ruc || "-")}<br>
            <b>Tel:</b> ${escapeHtml(e.telefono || "-")}<br>
            <b>Email:</b> ${escapeHtml(e.email || "-")}
          </small>
        </td>

        <td>
          <small>
            <b>Ciudad:</b> ${escapeHtml(e.ciudad || "-")}<br>
            <b>Dirección:</b> ${escapeHtml(e.direccion || "-")}<br>
            ${
              e.google_maps
                ? `<a href="${escapeHtml(e.google_maps)}" target="_blank">Ver mapa</a>`
                : `<span class="text-muted">Sin mapa</span>`
            }
          </small>
        </td>

        <td class="text-center">
          <img src="${escapeHtml(imagenLocal)}"
               onclick="mostrarImagenEmpresa('${escapeAttr(imagenLocal)}')"
               style="width:80px;height:50px;object-fit:cover;border-radius:6px;border:1px solid #ddd;cursor:pointer;">
        </td>

        <td>${badgeEstado}</td>

        <td>
          <button class="btn btn-xs bg-light-blue-active" onclick="abrirEditarEmpresa(${parseInt(e.id_empresa)})" title="Editar">
            <i class="fa fa-fw fa-edit"></i>
          </button>

          <button class="btn btn-xs bg-red-active" onclick="abrirEliminarEmpresa(${parseInt(e.id_empresa)})" title="Eliminar">
            <i class="fa fa-fw fa-trash"></i>
          </button>

          <button class="btn btn-xs btn-warning" onclick="toggleEstadoEmpresa(${parseInt(e.id_empresa)})" title="Cambiar estado">
            <i class="fa fa-ban"></i>
          </button>
        </td>
      </tr>
    `;
  });

  $("#tabla_empresas_aliadas").html(html);
}

$(document).on("keyup", "#buscador_empresa", function () {
  const q = $(this).val().trim().toLowerCase();

  if (q === "") {
    $("#contador_empresas").text(empresasCache.length + " empresas");
    renderTablaEmpresas(empresasCache);
    return;
  }

  const filtrados = empresasCache.filter(e => {
    const texto = [
      e.nombre_empresa,
      e.tipo_empresa,
      e.ruc,
      e.telefono,
      e.email,
      e.direccion,
      e.ciudad,
      e.estado,
      e.descripcion
    ].join(" ").toLowerCase();

    return texto.includes(q);
  });

  $("#contador_empresas").text(filtrados.length + " empresas");
  renderTablaEmpresas(filtrados);
});

$(document).on("click", "#btnLimpiarBusquedaEmpresa", function () {
  $("#buscador_empresa").val("");
  $("#contador_empresas").text(empresasCache.length + " empresas");
  renderTablaEmpresas(empresasCache);
});

function abrirEditarEmpresa(id) {
  $.get(BASE_URL_EMPRESAS + "?accion=consultar&id=" + id, function (data) {
    if (typeof data === "string") {
      try {
        data = JSON.parse(data);
      } catch (e) {
        data = [];
      }
    }

    const empresa = data && data.length ? data[0] : null;

    if (!empresa) {
      Swal.fire({
        icon: "error",
        title: "Error",
        text: "No se encontró la empresa aliada"
      });
      return;
    }

    $("#id_empresa_editar").val(empresa.id_empresa);
    $("#nombre_empresa_editar").val(empresa.nombre_empresa || "");
    $("#tipo_empresa_editar").val(empresa.tipo_empresa || "OTRO");
    $("#ruc_editar").val(empresa.ruc || "");
    $("#telefono_editar").val(empresa.telefono || "");
    $("#email_editar").val(empresa.email || "");
    $("#direccion_editar").val(empresa.direccion || "");
    $("#ciudad_editar").val(empresa.ciudad || "");
    $("#google_maps_editar").val(empresa.google_maps || "");
    $("#descripcion_editar").val(empresa.descripcion || "");
    $("#estado_editar").val(empresa.estado || "ACTIVO");

    $("#logo_actual_editar").val(empresa.logo || "");
    $("#imagen_local_actual_editar").val(empresa.imagen_local || "");

    const logo = empresa.logo
      ? `${BASE_UPLOADS_EMPRESAS}${empresa.logo}`
      : "https://via.placeholder.com/300x160?text=Sin+Logo";

    const imagenLocal = empresa.imagen_local
      ? `${BASE_UPLOADS_EMPRESAS}${empresa.imagen_local}`
      : "https://via.placeholder.com/300x160?text=Sin+Imagen";

    $("#preview_logo_actual").attr("src", logo);
    $("#preview_imagen_local_actual").attr("src", imagenLocal);

    $("#logo_editar").val("");
    $("#imagen_local_editar").val("");

    $("#modalEditarEmpresa").modal("show");
  }).fail(function (xhr) {
    console.log(xhr.responseText);

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "Falló la petición al consultar"
    });
  });
}

$(document).on("click", "#btnGuardarEdicionEmpresa", function () {
  const formData = new FormData();

  formData.append("id_empresa", $("#id_empresa_editar").val());
  formData.append("nombre_empresa", $("#nombre_empresa_editar").val());
  formData.append("tipo_empresa", $("#tipo_empresa_editar").val());
  formData.append("ruc", $("#ruc_editar").val());
  formData.append("telefono", $("#telefono_editar").val());
  formData.append("email", $("#email_editar").val());
  formData.append("direccion", $("#direccion_editar").val());
  formData.append("ciudad", $("#ciudad_editar").val());
  formData.append("google_maps", $("#google_maps_editar").val());
  formData.append("descripcion", $("#descripcion_editar").val());
  formData.append("estado", $("#estado_editar").val());

  formData.append("logo_actual", $("#logo_actual_editar").val());
  formData.append("imagen_local_actual", $("#imagen_local_actual_editar").val());

  const nuevoLogo = $("#logo_editar")[0].files[0];
  const nuevaImagenLocal = $("#imagen_local_editar")[0].files[0];

  if (nuevoLogo) {
    formData.append("logo", nuevoLogo);
  }

  if (nuevaImagenLocal) {
    formData.append("imagen_local", nuevaImagenLocal);
  }

  $.ajax({
    url: BASE_URL_EMPRESAS + "?accion=editar",
    type: "POST",
    data: formData,
    processData: false,
    contentType: false,
    success: function (resp) {
      if (resp.trim() === "ok") {
        $("#modalEditarEmpresa").modal("hide");

        Swal.fire({
          icon: "success",
          title: "Actualizado",
          text: "Empresa aliada actualizada correctamente",
          timer: 1800,
          showConfirmButton: false
        });

        cargarEmpresasAliadas();
      } else {
        Swal.fire({
          icon: "error",
          title: "Error",
          text: resp.replace("error|", "") || "No se pudo actualizar"
        });
      }
    },
    error: function (xhr) {
      console.log(xhr.responseText);

      Swal.fire({
        icon: "error",
        title: "Error",
        text: "Falló la petición al editar"
      });
    }
  });
});

function abrirEliminarEmpresa(id) {
  $("#id_empresa_eliminar").val(id);
  $("#modalEliminarEmpresa").modal("show");
}

$(document).on("click", "#btnConfirmarEliminarEmpresa", function () {
  const id = $("#id_empresa_eliminar").val();

  $.post(BASE_URL_EMPRESAS + "?accion=eliminar", { id }, function (resp) {
    if (resp.trim() === "ok") {
      $("#modalEliminarEmpresa").modal("hide");

      Swal.fire({
        icon: "success",
        title: "Eliminado",
        text: "Empresa aliada eliminada correctamente",
        timer: 1800,
        showConfirmButton: false
      });

      cargarEmpresasAliadas();
    } else {
      Swal.fire({
        icon: "error",
        title: "Error",
        text: resp.replace("error|", "") || "No se pudo eliminar"
      });
    }
  }).fail(function (xhr) {
    console.log(xhr.responseText);

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "Falló la petición al eliminar"
    });
  });
});

function toggleEstadoEmpresa(id) {
  const empresa = empresasCache.find(e => parseInt(e.id_empresa) === parseInt(id));

  if (!empresa) return;

  const nuevoEstado = empresa.estado === "ACTIVO" ? "INACTIVO" : "ACTIVO";

  $.post(BASE_URL_EMPRESAS + "?accion=cambiar_estado", {
    id: id,
    estado: nuevoEstado
  }, function (resp) {
    if (resp.trim() === "ok") {
      Swal.fire({
        icon: "success",
        title: "Estado actualizado",
        text: "Estado de la empresa modificado",
        timer: 1500,
        showConfirmButton: false
      });

      cargarEmpresasAliadas();
    } else {
      Swal.fire({
        icon: "error",
        title: "Error",
        text: resp.replace("error|", "") || "No se pudo cambiar el estado"
      });
    }
  }).fail(function (xhr) {
    console.log(xhr.responseText);

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "Falló la petición al cambiar estado"
    });
  });
}

function mostrarImagenEmpresa(ruta) {
  $("#imagenEmpresaPreview").attr("src", ruta);
  $("#modalImagenEmpresa").modal("show");
}

function escapeHtml(text) {
  return String(text ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}

function escapeAttr(text) {
  return String(text ?? "")
    .replace(/\\/g, "\\\\")
    .replace(/'/g, "\\'")
    .replace(/"/g, "&quot;");
}