let usuariosCache = [];

const BASE_URL_USUARIOS = "../controllers/UserController.php";

document.addEventListener("DOMContentLoaded", () => {
  cargarUsuarios();

  const buscador = document.getElementById("buscador_usuario");
  const btnLimpiar = document.getElementById("btnLimpiarBusquedaUsuario");

  buscador.addEventListener("input", () => filtrarTablaUsuarios());

  btnLimpiar.addEventListener("click", () => {
    buscador.value = "";
    filtrarTablaUsuarios();
  });

  document
    .getElementById("btnConfirmarEliminarUsuario")
    .addEventListener("click", eliminarUsuario);

  document
    .getElementById("btnGuardarEdicionUsuario")
    .addEventListener("click", guardarEdicionUsuario);
});

function cargarUsuarios() {
  fetch(BASE_URL_USUARIOS + "?accion=listar")
    .then(r => r.json())
    .then(data => {
      usuariosCache = Array.isArray(data) ? data : [];
      renderTablaUsuarios(usuariosCache);
    })
    .catch(() => {
      usuariosCache = [];
      renderTablaUsuarios([]);
    });
}

function renderTablaUsuarios(lista) {
  const tbody = document.getElementById("tabla_usuarios");
  tbody.innerHTML = "";

  if (!lista || lista.length === 0) {
    tbody.innerHTML = `
      <tr>
        <td colspan="8" class="text-center text-danger">Sin registros</td>
      </tr>
    `;
    actualizarContadorUsuarios(0);
    return;
  }

  lista.forEach((u, index) => {
    const estadoBadge = parseInt(u.estado) === 1
      ? `<span class="label label-success">ACTIVO</span>`
      : `<span class="label label-danger">INACTIVO</span>`;

    tbody.innerHTML += `
      <tr>
        <td>${index + 1}</td>
        <td>${escapeHtml((u.nombre || "") + " " + (u.apellido || ""))}</td>
        <td>${escapeHtml(u.usuario || "")}</td>
        <td>${escapeHtml(u.telefono || "")}</td>
        <td>${escapeHtml(u.nombre_rol || "")}</td>
        <td>${estadoBadge}</td>
        <td>${escapeHtml(u.created_at || "")}</td>
        <td>
          <button class="btn btn-xs btn-warning" onclick="abrirEditarUsuario(${u.id_usuario})" title="Editar">
            <i class="fa fa-pencil"></i>
          </button>
          <button class="btn btn-xs btn-danger" onclick="abrirEliminarUsuario(${u.id_usuario})" title="Eliminar">
            <i class="fa fa-trash"></i>
          </button>
          <button class="btn btn-xs btn-info" onclick="toggleEstadoUsuario(${u.id_usuario})" title="Cambiar estado">
            <i class="fa fa-exchange"></i>
          </button>
        </td>
      </tr>
    `;
  });

  actualizarContadorUsuarios(lista.length);
}

function filtrarTablaUsuarios() {
  const q = (document.getElementById("buscador_usuario").value || "").toLowerCase().trim();

  if (!q) {
    renderTablaUsuarios(usuariosCache);
    return;
  }

  const filtrado = usuariosCache.filter(u => {
    const texto = [
      u.nombre,
      u.apellido,
      u.usuario,
      u.telefono,
      u.nombre_rol,
      parseInt(u.estado) === 1 ? "activo" : "inactivo"
    ].join(" ").toLowerCase();

    return texto.includes(q);
  });

  renderTablaUsuarios(filtrado);
}

function actualizarContadorUsuarios(n) {
  const el = document.getElementById("contador_usuarios");
  el.textContent = `${n} usuario${n === 1 ? "" : "s"}`;
}

function abrirEliminarUsuario(id) {
  document.getElementById("id_usuario_eliminar").value = id;
  $("#modalEliminarUsuario").modal("show");
}

function eliminarUsuario() {
  const id = document.getElementById("id_usuario_eliminar").value;

  const form = new FormData();
  form.append("accion", "eliminar");
  form.append("id", id);

  fetch(BASE_URL_USUARIOS, {
    method: "POST",
    body: form
  })
    .then(r => r.text())
    .then(resp => {
      if (resp.trim() === "ok") {
        $("#modalEliminarUsuario").modal("hide");
        Swal.fire({
          icon: "success",
          title: "Eliminado",
          text: "Usuario eliminado correctamente"
        });
        cargarUsuarios();
      } else {
        Swal.fire({
          icon: "error",
          title: "Error",
          text: "No se pudo eliminar el usuario"
        });
      }
    })
    .catch(() => {
      Swal.fire({
        icon: "error",
        title: "Error",
        text: "Error de conexión"
      });
    });
}

