<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

require_once("../models/conexion.php");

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

$id_reserva = (int)($_POST["id_reserva"] ?? 0);
$id_cliente = (int)($_POST["id_cliente"] ?? 0);
$id_producto = (int)($_POST["id_producto"] ?? 0);
$puntuacion = (float)($_POST["puntuacion"] ?? 0);
$comentario = trim($_POST["comentario"] ?? "");

if ($id_arrendador <= 0) {
    responder(false, "Arrendador no válido.");
}

if ($id_reserva <= 0 || $id_cliente <= 0 || $id_producto <= 0) {
    responder(false, "Datos incompletos para calificar.");
}

if ($puntuacion < 1 || $puntuacion > 5) {
    responder(false, "Selecciona una puntuación válida.");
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
                    r.id_cliente,
                    r.id_producto,
                    p.id_arrendador
               FROM reserva r
               INNER JOIN producto p 
                    ON p.id_producto = r.id_producto
               WHERE r.id_reserva = ?
               AND r.id_cliente = ?
               AND r.id_producto = ?
               AND p.id_arrendador = ?
               LIMIT 1";

$stmtValidar = $db->prepare($sqlValidar);

if (!$stmtValidar) {
    responder(false, "Error preparando validación: " . $db->error);
}

$stmtValidar->bind_param(
    "iiii",
    $id_reserva,
    $id_cliente,
    $id_producto,
    $id_arrendador
);

$stmtValidar->execute();
$resValidar = $stmtValidar->get_result();
$reserva = $resValidar->fetch_assoc();
$stmtValidar->close();

if (!$reserva) {
    responder(false, "No tienes permiso para calificar esta reserva.");
}

$estadoReserva = strtoupper(trim($reserva["estado_reserva"] ?? ""));

if ($estadoReserva !== "FINALIZADA") {
    responder(false, "Solo puedes calificar clientes de reservas finalizadas.");
}

$sqlExiste = "SELECT id_calificacion
              FROM calificaciones_cliente
              WHERE id_reserva = ?
              AND id_arrendador = ?
              LIMIT 1";

$stmtExiste = $db->prepare($sqlExiste);

if (!$stmtExiste) {
    responder(false, "Error validando calificación existente: " . $db->error);
}

$stmtExiste->bind_param("ii", $id_reserva, $id_arrendador);
$stmtExiste->execute();
$resExiste = $stmtExiste->get_result();

if ($resExiste && $resExiste->num_rows > 0) {
    $stmtExiste->close();
    responder(false, "Ya calificaste a este cliente en esta reserva.");
}

$stmtExiste->close();

$sqlInsert = "INSERT INTO calificaciones_cliente
                (
                    id_reserva,
                    id_cliente,
                    id_arrendador,
                    id_producto,
                    puntuacion,
                    comentario,
                    estado
                )
              VALUES
                (?, ?, ?, ?, ?, ?, 'VISIBLE')";

$stmtInsert = $db->prepare($sqlInsert);

if (!$stmtInsert) {
    responder(false, "Error preparando registro: " . $db->error);
}

$stmtInsert->bind_param(
    "iiiids",
    $id_reserva,
    $id_cliente,
    $id_arrendador,
    $id_producto,
    $puntuacion,
    $comentario
);

if ($stmtInsert->execute()) {
    $stmtInsert->close();
    responder(true, "Calificación del cliente guardada correctamente.");
}

$error = $stmtInsert->error;
$stmtInsert->close();

responder(false, "No se pudo guardar la calificación. " . $error);