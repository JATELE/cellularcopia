<?php
require_once("../app/models/conexion.php");

$cn = new Conexion();
$cn->conectar();
$db = $cn->getConexion();

function h($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cómo registrarse - Rentaoo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            background: #f5f7fb;
            color: #14213d;
        }

        .registro-hero {
            padding: 140px 0 70px;
        }

        .registro-card {
            background: #fff;
            border-radius: 26px;
            border: 1px solid #e8edf3;
            box-shadow: 0 20px 45px rgba(15, 23, 42, .08);
            padding: 34px;
            height: 100%;
        }

        .registro-card h3 {
            font-weight: 800;
            color: #14213d;
        }

        .registro-card p {
            color: #6b7280;
            line-height: 1.7;
        }

        .registro-icon {
            width: 58px;
            height: 58px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 18px;
            background: #eef6e7;
        }

        .btn-registro {
            width: 100%;
            border: 0;
            border-radius: 12px;
            padding: 13px;
            font-weight: 700;
            background: #91a37b;
            color: #fff;
        }

        .btn-registro:hover {
            background: #7f9169;
            color: #fff;
        }

        .modal-content {
            border-radius: 26px;
            border: 0;
            box-shadow: 0 25px 60px rgba(15, 23, 42, .18);
        }

        .modal-header {
            border-bottom: 0;
            padding: 28px 32px 10px;
        }

        .modal-body {
            padding: 10px 32px 32px;
        }

        .modal-title {
            font-weight: 800;
            color: #111827;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
            color: #374151;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 14px;
            border: 1px solid #dbe8c5;
        }

        .form-control:focus {
            border-color: #91a37b;
            box-shadow: 0 0 0 .2rem rgba(145, 163, 123, .18);
        }

        .registro-info-list {
            padding-left: 18px;
            color: #6b7280;
        }

        .registro-info-list li {
            margin-bottom: 8px;
        }
        .modal-cliente-card {
        border: 0;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,.25);
    }

    .modal-cliente-header {
        background: linear-gradient(135deg, #111827, #1f2937);
        color: #fff;
        padding: 22px 26px;
    }

    .modal-cliente-header p {
        color: #d1d5db;
        font-size: .95rem;
    }

    .modal-cliente-card .modal-body {
        padding: 26px;
    }

    .modal-cliente-card .form-label {
        font-weight: 700;
        color: #111827;
    }

    .modal-cliente-card .form-control {
        border-radius: 12px;
        padding: 11px 13px;
    }

    .modal-cliente-card .modal-footer {
        padding: 18px 26px;
        background: #f9fafb;
    }

    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg fixed-top navbar-clean">
    <div class="container container-soft navbar-custom-wrap">
        <a class="navbar-brand" href="index.php">
            <img src="img/rentaoo.png" alt="CarRentbit" class="logo-navbar">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav nav-center mx-auto">
                <li class="nav-item"><a class="nav-link" href="index.php#beneficios">Beneficios</a></li>
                
                <li class="nav-item"><a class="nav-link active" href="ComoRegistrarse.php">Regístrate</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#nosotros">Nosotros</a></li>
            </ul>

            <div class="nav-actions d-flex align-items-center">
                <a href="../app/index.php" class="nav-login-link">Login</a>
                <a href="Autos.php" class="btn btn-search-now">Buscar ahora</a>
            </div>
        </div>
    </div>
</nav>

<section class="registro-hero">
    <div class="container container-soft">
        <div class="text-center mb-5">
            <h1 class="fw-bold">Crea tu cuenta en Rentaoo</h1>
            <p class="text-muted mt-3">
                Puedes reservar un auto sin estar registrado, pero al crear una cuenta tendrás una experiencia más rápida,
                ordenada y personalizada dentro de la plataforma.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="registro-card">
                    <div class="registro-icon">🚗</div>
                    <h3>Cuenta para cliente</h3>
                    <p>
                        No necesitas una cuenta para iniciar una reserva, pero al registrarte podrás acceder a tu propio panel,
                        revisar el estado de tus solicitudes y consultar tus reservas de una forma más simple y entendible.
                    </p>

                    <ul class="registro-info-list">
                        <li>Consulta el avance de tus reservas desde tu panel.</li>
                        <li>Ten tus datos guardados para reservar más rápido.</li>
                        <li>Recibe una atención más ordenada y personalizada.</li>
                        <li>Accede a beneficios y futuras promociones para usuarios registrados.</li>
                    </ul>

                    <button class="btn btn-registro mt-3" data-bs-toggle="modal" data-bs-target="#modalCliente">
                        Crear cuenta como cliente
                    </button>
                </div>
            </div>

            <div class="col-lg-6">
    <div class="registro-card">
        <div class="registro-icon">🏢</div>
        <h3>Quiero arrendar mi vehículo</h3>

        <p>
            Si tienes vehículos disponibles y deseas trabajar con Rentaoo, nuestro equipo revisará tu solicitud
            antes de habilitar una cuenta de arrendador.
        </p>

        <ul class="registro-info-list">
            <li>Validamos tus datos antes de publicar vehículos.</li>
            <li>Revisamos la información del auto y documentación básica.</li>
            <li>Te orientamos sobre cómo recibir solicitudes de alquiler.</li>
            <li>Nos Puede Contactar por Whatsapp +51 906328260
                O enviar un correo a info@carrentbit.com.</li>
            <li>La activación del panel de arrendador se realiza previa aprobación.</li>
        </ul>
    </div>
</div>
        </div>
    </div>
</section>

<div class="modal fade" id="modalCliente" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form class="modal-content modal-cliente-card" id="formCliente">
            <div class="modal-header modal-cliente-header">
                <div>
                    <h5 class="modal-title">Crear cuenta de cliente</h5>
                    <p class="mb-0">Regístrate para reservar autos en Rentaoo.</p>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="accion" value="registrar_cliente">

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">DNI</label>
                        <input type="text" name="dni" class="form-control" maxlength="20" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Nombres</label>
                        <input type="text" name="nombres" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Apellidos</label>
                        <input type="text" name="apellidos" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">WhatsApp</label>
                        <input type="text" name="numero_whatsapp" class="form-control" placeholder="Ej: 999999999">
                    </div>

                    
                </div>

                <div class="alert alert-info mt-4 mb-0">
    Una vez registrado, recibirás por WhatsApp tus datos de acceso y las indicaciones para ingresar a tu panel.
</div>

            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    Cancelar
                </button>

                <button type="submit" class="btn btn-registro">
    Crear cuenta cliente
</button>
            </div>
        </form>
    </div>
</div>

<footer class="footer-clean">
    <div class="container container-soft">
        <div class="footer-grid">
            <div>
                <img src="img/rentaoo.png" alt="CarRentbit" class="footer-logo">
                <p class="footer-text">
                    Plataforma de renta de autos con experiencia moderna, pr&aacute;ctica y confiable.
                </p>
            </div>

            <div>
                <h4>Empresa</h4>
                <ul>
                    <li><a href="QuienesSomos.php">Qui&eacute;nes somos</a></li>
                    <li><a href="ComoReservar.php">C&oacute;mo reservar</a></li>
                    <li><a href="PreguntasFrecuentes.php">Preguntas frecuentes</a></li>
                    <li><a href="PoliticasServicio.php">Pol&iacute;ticas</a></li>
                </ul>
            </div>

            <div>
                <h4>Servicios</h4>
                <ul>
                    <li><a href="reservas.php">Reservar</a></li>
                    <li><a href="Autos.php">Cotizar</a></li>
                </ul>
            </div>

            <div>
                <h4>Contacto</h4>
                <ul>
                    <li><a href="mailto:info@carrentbit.com">info@carrentbit.com</a></li>
                    <li><a href="tel:+51999999999">+51 999 999 999</a></li>
                    <li>Pucallpa - Per&uacute;</li>
                </ul>
            </div>
        </div>

        <div class="footer-copy">
            <p>© 2026 Rentaoo. Todos los derechos reservados.</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
async function enviarRegistro(form, modalId) {
    const datos = new FormData(form);

    try {
        const respuesta = await fetch("../app/controllers/RegistroWebController.php", {
            method: "POST",
            body: datos
        });

        const data = await respuesta.json();

        if (data.ok) {
            Swal.fire({
                icon: "success",
                title: "Cuenta creada",
                text: data.msg,
                confirmButtonColor: "#91a37b"
            });

            form.reset();

            const modalElement = document.getElementById(modalId);
            const modal = bootstrap.Modal.getInstance(modalElement);
            modal.hide();

        } else {
            Swal.fire({
                icon: "warning",
                title: "No se pudo registrar",
                text: data.msg,
                confirmButtonColor: "#91a37b"
            });
        }

    } catch (error) {
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "No se pudo procesar la solicitud.",
            confirmButtonColor: "#91a37b"
        });
    }
}

document.getElementById("formCliente").addEventListener("submit", function(e) {
    e.preventDefault();
    enviarRegistro(this, "modalCliente");
});


</script>

</body>
</html>