let tiendasCache = [];

document.addEventListener("DOMContentLoaded", () => {
  cargarTiendas();

  const buscador = document.getElementById("buscador_tienda");
  const btnLimpiar = document.getElementById("btnLimpiarBusquedaTienda");

  buscador.addEventListener("input", () => filtrarTabla());
  btnLimpiar.addEventListener("click", () => {
    buscador.value = "";
    filtrarTabla();
  });

  document.getElementById("btnConfirmarEliminarTienda").addEventListener("click", eliminarTienda);
  document.getElementById("btnGuardarEdicionTienda").addEventListener("click", guardarEdicionTienda);
});

function cargarTiendas() {
  fetch("../controllers/TiendaController.php?accion=listar")
    .then(r => r.json())
    .then(data => {
      tiendasCache = Array.isArray(data) ? data : [];
      renderTabla(tiendasCache);
    })
    .catch(() => {
      tiendasCache = [];
      renderTabla([]);
    });
}

function renderTabla(lista) {
  const tbody = document.getElementById("tabla_tiendas");
  tbody.innerHTML = "";

  if (!lista || lista.length === 0) {
    tbody.innerHTML = `
      <tr>
        <td colspan="9" class="text-center text-danger">Sin registros</td>
      </tr>
    `;
    actualizarContador(0);
    return;
  }

  lista.forEach((t, index) => {
    const mapsBtn = t.google_maps
      ? `<a class="btn btn-xs btn-primary" target="_blank" href="${escapeHtml(t.google_maps)}">
           <i class="fa fa-map-marker"></i> Ver
         </a>`
      : `<span class="text-muted">—</span>`;

    tbody.innerHTML += `
      <tr>
        <td>${index + 1}</td>
        <td>${escapeHtml(t.nombre_tienda || "")}</td>
        <td>${escapeHtml(t.ciudad || "")}</td>
        <td>${escapeHtml(t.direccion || "")}</td>
        <td>${escapeHtml(t.ruc || "")}</td>
        <td>${escapeHtml(t.telefono || "")}</td>
        <td>${mapsBtn}</td>
        <td>${escapeHtml(t.created_at || "")}</td>
        <td>
          <button class="btn btn-xs btn-warning" onclick="abrirEditar(${t.id_tienda})" title="Editar">
            <i class="fa fa-pencil"></i>
          </button>
          <button class="btn btn-xs btn-danger" onclick="abrirEliminar(${t.id_tienda})" title="Eliminar">
            <i class="fa fa-trash"></i>
          </button>
        </td>
      </tr>
    `;
  });

  actualizarContador(lista.length);
}

function filtrarTabla() {
  const q = (document.getElementById("buscador_tienda").value || "").toLowerCase().trim();

  if (!q) {
    renderTabla(tiendasCache);
    return;
  }

  const filtrado = tiendasCache.filter(t => {
    const texto = [
      t.nombre_tienda,
      t.ciudad,
      t.direccion,
      t.ruc,
      t.telefono,
      t.google_maps
    ].join(" ").toLowerCase();

    return texto.includes(q);
  });

  renderTabla(filtrado);
}

function actualizarContador(n) {
  const el = document.getElementById("contador_tiendas");
  el.textContent = `${n} tienda${n === 1 ? "" : "s"}`;
}

function abrirEliminar(id) {
  document.getElementById("id_tienda_eliminar").value = id;
  $("#modalEliminarTienda").modal("show");
}

function eliminarTienda() {
  const id = document.getElementById("id_tienda_eliminar").value;

  const form = new FormData();
  form.append("accion", "eliminar");
  form.append("id", id);

  fetch("../controllers/TiendaController.php", { method: "POST", body: form })
    .then(r => r.text())
    .then(resp => {
      if (resp.trim() === "ok") {
        $("#modalEliminarTienda").modal("hide");
        Swal.fire({ icon: "success", title: "Eliminado", text: "Tienda eliminada correctamente" });
        cargarTiendas();
      } else {
        Swal.fire({ icon: "error", title: "Error", text: "No se pudo eliminar la tienda" });
      }
    })
    .catch(() => Swal.fire({ icon: "error", title: "Error", text: "Error de conexión" }));
}

function abrirEditar(id) {
  fetch(`../controllers/TiendaController.php?accion=consultar&id=${id}`)
    .then(r => r.json())
    .then(data => {
      const t = Array.isArray(data) ? data[0] : null;
      if (!t) {
        Swal.fire({ icon: "error", title: "Error", text: "No se pudo cargar la tienda" });
        return;
      }

      document.getElementById("id_tienda_editar").value = t.id_tienda;
      document.getElementById("nombre_tienda_editar").value = t.nombre_tienda || "";
      document.getElementById("ciudad_editar").value = t.ciudad || "";
      document.getElementById("direccion_editar").value = t.direccion || "";
      document.getElementById("ruc_editar").value = t.ruc || "";
      document.getElementById("telefono_editar").value = t.telefono || "";
      document.getElementById("google_maps_editar").value = t.google_maps || "";

      $("#modalEditarTienda").modal("show");
    })
    .catch(() => Swal.fire({ icon: "error", title: "Error", text: "Error de conexión" }));
}

function guardarEdicionTienda() {
  const id = document.getElementById("id_tienda_editar").value;

  const nombre = document.getElementById("nombre_tienda_editar").value.trim();
  const ciudad = document.getElementById("ciudad_editar").value.trim();
  const direccion = document.getElementById("direccion_editar").value.trim();
  const ruc = document.getElementById("ruc_editar").value.trim();
  const telefono = document.getElementById("telefono_editar").value.trim();
  const google_maps = document.getElementById("google_maps_editar").value.trim();

  if (!nombre || !ciudad || !direccion) {
    Swal.fire({
      icon: "warning",
      title: "Faltan datos",
      text: "Nombre, ciudad y dirección son obligatorios"
    });
    return;
  }

  const form = new FormData();
  form.append("accion", "editar");
  form.append("id_tienda", id);
  form.append("nombre_tienda", nombre);
  form.append("ciudad", ciudad);
  form.append("direccion", direccion);
  form.append("ruc", ruc);
  form.append("telefono", telefono);
  form.append("google_maps", google_maps);

  fetch("../controllers/TiendaController.php", { method: "POST", body: form })
    .then(r => r.text())
    .then(resp => {
      if (resp.trim() === "ok") {
        $("#modalEditarTienda").modal("hide");
        Swal.fire({ icon: "success", title: "Actualizado", text: "Tienda actualizada correctamente" });
        cargarTiendas();
      } else {
        Swal.fire({ icon: "error", title: "Error", text: "No se pudo actualizar la tienda" });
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