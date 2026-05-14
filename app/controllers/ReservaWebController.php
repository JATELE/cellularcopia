<?php
session_start();
require_once("../models/conexion.php");

header('Content-Type: application/json; charset=utf-8');

function dtlocal_to_sql($val)
{
    $val = trim($val ?? '');
    if ($val === '') return '';
    return str_replace("T", " ", $val) . ":00";
}

function errorJSON($msg)
{
    echo json_encode(["status" => "error", "msg" => $msg]);
    exit();
}

function enviarWebhookJSON($url, $payload)
{
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_errno($ch) ? curl_error($ch) : null;

    curl_close($ch);

    return [
        "ok" => (!$curlError && $httpCode >= 200 && $httpCode < 300),
        "http_code" => $httpCode,
        "error" => $curlError,
        "response" => $response
    ];
}

$conexionObj = new Conexion();
$conexionObj->conectar();
$cn = $conexionObj->getConexion();

if (!$cn) errorJSON("Error de conexión.");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    errorJSON("Acceso inválido.");
}

$nombres = trim($_POST['nombres'] ?? '');
$dni = trim($_POST['dni'] ?? '');
$numero_whatsapp = trim($_POST['numero_whatsapp'] ?? '');
$email = trim($_POST['email'] ?? '');

$id_producto = (int)($_POST['id_producto'] ?? 0);

$fecha_reserva = dtlocal_to_sql($_POST['fecha_reserva'] ?? '');
$fecha_inicio = dtlocal_to_sql($_POST['fecha_inicio'] ?? '');
$fecha_fin = dtlocal_to_sql($_POST['fecha_fin'] ?? '');
$tipo_reserva = trim($_POST['tipo_reserva'] ?? '');

$ciudad = trim($_POST['ciudad'] ?? '');
$concesionario = trim($_POST['concesionario'] ?? '');

if ($fecha_reserva === '') {
    $fecha_reserva = date('Y-m-d H:i:s');
}

