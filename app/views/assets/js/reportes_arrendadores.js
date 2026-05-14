let arrendadoresOriginal = [];

document.addEventListener("DOMContentLoaded", function () {
    listarArrendadores();

    const buscador = document.getElementById("buscador_arrendador");
    const btnLimpiar = document.getElementById("btnLimpiarBusqueda");

    if (buscador) {
        buscador.addEventListener("keyup", filtrarArrendadores);
    }

    if (btnLimpiar) {
        btnLimpiar.addEventListener("click", function () {
            buscador.value = "";
            pintarTabla(arrendadoresOriginal);
        });
    }

    const btnGuardar = document.getElementById("btnGuardarEdicionArrendador");
    if (btnGuardar) {
        btnGuardar.addEventListener("click", guardarEdicionArrendador);
    }

    const btnEliminar = document.getElementById("btnConfirmarEliminarArrendador");
    if (btnEliminar) {
        btnEliminar.addEventListener("click", eliminarArrendador);
    }
});

function listarArrendadores() {
    fetch("../controllers/ArrendadorController.php?accion=listar")
        .then(response => response.json())
        .then(data => {
            arrendadoresOriginal = data;
            pintarTabla(data);
        })
        .catch(error => {
            console.error(error);
            Swal.fire("Error", "No se pudieron cargar los arrendadores", "error");
        });
}

function pintarTabla(data) {
    const tbody = document.getElementById("tabla_arrendadores");
    const contador = document.getElementById("contador_arrendadores");

    tbody.innerHTML = "";

    if (contador) {
        contador.innerText = `${data.length} arrendadores`;
    }

    if (data.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="text-center text-muted">
                    No hay arrendadores registrados
                </td>
            </tr>
        `;
        return;
    }

    data.forEach((item, index) => {
        const estado = (item.estado || "").toUpperCase();
        const claseEstado = estado === "ACTIVO" ? "label-success" : "label-danger";

        tbody.innerHTML += `
            <tr>
                <td>${index + 1}</td>
                <td>${escapeHtml(item.dni || "")}</td>
                <td>
                    <strong>${escapeHtml(item.nombres || "")} ${escapeHtml(item.apellidos || "")}</strong><br>
                    <small>${escapeHtml(item.email || "")}</small>
                </td>
                <td>
                    <strong>WhatsApp:</strong> ${escapeHtml(item.numero_whatsapp || "No registrado")}<br>
                    <strong>Dirección:</strong> ${escapeHtml(item.direccion || "No registrada")}<br>
                    <strong>Licencia:</strong> ${escapeHtml(item.licencia_conducir || "No registrada")}
                </td>
                <td>
                    <span class="label ${claseEstado}">
                        ${escapeHtml(estado || "SIN ESTADO")}
                    </span>
                </td>
                <td>
                    <button class="btn btn-warning btn-sm" onclick="abrirEditarArrendador(${item.id_arrendador})">
                        <i class="fa fa-edit"></i>
                    </button>

                    <button class="btn btn-danger btn-sm" onclick="abrirEliminarArrendador(${item.id_arrendador})">
                        <i class="fa fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
}

function filtrarArrendadores() {
    const texto = document.getElementById("buscador_arrendador").value.toLowerCase().trim();

    const filtrados = arrendadoresOriginal.filter(item => {
        const cadena = `
            ${item.dni || ""}
            ${item.nombres || ""}
            ${item.apellidos || ""}
            ${item.numero_whatsapp || ""}
            ${item.email || ""}
            ${item.direccion || ""}
            ${item.licencia_conducir || ""}
            ${item.estado || ""}
        `.toLowerCase();

        return cadena.includes(texto);
    });

    pintarTabla(filtrados);
}

function abrirEditarArrendador(id) {
    fetch(`../controllers/ArrendadorController.php?accion=consultar&id=${id}`)
        .then(response => response.json())
        .then(data => {
            if (!data || data.length === 0) {
                Swal.fire("Error", "No se encontró el arrendador", "error");
                return;
            }

            const a = data[0];

            document.getElementById("id_arrendador_editar").value = a.id_arrendador || "";
            document.getElementById("dni_editar").value = a.dni || "";
            document.getElementById("nombres_editar").value = a.nombres || "";
            document.getElementById("apellidos_editar").value = a.apellidos || "";
            document.getElementById("direccion_editar").value = a.direccion || "";
            document.getElementById("whatsapp_editar").value = a.numero_whatsapp || "";
            document.getElementById("email_editar").value = a.email || "";
            document.getElementById("licencia_editar").value = a.licencia_conducir || "";
            document.getElementById("estado_editar").value = a.estado || "ACTIVO";

            $("#modalEditarArrendador").modal("show");
        })
        .catch(error => {
            console.error(error);
            Swal.fire("Error", "No se pudo consultar el arrendador", "error");
        });
}

function guardarEdicionArrendador() {
    const formData = new FormData();

    formData.append("accion", "editar");
    formData.append("id_arrendador", document.getElementById("id_arrendador_editar").value);
    formData.append("dni", document.getElementById("dni_editar").value);
    formData.append("nombres", document.getElementById("nombres_editar").value);
    formData.append("apellidos", document.getElementById("apellidos_editar").value);
    formData.append("direccion", document.getElementById("direccion_editar").value);
    formData.append("numero_whatsapp", document.getElementById("whatsapp_editar").value);
    formData.append("email", document.getElementById("email_editar").value);
    formData.append("licencia_conducir", document.getElementById("licencia_editar").value);
    formData.append("estado", document.getElementById("estado_editar").value);

    fetch("../controllers/ArrendadorController.php", {
        method: "POST",
        body: formData
    })
        .then(response => response.text())
        .then(resp => {
            resp = resp.trim();

            if (resp === "ok") {
                $("#modalEditarArrendador").modal("hide");

                Swal.fire("Actualizado", "Arrendador actualizado correctamente", "success");

                listarArrendadores();
            } else {
                Swal.fire("Error", resp.replace("error|", "") || "No se pudo actualizar", "error");
            }
        })
        .catch(error => {
            console.error(error);
            Swal.fire("Error", "No se pudo actualizar el arrendador", "error");
        });
}

function abrirEliminarArrendador(id) {
    document.getElementById("id_arrendador_eliminar").value = id;
    $("#modalEliminarArrendador").modal("show");
}

function eliminarArrendador() {
    const id = document.getElementById("id_arrendador_eliminar").value;

    const formData = new FormData();
    formData.append("accion", "eliminar");
    formData.append("id_arrendador", id);

    fetch("../controllers/ArrendadorController.php", {
        method: "POST",
        body: formData
    })
        .then(response => response.text())
        .then(resp => {
            resp = resp.trim();

            if (resp === "ok") {
                $("#modalEliminarArrendador").modal("hide");

                Swal.fire("Eliminado", "Arrendador eliminado correctamente", "success");

                listarArrendadores();
            } else {
                Swal.fire("No se pudo eliminar", resp.replace("error|", "") || "El arrendador tiene autos registrados", "warning");
            }
        })
        .catch(error => {
            console.error(error);
            Swal.fire("Error", "No se pudo eliminar el arrendador", "error");
        });
}

function escapeHtml(text) {
    const div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
}