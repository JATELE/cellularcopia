<?php
require_once("conexion.php");

class Pagos
{
    private $conexion;

    public function __construct()
    {
        $conexionObj = new Conexion();
        $conexionObj->conectar();
        $this->conexion = $conexionObj->getConexion();
    }

    public function listar_ventas_combo()
    {
        $sql = "SELECT 
                    v.id_venta,
                    v.fecha_venta,
                    v.total,
                    v.metodo_pago,
                    v.estado,
                    c.nombres AS cliente_nombre,
                    c.dni AS cliente_dni
                FROM venta v
                INNER JOIN cliente c ON c.id_cliente = v.id_cliente
                WHERE v.estado = 'REGISTRADA'
                ORDER BY v.id_venta DESC";

        return $this->conexion->query($sql);
    }

    public function listar_servicios_combo()
    {
        $sql = "SELECT 
                    s.id_servicio,
                    s.equipo,
                    s.marca,
                    s.modelo,
                    s.imei,
                    s.costo_final,
                    s.costo_estimado,
                    s.estado,
                    c.nombres AS cliente_nombre,
                    c.dni AS cliente_dni
                FROM servicio_tecnico s
                INNER JOIN cliente c ON c.id_cliente = s.id_cliente
                WHERE s.estado IN ('RECIBIDO','EN_REVISION','REPARADO')
                ORDER BY s.id_servicio DESC";

        return $this->conexion->query($sql);
    }

    public function registrar_pago(
        $id_venta,
        $id_servicio,
        $tipo_pago,
        $metodo_pago,
        $monto,
        $observaciones
    ) {
        $id_venta = ($id_venta !== "" && $id_venta !== null) ? (int)$id_venta : null;
        $id_servicio = ($id_servicio !== "" && $id_servicio !== null) ? (int)$id_servicio : null;
        $monto = is_numeric($monto) ? round((float)$monto, 2) : 0.00;

        $tipos = ['VENTA', 'SERVICIO', 'ADELANTO'];
        $metodos = ['Efectivo', 'Tarjeta', 'Transferencia', 'Yape', 'Plin'];

        if (!in_array($tipo_pago, $tipos)) {
            return ["ok" => false, "msg" => "Tipo de pago inválido"];
        }

        if (!in_array($metodo_pago, $metodos)) {
            return ["ok" => false, "msg" => "Método de pago inválido"];
        }

        if ($monto <= 0) {
            return ["ok" => false, "msg" => "Monto inválido"];
        }

        if ($tipo_pago === "VENTA") {
            if (!$id_venta) {
                return ["ok" => false, "msg" => "Debe seleccionar una venta"];
            }

            $infoVenta = $this->obtener_venta($id_venta);

            if (!$infoVenta) {
                return ["ok" => false, "msg" => "La venta seleccionada no existe"];
            }

            if (($infoVenta["estado"] ?? "") !== "REGISTRADA") {
                return ["ok" => false, "msg" => "Solo se pueden registrar pagos para ventas registradas"];
            }

            $id_servicio = null;
        }

        if ($tipo_pago === "SERVICIO" || $tipo_pago === "ADELANTO") {
            if (!$id_servicio) {
                return ["ok" => false, "msg" => "Debe seleccionar un servicio técnico"];
            }

            $infoServicio = $this->obtener_servicio($id_servicio);

            if (!$infoServicio) {
                return ["ok" => false, "msg" => "El servicio seleccionado no existe"];
            }

            if (in_array(($infoServicio["estado"] ?? ""), ["ENTREGADO", "CANCELADO"])) {
                return ["ok" => false, "msg" => "No se puede registrar pago para un servicio entregado o cancelado"];
            }

            $id_venta = null;
        }

        $sql = "INSERT INTO pagos 
                (id_venta, id_servicio, tipo_pago, metodo_pago, monto, observaciones)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return ["ok" => false, "msg" => "Error interno al preparar el registro"];
        }

        $stmt->bind_param(
            "iissds",
            $id_venta,
            $id_servicio,
            $tipo_pago,
            $metodo_pago,
            $monto,
            $observaciones
        );

        if ($stmt->execute()) {
            return ["ok" => true];
        }

        return ["ok" => false, "msg" => "No se pudo registrar el pago"];
    }

    private function obtener_venta($id_venta)
    {
        $id_venta = (int)$id_venta;

        $sql = "SELECT id_venta, total, estado
                FROM venta
                WHERE id_venta = ?
                LIMIT 1";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id_venta);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    private function obtener_servicio($id_servicio)
    {
        $id_servicio = (int)$id_servicio;

        $sql = "SELECT id_servicio, costo_estimado, costo_final, estado
                FROM servicio_tecnico
                WHERE id_servicio = ?
                LIMIT 1";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id_servicio);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function listar_pagos()
    {
        $sql = "SELECT 
                    pg.id_pago,
                    pg.id_venta,
                    pg.id_servicio,
                    pg.tipo_pago,
                    pg.metodo_pago,
                    pg.monto,
                    pg.estado,
                    pg.fecha_pago,
                    pg.observaciones,

                    v.total AS venta_total,
                    v.fecha_venta,

                    s.equipo,
                    s.marca AS servicio_marca,
                    s.modelo AS servicio_modelo,
                    s.imei AS servicio_imei,
                    s.costo_estimado,
                    s.costo_final,
                    s.estado AS servicio_estado,

                    COALESCE(cv.nombres, cs.nombres) AS cliente_nombre,
                    COALESCE(cv.dni, cs.dni) AS cliente_dni
                FROM pagos pg
                LEFT JOIN venta v ON v.id_venta = pg.id_venta
                LEFT JOIN cliente cv ON cv.id_cliente = v.id_cliente
                LEFT JOIN servicio_tecnico s ON s.id_servicio = pg.id_servicio
                LEFT JOIN cliente cs ON cs.id_cliente = s.id_cliente
                ORDER BY pg.id_pago DESC";

        return $this->conexion->query($sql);
    }

    public function anular_pago($id_pago)
    {
        $id_pago = (int)$id_pago;

        $sql = "UPDATE pagos 
                SET estado = 'ANULADO'
                WHERE id_pago = ?";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id_pago);

        return $stmt->execute();
    }
}
?>