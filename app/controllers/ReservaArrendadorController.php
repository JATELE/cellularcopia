<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_name("RENTAOO_ARRENDADOR");
session_start();

require_once("../models/conexion.php");

header('Content-Type: application/json; charset=utf-8');

function responder($ok, $msg)
{
    echo json_encode([
        "ok" => $ok,
        "msg" => $msg
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!isset($_SESSION["arrendador_web"])) {
    responder(false, "Sesión no válida. Vuelve a iniciar sesión.");
}

$arrendador = $_SESSION["arrendador_web"];
$id_arrendador = (int)($arrendador["id_arrendador"] ?? 0);

if ($id_arrendador <= 0) {
    responder(false, "Arrendador no válido.");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    responder(false, "Acceso inválido.");
}

$id_reserva = (int)($_POST["id_reserva"] ?? 0);
$accion = trim($_POST["accion"] ?? "");

if ($id_reserva <= 0) {
    responder(false, "Reserva no válida.");
}

if (!in_array($accion, ["aprobar", "rechazar", "finalizar"], true)) {
    responder(false, "Acción no válida.");
}

if ($accion === "aprobar") {
    $nuevo_estado = "APROBADA";
} elseif ($accion === "rechazar") {
    $nuevo_estado = "RECHAZADA";
} elseif ($accion === "finalizar") {
    $nuevo_estado = "FINALIZADA";
} else {
    responder(false, "Acción no válida.");
}

$cn = new Conexion();
$cn->conectar();
$db = $cn->getConexion();

if (!$db) {
    responder(false, "Error de conexión a la base de datos.");
}

$sqlValidar = "SELECT
                    r.id_reserva,
                    r.estado_reserva,
                    r.fecha_fin,
                    p.id_arrendador,
                    p.nombre_producto
                FROM reserva r
                INNER JOIN producto p
                    ON p.id_producto = r.id_producto
                WHERE r.id_reserva = ?
                  AND p.id_arrendador = ?
                LIMIT 1";

$stmtValidar = $db->prepare($sqlValidar);

if (!$stmtValidar) {
    responder(false, "Error al validar la reserva.");
}

$stmtValidar->bind_param("ii", $id_reserva, $id_arrendador);
$stmtValidar->execute();

$resValidar = $stmtValidar->get_result();
$reserva = $resValidar->fetch_assoc();

$stmtValidar->close();

if (!$reserva) {
    responder(false, "No tienes permiso para modificar esta reserva.");
}

$estado_actual = strtoupper(trim($reserva["estado_reserva"] ?? ""));

/*
    Reglas:
    - aprobar/rechazar solo desde PROCESO
    - finalizar solo desde APROBADA
*/
if (($accion === "aprobar" || $accion === "rechazar") && $estado_actual !== "PROCESO") {
    responder(false, "Solo puedes aprobar o rechazar reservas en estado PROCESO.");
}

if ($accion === "finalizar" && $estado_actual !== "APROBADA") {
    responder(false, "Solo puedes finalizar reservas en estado APROBADA.");
}

/*
    Opcional recomendado:
    Evita finalizar antes de la fecha fin.
    Si quieres permitir finalizar manualmente antes, borra este bloque.
*/
if ($accion === "finalizar") {
    $fecha_fin = $reserva["fecha_fin"] ?? null;

    if (!empty($fecha_fin) && strtotime($fecha_fin) > time()) {
        responder(false, "Aún no puedes finalizar esta reserva porque la fecha de fin todavía no ha terminado.");
    }
}

$sqlUpdate = "UPDATE reserva
              SET estado_reserva = ?
              WHERE id_reserva = ?";

$stmtUpdate = $db->prepare($sqlUpdate);

if (!$stmtUpdate) {
    responder(false, "Error al preparar la actualización.");
}

$stmtUpdate->bind_param("si", $nuevo_estado, $id_reserva);

if ($stmtUpdate->execute()) {
    $stmtUpdate->close();

    responder(
        true,
        "La reserva fue actualizada correctamente a " . $nuevo_estado . "."
    );
}

$error = $stmtUpdate->error;
$stmtUpdate->close();

responder(false, "No se pudo actualizar la reserva. " . $error);