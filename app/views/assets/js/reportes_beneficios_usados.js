const URL_BENEFICIOS_USADOS = "../controllers/BeneficiosUsadosController.php";

let beneficiosUsadosData = [];

document.addEventListener("DOMContentLoaded", function () {
    cargarBeneficiosUsados();
    eventoBuscadorBeneficiosUsados();
});

function cargarBeneficiosUsados() {
    const tbody = document.getElementById("tbodyBeneficiosUsados");

    if (!tbody) return;

    fetch(`${URL_BENEFICIOS_USADOS}?accion=listar`)
        .then(response => response.json())
        .then(data => {
            if (!data.status) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="10" class="text-center">
                            No se encontraron beneficios usados.
                        </td>
                    </tr>
                `;
                return;
            }

            beneficiosUsadosData = data.data || [];
            renderBeneficiosUsados(beneficiosUsadosData);
        })
        .catch(error => {
            console.error(error);

            tbody.innerHTML = `
                <tr>
                    <td colspan="10" class="text-center text-danger">
                        Error cargando beneficios usados.
                    </td>
                </tr>
            `;
        });
}

function renderBeneficiosUsados(lista) {
    const tbody = document.getElementById("tbodyBeneficiosUsados");
    const contador = document.getElementById("contadorBeneficiosUsados");

    if (!tbody) return;

    if (contador) contador.textContent = lista.length;

    if (lista.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="10" class="text-center">
                    Sin registros.
                </td>
            </tr>
        `;
        return;
    }

    let html = "";

    lista.forEach((item, index) => {
        const nombreArrendador = `${item.nombres || ""} ${item.apellidos || ""}`.trim();

        const badgeEstado = item.estado === "DISPONIBLE"
            ? `<span class="label label-success">DISPONIBLE</span>`
            : `<span class="label label-default">USADO</span>`;

        const botonEstado = item.estado === "DISPONIBLE"
            ? `
                <button class="btn btn-warning btn-xs"
                    onclick="cambiarEstadoBeneficioUsado(${item.id_uso}, 'USADO')">
                    Marcar usado
                </button>
            `
            : `
                <button class="btn btn-success btn-xs"
                    onclick="cambiarEstadoBeneficioUsado(${item.id_uso}, 'DISPONIBLE')">
                    Marcar disponible
                </button>
            `;

        html += `
            <tr>
                <td>${index + 1}</td>
                <td>
                    <strong>${nombreArrendador || "-"}</strong><br>
                    <small>${item.email || ""}</small>
                </td>
                <td>
                    ${item.nombre_empresa || "-"}<br>
                    <small>${item.tipo_empresa || ""}</small>
                </td>
                <td>
                    <strong>${item.titulo || "-"}</strong><br>
                    <small>${item.tipo_beneficio || ""} ${item.valor_beneficio ? "- " + item.valor_beneficio : ""}</small>
                </td>
                <td>
                    <span class="label label-primary">${item.codigo_beneficio || "-"}</span>
                </td>
                <td>${item.renovacion || "-"}</td>
                <td>
                    Desde: ${item.fecha_disponible_desde || "-"}<br>
                    Hasta: ${item.fecha_expiracion || "-"}
                </td>
                <td>${item.veces_usado || 0}</td>
                <td>${badgeEstado}</td>
                <td>
                    <button class="btn btn-info btn-xs"
                        onclick="verDetalleBeneficioUsado(${item.id_uso})">
                        Ver
                    </button>

                    ${botonEstado}

                    <button class="btn btn-danger btn-xs"
                        onclick="eliminarBeneficioUsado(${item.id_uso})">
                        Eliminar
                    </button>
                </td>
            </tr>
        `;
    });

    tbody.innerHTML = html;
}

function eventoBuscadorBeneficiosUsados() {
    const buscador = document.getElementById("buscarBeneficioUsado");

    if (!buscador) return;

    buscador.addEventListener("keyup", function () {
        const texto = this.value.toLowerCase();

        const filtrados = beneficiosUsadosData.filter(item => {
            const nombreArrendador = `${item.nombres || ""} ${item.apellidos || ""}`.toLowerCase();

            return (
                nombreArrendador.includes(texto) ||
                (item.email || "").toLowerCase().includes(texto) ||
                (item.nombre_empresa || "").toLowerCase().includes(texto) ||
                (item.titulo || "").toLowerCase().includes(texto) ||
                (item.tipo_beneficio || "").toLowerCase().includes(texto) ||
                (item.codigo_beneficio || "").toLowerCase().includes(texto) ||
                (item.estado || "").toLowerCase().includes(texto) ||
                (item.tipo_renovacion || "").toLowerCase().includes(texto)
            );
        });

        renderBeneficiosUsados(filtrados);
    });
}

function verDetalleBeneficioUsado(idUso) {
    const contenedor = document.getElementById("detalleBeneficioUsado");

    if (contenedor) {
        contenedor.innerHTML = "Cargando detalle...";
    }

    fetch(`${URL_BENEFICIOS_USADOS}?accion=obtener&id_uso=${idUso}`)
        .then(response => response.json())
        .then(data => {
            if (!data.status) {
                Swal.fire("Error", data.mensaje, "error");
                return;
            }

            const item = data.data;
            const nombreArrendador = `${item.nombres || ""} ${item.apellidos || ""}`.trim();

            contenedor.innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <h4><i class="fa fa-user"></i> Arrendador</h4>
                        <p><strong>Nombre:</strong> ${nombreArrendador || "-"}</p>
                        <p><strong>Email:</strong> ${item.email || "-"}</p>
                        <p><strong>WhatsApp:</strong> ${item.numero_whatsapp || "-"}</p>
                        <p><strong>Ciudad:</strong> ${item.ciudad || "-"}</p>
                    </div>

                    <div class="col-md-6">
                        <h4><i class="fa fa-building"></i> Empresa aliada</h4>
                        <p><strong>Empresa:</strong> ${item.nombre_empresa || "-"}</p>
                        <p><strong>Tipo:</strong> ${item.tipo_empresa || "-"}</p>
                        <p><strong>Teléfono:</strong> ${item.telefono || "-"}</p>
                        <p><strong>Email:</strong> ${item.email_empresa || "-"}</p>
                        <p><strong>Dirección:</strong> ${item.direccion || "-"}</p>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <h4><i class="fa fa-gift"></i> Beneficio</h4>
                        <p><strong>Título:</strong> ${item.titulo || "-"}</p>
                        <p><strong>Tipo:</strong> ${item.tipo_beneficio || "-"}</p>
                        <p><strong>Valor:</strong> ${item.valor_beneficio || "-"}</p>
                        <p><strong>Nivel requerido:</strong> ${item.nivel_requerido || "-"}</p>
                        <p><strong>Reservas mínimas:</strong> ${item.reservas_minimas || "0"}</p>
                        <p><strong>Calificación mínima:</strong> ${item.calificacion_minima || "0"}</p>
                    </div>

                    <div class="col-md-6">
                        <h4><i class="fa fa-ticket"></i> Uso</h4>
                        <p><strong>Código:</strong> <span class="label label-primary">${item.codigo_beneficio || "-"}</span></p>
                        <p><strong>Estado:</strong> ${item.estado || "-"}</p>
                        <p><strong>Renovación:</strong> ${item.tipo_renovacion || "-"}</p>
                        <p><strong>Disponible desde:</strong> ${item.fecha_disponible_desde || "-"}</p>
                        <p><strong>Fecha expiración:</strong> ${item.fecha_expiracion || "-"}</p>
                        <p><strong>Veces usado:</strong> ${item.veces_usado || "0"}</p>
                    </div>
                </div>

                <hr>

                <p><strong>Descripción del beneficio:</strong></p>
                <p>${item.descripcion || "-"}</p>

                <p><strong>Observaciones:</strong></p>
                <p>${item.observaciones || "-"}</p>
            `;

            $("#modalDetalleBeneficioUsado").modal("show");
        })
        .catch(error => {
            console.error(error);
            Swal.fire("Error", "No se pudo cargar el detalle.", "error");
        });
}

function cambiarEstadoBeneficioUsado(idUso, estado) {
    Swal.fire({
        title: "¿Cambiar estado?",
        text: `El beneficio pasará a estado ${estado}.`,
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Sí, cambiar",
        cancelButtonText: "Cancelar"
    }).then(result => {
        if (!result.isConfirmed) return;

        const formData = new FormData();
        formData.append("accion", "cambiar_estado");
        formData.append("id_uso", idUso);
        formData.append("estado", estado);

        fetch(URL_BENEFICIOS_USADOS, {
            method: "POST",
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                Swal.fire(
                    data.status ? "Correcto" : "Error",
                    data.mensaje,
                    data.status ? "success" : "error"
                );

                if (data.status) {
                    cargarBeneficiosUsados();
                }
            })
            .catch(error => {
                console.error(error);
                Swal.fire("Error", "No se pudo cambiar el estado.", "error");
            });
    });
}

function eliminarBeneficioUsado(idUso) {
    Swal.fire({
        title: "¿Eliminar registro?",
        text: "Esta acción eliminará el historial del beneficio usado.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar"
    }).then(result => {
        if (!result.isConfirmed) return;

        const formData = new FormData();
        formData.append("accion", "eliminar");
        formData.append("id_uso", idUso);

        fetch(URL_BENEFICIOS_USADOS, {
            method: "POST",
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                Swal.fire(
                    data.status ? "Correcto" : "Error",
                    data.mensaje,
                    data.status ? "success" : "error"
                );

                if (data.status) {
                    cargarBeneficiosUsados();
                }
            })
            .catch(error => {
                console.error(error);
                Swal.fire("Error", "No se pudo eliminar el registro.", "error");
            });
    });
}