<?php
session_name("RENTAOO_ARRENDADOR");
session_start();

header('Content-Type: application/json; charset=utf-8');

require_once("../models/conexion.php");

if (!isset($_SESSION["arrendador_web"])) {
    echo json_encode([
        "ok" => false,
        "msg" => "Sesión de arrendador no encontrada."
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
        "msg" => "Error de conexión."
    ]);
    exit;
}

$accion = $_GET["accion"] ?? $_POST["accion"] ?? "listar";

if ($accion === "usar_beneficio") {
    $id_beneficio = (int)($_POST["id_beneficio"] ?? 0);

    if ($id_beneficio <= 0) {
        echo json_encode([
            "ok" => false,
            "msg" => "Beneficio inválido."
        ]);
        exit;
    }

    $sqlBeneficio = "SELECT 
                        b.id_beneficio,
                        b.titulo,
                        b.valor_beneficio,
                        b.tipo_beneficio,
                        b.cantidad_total,
                        b.cantidad_usada,
                        e.nombre_empresa,
                        e.telefono,
                        e.email,
                        e.direccion,
                        e.ciudad
                    FROM beneficios_arrendador b
                    INNER JOIN empresas_aliadas e 
                        ON e.id_empresa = b.id_empresa
                    WHERE b.id_beneficio = ?
                    AND b.estado = 'ACTIVO'
                    LIMIT 1";

    $stmt = $db->prepare($sqlBeneficio);

    if (!$stmt) {
        echo json_encode([
            "ok" => false,
            "msg" => "Error preparando consulta: " . $db->error
        ]);
        exit;
    }

    $stmt->bind_param("i", $id_beneficio);
    $stmt->execute();
    $beneficio = $stmt->get_result()->fetch_assoc();

    if (!$beneficio) {
        echo json_encode([
            "ok" => false,
            "msg" => "Beneficio no encontrado o inactivo."
        ]);
        exit;
    }

    $disponibles = (int)$beneficio["cantidad_total"] - (int)$beneficio["cantidad_usada"];

    if ($disponibles <= 0) {
        echo json_encode([
            "ok" => false,
            "msg" => "Este beneficio ya se agotó."
        ]);
        exit;
    }

    $sqlExiste = "SELECT id_uso 
                  FROM beneficios_usados
                  WHERE id_beneficio = ?
                  AND id_arrendador = ?
                  LIMIT 1";

    $stmtExiste = $db->prepare($sqlExiste);

    if (!$stmtExiste) {
        echo json_encode([
            "ok" => false,
            "msg" => "Error validando beneficio usado: " . $db->error
        ]);
        exit;
    }

    $stmtExiste->bind_param("ii", $id_beneficio, $id_arrendador);
    $stmtExiste->execute();
    $resExiste = $stmtExiste->get_result();

    if ($resExiste && $resExiste->num_rows > 0) {
        echo json_encode([
            "ok" => false,
            "msg" => "Ya usaste este beneficio. Espera su renovación."
        ]);
        exit;
    }

    $codigo = "RENTAOO-" . strtoupper(substr(md5(uniqid('', true)), 0, 8));
    $fechaDisponible = date("Y-m-d");
    $fechaExpiracion = date("Y-m-d", strtotime("+7 days"));
    $estadoUso = "USADO";
    $vecesUsado = 1;
    $observaciones = "Beneficio usado desde el panel del arrendador.";

    $db->begin_transaction();

    try {
        $sqlUpdate = "UPDATE beneficios_arrendador
                      SET cantidad_usada = cantidad_usada + 1
                      WHERE id_beneficio = ?
                      AND cantidad_usada < cantidad_total
                      AND estado = 'ACTIVO'";

        $stmtUpdate = $db->prepare($sqlUpdate);

        if (!$stmtUpdate) {
            throw new Exception("Error actualizando cupos.");
        }

        $stmtUpdate->bind_param("i", $id_beneficio);
        $stmtUpdate->execute();

        if ($stmtUpdate->affected_rows <= 0) {
            throw new Exception("Beneficio agotado.");
        }

        $sqlInsert = "INSERT INTO beneficios_usados
                    (
                        id_beneficio,
                        id_arrendador,
                        codigo_beneficio,
                        estado,
                        fecha_disponible_desde,
                        fecha_expiracion,
                        veces_usado,
                        observaciones
                    )
                    VALUES
                    (?,?,?,?,?,?,?,?)";

        $stmtInsert = $db->prepare($sqlInsert);

        if (!$stmtInsert) {
            throw new Exception("Error preparando registro.");
        }

        $stmtInsert->bind_param(
            "iissssis",
            $id_beneficio,
            $id_arrendador,
            $codigo,
            $estadoUso,
            $fechaDisponible,
            $fechaExpiracion,
            $vecesUsado,
            $observaciones
        );

        if (!$stmtInsert->execute()) {
            throw new Exception("No se pudo registrar el uso del beneficio.");
        }

        $db->commit();

    } catch (Exception $e) {
        $db->rollback();

        echo json_encode([
            "ok" => false,
            "msg" => $e->getMessage()
        ]);
        exit;
    }

    $telefono = preg_replace('/\D+/', '', $beneficio["telefono"] ?? "");

    if ($telefono !== "" && strlen($telefono) === 9) {
        $telefono = "51" . $telefono;
    }

    $nombreArrendador = trim(($arrendador["nombres"] ?? "") . " " . ($arrendador["apellidos"] ?? ""));

    $mensaje = "Hola, soy " . $nombreArrendador .
        ". Quiero usar un beneficio de Rentaoo.\n\n" .
        "Empresa: " . $beneficio["nombre_empresa"] . "\n" .
        "Beneficio: " . $beneficio["titulo"] . "\n" .
        "Tipo: " . $beneficio["tipo_beneficio"] . "\n" .
        "Valor: " . $beneficio["valor_beneficio"] . "\n" .
        "Código: " . $codigo . "\n\n" .
        "Por favor confírmame cómo puedo hacerlo efectivo.";

    $urlWhatsapp = $telefono !== ""
        ? "https://wa.me/" . $telefono . "?text=" . urlencode($mensaje)
        : "";

    echo json_encode([
        "ok" => true,
        "msg" => "Beneficio usado correctamente.",
        "codigo" => $codigo,
        "whatsapp" => $urlWhatsapp
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$sqlReservas = "SELECT COUNT(*) AS total
                FROM reserva r
                INNER JOIN producto p ON p.id_producto = r.id_producto
                WHERE p.id_arrendador = ?
                AND r.estado_reserva IN ('APROBADA','FINALIZADA')";

$stmt = $db->prepare($sqlReservas);
$stmt->bind_param("i", $id_arrendador);
$stmt->execute();
$resReservas = $stmt->get_result()->fetch_assoc();

$totalReservas = (int)($resReservas["total"] ?? 0);

$calificacion = 0.0;
$nivelActual = "BRONCE";

if ($totalReservas >= 10 && $calificacion >= 4.7) {
    $nivelActual = "ELITE";
} elseif ($totalReservas >= 5 && $calificacion >= 4.3) {
    $nivelActual = "ORO";
} elseif ($totalReservas >= 3 && $calificacion >= 4.0) {
    $nivelActual = "PLATA";
}

$ordenNiveles = [
    "BRONCE" => 1,
    "PLATA" => 2,
    "ORO" => 3,
    "ELITE" => 4
];

$sql = "SELECT 
            b.*,
            (b.cantidad_total - b.cantidad_usada) AS cantidad_disponible,

            e.nombre_empresa,
            e.tipo_empresa,
            e.logo,
            e.imagen_local,
            e.telefono,
            e.email,
            e.direccion,
            e.ciudad,
            e.google_maps,
            e.descripcion AS descripcion_empresa,

            bu.id_uso,
            bu.estado AS estado_uso,
            bu.fecha_expiracion,
            bu.veces_usado

        FROM beneficios_arrendador b

        INNER JOIN empresas_aliadas e 
            ON e.id_empresa = b.id_empresa

        LEFT JOIN beneficios_usados bu 
            ON bu.id_beneficio = b.id_beneficio
            AND bu.id_arrendador = $id_arrendador

        WHERE b.estado = 'ACTIVO'
        AND (
    b.cantidad_total IS NULL
    OR b.cantidad_total = 0
    OR b.cantidad_usada < b.cantidad_total
)
        AND e.estado = 'ACTIVO'

        AND (
            b.fecha_inicio = '0000-00-00'
            OR b.fecha_inicio IS NULL
            OR CURDATE() >= b.fecha_inicio
        )

        AND (
            b.fecha_fin = '0000-00-00'
            OR b.fecha_fin IS NULL
            OR CURDATE() <= b.fecha_fin
        )

        ORDER BY b.id_beneficio DESC";

$resultado = $db->query($sql);

if (!$resultado) {
    echo json_encode([
        "ok" => false,
        "msg" => "Error consultando beneficios: " . $db->error
    ]);
    exit;
}

$beneficios = [];

while ($row = $resultado->fetch_assoc()) {
    $nivelBeneficio = $row["nivel_requerido"];

    $cumpleNivel = ($ordenNiveles[$nivelActual] ?? 1) >= ($ordenNiveles[$nivelBeneficio] ?? 1);
    $cumpleReservas = $totalReservas >= (int)$row["reservas_minimas"];
    $cumpleCalificacion = $calificacion >= (float)$row["calificacion_minima"];

    if ($cumpleNivel && $cumpleReservas && $cumpleCalificacion) {
        $beneficios[] = $row;
    }
}

echo json_encode([
    "ok" => true,
    "nivel_actual" => $nivelActual,
    "reservas" => $totalReservas,
    "calificacion" => $calificacion,
    "data" => $beneficios
], JSON_UNESCAPED_UNICODE);