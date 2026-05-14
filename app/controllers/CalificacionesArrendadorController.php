<?php
session_name("RENTAOO_ARRENDADOR");
session_start();

header('Content-Type: application/json; charset=utf-8');
require_once("../models/conexion.php");

if (!isset($_SESSION["arrendador_web"])) {
    echo json_encode([
        "ok" => false,
        "msg" => "Sesi¨®n de arrendador no encontrada."
    ]);
    exit;
}

$arrendador = $_SESSION["arrendador_web"];
$id_arrendador = (int)($arrendador["id_arrendador"] ?? 0);

$cn = new Conexion();
$cn->conectar();
$db = $cn->getConexion();

if (!$db) {
    echo json_encode([
        "ok" => false,
        "msg" => "Error de conexi¨®n."
    ]);
    exit;
}

$sqlResumen = "SELECT 
                    COUNT(ca.id_calificacion) AS total_resenas,
                    COUNT(DISTINCT ca.id_producto) AS autos_calificados,
                    IFNULL(ROUND(AVG(ca.puntuacion), 1), 0) AS promedio_general
               FROM calificaciones_auto ca
               INNER JOIN producto p ON p.id_producto = ca.id_producto
               WHERE p.id_arrendador = ?";

$stmtResumen = $db->prepare($sqlResumen);

if (!$stmtResumen) {
    echo json_encode([
        "ok" => false,
        "msg" => "Error preparando resumen: " . $db->error
    ]);
    exit;
}

$stmtResumen->bind_param("i", $id_arrendador);
$stmtResumen->execute();
$resumen = $stmtResumen->get_result()->fetch_assoc();

$sqlAutos = "SELECT
                p.id_producto,
                p.nombre_producto,
                p.marca,
                p.modelo,
                p.placa,
                p.imagen,
                p.categoria,
                p.pasajeros,
                p.transmision,
                p.precio_dia,
                p.precio_hora,
                COUNT(ca.id_calificacion) AS total_resenas,
                IFNULL(ROUND(AVG(ca.puntuacion), 1), 0) AS promedio
            FROM producto p
            INNER JOIN calificaciones_auto ca 
                ON ca.id_producto = p.id_producto
            WHERE p.id_arrendador = ?
            GROUP BY 
                p.id_producto,
                p.nombre_producto,
                p.marca,
                p.modelo,
                p.placa,
                p.imagen,
                p.categoria,
                p.pasajeros,
                p.transmision,
                p.precio_dia,
                p.precio_hora
            ORDER BY promedio DESC";

$stmtAutos = $db->prepare($sqlAutos);

if (!$stmtAutos) {
    echo json_encode([
        "ok" => false,
        "msg" => "Error preparando autos: " . $db->error
    ]);
    exit;
}

$stmtAutos->bind_param("i", $id_arrendador);
$stmtAutos->execute();
$resAutos = $stmtAutos->get_result();

$autos = [];

while ($auto = $resAutos->fetch_assoc()) {
    $idProducto = (int)$auto["id_producto"];

    $sqlComentarios = "SELECT
                            ca.puntuacion,
                            ca.comentario,
                            ca.created_at,
                            c.nombres
                       FROM calificaciones_auto ca
                       INNER JOIN cliente c 
                            ON c.id_cliente = ca.id_cliente
                       WHERE ca.id_producto = ?
                       ORDER BY ca.id_calificacion DESC
                       LIMIT 3";

    $stmtComentarios = $db->prepare($sqlComentarios);
    $stmtComentarios->bind_param("i", $idProducto);
    $stmtComentarios->execute();
    $resComentarios = $stmtComentarios->get_result();

    $comentarios = [];

    while ($comentario = $resComentarios->fetch_assoc()) {
        $comentarios[] = $comentario;
    }

    $promedio = (float)$auto["promedio"];

    if ($promedio >= 4.5) {
        $nivel = "EXCELENTE";
    } elseif ($promedio >= 4.0) {
        $nivel = "BUENO";
    } elseif ($promedio >= 3.0) {
        $nivel = "REGULAR";
    } else {
        $nivel = "BAJO";
    }

    $auto["nivel"] = $nivel;
    $auto["comentarios"] = $comentarios;

    $autos[] = $auto;
}

echo json_encode([
    "ok" => true,
    "promedio" => $resumen["promedio_general"] ?? "0.0",
    "total" => (int)($resumen["total_resenas"] ?? 0),
    "autos_calificados" => (int)($resumen["autos_calificados"] ?? 0),
    "data" => $autos
], JSON_UNESCAPED_UNICODE);