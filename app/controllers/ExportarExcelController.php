<?php
session_start();

if (!isset($_SESSION["usuario_sesion"])) {
    header("Location: ../index.php");
    exit;
}

require_once("../models/conexion.php");

$cn = new Conexion();
$cn->conectar();
$db = $cn->getConexion();

if (!$db) {
    die("Error de conexión a la base de datos.");
}

$reporte = $_GET["reporte"] ?? "";
$buscar = trim($_GET["buscar"] ?? "");

function likeParam($valor)
{
    return "%" . $valor . "%";
}

$nombreArchivo = "reporte_" . $reporte . "_" . date("Y-m-d_H-i-s") . ".csv";

header("Content-Type: text/csv; charset=UTF-8");
header("Content-Disposition: attachment; filename=\"" . $nombreArchivo . "\"");
header("Pragma: no-cache");
header("Expires: 0");

$salida = fopen("php://output", "w");

fprintf($salida, chr(0xEF).chr(0xBB).chr(0xBF));
fwrite($salida, "sep=;\n");

if ($reporte === "clientes") {

    $sql = "SELECT 
            id_cliente,
            dni,
            nombres,
            direccion_actual,
            edad,
            numero_whatsapp,
            email,
            licencia_numero,
            estado,
            created_at
        FROM cliente";

    if ($buscar !== "") {
        $sql .= " WHERE 
                    dni LIKE ? OR
                    nombres LIKE ? OR
                    direccion_actual LIKE ? OR
                    numero_whatsapp LIKE ? OR
                    email LIKE ? OR
                    licencia_numero LIKE ? OR
                    estado LIKE ?";
    }

    $sql .= " ORDER BY id_cliente DESC";

    $stmt = $db->prepare($sql);

    if ($buscar !== "") {
        $b = likeParam($buscar);
        $stmt->bind_param("sssssss", $b, $b, $b, $b, $b, $b, $b);
    }

    $stmt->execute();
    $res = $stmt->get_result();

    fputcsv($salida, [
        "ID",
        "DNI",
        "Nombres",
        "Direccion",
        "Edad",
        "Numero Telefonico",
        "Correo",
        "Licencia",
        "Estado",
        "Fecha Registro"
    ], ";");

    while ($row = $res->fetch_assoc()) {
        fputcsv($salida, [
            $row["id_cliente"] ?: "-",
            $row["dni"] ?: "-",
            $row["nombres"] ?: "-",
            $row["direccion_actual"] ?: "-",
            $row["edad"] ?: "-",
            $row["numero_whatsapp"] ?: "-",
            $row["email"] ?: "-",
            $row["licencia_numero"] ?: "-",
            $row["estado"] ?: "-",
            $row["created_at"] ?: "-"
        ], ";");
    }

    fclose($salida);
    exit;
}