if (
    $nombres === '' ||
    $dni === '' ||
    $numero_whatsapp === '' ||
    $email === '' ||
    $id_producto <= 0 ||
    $fecha_inicio === '' ||
    $fecha_fin === '' ||
    ($tipo_reserva !== 'DIA' && $tipo_reserva !== 'HORA')
) {
    errorJSON("Faltan datos obligatorios.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    errorJSON("El correo no es válido.");
}

if (strtotime($fecha_inicio) >= strtotime($fecha_fin)) {
    errorJSON("La fecha/hora de inicio debe ser menor que la fecha/hora final.");
}

/* VALIDAR PRODUCTO: tienda o arrendador */
$sqlProducto = "SELECT 
                    p.*,
                    t.nombre_tienda,
                    t.ciudad,
                    a.nombres AS arrendador_nombres,
                    a.apellidos AS arrendador_apellidos,
                    a.numero_whatsapp AS arrendador_whatsapp,
                    a.email AS arrendador_email
                FROM producto p
                LEFT JOIN tienda t ON t.id_tienda = p.id_tienda
                LEFT JOIN arrendador a ON a.id_arrendador = p.id_arrendador
                WHERE p.id_producto = ?
                LIMIT 1";

$stmtProducto = $cn->prepare($sqlProducto);

if (!$stmtProducto) {
    errorJSON("Error al consultar vehículo.");
}

$stmtProducto->bind_param("i", $id_producto);
$stmtProducto->execute();
$producto = $stmtProducto->get_result()->fetch_assoc();
$stmtProducto->close();

if (!$producto) {
    errorJSON("Vehículo no encontrado.");
}

$tipo_publicador = !empty($producto['id_arrendador']) ? 'ARRENDADOR' : 'TIENDA';
$nombre_arrendador = trim(($producto['arrendador_nombres'] ?? '') . ' ' . ($producto['arrendador_apellidos'] ?? ''));

if ($ciudad === '') {
    $ciudad = trim($producto['ciudad'] ?? '');
}

if ($concesionario === '') {
    if ($tipo_publicador === 'ARRENDADOR') {
        $concesionario = $nombre_arrendador !== '' ? $nombre_arrendador : 'Arrendador particular';
    } else {
        $concesionario = trim($producto['nombre_tienda'] ?? 'Tienda no especificada');
    }
}

/* VALIDAR CRUCE */
$sqlCruce = "SELECT COUNT(*) AS total
             FROM reserva
             WHERE id_producto = ?
             AND estado_reserva IN ('PROCESO','APROBADA')
             AND (fecha_inicio < ? AND fecha_fin > ?)";

$stmtCruce = $cn->prepare($sqlCruce);

if (!$stmtCruce) {
    errorJSON("Error al validar disponibilidad.");
}

$stmtCruce->bind_param("iss", $id_producto, $fecha_fin, $fecha_inicio);
$stmtCruce->execute();
$rowCruce = $stmtCruce->get_result()->fetch_assoc();
$stmtCruce->close();

if ((int)($rowCruce['total'] ?? 0) > 0) {
    errorJSON("Ya existe una reserva en ese rango.");
}

/* CLIENTE */
$id_cliente = 0;

if (
    isset($_SESSION["cliente_web"]["id_cliente"]) &&
    (int)$_SESSION["cliente_web"]["id_cliente"] > 0
) {
    $id_cliente = (int)$_SESSION["cliente_web"]["id_cliente"];

    $sqlClienteSesion = "SELECT id_cliente, dni, email FROM cliente WHERE id_cliente = ? LIMIT 1";
    $stmtClienteSesion = $cn->prepare($sqlClienteSesion);

    if (!$stmtClienteSesion) {
        errorJSON("Error al consultar cliente logeado.");
    }

    $stmtClienteSesion->bind_param("i", $id_cliente);
    $stmtClienteSesion->execute();
    $clienteSesion = $stmtClienteSesion->get_result()->fetch_assoc();
    $stmtClienteSesion->close();

    if (!$clienteSesion) {
        errorJSON("No se encontró el cliente de la sesión.");
    }

    $sqlUpdate = "UPDATE cliente
                  SET nombres = ?, numero_whatsapp = ?, email = ?
                  WHERE id_cliente = ?";
    $stmtUpdate = $cn->prepare($sqlUpdate);

    if (!$stmtUpdate) {
        errorJSON("Error al actualizar cliente logeado.");
    }

    $stmtUpdate->bind_param("sssi", $nombres, $numero_whatsapp, $email, $id_cliente);
    $stmtUpdate->execute();
    $stmtUpdate->close();

    $_SESSION["cliente_web"]["email"] = $email;
    $_SESSION["cliente_web"]["nombres"] = $nombres;
    $_SESSION["cliente_web"]["numero_whatsapp"] = $numero_whatsapp;
    $_SESSION["cliente_web"]["dni"] = $dni;

}  else {

    $sqlExiste = "SELECT id_cliente, dni, email, numero_whatsapp
                  FROM cliente
                  WHERE dni = ?
                  OR email = ?
                  OR numero_whatsapp = ?
                  LIMIT 1";

    $stmtExiste = $cn->prepare($sqlExiste);

    if (!$stmtExiste) {
        errorJSON("Error al validar cliente.");
    }

    $stmtExiste->bind_param("sss", $dni, $email, $numero_whatsapp);
    $stmtExiste->execute();
    $clienteExiste = $stmtExiste->get_result()->fetch_assoc();
    $stmtExiste->close();

    if ($clienteExiste) {
        if ($clienteExiste["dni"] === $dni) {
            errorJSON("Ya existe una cuenta con este DNI. Inicia sesión para continuar con tu reserva.");
        }

        if ($clienteExiste["email"] === $email) {
            errorJSON("Ya existe una cuenta con este correo. Inicia sesión para continuar con tu reserva.");
        }

        if ($clienteExiste["numero_whatsapp"] === $numero_whatsapp) {
            errorJSON("Ya existe una cuenta con este WhatsApp. Inicia sesión para continuar con tu reserva.");
        }

        errorJSON("Ya existe una cuenta con esos datos. Inicia sesión para continuar.");
    }

    $sqlInsertCliente = "INSERT INTO cliente (nombres, dni, numero_whatsapp, email)
                         VALUES (?, ?, ?, ?)";

    $stmtInsertCliente = $cn->prepare($sqlInsertCliente);

    if (!$stmtInsertCliente) {
        errorJSON("Error al registrar cliente.");
    }

    $stmtInsertCliente->bind_param("ssss", $nombres, $dni, $numero_whatsapp, $email);

    if (!$stmtInsertCliente->execute()) {
        $stmtInsertCliente->close();
        errorJSON("No se pudo registrar el cliente.");
    }

    $id_cliente = $cn->insert_id;
    $stmtInsertCliente->close();
}

/* MONTO */
$t0 = strtotime($fecha_inicio);
$t1 = strtotime($fecha_fin);

if ($tipo_reserva === 'HORA') {
    $horas = ($t1 - $t0) / 3600;
    $monto_total = round($horas * (float)$producto['precio_hora'], 2);
} else {
    $dias = ceil(($t1 - $t0) / 86400);
    $monto_total = round($dias * (float)$producto['precio_dia'], 2);
}

$deposito = 0.00;
$km_inicio = null;
$observaciones = '';
$horario_disponibilidad = '';
$estado_vehiculo_salida = '';

/* INSERTAR RESERVA */
$sqlReserva = "INSERT INTO reserva
    (id_producto, id_cliente, fecha_reserva, fecha_inicio, fecha_fin, tipo_reserva,
     km_inicio, monto_total, deposito, observaciones, horario_disponibilidad, estado_vehiculo_salida)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmtReserva = $cn->prepare($sqlReserva);

if (!$stmtReserva) {
    errorJSON("Error al preparar la reserva.");
}

$stmtReserva->bind_param(
    "iissssiddsss",
    $id_producto,
    $id_cliente,
    $fecha_reserva,
    $fecha_inicio,
    $fecha_fin,
    $tipo_reserva,
    $km_inicio,
    $monto_total,
    $deposito,
    $observaciones,
    $horario_disponibilidad,
    $estado_vehiculo_salida
);

if (!$stmtReserva->execute()) {
    $stmtReserva->close();
    errorJSON("Error al guardar la reserva.");
}

$reserva_id = $stmtReserva->insert_id;
$stmtReserva->close();

/* PAYLOAD */
$payload = [
    "reserva_id" => $reserva_id,
    "id_cliente" => $id_cliente,
    "id_producto" => $id_producto,

    "tipo_publicador" => $tipo_publicador,
    "arrendador_nombre" => $nombre_arrendador,
    "arrendador_whatsapp" => $producto['arrendador_whatsapp'] ?? '',
    "arrendador_email" => $producto['arrendador_email'] ?? '',

    "nombre" => $nombres,
    "dni" => $dni,
    "email" => $email,
    "celular" => $numero_whatsapp,
    "numero_whatsapp" => $numero_whatsapp,
    "ciudad" => $ciudad,
    "concesionario" => $concesionario,
    "vehiculo" => $producto['nombre_producto'],
    "placa" => $producto['placa'] ?? '',
    "marca" => $producto['marca'] ?? '',
    "modelo" => $producto['modelo'] ?? '',
    "tipo" => $tipo_reserva,
    "tipo_reserva" => $tipo_reserva,
    "fecha_reserva" => $fecha_reserva,
    "fecha_inicio" => $fecha_inicio,
    "fecha_fin" => $fecha_fin,
    "monto_total" => $monto_total
];

$makeUrl = "https://hook.us2.make.com/qe7cbi1uwgh2fsng72givfwk7g41qn28";
$zapierUrl = "https://hooks.zapier.com/hooks/catch/27012619/un5dg0l/";

$resMake = enviarWebhookJSON($makeUrl, $payload);
$resZapier = enviarWebhookJSON($zapierUrl, $payload);

echo json_encode([
    "status" => "ok",
    "msg" => "Reserva enviada correctamente.",
    "reserva_id" => $reserva_id,
    "auto" => $producto['nombre_producto'],
    "monto_total" => $monto_total,
    "tipo_publicador" => $tipo_publicador,
    "concesionario" => $concesionario,
    "webhook_make" => $resMake['ok'] ? "enviado" : "pendiente",
    "webhook_zapier" => $resZapier['ok'] ? "enviado" : "pendiente"
]);
exit();