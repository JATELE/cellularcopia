let productosCache = [];
const BASE_URL = "../controllers/ProductoController.php";
const BASE_UPLOADS = "../../uploads/productos/";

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
    const nombre = String(p.nombre_producto ?? '').toLowerCase();
    const tienda = String(p.nombre_tienda ?? '').toLowerCase();
    const ciudadTienda = String(p.ciudad_tienda ?? '').toLowerCase();
    const arrendador = String(((p.arrendador_nombres ?? '') + ' ' + (p.arrendador_apellidos ?? '')).trim()).toLowerCase();
    const dniArrendador = String(p.dni_arrendador ?? '').toLowerCase();
    const whatsappArrendador = String(p.whatsapp_arrendador ?? '').toLowerCase();

    const marca = String(p.marca ?? '').toLowerCase();
    const modelo = String(p.modelo ?? '').toLowerCase();
    const placa = String(p.placa ?? '').toLowerCase();
    const estado = String(p.estado ?? '').toLowerCase();
    const color = String(p.color ?? '').toLowerCase();
    const categoria = String(p.categoria ?? '').toLowerCase();
    const pasajeros = String(p.pasajeros ?? '').toLowerCase();
    const transmision = String(p.transmision ?? '').toLowerCase();

    return (
      nombre.includes(q) ||
      tienda.includes(q) ||
      ciudadTienda.includes(q) ||
      arrendador.includes(q) ||
      dniArrendador.includes(q) ||
      whatsappArrendador.includes(q) ||
      marca.includes(q) ||
      modelo.includes(q) ||
      placa.includes(q) ||
      estado.includes(q) ||
      color.includes(q) ||
      categoria.includes(q) ||
      pasajeros.includes(q) ||
      transmision.includes(q)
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

  $.post(BASE_URL + "?accion=eliminar", { id }, function (resp) {
    if (resp.trim() === "ok") {
      $("#modalEliminarProducto").modal("hide");

      Swal.fire({
        icon: "success",
        title: "Eliminado",
        text: "Producto eliminado correctamente",
        timer: 2000,
        showConfirmButton: false
      });

      cargarProductos();
    } else {
      Swal.fire({
        icon: "error",
        title: "Error",
        text: "No se pudo eliminar el producto"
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

$(document).on("change", "#imagen_editar", function () {
  const file = this.files[0];

  if (!file) {
    $("#preview_nueva_imagen").hide().attr("src", "");
    return;
  }

  const reader = new FileReader();

  reader.onload = function (e) {
    $("#preview_nueva_imagen")
      .attr("src", e.target.result)
      .show();
  };

  reader.readAsDataURL(file);
});

$(document).on("click", "#btnGuardarEdicionProducto", function () {
  const formData = new FormData();

  formData.append("id", $("#id_producto_editar").val());
  formData.append("id_tienda", $("#id_tienda_editar").val());
  formData.append("nombre_producto", $("#nombre_producto_editar").val());
  formData.append("modelo", $("#modelo_editar").val());
  formData.append("anio", $("#anio_editar").val());
  formData.append("marca", $("#marca_editar").val());
  formData.append("categoria", $("#categoria_editar").val());
  formData.append("pasajeros", $("#pasajeros_editar").val());
  formData.append("transmision", $("#transmision_editar").val());
  formData.append("color", $("#color_editar").val());
  formData.append("placa", $("#placa_editar").val());
  formData.append("precio_dia", $("#precio_dia_editar").val());
  formData.append("precio_hora", $("#precio_hora_editar").val());
  formData.append("estado", $("#estado_editar").val());
  formData.append("imagen_actual", $("#imagen_actual_editar").val());

  const nuevaImagen = $("#imagen_editar")[0].files[0];

  if (nuevaImagen) {
    formData.append("imagen", nuevaImagen);
  }

  $.ajax({
    url: BASE_URL + "?accion=editar",
    type: "POST",
    data: formData,
    processData: false,
    contentType: false,
    success: function (resp) {
      if (resp.trim() === "ok") {
        $("#modalEditarProducto").modal("hide");

        Swal.fire({
          icon: "success",
          title: "Actualizado",
          text: "Producto actualizado correctamente",
          timer: 2000,
          showConfirmButton: false
        });

        cargarProductos();
      } else {
        console.log(resp);
        Swal.fire({
          icon: "error",
          title: "Error",
          text: "No se pudo actualizar el producto"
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

function cargarProductos() {
  $.get(BASE_URL + "?accion=listar", function (data) {
    if (typeof data === "string") {
      try {
        data = JSON.parse(data);
      } catch (e) {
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
      text: "No se pudieron cargar los productos"
    });
  });
}

function renderTablaProductos(data) {
  let html = "";

  if (!data || data.length === 0) {
    $("#tabla_productos").html(`
      <tr>
        <td colspan="13" class="text-center text-danger">Sin registros</td>
      </tr>
    `);
    return;
  }

  data.forEach((p, i) => {
    const badge = (p.estado === "DISPONIBLE")
      ? `<span class="label label-success">DISPONIBLE</span>`
      : `<span class="label label-danger">NO_DISPONIBLE</span>`;

    const img = (p.imagen)
      ? `${BASE_UPLOADS}${p.imagen}`
      : `https://via.placeholder.com/80x50?text=No+Img`;

    const arrendadorNombre = String(((p.arrendador_nombres ?? '') + ' ' + (p.arrendador_apellidos ?? '')).trim());

    let origenHtml = "";

    if (p.nombre_tienda) {
      origenHtml = `
        <span class="label label-primary">TIENDA</span><br>
        <b>${escapeHtml(p.nombre_tienda)}</b><br>
        <small>${escapeHtml(p.ciudad_tienda ?? '')}</small>
      `;
    } else if (arrendadorNombre !== "") {
      origenHtml = `
        <span class="label label-warning">ARRENDADOR</span><br>
        <b>${escapeHtml(arrendadorNombre)}</b><br>
        <small>DNI: ${escapeHtml(p.dni_arrendador ?? '-')}</small><br>
        <small>WhatsApp: ${escapeHtml(p.whatsapp_arrendador ?? '-')}</small>
      `;
    } else {
      origenHtml = `
        <span class="label label-default">SIN ORIGEN</span><br>
        <small>No asignado</small>
      `;
    }

    html += `
      <tr>
        <td>${i + 1}</td>

        <td class="text-center">
          <img src="${escapeHtml(img)}"
               onclick="mostrarImagenProducto('${escapeAttr(img)}')"
               style="width:80px;height:50px;object-fit:cover;border-radius:6px;border:1px solid #ddd;cursor:pointer;">
        </td>

        <td>
          <b>${escapeHtml(p.nombre_producto ?? '')}</b><br>
          <small>ID: ${escapeHtml(p.id_producto ?? '')}</small>
        </td>

        <td>${origenHtml}</td>

        <td>
          ${escapeHtml(p.marca ?? '')} / ${escapeHtml(p.modelo ?? '')}<br>
          <small>Color: ${escapeHtml(p.color ?? '-')}</small>
        </td>

        <td>${escapeHtml(p.categoria ?? '-')}</td>
        <td>${escapeHtml(p.pasajeros ?? '-')}</td>
        <td>${escapeHtml(p.transmision ?? '-')}</td>
        <td>${escapeHtml(p.anio ?? '')}</td>
        <td><b>${escapeHtml(p.placa ?? '')}</b></td>

        <td>
          <small>
            <b>Día:</b> S/ ${escapeHtml(p.precio_dia ?? '0.00')}<br>
            <b>Hora:</b> S/ ${escapeHtml(p.precio_hora ?? '0.00')}
          </small>
        </td>
        <td>
    <small>
        <b>⭐ ${parseFloat(p.promedio_calificacion || 0).toFixed(1)}</b><br>
        ${parseInt(p.total_calificaciones || 0)} reseñas<br>
        ${parseInt(p.total_reservas || 0)} reservas
    </small>
</td>

        <td>${badge}</td>

        <td>
          <button class="btn btn-xs bg-light-blue-active" onclick="abrirEditarProducto(${parseInt(p.id_producto)})" title="Editar">
            <i class="fa fa-fw fa-edit"></i>
          </button>

          <button class="btn btn-xs bg-red-active" onclick="abrirEliminarProducto(${parseInt(p.id_producto)})" title="Eliminar">
            <i class="fa fa-fw fa-trash"></i>
          </button>

          <button class="btn btn-xs btn-warning" onclick="toggleEstadoProducto(${parseInt(p.id_producto)})" title="Cambiar estado">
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
  $.get(BASE_URL + "?accion=consultar&id=" + id, function (data) {
    if (typeof data === "string") {
      try {
        data = JSON.parse(data);
      } catch (e) {
        data = [];
      }
    }

    const p = data && data.length ? data[0] : null;

    if (!p) {
      Swal.fire({
        icon: "error",
        title: "Error",
        text: "No se encontró el producto"
      });
      return;
    }

    $("#id_producto_editar").val(p.id_producto);
    $("#id_tienda_editar").val(p.id_tienda ?? '');
    $("#nombre_producto_editar").val(p.nombre_producto ?? '');
    $("#modelo_editar").val(p.modelo ?? '');
    $("#anio_editar").val(p.anio ?? '');
    $("#marca_editar").val(p.marca ?? '');
    $("#categoria_editar").val(p.categoria ?? '');
    $("#pasajeros_editar").val(p.pasajeros ?? '');
    $("#transmision_editar").val(p.transmision ?? '');
    $("#color_editar").val(p.color ?? '');
    $("#placa_editar").val(p.placa ?? '');
    $("#precio_dia_editar").val(p.precio_dia ?? '');
    $("#precio_hora_editar").val(p.precio_hora ?? '');
    $("#estado_editar").val(p.estado ?? 'DISPONIBLE');
    $("#imagen_actual_editar").val(p.imagen ?? "");
    $("#imagen_editar").val("");
    $("#preview_nueva_imagen").hide().attr("src", "");

    const rutaActual = (p.imagen)
      ? `${BASE_UPLOADS}${p.imagen}`
      : `https://via.placeholder.com/300x180?text=Sin+Imagen`;

    $("#preview_imagen_actual").attr("src", rutaActual);

    $("#modalEditarProducto").modal("show");
  }).fail(function (xhr) {
    console.log(xhr.responseText);
    Swal.fire({
      icon: "error",
      title: "Error",
      text: "Falló la petición al consultar"
    });
  });
}

function toggleEstadoProducto(id) {
  const p = productosCache.find(x => parseInt(x.id_producto) === parseInt(id));

  if (!p) return;

  const nuevo = (p.estado === "DISPONIBLE") ? "NO_DISPONIBLE" : "DISPONIBLE";

  $.post(BASE_URL + "?accion=cambiar_estado", { id, estado: nuevo }, function (resp) {
    if (resp.trim() === "ok") {
      Swal.fire({
        icon: "success",
        title: "Estado actualizado",
        text: "Estado del producto modificado",
        timer: 1500,
        showConfirmButton: false
      });

      cargarProductos();
    } else {
      Swal.fire({
        icon: "error",
        title: "Error",
        text: "No se pudo cambiar el estado"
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

function mostrarImagenProducto(ruta) {
  $("#imagenDocumento").attr("src", ruta);
  $("#modalImagen").modal("show");
}

function escapeHtml(text) {
  return String(text ?? '')
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}

function escapeAttr(text) {
  return String(text ?? '')
    .replace(/\\/g, "\\\\")
    .replace(/'/g, "\\'")
    .replace(/"/g, "&quot;");
}