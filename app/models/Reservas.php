<?php
require_once("conexion.php");

class Reservas
{
    private $conexion;

    public function __construct()
    {
        $conexionObj = new Conexion();
        $conexionObj->conectar();
        $this->conexion = $conexionObj->getConexion();
    }

    public function listar_clientes_combo()
    {
        return $this->conexion->query("
            SELECT id_cliente, dni, nombres
            FROM cliente
            ORDER BY nombres ASC
        ");
    }

    public function listar_productos_combo()
    {
        $sql = "SELECT 
                    p.id_producto,
                    p.nombre_producto,
                    p.placa,
                    p.estado,
                    p.precio_dia,
                    p.precio_hora,
                    p.categoria,
                    p.pasajeros,
                    p.transmision,
                    p.marca,
                    p.modelo,
                    p.id_tienda,
                    p.id_arrendador,

                    t.nombre_tienda,

                    a.nombres AS arrendador_nombres,
                    a.apellidos AS arrendador_apellidos,

                    CASE 
                        WHEN p.id_arrendador IS NOT NULL THEN 'ARRENDADOR'
                        ELSE 'TIENDA'
                    END AS tipo_publicador,

                    CASE 
                        WHEN p.id_arrendador IS NOT NULL 
                        THEN CONCAT(a.nombres, ' ', a.apellidos)
                        ELSE t.nombre_tienda
                    END AS nombre_publicador

                FROM producto p
                LEFT JOIN tienda t ON t.id_tienda = p.id_tienda
                LEFT JOIN arrendador a ON a.id_arrendador = p.id_arrendador
                ORDER BY p.nombre_producto ASC";

        return $this->conexion->query($sql);
    }

    public function obtener_precios_producto($id_producto)
    {
        $id_producto = (int)$id_producto;

        $sql = "SELECT 
                    precio_dia,
                    precio_hora,
                    estado,
                    nombre_producto,
                    placa
                FROM producto
                WHERE id_producto = ?";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id_producto);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function hay_solapamiento($id_producto, $fecha_inicio, $fecha_fin)
    {
        $id_producto = (int)$id_producto;

        $sql = "SELECT COUNT(*) AS total
                FROM reserva
                WHERE id_producto = ?
                  AND estado_reserva IN ('PROCESO', 'APROBADA')
                  AND (fecha_inicio < ? AND fecha_fin > ?)";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return true;
        }

        $stmt->bind_param("iss", $id_producto, $fecha_fin, $fecha_inicio);
        $stmt->execute();

        $row = $stmt->get_result()->fetch_assoc();

        return ((int)($row['total'] ?? 0)) > 0;
    }

    public function listar_fechas_ocupadas_producto($id_producto)
    {
        $id_producto = (int)$id_producto;

        $sql = "SELECT 
                    DATE(fecha_inicio) AS fecha_inicio,
                    DATE(fecha_fin) AS fecha_fin,
                    estado_reserva
                FROM reserva
                WHERE id_producto = ?
                  AND estado_reserva IN ('PROCESO', 'APROBADA')
                ORDER BY fecha_inicio ASC";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param("i", $id_producto);
        $stmt->execute();

        $res = $stmt->get_result();

        $fechas = [];

        while ($row = $res->fetch_assoc()) {
            $inicio = strtotime($row['fecha_inicio']);
            $fin = strtotime($row['fecha_fin']);

            while ($inicio <= $fin) {
                $fechas[] = date("Y-m-d", $inicio);
                $inicio = strtotime("+1 day", $inicio);
            }
        }

        return array_values(array_unique($fechas));
    }

    public function calcular_monto($tipo_reserva, $fecha_inicio, $fecha_fin, $precio_hora, $precio_dia)
    {
        $t0 = strtotime($fecha_inicio);
        $t1 = strtotime($fecha_fin);

        if ($t0 === false || $t1 === false || $t0 >= $t1) {
            return 0.00;
        }

        if ($tipo_reserva === 'HORA') {
            $seg = $t1 - $t0;
            $horas = $seg / 3600;
            $monto = $horas * (float)$precio_hora;
            return round($monto, 2);
        }

        $seg = $t1 - $t0;
        $dias = ceil($seg / 86400);
        $monto = $dias * (float)$precio_dia;

        return round($monto, 2);
    }

    public function registrar_reserva_auto(
        $id_producto,
        $id_cliente,
        $fecha_reserva,
        $fecha_inicio,
        $fecha_fin,
        $tipo_reserva,
        $km_inicio,
        $deposito,
        $observaciones,
        $estado_vehiculo_salida
    ) {
        $id_producto = (int)$id_producto;
        $id_cliente = (int)$id_cliente;

        $km_inicio = (is_numeric($km_inicio) && $km_inicio !== "") ? (int)$km_inicio : null;
        $deposito = is_numeric($deposito) ? (float)$deposito : 0.00;

        $info = $this->obtener_precios_producto($id_producto);

        if (!$info) {
            return ["ok" => false, "msg" => "No se pudo obtener el vehículo"];
        }

        if ($this->hay_solapamiento($id_producto, $fecha_inicio, $fecha_fin)) {
            return ["ok" => false, "msg" => "El vehículo ya tiene una reserva en ese rango"];
        }

        $monto_total = $this->calcular_monto(
            $tipo_reserva,
            $fecha_inicio,
            $fecha_fin,
            $info['precio_hora'] ?? 0,
            $info['precio_dia'] ?? 0
        );

        $sql = "INSERT INTO reserva
                (
                    id_producto,
                    id_cliente,
                    fecha_reserva,
                    fecha_inicio,
                    fecha_fin,
                    tipo_reserva,
                    km_inicio,
                    monto_total,
                    deposito,
                    observaciones,
                    estado_vehiculo_salida
                )
                VALUES (?,?,?,?,?,?,?,?,?,?,?)";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return ["ok" => false, "msg" => "Error en prepare"];
        }

        $stmt->bind_param(
            "iissssiddss",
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
            $estado_vehiculo_salida
        );

        if ($stmt->execute()) {
            return ["ok" => true, "monto" => $monto_total];
        }

        return ["ok" => false, "msg" => "No se pudo registrar"];
    }