function abrirEditarUsuario(id) {
  fetch(`${BASE_URL_USUARIOS}?accion=consultar&id=${id}`)
    .then(r => r.json())
    .then(data => {
      const u = Array.isArray(data) ? data[0] : null;

      if (!u) {
        Swal.fire({
          icon: "error",
          title: "Error",
          text: "No se pudo cargar el usuario"
        });
        return;
      }

      document.getElementById("id_usuario_editar").value = u.id_usuario || "";
      document.getElementById("nombre_editar").value = u.nombre || "";
      document.getElementById("apellido_editar").value = u.apellido || "";
      document.getElementById("usuario_editar").value = u.usuario || "";
      document.getElementById("telefono_editar").value = u.telefono || "";
      document.getElementById("password_editar").value = "";
      document.getElementById("id_rol_editar").value = u.id_rol || "";
      document.getElementById("estado_editar").value = String(u.estado ?? "1");

      $("#modalEditarUsuario").modal("show");
    })
    .catch(() => {
      Swal.fire({
        icon: "error",
        title: "Error",
        text: "Error de conexión"
      });
    });
}

function guardarEdicionUsuario() {
  const id = document.getElementById("id_usuario_editar").value;
  const nombre = document.getElementById("nombre_editar").value.trim();
  const apellido = document.getElementById("apellido_editar").value.trim();
  const usuario = document.getElementById("usuario_editar").value.trim();
  const telefono = document.getElementById("telefono_editar").value.trim();
  const password = document.getElementById("password_editar").value.trim();
  const id_rol = document.getElementById("id_rol_editar").value;
  const estado = document.getElementById("estado_editar").value;

  if (!nombre || !apellido || !usuario || !id_rol) {
    Swal.fire({
      icon: "warning",
      title: "Faltan datos",
      text: "Nombre, apellido, usuario y rol son obligatorios"
    });
    return;
  }

  const form = new FormData();
  form.append("accion", "editar");
  form.append("id_usuario", id);
  form.append("nombre", nombre);
  form.append("apellido", apellido);
  form.append("usuario", usuario);
  form.append("telefono", telefono);
  form.append("password", password);
  form.append("id_rol", id_rol);
  form.append("estado", estado);

  fetch(BASE_URL_USUARIOS, {
    method: "POST",
    body: form
  })
    .then(r => r.text())
    .then(resp => {
      if (resp.trim() === "ok") {
        $("#modalEditarUsuario").modal("hide");
        Swal.fire({
          icon: "success",
          title: "Actualizado",
          text: "Usuario actualizado correctamente"
        });
        cargarUsuarios();
      } else if (resp.trim() === "duplicado") {
        Swal.fire({
          icon: "warning",
          title: "Usuario duplicado",
          text: "Ya existe un usuario con ese nombre de acceso"
        });
      } else {
        Swal.fire({
          icon: "error",
          title: "Error",
          text: "No se pudo actualizar el usuario"
        });
      }
    })
    .catch(() => {
      Swal.fire({
        icon: "error",
        title: "Error",
        text: "Error de conexión"
      });
    });
}

function toggleEstadoUsuario(id) {
  const u = usuariosCache.find(x => parseInt(x.id_usuario) === parseInt(id));
  if (!u) return;

  const nuevoEstado = parseInt(u.estado) === 1 ? 0 : 1;

  const form = new FormData();
  form.append("accion", "cambiar_estado");
  form.append("id", id);
  form.append("estado", nuevoEstado);

  fetch(BASE_URL_USUARIOS, {
    method: "POST",
    body: form
  })
    .then(r => r.text())
    .then(resp => {
      if (resp.trim() === "ok") {
        Swal.fire({
          icon: "success",
          title: "Estado actualizado",
          text: "Estado del usuario modificado"
        });
        cargarUsuarios();
      } else {
        Swal.fire({
          icon: "error",
          title: "Error",
          text: "No se pudo cambiar el estado"
        });
      }
    })
    .catch(() => {
      Swal.fire({
        icon: "error",
        title: "Error",
        text: "Error de conexión"
      });
    });
}

function escapeHtml(str) {
  return String(str ?? "")
    .replaceAll("&", "&amp;")
    .replaceAll("<", "&lt;")
    .replaceAll(">", "&gt;")
    .replaceAll('"', "&quot;")
    .replaceAll("'", "&#039;");
}