if ($reporte === "reservas") {

    $sql = "SELECT 
                r.id_reserva,
                r.fecha_reserva,
                r.fecha_inicio,
                r.fecha_fin,
                r.tipo_reserva,
                r.monto_total,
                r.deposito,
                r.estado_reserva,
                r.observaciones,
                r.created_at,

                c.nombres AS cliente,
                c.dni AS dni_cliente,
                c.numero_whatsapp AS whatsapp_cliente,
                c.email AS email_cliente,

                p.nombre_producto AS auto,
                p.marca,
                p.modelo,
                p.placa,

                t.nombre_tienda AS tienda,
                t.ciudad AS ciudad_tienda,

                a.nombres AS arrendador_nombres,
                a.apellidos AS arrendador_apellidos

            FROM reserva r
            INNER JOIN cliente c ON c.id_cliente = r.id_cliente
            INNER JOIN producto p ON p.id_producto = r.id_producto
            LEFT JOIN tienda t ON t.id_tienda = p.id_tienda
            LEFT JOIN arrendador a ON a.id_arrendador = p.id_arrendador";

    if ($buscar !== "") {
        $sql .= " WHERE 
                    c.nombres LIKE ? OR
                    c.dni LIKE ? OR
                    c.numero_whatsapp LIKE ? OR
                    c.email LIKE ? OR
                    p.nombre_producto LIKE ? OR
                    p.marca LIKE ? OR
                    p.modelo LIKE ? OR
                    p.placa LIKE ? OR
                    t.nombre_tienda LIKE ? OR
                    t.ciudad LIKE ? OR
                    a.nombres LIKE ? OR
                    a.apellidos LIKE ? OR
                    r.estado_reserva LIKE ? OR
                    r.tipo_reserva LIKE ?";
    }

    $sql .= " ORDER BY r.id_reserva DESC";

    $stmt = $db->prepare($sql);

    if ($buscar !== "") {
        $b = likeParam($buscar);
        $stmt->bind_param(
            "ssssssssssssss",
            $b, $b, $b, $b, $b, $b, $b,
            $b, $b, $b, $b, $b, $b, $b
        );
    }

    $stmt->execute();
    $res = $stmt->get_result();

    fputcsv($salida, [
        "ID Reserva",
        "Fecha Reserva",
        "Cliente",
        "DNI Cliente",
        "WhatsApp Cliente",
        "Email Cliente",
        "Auto",
        "Marca",
        "Modelo",
        "Placa",
        "Tienda",
        "Ciudad",
        "Arrendador",
        "Inicio",
        "Fin",
        "Tipo",
        "Monto",
        "Depósito",
        "Estado",
        "Observaciones",
        "Creado En"
    ], ";");

    while ($row = $res->fetch_assoc()) {
        fputcsv($salida, [
            $row["id_reserva"] ?: "-",
            $row["fecha_reserva"] ?: "-",
            $row["cliente"] ?: "-",
            $row["dni_cliente"] ?: "-",
            $row["whatsapp_cliente"] ?: "-",
            $row["email_cliente"] ?: "-",
            $row["auto"] ?: "-",
            $row["marca"] ?: "-",
            $row["modelo"] ?: "-",
            $row["placa"] ?: "-",
            $row["tienda"] ?: "-",
            $row["ciudad_tienda"] ?: "-",
            trim(($row["arrendador_nombres"] ?? "") . " " . ($row["arrendador_apellidos"] ?? "")) ?: "-",
            $row["fecha_inicio"] ?: "-",
            $row["fecha_fin"] ?: "-",
            $row["tipo_reserva"] ?: "-",
            $row["monto_total"] ?: "0.00",
            $row["deposito"] ?: "0.00",
            $row["estado_reserva"] ?: "-",
            $row["observaciones"] ?: "-",
            $row["created_at"] ?: "-"
        ], ";");
    }

    fclose($salida);
    exit;
}

