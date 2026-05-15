let productosCache = [];

const BASE_URL_PRODUCTOS = "../controllers/ProductoController.php";
const BASE_UPLOADS_PRODUCTOS = "../../uploads/productos/";

$(document).ready(function () {
  cargarProductos();
});

$(document).on("keyup", "#buscador_producto", function () {
  const q = $(this).val().trim().toLowerCase();

  if (q === "") {
    $("#contador_productos").text(productosCache.length + " productos");
    renderTablaProductos(productosCache);
    return;
  }

  const filtrados = productosCache.filter(p => {
    return (
      String(p.nombre_producto ?? "").toLowerCase().includes(q) ||
      String(p.nombre_categoria ?? "").toLowerCase().includes(q) ||
      String(p.nombre_proveedor ?? "").toLowerCase().includes(q) ||
      String(p.marca ?? "").toLowerCase().includes(q) ||
      String(p.modelo ?? "").toLowerCase().includes(q) ||
      String(p.color ?? "").toLowerCase().includes(q) ||
      String(p.almacenamiento ?? "").toLowerCase().includes(q) ||
      String(p.ram ?? "").toLowerCase().includes(q) ||
      String(p.imei ?? "").toLowerCase().includes(q) ||
      String(p.stock ?? "").toLowerCase().includes(q) ||
      String(p.estado ?? "").toLowerCase().includes(q)
    );
  });

  $("#contador_productos").text(filtrados.length + " productos");
  renderTablaProductos(filtrados);
});

$(document).on("click", "#btnLimpiarBusquedaProducto", function () {
  $("#buscador_producto").val("");
  $("#contador_productos").text(productosCache.length + " productos");
  renderTablaProductos(productosCache);
});

