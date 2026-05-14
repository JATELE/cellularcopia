const URL_BENEFICIOS = "../controllers/BeneficiosArrendadorController.php";

let beneficiosArrendadorData = [];
let empresasActivasData = [];

document.addEventListener("DOMContentLoaded", function () {
    cargarEmpresasActivas();
    cargarBeneficiosArrendador();
    eventosFormularios();
    eventoBuscador();
    configurarNivelesAutomaticos();
});

function eventosFormularios() {
    const formRegistrar = document.getElementById("formRegistrarBeneficioArrendador");
    const formEditar = document.getElementById("formEditarBeneficioArrendador");

    if (formRegistrar) {
        formRegistrar.addEventListener("submit", registrarBeneficioArrendador);
    }

    if (formEditar) {
        formEditar.addEventListener("submit", actualizarBeneficioArrendador);
    }
}

function cargarEmpresasActivas() {
    fetch(`${URL_BENEFICIOS}?accion=listar_empresas`)
        .then(response => response.json())
        .then(data => {
            if (!data.status) return;

            empresasActivasData = data.data || [];
            llenarSelectEmpresas("id_empresa");
            llenarSelectEmpresas("edit_id_empresa");
        });
}

function llenarSelectEmpresas(selectId) {
    const select = document.getElementById(selectId);

    if (!select) return;

    let html = `<option value="">Seleccione empresa aliada</option>`;

    empresasActivasData.forEach(empresa => {
        html += `
            <option value="${empresa.id_empresa}">
                ${empresa.nombre_empresa} - ${empresa.tipo_empresa}
            </option>
        `;
    });

    select.innerHTML = html;
}

function registrarBeneficioArrendador(e) {
    e.preventDefault();

    const form = document.getElementById("formRegistrarBeneficioArrendador");
    const formData = new FormData(form);

    formData.append("accion", "registrar");

    fetch(URL_BENEFICIOS, {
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
            form.reset();
        }
    });
}

function cargarBeneficiosArrendador() {
    const tbody = document.getElementById("tbodyBeneficiosArrendador");

    if (!tbody) return;

    fetch(`${URL_BENEFICIOS}?accion=listar`)
        .then(response => response.json())
        .then(data => {
            if (!data.status) return;

            beneficiosArrendadorData = data.data || [];
            renderBeneficios(beneficiosArrendadorData);
        });
}

function renderBeneficios(lista) {
    const tbody = document.getElementById("tbodyBeneficiosArrendador");
    const contador = document.getElementById("contadorBeneficiosArrendador");

    if (!tbody) return;

    contador.textContent = lista.length;

    let html = "";

    lista.forEach((item, index) => {
        const badgeEstado = item.estado === "ACTIVO"
            ? `<span class="label label-success">ACTIVO</span>`
            : `<span class="label label-danger">INACTIVO</span>`;

        const disponibles = parseInt(item.cantidad_disponible || 0);
        const usados = parseInt(item.cantidad_usada || 0);
        const total = parseInt(item.cantidad_total || 0);

        let badgeCupos = disponibles <= 0
            ? `<span class="label label-danger">AGOTADO</span><br><small>${usados}/${total}</small>`
            : `<span class="label label-success">${disponibles} disponibles</span><br><small>${usados}/${total}</small>`;

        html += `
            <tr>
                <td>${index + 1}</td>
                <td>${item.nombre_empresa}</td>
                <td>${item.titulo}</td>
                <td>${item.tipo_beneficio}</td>
                <td>${item.valor_beneficio || "-"}</td>
                <td>${item.nivel_requerido}</td>
                <td>${item.reservas_minimas} reservas<br>⭐ ${item.calificacion_minima}</td>
                <td>${item.fecha_inicio}<br>${item.fecha_fin}</td>
                <td>${badgeCupos}</td>
                <td>${badgeEstado}</td>
                <td>
                    <button class="btn btn-primary btn-xs" onclick="editarBeneficio(${item.id_beneficio})">Editar</button>
                    <button class="btn btn-danger btn-xs" onclick="eliminarBeneficio(${item.id_beneficio})">Eliminar</button>
                </td>
            </tr>
        `;
    });

    tbody.innerHTML = html;
}

function editarBeneficio(idBeneficio) {
    fetch(`${URL_BENEFICIOS}?accion=obtener&id_beneficio=${idBeneficio}`)
        .then(response => response.json())
        .then(data => {
            if (!data.status) return;

            const item = data.data;

            document.getElementById("edit_id_beneficio").value = item.id_beneficio;
            document.getElementById("edit_id_empresa").value = item.id_empresa;
            document.getElementById("edit_titulo").value = item.titulo;
            document.getElementById("edit_descripcion").value = item.descripcion;
            document.getElementById("edit_tipo_beneficio").value = item.tipo_beneficio;
            document.getElementById("edit_valor_beneficio").value = item.valor_beneficio;
            document.getElementById("edit_nivel_requerido").value = item.nivel_requerido;
            document.getElementById("edit_reservas_minimas").value = item.reservas_minimas;
            document.getElementById("edit_calificacion_minima").value = item.calificacion_minima;
            document.getElementById("edit_fecha_inicio").value = item.fecha_inicio;
            document.getElementById("edit_fecha_fin").value = item.fecha_fin;
            document.getElementById("edit_estado").value = item.estado;
            document.getElementById("edit_cantidad_total").value = item.cantidad_total;

            $("#modalEditarBeneficioArrendador").modal("show");
        });
}

function actualizarBeneficioArrendador(e) {
    e.preventDefault();

    const form = document.getElementById("formEditarBeneficioArrendador");
    const formData = new FormData(form);

    formData.append("accion", "actualizar");

    fetch(URL_BENEFICIOS, {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        Swal.fire(data.status ? "Correcto" : "Error", data.mensaje, data.status ? "success" : "error");

        if (data.status) {
            $("#modalEditarBeneficioArrendador").modal("hide");
            cargarBeneficiosArrendador();
        }
    });
}

function eliminarBeneficio(idBeneficio) {
    const formData = new FormData();
    formData.append("accion", "eliminar");
    formData.append("id_beneficio", idBeneficio);

    fetch(URL_BENEFICIOS, {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        Swal.fire(data.status ? "Correcto" : "Error", data.mensaje, data.status ? "success" : "error");
        cargarBeneficiosArrendador();
    });
}

function eventoBuscador() {
    const buscador = document.getElementById("buscarBeneficioArrendador");

    if (!buscador) return;

    buscador.addEventListener("keyup", function () {
        const texto = this.value.toLowerCase();

        const filtrados = beneficiosArrendadorData.filter(item =>
            item.nombre_empresa.toLowerCase().includes(texto) ||
            item.titulo.toLowerCase().includes(texto)
        );

        renderBeneficios(filtrados);
    });
}

function configurarNivelesAutomaticos() {
    const nivel = document.getElementById("nivel_requerido");

    if (!nivel) return;

    nivel.addEventListener("change", function () {
        aplicarRequisitosPorNivel(this.value);
    });
}

function aplicarRequisitosPorNivel(nivel) {
    const reservas = document.getElementById("reservas_minimas");
    const calificacion = document.getElementById("calificacion_minima");

    const reglas = {
        BRONCE: { reservas: 0, calificacion: 0 },
        PLATA: { reservas: 3, calificacion: 4.0 },
        ORO: { reservas: 5, calificacion: 4.3 },
        ELITE: { reservas: 10, calificacion: 4.7 }
    };

    if (!reglas[nivel]) return;

    reservas.value = reglas[nivel].reservas;
    calificacion.value = reglas[nivel].calificacion;
}