if ($reporte === "productos") {

    $sql = "SELECT 
                p.id_producto,
                p.nombre_producto,
                p.marca,
                p.modelo,
                p.anio,
                p.categoria,
                p.pasajeros,
                p.transmision,
                p.color,
                p.placa,
                p.precio_dia,
                p.precio_hora,
                p.estado,
                p.created_at,

                t.nombre_tienda,
                t.ciudad AS ciudad_tienda,

                a.nombres AS arrendador_nombres,
                a.apellidos AS arrendador_apellidos,
                a.dni AS dni_arrendador,
                a.numero_whatsapp AS whatsapp_arrendador,

                COALESCE(ROUND(AVG(ca.puntuacion), 1), 0) AS promedio_calificacion,
                COUNT(DISTINCT ca.id_calificacion) AS total_calificaciones,
                COUNT(DISTINCT r.id_reserva) AS total_reservas

            FROM producto p
            LEFT JOIN tienda t ON t.id_tienda = p.id_tienda
            LEFT JOIN arrendador a ON a.id_arrendador = p.id_arrendador
            LEFT JOIN calificaciones_auto ca ON ca.id_producto = p.id_producto
            LEFT JOIN reserva r ON r.id_producto = p.id_producto";

    if ($buscar !== "") {
        $sql .= " WHERE 
                    p.nombre_producto LIKE ? OR
                    p.marca LIKE ? OR
                    p.modelo LIKE ? OR
                    p.anio LIKE ? OR
                    p.categoria LIKE ? OR
                    p.pasajeros LIKE ? OR
                    p.transmision LIKE ? OR
                    p.color LIKE ? OR
                    p.placa LIKE ? OR
                    p.estado LIKE ? OR
                    t.nombre_tienda LIKE ? OR
                    t.ciudad LIKE ? OR
                    a.nombres LIKE ? OR
                    a.apellidos LIKE ? OR
                    a.dni LIKE ? OR
                    a.numero_whatsapp LIKE ?";
    }

    $sql .= " GROUP BY p.id_producto ORDER BY p.id_producto DESC";

    $stmt = $db->prepare($sql);

    if ($buscar !== "") {
        $b = likeParam($buscar);
        $stmt->bind_param(
            "ssssssssssssssss",
            $b, $b, $b, $b,
            $b, $b, $b, $b,
            $b, $b, $b, $b,
            $b, $b, $b, $b
        );
    }

    $stmt->execute();
    $res = $stmt->get_result();

    fputcsv($salida, [
        "ID",
        "Nombre",
        "Marca",
        "Modelo",
        "Año",
        "Categoría",
        "Pasajeros",
        "Transmisión",
        "Color",
        "Placa",
        "Precio Día",
        "Precio Hora",
        "Calificación",
        "Reseñas",
        "Reservas",
        "Estado",
        "Origen",
        "Tienda",
        "Ciudad Tienda",
        "Arrendador",
        "DNI Arrendador",
        "WhatsApp Arrendador",
        "Fecha Registro"
    ], ";");

    while ($row = $res->fetch_assoc()) {
        $arrendador = trim(($row["arrendador_nombres"] ?? "") . " " . ($row["arrendador_apellidos"] ?? ""));

        $origen = "-";
        if (!empty($row["nombre_tienda"])) {
            $origen = "TIENDA";
        } elseif ($arrendador !== "") {
            $origen = "ARRENDADOR";
        }

        fputcsv($salida, [
            $row["id_producto"] ?: "-",
            $row["nombre_producto"] ?: "-",
            $row["marca"] ?: "-",
            $row["modelo"] ?: "-",
            $row["anio"] ?: "-",
            $row["categoria"] ?: "-",
            $row["pasajeros"] ?: "-",
            $row["transmision"] ?: "-",
            $row["color"] ?: "-",
            $row["placa"] ?: "-",
            $row["precio_dia"] ?: "0.00",
            $row["precio_hora"] ?: "0.00",
            $row["promedio_calificacion"] ?: "0.0",
            $row["total_calificaciones"] ?: "0",
            $row["total_reservas"] ?: "0",
            $row["estado"] ?: "-",
            $origen,
            $row["nombre_tienda"] ?: "-",
            $row["ciudad_tienda"] ?: "-",
            $arrendador !== "" ? $arrendador : "-",
            $row["dni_arrendador"] ?: "-",
            $row["whatsapp_arrendador"] ?: "-",
            $row["created_at"] ?: "-"
        ], ";");
    }

    fclose($salida);
    exit;
}

if ($reporte === "tiendas") {

    $sql = "SELECT 
                id_tienda,
                nombre_tienda,
                ciudad,
                direccion,
                ruc,
                telefono,
                google_maps,
                created_at
            FROM tienda";

    if ($buscar !== "") {
        $sql .= " WHERE 
                    nombre_tienda LIKE ? OR
                    ciudad LIKE ? OR
                    direccion LIKE ? OR
                    ruc LIKE ? OR
                    telefono LIKE ? OR
                    google_maps LIKE ?";
    }

    $sql .= " ORDER BY id_tienda DESC";

    $stmt = $db->prepare($sql);

    if ($buscar !== "") {
        $b = likeParam($buscar);
        $stmt->bind_param("ssssss", $b, $b, $b, $b, $b, $b);
    }

    $stmt->execute();
    $res = $stmt->get_result();

    fputcsv($salida, [
        "ID",
        "Nombre",
        "Ciudad",
        "Dirección",
        "RUC",
        "Teléfono",
        "Google Maps",
        "Fecha Registro"
    ], ";");

    while ($row = $res->fetch_assoc()) {
        fputcsv($salida, [
            $row["id_tienda"] ?: "-",
            $row["nombre_tienda"] ?: "-",
            $row["ciudad"] ?: "-",
            $row["direccion"] ?: "-",
            $row["ruc"] ?: "-",
            $row["telefono"] ?: "-",
            $row["google_maps"] ?: "-",
            $row["created_at"] ?: "-"
        ], ";");
    }

    fclose($salida);
    exit;
}

