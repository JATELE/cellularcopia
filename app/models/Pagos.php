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

   public function listar_reservas_combo()
   {
    $sql = "SELECT r.id_reserva, r.fecha_inicio, r.fecha_fin, r.estado_reserva,
                   r.monto_total, r.deposito,
                   IFNULL(c.nombres, 'Cliente no encontrado') AS cliente_nombre,
                   IFNULL(c.dni, 'Sin DNI') AS cliente_dni,
                   IFNULL(p.nombre_producto, 'Vehículo no encontrado') AS nombre_producto,
                   IFNULL(p.placa, 'Sin placa') AS placa
            FROM reserva r
            LEFT JOIN cliente c ON c.id_cliente = r.id_cliente
            LEFT JOIN producto p ON p.id_producto = r.id_producto
            WHERE r.estado_reserva IN ('PROCESO', 'APROBADA')
            ORDER BY r.id_reserva DESC";
    return $this->conexion->query($sql);
   }

 
    public function registrar_pago($id_reserva, $monto, $tipo_pago, $metodo_pago, $descripcion)
    {
        $id_reserva = (int) $id_reserva;
        $monto = is_numeric($monto) ? round((float) $monto, 2) : 0.00;

        $tipos = ['PAGO_UNICO', 'DEPOSITO', 'PENALIDAD', 'DEVOLUCION_DEPOSITO'];
        $metodos = ['Efectivo', 'Tarjeta', 'Transferencia'];

        if ($id_reserva <= 0)
            return ["ok" => false, "msg" => "Reserva inválida"];
        if ($monto <= 0)
            return ["ok" => false, "msg" => "Monto inválido"];
        if (!in_array($tipo_pago, $tipos))
            return ["ok" => false, "msg" => "Tipo inválido"];
        if (!in_array($metodo_pago, $metodos))
            return ["ok" => false, "msg" => "Método inválido"];

       
        $info = $this->obtener_reserva_pago_info($id_reserva);
        if (!$info)
        return ["ok" => false, "msg" => "No existe la reserva"];

        $estadoReserva = trim($info['estado_reserva'] ?? '');

        if (!in_array($estadoReserva, ['PROCESO', 'APROBADA'])) {
        return ["ok" => false, "msg" => "Solo se pueden registrar pagos para reservas en estado PROCESO o APROBADA"];
        }

        $monto_total = round((float) ($info['monto_total'] ?? 0), 2);
        $deposito = round((float) ($info['deposito'] ?? 0), 2);

       
        if (in_array($tipo_pago, ['PAGO_UNICO', 'DEPOSITO', 'DEVOLUCION_DEPOSITO'])) {
            if ($this->existe_pago_registrado($id_reserva, $tipo_pago)) {
                return ["ok" => false, "msg" => "Ya existe un pago REGISTRADO de tipo $tipo_pago para esta reserva"];
            }
        }

        
        if ($tipo_pago === 'PAGO_UNICO' && $monto !== $monto_total) {
            return ["ok" => false, "msg" => "PAGO_UNICO debe ser exacto: S/ " . number_format($monto_total, 2)];
        }

        if ($tipo_pago === 'DEPOSITO' && $monto !== $deposito) {
            return ["ok" => false, "msg" => "DEPOSITO debe ser exacto: S/ " . number_format($deposito, 2)];
        }

        if ($tipo_pago === 'DEVOLUCION_DEPOSITO' && $monto !== $deposito) {
            return ["ok" => false, "msg" => "DEVOLUCION_DEPOSITO debe ser exacto: S/ " . number_format($deposito, 2)];
        }

        
        $sql = "INSERT INTO pagos (id_reserva, monto, tipo_pago, metodo_pago, descripcion)
            VALUES (?,?,?,?,?)";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt)
            return ["ok" => false, "msg" => "Error interno (prepare)"];

        $stmt->bind_param("idsss", $id_reserva, $monto, $tipo_pago, $metodo_pago, $descripcion);

        if ($stmt->execute()) {
            return ["ok" => true];
        }

        return ["ok" => false, "msg" => "No se pudo registrar"];
    }
    private function obtener_reserva_pago_info($id_reserva)
    {
        $id_reserva = (int) $id_reserva;

        $sql = "SELECT monto_total, deposito, estado_reserva
            FROM reserva
            WHERE id_reserva = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt)
            return false;

        $stmt->bind_param("i", $id_reserva);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    private function existe_pago_registrado($id_reserva, $tipo_pago)
    {
        $id_reserva = (int) $id_reserva;

        $sql = "SELECT COUNT(*) AS total
            FROM pagos
            WHERE id_reserva = ?
              AND tipo_pago = ?
              AND estado = 'REGISTRADO'";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt)
            return true; 
        $stmt->bind_param("is", $id_reserva, $tipo_pago);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return ((int) ($row['total'] ?? 0)) > 0;
    }


    public function listar_pagos()
    {
        $sql = "SELECT pg.id_pago, pg.id_reserva, pg.monto, pg.tipo_pago, pg.metodo_pago,
                       pg.descripcion, pg.fecha_pago, pg.estado,
                       c.nombres AS cliente_nombre, c.dni AS cliente_dni,
                       p.nombre_producto, p.placa
                FROM pagos pg
                INNER JOIN reserva r ON r.id_reserva = pg.id_reserva
                INNER JOIN cliente c ON c.id_cliente = r.id_cliente
                INNER JOIN producto p ON p.id_producto = r.id_producto
                ORDER BY pg.id_pago DESC";
        return $this->conexion->query($sql);
    }

  
    public function anular_pago($id_pago)
    {
        $id_pago = (int) $id_pago;

        $sql = "UPDATE pagos SET estado = 'ANULADO' WHERE id_pago = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt)
            return false;

        $stmt->bind_param("i", $id_pago);
        return $stmt->execute();
    }

}