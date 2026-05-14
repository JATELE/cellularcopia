<?php
header("Content-Type: application/json; charset=utf-8");

require_once(__DIR__ . "/../models/conexion.php");

$cn = new Conexion();
$cn->conectar();
$db = $cn->getConexion();

if (!$db) {
    echo json_encode([
        "ok" => false,
        "msg" => "Error de conexión a la base de datos."
    ]);
    exit;
}

function respuesta($ok, $msg)
{
    echo json_encode([
        "ok" => $ok,
        "msg" => $msg
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$accion = $_POST["accion"] ?? "";

$dni = trim($_POST["dni"] ?? "");
$nombres = trim($_POST["nombres"] ?? "");
$apellidos = trim($_POST["apellidos"] ?? "");
$email = trim(strtolower($_POST["email"] ?? ""));
$numero_whatsapp = trim($_POST["numero_whatsapp"] ?? "");

if ($accion === "") {
    respuesta(false, "Acción no válida.");
}

if ($dni === "" || $nombres === "" || $email === "") {
    respuesta(false, "Completa los campos obligatorios.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respuesta(false, "Ingresa un correo válido.");
}

switch ($accion) {

    case "registrar_cliente":

        $stmt = $db->prepare("SELECT id_cliente FROM cliente WHERE dni = ? OR email = ? LIMIT 1");

        if (!$stmt) {
            respuesta(false, "Error al validar cliente: " . $db->error);
        }

        $stmt->bind_param("ss", $dni, $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows > 0) {
            respuesta(false, "El DNI o correo ya se encuentra registrado como cliente.");
        }

        $nombreCompleto = trim($nombres . " " . $apellidos);

        $stmt = $db->prepare("INSERT INTO cliente 
            (dni, nombres, email, numero_whatsapp, estado) 
            VALUES (?, ?, ?, ?, 'ACTIVO')");

        if (!$stmt) {
            respuesta(false, "Error al preparar el registro del cliente: " . $db->error);
        }

        $stmt->bind_param(
            "ssss",
            $dni,
            $nombreCompleto,
            $email,
            $numero_whatsapp
        );

        if ($stmt->execute()) {
            respuesta(true, "Tu cuenta de cliente fue registrada correctamente. Ahora puedes iniciar sesión usando tu correo y DNI.");
        }

        respuesta(false, "No se pudo registrar el cliente: " . $stmt->error);
        break;

    case "registrar_arrendador":

        $direccion = trim($_POST["direccion"] ?? "");
        $licencia_conducir = trim($_POST["licencia_conducir"] ?? "");

        if ($apellidos === "") {
            respuesta(false, "Completa los apellidos.");
        }

        $stmt = $db->prepare("SELECT id_arrendador FROM arrendador WHERE dni = ? OR email = ? LIMIT 1");

        if (!$stmt) {
            respuesta(false, "Error al validar arrendador: " . $db->error);
        }

        $stmt->bind_param("ss", $dni, $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows > 0) {
            respuesta(false, "El DNI o correo ya se encuentra registrado como arrendador.");
        }

        $stmt = $db->prepare("INSERT INTO arrendador 
            (nombres, apellidos, dni, numero_whatsapp, email, direccion, licencia_conducir, estado) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 'ACTIVO')");

        if (!$stmt) {
            respuesta(false, "Error al preparar el registro del arrendador: " . $db->error);
        }

        $stmt->bind_param(
            "sssssss",
            $nombres,
            $apellidos,
            $dni,
            $numero_whatsapp,
            $email,
            $direccion,
            $licencia_conducir
        );

        if ($stmt->execute()) {
            respuesta(true, "Tu cuenta de arrendador fue registrada correctamente.");
        }

        respuesta(false, "No se pudo registrar el arrendador: " . $stmt->error);
        break;

    default:
        respuesta(false, "Acción no reconocida.");
        break;
}