if ($reporte === "arrendadores") {

    $sql = "SELECT 
                id_arrendador,
                dni,
                nombres,
                apellidos,
                numero_whatsapp,
                email,
                direccion,
                licencia_conducir,
                estado,
                created_at
            FROM arrendador";

    if ($buscar !== "") {
        $sql .= " WHERE 
                    dni LIKE ? OR
                    nombres LIKE ? OR
                    apellidos LIKE ? OR
                    numero_whatsapp LIKE ? OR
                    email LIKE ? OR
                    direccion LIKE ? OR
                    licencia_conducir LIKE ? OR
                    estado LIKE ?";
    }

    $sql .= " ORDER BY id_arrendador DESC";

    $stmt = $db->prepare($sql);

    if ($buscar !== "") {
        $b = likeParam($buscar);
        $stmt->bind_param("ssssssss", $b, $b, $b, $b, $b, $b, $b, $b);
    }

    $stmt->execute();
    $res = $stmt->get_result();

    fputcsv($salida, [
        "ID",
        "DNI",
        "Nombres",
        "Apellidos",
        "WhatsApp",
        "Email",
        "Dirección",
        "Licencia",
        "Estado",
        "Fecha Registro"
    ], ";");

    while ($row = $res->fetch_assoc()) {
        fputcsv($salida, [
            $row["id_arrendador"] ?: "-",
            $row["dni"] ?: "-",
            $row["nombres"] ?: "-",
            $row["apellidos"] ?: "-",
            $row["numero_whatsapp"] ?: "-",
            $row["email"] ?: "-",
            $row["direccion"] ?: "-",
            $row["licencia_conducir"] ?: "-",
            $row["estado"] ?: "-",
            $row["created_at"] ?: "-"
        ], ";");
    }

    fclose($salida);
    exit;
}

if ($reporte === "pagos") {

    $sql = "SELECT 
                pg.id_pago,
                pg.id_reserva,
                pg.monto,
                pg.tipo_pago,
                pg.metodo_pago,
                pg.fecha_pago,
                pg.estado,
                pg.descripcion,

                c.nombres AS cliente,
                c.dni AS dni_cliente,
                c.numero_whatsapp AS whatsapp_cliente,
                c.email AS email_cliente,

                p.nombre_producto AS vehiculo,
                p.marca,
                p.modelo,
                p.placa,

                r.fecha_inicio,
                r.fecha_fin,
                r.estado_reserva

            FROM pagos pg
            INNER JOIN reserva r ON r.id_reserva = pg.id_reserva
            INNER JOIN cliente c ON c.id_cliente = r.id_cliente
            INNER JOIN producto p ON p.id_producto = r.id_producto";

    if ($buscar !== "") {
        $sql .= " WHERE 
                    c.nombres LIKE ? OR
                    c.dni LIKE ? OR
                    c.numero_whatsapp LIKE ? OR
                    c.email LIKE ? OR
                    p.nombre_producto LIKE ? OR
                    p.marca LIKE ? OR
                    p.modelo LIKE ? OR
                    p.placa LIKE ? OR
                    pg.tipo_pago LIKE ? OR
                    pg.metodo_pago LIKE ? OR
                    pg.estado LIKE ? OR
                    r.estado_reserva LIKE ?";
    }

    $sql .= " ORDER BY pg.id_pago DESC";

    $stmt = $db->prepare($sql);

    if ($buscar !== "") {
        $b = likeParam($buscar);
        $stmt->bind_param(
            "ssssssssssss",
            $b, $b, $b, $b,
            $b, $b, $b, $b,
            $b, $b, $b, $b
        );
    }

    $stmt->execute();
    $res = $stmt->get_result();

    fputcsv($salida, [
        "ID Pago",
        "ID Reserva",
        "Cliente",
        "DNI Cliente",
        "WhatsApp Cliente",
        "Email Cliente",
        "Vehículo",
        "Marca",
        "Modelo",
        "Placa",
        "Fecha Inicio Reserva",
        "Fecha Fin Reserva",
        "Estado Reserva",
        "Monto",
        "Tipo Pago",
        "Método Pago",
        "Fecha Pago",
        "Estado Pago",
        "Descripción"
    ], ";");

    while ($row = $res->fetch_assoc()) {
        fputcsv($salida, [
            $row["id_pago"] ?: "-",
            $row["id_reserva"] ?: "-",
            $row["cliente"] ?: "-",
            $row["dni_cliente"] ?: "-",
            $row["whatsapp_cliente"] ?: "-",
            $row["email_cliente"] ?: "-",
            $row["vehiculo"] ?: "-",
            $row["marca"] ?: "-",
            $row["modelo"] ?: "-",
            $row["placa"] ?: "-",
            $row["fecha_inicio"] ?: "-",
            $row["fecha_fin"] ?: "-",
            $row["estado_reserva"] ?: "-",
            $row["monto"] ?: "0.00",
            $row["tipo_pago"] ?: "-",
            $row["metodo_pago"] ?: "-",
            $row["fecha_pago"] ?: "-",
            $row["estado"] ?: "-",
            $row["descripcion"] ?: "-"
        ], ";");
    }

    fclose($salida);
    exit;
}

