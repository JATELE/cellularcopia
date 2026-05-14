<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once("../models/CalificacionAuto.php");

function responder($status, $msg)
{
    echo json_encode([
        "status" => $status,
        "msg" => $msg
    ]);
    exit;
}

if (!isset($_SESSION["cliente_web"])) {
    responder("error", "Debes iniciar sesión como cliente.");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    responder("error", "Acceso inválido.");
}

$id_cliente = (int)($_SESSION["cliente_web"]["id_cliente"] ?? 0);
$id_producto = (int)($_POST["id_producto"] ?? 0);
$id_reserva = (int)($_POST["id_reserva"] ?? 0);
$puntuacion = (int)($_POST["puntuacion"] ?? 0);
$comentario = trim($_POST["comentario"] ?? "");

if ($id_cliente <= 0 || $id_producto <= 0 || $id_reserva <= 0) {
    responder("error", "Datos incompletos.");
}

if ($puntuacion < 1 || $puntuacion > 5) {
    responder("error", "Selecciona una puntuación válida.");
}

$obj = new CalificacionAuto();
$resp = $obj->registrar(
    $id_producto,
    $id_cliente,
    $id_reserva,
    $puntuacion,
    $comentario
);

if ($resp["ok"]) {
    responder("ok", $resp["msg"]);
}

responder("error", $resp["msg"]);
?>