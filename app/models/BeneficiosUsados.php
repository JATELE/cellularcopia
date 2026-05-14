<?php

require_once("conexion.php");

class BeneficiosUsados
{
    private $conexion;

    public function __construct()
    {
        $conexionObj = new Conexion();
        $conexionObj->conectar();
        $this->conexion = $conexionObj->getConexion();
    }

    public function listar()
    {
        $sql = "SELECT
                    bu.id_uso,
                    bu.id_beneficio,
                    bu.id_arrendador,
                    bu.codigo_beneficio,
                    bu.estado,
                    bu.fecha_disponible_desde,
                    bu.fecha_expiracion,
                    bu.veces_usado,
                    bu.observaciones,
                    bu.created_at,

                    ba.titulo,
                    ba.descripcion,
                    ba.tipo_beneficio,
                    ba.valor_beneficio,
                    ba.nivel_requerido,

                    ea.nombre_empresa,
                    ea.tipo_empresa,

                    a.nombres,
                    a.apellidos,
                    a.email,
                    a.numero_whatsapp,
                    a.ciudad
                FROM beneficios_usados bu
                INNER JOIN beneficios_arrendador ba
                    ON bu.id_beneficio = ba.id_beneficio
                INNER JOIN empresas_aliadas ea
                    ON ba.id_empresa = ea.id_empresa
                INNER JOIN arrendador a
                    ON bu.id_arrendador = a.id_arrendador
                ORDER BY bu.id_uso DESC";

        return $this->conexion->query($sql);
    }

    public function obtenerPorId($idUso)
    {
        $idUso = (int)$idUso;

        $sql = "SELECT
                    bu.*,

                    ba.titulo,
                    ba.descripcion,
                    ba.tipo_beneficio,
                    ba.valor_beneficio,
                    ba.nivel_requerido,
                    ba.reservas_minimas,
                    ba.calificacion_minima,
                    ba.fecha_inicio,
                    ba.fecha_fin,

                    ea.nombre_empresa,
                    ea.tipo_empresa,
                    ea.telefono,
                    ea.email AS email_empresa,
                    ea.direccion,
                    ea.ciudad AS ciudad_empresa,

                    a.nombres,
                    a.apellidos,
                    a.email,
                    a.numero_whatsapp,
                    a.ciudad
                FROM beneficios_usados bu
                INNER JOIN beneficios_arrendador ba
                    ON bu.id_beneficio = ba.id_beneficio
                INNER JOIN empresas_aliadas ea
                    ON ba.id_empresa = ea.id_empresa
                INNER JOIN arrendador a
                    ON bu.id_arrendador = a.id_arrendador
                WHERE bu.id_uso = ?";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $idUso);
        $stmt->execute();

        return $stmt->get_result();
    }

    public function cambiarEstado($idUso, $estado)
    {
        $idUso = (int)$idUso;

        $sql = "UPDATE beneficios_usados
                SET estado = ?
                WHERE id_uso = ?";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("si", $estado, $idUso);

        return $stmt->execute();
    }

    public function eliminar($idUso)
    {
        $idUso = (int)$idUso;

        $sql = "DELETE FROM beneficios_usados
                WHERE id_uso = ?";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $idUso);

        return $stmt->execute();
    }
    public function registrarUsoBeneficio(
    $idBeneficio,
    $idArrendador,
    $codigoBeneficio,
    $fechaDisponibleDesde,
    $fechaExpiracion,
    $observaciones = ''
) {
    $this->conexion->begin_transaction();

    try {
        // Validar y consumir cupo
        $sqlActualizar = "UPDATE beneficios_arrendador
                          SET cantidad_usada = cantidad_usada + 1
                          WHERE id_beneficio = ?
                          AND cantidad_usada < cantidad_total
                          AND estado = 'ACTIVO'";

        $stmtActualizar = $this->conexion->prepare($sqlActualizar);

        if (!$stmtActualizar) {
            throw new Exception("Error preparando actualización.");
        }

        $stmtActualizar->bind_param("i", $idBeneficio);
        $stmtActualizar->execute();

        if ($stmtActualizar->affected_rows <= 0) {
            throw new Exception("Beneficio agotado.");
        }

        // Registrar beneficio usado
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
                        (?, ?, ?, 'DISPONIBLE', ?, ?, 0, ?)";

        $stmtInsert = $this->conexion->prepare($sqlInsert);

        if (!$stmtInsert) {
            throw new Exception("Error preparando registro.");
        }

        $stmtInsert->bind_param(
            "iissss",
            $idBeneficio,
            $idArrendador,
            $codigoBeneficio,
            $fechaDisponibleDesde,
            $fechaExpiracion,
            $observaciones
        );

        $stmtInsert->execute();

        $this->conexion->commit();

        return true;

    } catch (Exception $e) {
        $this->conexion->rollback();
        return false;
    }
}
}