if ($reporte === "general") {

    function tituloSeccion($salida, $titulo)
    {
        fputcsv($salida, [], ";");
        fputcsv($salida, [$titulo], ";");
        fputcsv($salida, [], ";");
    }

    tituloSeccion($salida, "CLIENTES");

    fputcsv($salida, [
        "ID", "DNI", "Nombres", "Dirección", "Edad", "WhatsApp",
        "Email", "Licencia", "Estado", "Fecha Registro"
    ], ";");

    $res = $db->query("SELECT 
                            id_cliente,
                            dni,
                            nombres,
                            direccion_actual,
                            edad,
                            numero_whatsapp,
                            email,
                            licencia_numero,
                            estado,
                            created_at
                       FROM cliente
                       ORDER BY id_cliente DESC");

    while ($row = $res->fetch_assoc()) {
        fputcsv($salida, [
            $row["id_cliente"] ?: "-",
            $row["dni"] ?: "-",
            $row["nombres"] ?: "-",
            $row["direccion_actual"] ?: "-",
            $row["edad"] ?: "-",
            $row["numero_whatsapp"] ?: "-",
            $row["email"] ?: "-",
            $row["licencia_numero"] ?: "-",
            $row["estado"] ?: "-",
            $row["created_at"] ?: "-"
        ], ";");
    }

    tituloSeccion($salida, "ARRENDADORES");

    fputcsv($salida, [
        "ID", "DNI", "Nombres", "Apellidos", "WhatsApp",
        "Email", "Dirección", "Ciudad", "Licencia", "Estado", "Fecha Registro"
    ], ";");

    $res = $db->query("SELECT 
                            id_arrendador,
                            dni,
                            nombres,
                            apellidos,
                            numero_whatsapp,
                            email,
                            direccion,
                            ciudad,
                            licencia_conducir,
                            estado,
                            created_at
                       FROM arrendador
                       ORDER BY id_arrendador DESC");

    while ($row = $res->fetch_assoc()) {
        fputcsv($salida, [
            $row["id_arrendador"] ?: "-",
            $row["dni"] ?: "-",
            $row["nombres"] ?: "-",
            $row["apellidos"] ?: "-",
            $row["numero_whatsapp"] ?: "-",
            $row["email"] ?: "-",
            $row["direccion"] ?: "-",
            $row["ciudad"] ?: "-",
            $row["licencia_conducir"] ?: "-",
            $row["estado"] ?: "-",
            $row["created_at"] ?: "-"
        ], ";");
    }

    tituloSeccion($salida, "TIENDAS");

    fputcsv($salida, [
        "ID", "Nombre", "Ciudad", "Dirección", "RUC",
        "Teléfono", "Google Maps", "Fecha Registro"
    ], ";");

    $res = $db->query("SELECT 
                            id_tienda,
                            nombre_tienda,
                            ciudad,
                            direccion,
                            ruc,
                            telefono,
                            google_maps,
                            created_at
                       FROM tienda
                       ORDER BY id_tienda DESC");

    while ($row = $res->fetch_assoc()) {
        fputcsv($salida, [
            $row["id_tienda"] ?: "-",
            $row["nombre_tienda"] ?: "-",
            $row["ciudad"] ?: "-",
            $row["direccion"] ?: "-",
            $row["ruc"] ?: "-",
            $row["telefono"] ?: "-",
            $row["google_maps"] ?: "-",
            $row["created_at"] ?: "-"
        ], ";");
    }

    tituloSeccion($salida, "PRODUCTOS / AUTOS");

    fputcsv($salida, [
        "ID", "Nombre", "Marca", "Modelo", "Año", "Categoría",
        "Pasajeros", "Transmisión", "Color", "Placa",
        "Precio Día", "Precio Hora", "Calificación", "Reseñas", "Reservas",
        "Estado", "Origen", "Tienda", "Arrendador", "Fecha Registro"
    ], ";");

    $res = $db->query("SELECT 
                            p.*,
                            t.nombre_tienda,
                            a.nombres AS arrendador_nombres,
                            a.apellidos AS arrendador_apellidos,
                            COALESCE(ROUND(AVG(ca.puntuacion), 1), 0) AS promedio_calificacion,
                            COUNT(DISTINCT ca.id_calificacion) AS total_calificaciones,
                            COUNT(DISTINCT r.id_reserva) AS total_reservas
                       FROM producto p
                       LEFT JOIN tienda t ON t.id_tienda = p.id_tienda
                       LEFT JOIN arrendador a ON a.id_arrendador = p.id_arrendador
                       LEFT JOIN calificaciones_auto ca ON ca.id_producto = p.id_producto
                       LEFT JOIN reserva r ON r.id_producto = p.id_producto
                       GROUP BY p.id_producto
                       ORDER BY p.id_producto DESC");

    while ($row = $res->fetch_assoc()) {
        $arrendador = trim(($row["arrendador_nombres"] ?? "") . " " . ($row["arrendador_apellidos"] ?? ""));

        $origen = "-";
        if (!empty($row["nombre_tienda"])) {
            $origen = "TIENDA";
        } elseif ($arrendador !== "") {
            $origen = "ARRENDADOR";
        }

        fputcsv($salida, [
            $row["id_producto"] ?: "-",
            $row["nombre_producto"] ?: "-",
            $row["marca"] ?: "-",
            $row["modelo"] ?: "-",
            $row["anio"] ?: "-",
            $row["categoria"] ?: "-",
            $row["pasajeros"] ?: "-",
            $row["transmision"] ?: "-",
            $row["color"] ?: "-",
            $row["placa"] ?: "-",
            $row["precio_dia"] ?: "0.00",
            $row["precio_hora"] ?: "0.00",
            $row["promedio_calificacion"] ?: "0.0",
            $row["total_calificaciones"] ?: "0",
            $row["total_reservas"] ?: "0",
            $row["estado"] ?: "-",
            $origen,
            $row["nombre_tienda"] ?: "-",
            $arrendador !== "" ? $arrendador : "-",
            $row["created_at"] ?: "-"
        ], ";");
    }

    tituloSeccion($salida, "RESERVAS");

    fputcsv($salida, [
        "ID Reserva", "Cliente", "DNI Cliente", "Auto", "Placa",
        "Fecha Reserva", "Inicio", "Fin", "Tipo", "Monto",
        "Depósito", "Estado", "Observaciones", "Fecha Registro"
    ], ";");

    $res = $db->query("SELECT 
                            r.*,
                            c.nombres AS cliente,
                            c.dni AS dni_cliente,
                            p.nombre_producto AS auto,
                            p.placa
                       FROM reserva r
                       LEFT JOIN cliente c ON c.id_cliente = r.id_cliente
                       LEFT JOIN producto p ON p.id_producto = r.id_producto
                       ORDER BY r.id_reserva DESC");

    while ($row = $res->fetch_assoc()) {
        fputcsv($salida, [
            $row["id_reserva"] ?: "-",
            $row["cliente"] ?: "-",
            $row["dni_cliente"] ?: "-",
            $row["auto"] ?: "-",
            $row["placa"] ?: "-",
            $row["fecha_reserva"] ?: "-",
            $row["fecha_inicio"] ?: "-",
            $row["fecha_fin"] ?: "-",
            $row["tipo_reserva"] ?: "-",
            $row["monto_total"] ?: "0.00",
            $row["deposito"] ?: "0.00",
            $row["estado_reserva"] ?: "-",
            $row["observaciones"] ?: "-",
            $row["created_at"] ?: "-"
        ], ";");
    }

    tituloSeccion($salida, "PAGOS");

    fputcsv($salida, [
        "ID Pago", "ID Reserva", "Cliente", "DNI Cliente", "Auto",
        "Placa", "Monto", "Tipo Pago", "Método Pago",
        "Descripción", "Fecha Pago", "Estado"
    ], ";");

    $res = $db->query("SELECT 
                            pg.*,
                            c.nombres AS cliente,
                            c.dni AS dni_cliente,
                            p.nombre_producto AS auto,
                            p.placa
                       FROM pagos pg
                       LEFT JOIN reserva r ON r.id_reserva = pg.id_reserva
                       LEFT JOIN cliente c ON c.id_cliente = r.id_cliente
                       LEFT JOIN producto p ON p.id_producto = r.id_producto
                       ORDER BY pg.id_pago DESC");

    while ($row = $res->fetch_assoc()) {
        fputcsv($salida, [
            $row["id_pago"] ?: "-",
            $row["id_reserva"] ?: "-",
            $row["cliente"] ?: "-",
            $row["dni_cliente"] ?: "-",
            $row["auto"] ?: "-",
            $row["placa"] ?: "-",
            $row["monto"] ?: "0.00",
            $row["tipo_pago"] ?: "-",
            $row["metodo_pago"] ?: "-",
            $row["descripcion"] ?: "-",
            $row["fecha_pago"] ?: "-",
            $row["estado"] ?: "-"
        ], ";");
    }

    tituloSeccion($salida, "BLOQUEOS DE AUTOS");

    fputcsv($salida, [
        "ID Bloqueo", "Auto", "Placa", "Fecha Inicio",
        "Fecha Fin", "Motivo", "Estado", "Fecha Registro"
    ], ";");

    $res = $db->query("SELECT 
                            b.*,
                            p.nombre_producto AS auto,
                            p.placa
                       FROM bloqueos_auto b
                       LEFT JOIN producto p ON p.id_producto = b.id_producto
                       ORDER BY b.id_bloqueo DESC");

    while ($row = $res->fetch_assoc()) {
        fputcsv($salida, [
            $row["id_bloqueo"] ?: "-",
            $row["auto"] ?: "-",
            $row["placa"] ?: "-",
            $row["fecha_inicio"] ?: "-",
            $row["fecha_fin"] ?: "-",
            $row["motivo"] ?: "-",
            $row["estado"] ?: "-",
            $row["created_at"] ?: "-"
        ], ";");
    }

    tituloSeccion($salida, "CALIFICACIONES");

    fputcsv($salida, [
        "ID Calificación", "Cliente", "DNI Cliente", "Auto",
        "Placa", "Reserva", "Puntuación", "Comentario", "Fecha Registro"
    ], ";");

    $res = $db->query("SELECT 
                            ca.*,
                            c.nombres AS cliente,
                            c.dni AS dni_cliente,
                            p.nombre_producto AS auto,
                            p.placa
                       FROM calificaciones_auto ca
                       LEFT JOIN cliente c ON c.id_cliente = ca.id_cliente
                       LEFT JOIN producto p ON p.id_producto = ca.id_producto
                       ORDER BY ca.id_calificacion DESC");

    while ($row = $res->fetch_assoc()) {
        fputcsv($salida, [
            $row["id_calificacion"] ?: "-",
            $row["cliente"] ?: "-",
            $row["dni_cliente"] ?: "-",
            $row["auto"] ?: "-",
            $row["placa"] ?: "-",
            $row["id_reserva"] ?: "-",
            $row["puntuacion"] ?: "-",
            $row["comentario"] ?: "-",
            $row["created_at"] ?: "-"
        ], ";");
    }

    fclose($salida);
    exit;
}

die("Reporte no válido.");
?>