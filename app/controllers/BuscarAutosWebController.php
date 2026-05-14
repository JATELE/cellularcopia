<?php
header('Content-Type: application/json; charset=utf-8');

require_once(__DIR__ . "/../models/conexion.php");

$cn = new Conexion();
$cn->conectar();
$db = $cn->getConexion();

if (!$db) {
    echo json_encode([
        "status" => "error",
        "msg" => "Error de conexión a la base de datos."
    ]);
    exit;
}

function limpiar($v) {
    return trim((string)($v ?? ""));
}

$buscar       = limpiar($_POST["buscar"] ?? "");
$ciudad       = limpiar($_POST["ciudad"] ?? "");
$tienda       = limpiar($_POST["tienda"] ?? "");
$pasajeros    = limpiar($_POST["pasajeros"] ?? "");
$transmision  = limpiar($_POST["transmision"] ?? "");
$categoria    = limpiar($_POST["categoria"] ?? "");
$tipoPrecio   = limpiar($_POST["tipoPrecio"] ?? "DIA");
$precioMin    = limpiar($_POST["precioMin"] ?? "");
$precioMax    = limpiar($_POST["precioMax"] ?? "");
$fechaInicio  = limpiar($_POST["fechaInicio"] ?? "");
$fechaFin     = limpiar($_POST["fechaFin"] ?? "");

$BASE_IMG = "../uploads/productos/";
$NO_IMG = "img/no-car.webp";

$sql = "
    SELECT 
        p.id_producto,
        p.id_tienda,
        p.id_arrendador,
        p.nombre_producto,
        p.modelo,
        p.anio,
        p.marca,
        p.categoria,
        p.pasajeros,
        p.transmision,
        p.color,
        p.placa,
        p.imagen,
        p.precio_dia,
        p.precio_hora,
        p.estado,

        t.nombre_tienda,

        a.nombres AS arrendador_nombres,
        a.apellidos AS arrendador_apellidos,

        CASE 
            WHEN p.id_arrendador IS NOT NULL THEN a.ciudad
            ELSE t.ciudad
        END AS ciudad,

        CASE 
            WHEN p.id_arrendador IS NOT NULL 
            THEN CONCAT(a.nombres, ' ', a.apellidos)
            ELSE t.nombre_tienda
        END AS nombre_publicador,

        CASE 
            WHEN p.id_arrendador IS NOT NULL THEN 'ARRENDADOR'
            ELSE 'TIENDA'
        END AS tipo_publicador,

        COALESCE(cal.promedio_calificacion, 0) AS promedio_calificacion,
        COALESCE(cal.total_calificaciones, 0) AS total_calificaciones,
        COALESCE(res.total_reservas, 0) AS total_reservas

    FROM producto p
    LEFT JOIN tienda t ON t.id_tienda = p.id_tienda
    LEFT JOIN arrendador a ON a.id_arrendador = p.id_arrendador

    LEFT JOIN (
        SELECT 
            id_producto,
            AVG(puntuacion) AS promedio_calificacion,
            COUNT(*) AS total_calificaciones
        FROM calificaciones_auto
        GROUP BY id_producto
    ) cal ON cal.id_producto = p.id_producto

    LEFT JOIN (
        SELECT 
            id_producto,
            COUNT(*) AS total_reservas
        FROM reserva
        WHERE estado_reserva IN ('PROCESO','APROBADA','FINALIZADA')
        GROUP BY id_producto
    ) res ON res.id_producto = p.id_producto

    WHERE p.estado = 'DISPONIBLE'
";

$params = [];
$types = "";

if ($buscar !== "") {
    $sql .= "
        AND (
            p.nombre_producto LIKE ?
            OR p.marca LIKE ?
            OR p.modelo LIKE ?
            OR p.placa LIKE ?
            OR t.nombre_tienda LIKE ?
            OR CONCAT(a.nombres, ' ', a.apellidos) LIKE ?
        )
    ";

    $like = "%{$buscar}%";
    for ($i = 0; $i < 6; $i++) {
        $params[] = $like;
        $types .= "s";
    }
}

if ($ciudad !== "") {
    $sql .= "
        AND (
            CASE 
                WHEN p.id_arrendador IS NOT NULL THEN a.ciudad
                ELSE t.ciudad
            END
        ) = ?
    ";
    $params[] = $ciudad;
    $types .= "s";
}

if ($tienda !== "") {
    $sql .= " AND t.nombre_tienda = ? ";
    $params[] = $tienda;
    $types .= "s";
}

if ($pasajeros !== "") {
    $sql .= " AND p.pasajeros = ? ";
    $params[] = (int)$pasajeros;
    $types .= "i";
}

if ($transmision !== "") {
    $sql .= " AND p.transmision = ? ";
    $params[] = $transmision;
    $types .= "s";
}

if ($categoria !== "") {
    $sql .= " AND p.categoria = ? ";
    $params[] = $categoria;
    $types .= "s";
}

if ($precioMin !== "" && is_numeric($precioMin)) {
    if ($tipoPrecio === "HORA") {
        $sql .= " AND p.precio_hora >= ? ";
    } else {
        $sql .= " AND p.precio_dia >= ? ";
    }

    $params[] = (float)$precioMin;
    $types .= "d";
}

if ($precioMax !== "" && is_numeric($precioMax)) {
    if ($tipoPrecio === "HORA") {
        $sql .= " AND p.precio_hora <= ? ";
    } else {
        $sql .= " AND p.precio_dia <= ? ";
    }

    $params[] = (float)$precioMax;
    $types .= "d";
}

if ($fechaInicio !== "" && $fechaFin !== "") {
    $inicio = $fechaInicio . " 00:00:00";
    $fin = $fechaFin . " 23:59:59";

    $sql .= "
        AND NOT EXISTS (
            SELECT 1
            FROM reserva r2
            WHERE r2.id_producto = p.id_producto
            AND r2.estado_reserva IN ('PROCESO','APROBADA')
            AND r2.fecha_inicio <= ?
            AND r2.fecha_fin >= ?
        )
    ";

    $params[] = $fin;
    $params[] = $inicio;
    $types .= "ss";
}

$sql .= "
    ORDER BY 
        promedio_calificacion DESC,
        total_calificaciones DESC,
        total_reservas DESC,
        p.id_producto DESC
";

$stmt = $db->prepare($sql);

if (!$stmt) {
    echo json_encode([
        "status" => "error",
        "msg" => "Error preparando consulta: " . $db->error
    ]);
    exit;
}

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$resultado = $stmt->get_result();

$autos = [];

while ($row = $resultado->fetch_assoc()) {
    $row["imagen_url"] = !empty($row["imagen"]) ? $BASE_IMG . $row["imagen"] : $NO_IMG;
    $row["precio_dia"] = (float)$row["precio_dia"];
    $row["precio_hora"] = (float)$row["precio_hora"];
    $row["promedio_calificacion"] = round((float)$row["promedio_calificacion"], 1);
    $row["total_calificaciones"] = (int)$row["total_calificaciones"];
    $row["total_reservas"] = (int)$row["total_reservas"];

    $autos[] = $row;
}

echo json_encode([
    "status" => "ok",
    "total" => count($autos),
    "autos" => $autos
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
exit;