<?php
require_once("conexion.php");

class CalificacionAuto
{
    private $cn;

    public function __construct()
    {
        $conexion = new Conexion();
        $conexion->conectar();
        $this->cn = $conexion->getConexion();
    }

    public function reservaFinalizadaPerteneceCliente($id_reserva, $id_cliente, $id_producto)
    {
        $sql = "SELECT id_reserva 
                FROM reserva 
                WHERE id_reserva = ?
                AND id_cliente = ?
                AND id_producto = ?
                AND estado_reserva = 'FINALIZADA'
                LIMIT 1";

        $stmt = $this->cn->prepare($sql);
        $stmt->bind_param("iii", $id_reserva, $id_cliente, $id_producto);
        $stmt->execute();

        $res = $stmt->get_result();
        $existe = $res->num_rows > 0;

        $stmt->close();
        return $existe;
    }

    public function yaCalifico($id_reserva, $id_cliente, $id_producto)
    {
        $sql = "SELECT id_calificacion 
                FROM calificaciones_auto
                WHERE id_reserva = ?
                AND id_cliente = ?
                AND id_producto = ?
                LIMIT 1";

        $stmt = $this->cn->prepare($sql);
        $stmt->bind_param("iii", $id_reserva, $id_cliente, $id_producto);
        $stmt->execute();

        $res = $stmt->get_result();
        $existe = $res->num_rows > 0;

        $stmt->close();
        return $existe;
    }

    public function registrar($id_producto, $id_cliente, $id_reserva, $puntuacion, $comentario)
    {
        if (!$this->reservaFinalizadaPerteneceCliente($id_reserva, $id_cliente, $id_producto)) {
            return [
                "ok" => false,
                "msg" => "Solo puedes calificar reservas finalizadas que te pertenecen."
            ];
        }

        if ($this->yaCalifico($id_reserva, $id_cliente, $id_producto)) {
            return [
                "ok" => false,
                "msg" => "Ya calificaste este auto."
            ];
        }

        $sql = "INSERT INTO calificaciones_auto
                (id_producto, id_cliente, id_reserva, puntuacion, comentario)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->cn->prepare($sql);
        $stmt->bind_param(
            "iiiis",
            $id_producto,
            $id_cliente,
            $id_reserva,
            $puntuacion,
            $comentario
        );

        if ($stmt->execute()) {
            $stmt->close();
            return [
                "ok" => true,
                "msg" => "Calificación registrada correctamente."
            ];
        }

        $error = $stmt->error;
        $stmt->close();

        return [
            "ok" => false,
            "msg" => "No se pudo registrar la calificación: " . $error
        ];
    }
}
?>