    public function listar_reservas_reporte()
{
    $sql = "SELECT 
                r.*,
                c.nombres AS cliente_nombre,
                c.dni AS cliente_dni,
                c.numero_whatsapp,

                p.id_producto,
                p.nombre_producto,
                p.placa,
                p.estado AS estado_auto,
                p.categoria,
                p.transmision,
                p.pasajeros,
                p.marca,
                p.modelo,
                p.id_tienda,
                p.id_arrendador,

                t.nombre_tienda,

                a.nombres AS arrendador_nombres,
                a.apellidos AS arrendador_apellidos,

                CASE 
                    WHEN p.id_arrendador IS NOT NULL THEN 'ARRENDADOR'
                    ELSE 'TIENDA'
                END AS tipo_publicador,

                CASE 
                    WHEN p.id_arrendador IS NOT NULL 
                    THEN CONCAT(a.nombres, ' ', a.apellidos)
                    ELSE t.nombre_tienda
                END AS nombre_publicador,

                (
                    SELECT COUNT(*)
                    FROM pagos pa
                    WHERE pa.id_reserva = r.id_reserva
                      AND pa.estado = 'REGISTRADO'
                ) AS tiene_pago,

                (
                    SELECT COUNT(*)
                    FROM bloqueos_auto ba
                    WHERE ba.id_producto = p.id_producto
                      AND ba.estado = 'ACTIVO'
                      AND ba.fecha_inicio <= NOW()
                      AND ba.fecha_fin >= NOW()
                ) AS tiene_bloqueo_activo

            FROM reserva r
            INNER JOIN cliente c ON c.id_cliente = r.id_cliente
            INNER JOIN producto p ON p.id_producto = r.id_producto
            LEFT JOIN tienda t ON t.id_tienda = p.id_tienda
            LEFT JOIN arrendador a ON a.id_arrendador = p.id_arrendador
            ORDER BY r.id_reserva DESC";

    return $this->conexion->query($sql);
}

    public function consultar_reserva($id)
    {
        $id = (int)$id;

        $sql = "SELECT 
                    r.*,
                    c.nombres AS cliente_nombre,
                    c.dni AS cliente_dni,

                    p.nombre_producto,
                    p.placa,
                    p.categoria,
                    p.transmision,
                    p.pasajeros,
                    p.marca,
                    p.modelo,
                    p.id_tienda,
                    p.id_arrendador,

                    t.nombre_tienda,

                    a.nombres AS arrendador_nombres,
                    a.apellidos AS arrendador_apellidos,

                    CASE 
                        WHEN p.id_arrendador IS NOT NULL THEN 'ARRENDADOR'
                        ELSE 'TIENDA'
                    END AS tipo_publicador,

                    CASE 
                        WHEN p.id_arrendador IS NOT NULL 
                        THEN CONCAT(a.nombres, ' ', a.apellidos)
                        ELSE t.nombre_tienda
                    END AS nombre_publicador

                FROM reserva r
                INNER JOIN cliente c ON c.id_cliente = r.id_cliente
                INNER JOIN producto p ON p.id_producto = r.id_producto
                LEFT JOIN tienda t ON t.id_tienda = p.id_tienda
                LEFT JOIN arrendador a ON a.id_arrendador = p.id_arrendador
                WHERE r.id_reserva = ?";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result();
    }