$(document).on("click", "#btnConfirmarEliminarProducto", function () {
  const id = $("#id_producto_eliminar").val();

  $.post(BASE_URL_PRODUCTOS + "?accion=eliminar", { id: id }, function (resp) {
    resp = String(resp).trim();

    if (resp === "ok") {
      $("#modalEliminarProducto").modal("hide");

      Swal.fire({
        icon: "success",
        title: "Eliminado",
        text: "Producto eliminado correctamente",
        timer: 1800,
        showConfirmButton: false
      });

      cargarProductos();
      return;
    }

    if (resp.includes("relacion")) {
      Swal.fire({
        icon: "warning",
        title: "No se puede eliminar",
        text: "Este producto tiene ventas o servicios relacionados."
      });
      return;
    }

    Swal.fire({
      icon: "error",
      title: "Error",
      text: resp.replace("error|", "") || "No se pudo eliminar el producto."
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

$(document).on("change", "#imagen_editar", function () {
  const file = this.files[0];

  if (!file) {
    $("#preview_nueva_imagen").hide().attr("src", "");
    return;
  }

  const reader = new FileReader();

  reader.onload = function (e) {
    $("#preview_nueva_imagen").attr("src", e.target.result).show();
  };

  reader.readAsDataURL(file);
});

$(document).on("click", "#btnGuardarEdicionProducto", function () {
  const formData = new FormData();

  formData.append("id_producto", $("#id_producto_editar").val());
  formData.append("id_categoria", $("#id_categoria_editar").val());
  formData.append("id_proveedor", $("#id_proveedor_editar").val());
  formData.append("nombre_producto", $("#nombre_producto_editar").val());
  formData.append("marca", $("#marca_editar").val());
  formData.append("modelo", $("#modelo_editar").val());
  formData.append("color", $("#color_editar").val());
  formData.append("almacenamiento", $("#almacenamiento_editar").val());
  formData.append("ram", $("#ram_editar").val());
  formData.append("imei", $("#imei_editar").val());
  formData.append("precio_compra", $("#precio_compra_editar").val());
  formData.append("precio_venta", $("#precio_venta_editar").val());
  formData.append("stock", $("#stock_editar").val());
  formData.append("estado", $("#estado_editar").val());
  formData.append("imagen_actual", $("#imagen_actual_editar").val());

  const nuevaImagen = $("#imagen_editar")[0].files[0];

  if (nuevaImagen) {
    formData.append("imagen", nuevaImagen);
  }

  $.ajax({
    url: BASE_URL_PRODUCTOS + "?accion=editar",
    type: "POST",
    data: formData,
    processData: false,
    contentType: false,
    success: function (resp) {
      resp = String(resp).trim();

      if (resp === "ok") {
        $("#modalEditarProducto").modal("hide");

        Swal.fire({
          icon: "success",
          title: "Actualizado",
          text: "Producto actualizado correctamente",
          timer: 1800,
          showConfirmButton: false
        });

        cargarProductos();
        return;
      }

      Swal.fire({
        icon: "error",
        title: "Error",
        text: resp.replace("error|", "") || "No se pudo actualizar el producto."
      });
    },
    error: function (xhr) {
      console.log(xhr.responseText);

      Swal.fire({
        icon: "error",
        title: "Error",
        text: "Falló la petición al editar."
      });
    }
  });
});

function cargarProductos() {
  $.get(BASE_URL_PRODUCTOS + "?accion=listar", function (data) {
    if (typeof data === "string") {
      try {
        data = JSON.parse(data);
      } catch (e) {
        console.log(data);
        data = [];
      }
    }

    productosCache = Array.isArray(data) ? data : [];

    $("#contador_productos").text(productosCache.length + " productos");
    renderTablaProductos(productosCache);
  }).fail(function (xhr) {
    console.log(xhr.responseText);

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "No se pudieron cargar los productos."
    });
  });
}

function renderTablaProductos(data) {
  let html = "";

  if (!data || data.length === 0) {
    $("#tabla_productos").html(`
      <tr>
        <td colspan="13" class="text-center text-danger">
          Sin productos registrados
        </td>
      </tr>
    `);
    return;
  }

  data.forEach((p, i) => {
    let badge = `<span class="label label-success">DISPONIBLE</span>`;

    if (p.estado === "AGOTADO") {
      badge = `<span class="label label-warning">AGOTADO</span>`;
    }

    if (p.estado === "INACTIVO") {
      badge = `<span class="label label-danger">INACTIVO</span>`;
    }

    const img = p.imagen
      ? BASE_UPLOADS_PRODUCTOS + p.imagen
      : "https://via.placeholder.com/80x50?text=No+Img";

    html += `
      <tr>
        <td>${i + 1}</td>

        <td class="text-center">
          <img src="${escapeHtml(img)}"
               onclick="mostrarImagenProducto('${escapeAttr(img)}')"
               style="width:80px;height:50px;object-fit:cover;border-radius:6px;border:1px solid #ddd;cursor:pointer;">
        </td>

        <td>
          <b>${escapeHtml(p.nombre_producto ?? "")}</b><br>
          <small>ID: ${escapeHtml(p.id_producto ?? "")}</small>
        </td>

        <td>${escapeHtml(p.nombre_categoria ?? "-")}</td>
        <td>${escapeHtml(p.nombre_proveedor ?? "Sin proveedor")}</td>

        <td>
          ${escapeHtml(p.marca ?? "-")} / ${escapeHtml(p.modelo ?? "-")}
        </td>

        <td>${escapeHtml(p.color ?? "-")}</td>

        <td>
          <small>
            <b>Alm.:</b> ${escapeHtml(p.almacenamiento ?? "-")}<br>
            <b>RAM:</b> ${escapeHtml(p.ram ?? "-")}
          </small>
        </td>

        <td>${escapeHtml(p.imei ?? "-")}</td>

        <td>
          <span class="label label-info">${escapeHtml(p.stock ?? "0")}</span>
        </td>

        <td>
          <small>
            <b>Compra:</b> S/ ${escapeHtml(p.precio_compra ?? "0.00")}<br>
            <b>Venta:</b> S/ ${escapeHtml(p.precio_venta ?? "0.00")}
          </small>
        </td>

        <td>${badge}</td>

        <td>
          <button class="btn btn-xs bg-light-blue-active"
                  onclick="abrirEditarProducto(${parseInt(p.id_producto)})"
                  title="Editar">
            <i class="fa fa-fw fa-edit"></i>
          </button>

          <button class="btn btn-xs bg-red-active"
                  onclick="abrirEliminarProducto(${parseInt(p.id_producto)})"
                  title="Eliminar">
            <i class="fa fa-fw fa-trash"></i>
          </button>

          <button class="btn btn-xs btn-warning"
                  onclick="toggleEstadoProducto(${parseInt(p.id_producto)})"
                  title="Cambiar estado">
            <i class="fa fa-ban"></i>
          </button>
        </td>
      </tr>
    `;
  });

  $("#tabla_productos").html(html);
}

function abrirEliminarProducto(id) {
  $("#id_producto_eliminar").val(id);
  $("#modalEliminarProducto").modal("show");
}

function abrirEditarProducto(id) {
  $.get(BASE_URL_PRODUCTOS + "?accion=consultar&id=" + id, function (data) {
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
        text: "No se encontró el producto."
      });
      return;
    }

    $("#id_producto_editar").val(p.id_producto);
    $("#id_categoria_editar").val(p.id_categoria ?? "");
    $("#id_proveedor_editar").val(p.id_proveedor ?? "");
    $("#nombre_producto_editar").val(p.nombre_producto ?? "");
    $("#marca_editar").val(p.marca ?? "");
    $("#modelo_editar").val(p.modelo ?? "");
    $("#color_editar").val(p.color ?? "");
    $("#almacenamiento_editar").val(p.almacenamiento ?? "");
    $("#ram_editar").val(p.ram ?? "");
    $("#imei_editar").val(p.imei ?? "");
    $("#precio_compra_editar").val(p.precio_compra ?? "");
    $("#precio_venta_editar").val(p.precio_venta ?? "");
    $("#stock_editar").val(p.stock ?? "");
    $("#estado_editar").val(p.estado ?? "DISPONIBLE");
    $("#imagen_actual_editar").val(p.imagen ?? "");

    $("#imagen_editar").val("");
    $("#preview_nueva_imagen").hide().attr("src", "");

    const rutaActual = p.imagen
      ? BASE_UPLOADS_PRODUCTOS + p.imagen
      : "https://via.placeholder.com/300x180?text=Sin+Imagen";

    $("#preview_imagen_actual").attr("src", rutaActual);

    $("#modalEditarProducto").modal("show");
  }).fail(function (xhr) {
    console.log(xhr.responseText);

    Swal.fire({
      icon: "error",
      title: "Error",
      text: "Falló la petición al consultar."
    });
  });
}

function toggleEstadoProducto(id) {
  const p = productosCache.find(x => parseInt(x.id_producto) === parseInt(id));

  if (!p) return;

  let nuevoEstado = "DISPONIBLE";

  if (p.estado === "DISPONIBLE") {
    nuevoEstado = "AGOTADO";
  } else if (p.estado === "AGOTADO") {
    nuevoEstado = "INACTIVO";
  } else {
    nuevoEstado = "DISPONIBLE";
  }

  $.post(BASE_URL_PRODUCTOS + "?accion=cambiar_estado", {
    id: id,
    estado: nuevoEstado
  }, function (resp) {
    resp = String(resp).trim();

    if (resp === "ok") {
      Swal.fire({
        icon: "success",
        title: "Estado actualizado",
        text: "Estado del producto modificado.",
        timer: 1500,
        showConfirmButton: false
      });

      cargarProductos();
      return;
    }

    Swal.fire({
      icon: "error",
      title: "Error",
      text: resp.replace("error|", "") || "No se pudo cambiar el estado."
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

function mostrarImagenProducto(ruta) {
  $("#imagenDocumento").attr("src", ruta);
  $("#modalImagen").modal("show");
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