    public function cambiar_estado_reserva($id_reserva, $nuevo_estado)
    {
        $id_reserva = (int)$id_reserva;
        $permitidos = ['PROCESO', 'APROBADA', 'RECHAZADA', 'FINALIZADA'];

        if (!in_array($nuevo_estado, $permitidos)) {
            return ["ok" => false, "msg" => "Estado inválido"];
        }

        $sqlUp = "UPDATE reserva SET estado_reserva = ? WHERE id_reserva = ?";
        $stmtUp = $this->conexion->prepare($sqlUp);

        if (!$stmtUp) {
            return ["ok" => false, "msg" => "Error prepare (update reserva)"];
        }

        $stmtUp->bind_param("si", $nuevo_estado, $id_reserva);

        if ($stmtUp->execute()) {
            return ["ok" => true];
        }

        return ["ok" => false, "msg" => "No se pudo actualizar reserva"];
    }
    public function listar_reservas_por_producto($id_producto)
{
    $id_producto = (int)$id_producto;

    $sql = "SELECT 
                r.id_reserva,
                r.fecha_inicio,
                r.fecha_fin,
                r.tipo_reserva,
                r.estado_reserva,
                c.nombres AS cliente_nombre,
                c.dni AS cliente_dni
            FROM reserva r
            INNER JOIN cliente c ON c.id_cliente = r.id_cliente
            WHERE r.id_producto = ?
            ORDER BY r.fecha_inicio DESC";

    $stmt = $this->conexion->prepare($sql);

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param('i', $id_producto);
    $stmt->execute();

    return $stmt->get_result();
}

public function listar_bloqueos_por_producto($id_producto)
{
    $id_producto = (int)$id_producto;

    $sql = "SELECT 
                id_bloqueo,
                fecha_inicio,
                fecha_fin,
                motivo,
                estado
            FROM bloqueos_auto
            WHERE id_producto = ?
            ORDER BY fecha_inicio DESC";

    $stmt = $this->conexion->prepare($sql);

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param('i', $id_producto);
    $stmt->execute();

    return $stmt->get_result();
}

public function bloquear_auto_fechas($id_producto, $fecha_inicio, $fecha_fin, $motivo)
{
    $id_producto = (int)$id_producto;
    $motivo = trim($motivo ?? '');

    if ($id_producto <= 0 || $fecha_inicio === '' || $fecha_fin === '') {
        return ["ok" => false, "msg" => "Datos incompletos"];
    }

    if (strtotime($fecha_inicio) >= strtotime($fecha_fin)) {
        return ["ok" => false, "msg" => "La fecha de inicio debe ser menor que la fecha de fin"];
    }

    $sqlCruce = "SELECT COUNT(*) AS total
                 FROM reserva
                 WHERE id_producto = ?
                   AND estado_reserva IN ('PROCESO','APROBADA')
                   AND (fecha_inicio < ? AND fecha_fin > ?)";

    $stmtCruce = $this->conexion->prepare($sqlCruce);

    if (!$stmtCruce) {
        return ["ok" => false, "msg" => "Error al validar reservas existentes"];
    }

    $stmtCruce->bind_param("iss", $id_producto, $fecha_fin, $fecha_inicio);
    $stmtCruce->execute();
    $rowCruce = $stmtCruce->get_result()->fetch_assoc();

    if ((int)($rowCruce["total"] ?? 0) > 0) {
        return ["ok" => false, "msg" => "No puedes bloquear este rango porque ya existe una reserva"];
    }

    $sqlBloqueo = "SELECT COUNT(*) AS total
                   FROM bloqueos_auto
                   WHERE id_producto = ?
                     AND estado = 'ACTIVO'
                     AND (fecha_inicio < ? AND fecha_fin > ?)";

    $stmtBloqueo = $this->conexion->prepare($sqlBloqueo);

    if (!$stmtBloqueo) {
        return ["ok" => false, "msg" => "Error al validar bloqueos existentes"];
    }

    $stmtBloqueo->bind_param("iss", $id_producto, $fecha_fin, $fecha_inicio);
    $stmtBloqueo->execute();
    $rowBloqueo = $stmtBloqueo->get_result()->fetch_assoc();

    if ((int)($rowBloqueo["total"] ?? 0) > 0) {
        return ["ok" => false, "msg" => "Ya existe un bloqueo en ese rango"];
    }

    $sql = "INSERT INTO bloqueos_auto
            (id_producto, fecha_inicio, fecha_fin, motivo, estado)
            VALUES (?, ?, ?, ?, 'ACTIVO')";

    $stmt = $this->conexion->prepare($sql);

    if (!$stmt) {
        return ["ok" => false, "msg" => "Error al preparar bloqueo"];
    }

    $stmt->bind_param("isss", $id_producto, $fecha_inicio, $fecha_fin, $motivo);

    if ($stmt->execute()) {
        return ["ok" => true];
    }

    return ["ok" => false, "msg" => "No se pudo registrar el bloqueo"];
}
}
?>