<?php

require_once("conexion.php");

class BeneficiosArrendador
{
    private $conexion;
    private $ultimoError = "";

    public function __construct()
    {
        $conexionObj = new Conexion();
        $conexionObj->conectar();
        $this->conexion = $conexionObj->getConexion();
    }

    public function getUltimoError()
    {
        return $this->ultimoError;
    }

    public function listar()
    {
        $sql = "SELECT 
                    b.*,
                    e.nombre_empresa,
                    e.tipo_empresa,
                    (b.cantidad_total - b.cantidad_usada) AS cantidad_disponible
                FROM beneficios_arrendador b
                INNER JOIN empresas_aliadas e 
                    ON b.id_empresa = e.id_empresa
                ORDER BY b.id_beneficio DESC";

        return $this->conexion->query($sql);
    }

    public function listarEmpresasActivas()
    {
        $sql = "SELECT 
                    id_empresa,
                    nombre_empresa,
                    tipo_empresa
                FROM empresas_aliadas
                WHERE estado = 'ACTIVO'
                ORDER BY nombre_empresa ASC";

        return $this->conexion->query($sql);
    }

    public function obtenerPorId($idBeneficio)
    {
        $idBeneficio = (int)$idBeneficio;

        $sql = "SELECT * 
                FROM beneficios_arrendador
                WHERE id_beneficio = ?";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            $this->ultimoError = $this->conexion->error;
            return false;
        }

        $stmt->bind_param("i", $idBeneficio);
        $stmt->execute();

        return $stmt->get_result();
    }

    public function registrar(
        $idEmpresa,
        $titulo,
        $descripcion,
        $tipoBeneficio,
        $valorBeneficio,
        $nivelRequerido,
        $reservasMinimas,
        $calificacionMinima,
        $fechaInicio,
        $fechaFin,
        $cantidadTotal,
        $estado
    ) {
        $sql = "INSERT INTO beneficios_arrendador
                (
                    id_empresa,
                    titulo,
                    descripcion,
                    tipo_beneficio,
                    valor_beneficio,
                    nivel_requerido,
                    reservas_minimas,
                    calificacion_minima,
                    fecha_inicio,
                    fecha_fin,
                    cantidad_total,
                    cantidad_usada,
                    estado
                )
                VALUES
                (?,?,?,?,?,?,?,?,?,?,?,?,?)";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            $this->ultimoError = $this->conexion->error;
            return false;
        }

        $cantidadUsada = 0;

        $stmt->bind_param(
            "isssssidssiis",
            $idEmpresa,
            $titulo,
            $descripcion,
            $tipoBeneficio,
            $valorBeneficio,
            $nivelRequerido,
            $reservasMinimas,
            $calificacionMinima,
            $fechaInicio,
            $fechaFin,
            $cantidadTotal,
            $cantidadUsada,
            $estado
        );

        if (!$stmt->execute()) {
            $this->ultimoError = $stmt->error;
            return false;
        }

        return true;
    }

    public function actualizar(
        $idBeneficio,
        $idEmpresa,
        $titulo,
        $descripcion,
        $tipoBeneficio,
        $valorBeneficio,
        $nivelRequerido,
        $reservasMinimas,
        $calificacionMinima,
        $fechaInicio,
        $fechaFin,
        $cantidadTotal,
        $estado
    ) {
        $sql = "UPDATE beneficios_arrendador SET
                    id_empresa = ?,
                    titulo = ?,
                    descripcion = ?,
                    tipo_beneficio = ?,
                    valor_beneficio = ?,
                    nivel_requerido = ?,
                    reservas_minimas = ?,
                    calificacion_minima = ?,
                    fecha_inicio = ?,
                    fecha_fin = ?,
                    cantidad_total = ?,
                    estado = ?
                WHERE id_beneficio = ?";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            $this->ultimoError = $this->conexion->error;
            return false;
        }

        $stmt->bind_param(
            "isssssidssisi",
            $idEmpresa,
            $titulo,
            $descripcion,
            $tipoBeneficio,
            $valorBeneficio,
            $nivelRequerido,
            $reservasMinimas,
            $calificacionMinima,
            $fechaInicio,
            $fechaFin,
            $cantidadTotal,
            $estado,
            $idBeneficio
        );

        if (!$stmt->execute()) {
            $this->ultimoError = $stmt->error;
            return false;
        }

        return true;
    }

    public function incrementarUso($idBeneficio)
    {
        $idBeneficio = (int)$idBeneficio;

        $sql = "UPDATE beneficios_arrendador
                SET cantidad_usada = cantidad_usada + 1
                WHERE id_beneficio = ?
                AND cantidad_usada < cantidad_total";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            $this->ultimoError = $this->conexion->error;
            return false;
        }

        $stmt->bind_param("i", $idBeneficio);
        $stmt->execute();

        return $stmt->affected_rows > 0;
    }

    public function eliminar($idBeneficio)
    {
        $idBeneficio = (int)$idBeneficio;

        $sql = "DELETE FROM beneficios_arrendador WHERE id_beneficio = ?";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            $this->ultimoError = $this->conexion->error;
            return false;
        }

        $stmt->bind_param("i", $idBeneficio);

        if (!$stmt->execute()) {
            $this->ultimoError = $stmt->error;
            return false;
        }

        return true;
    }

    public function cambiarEstado($idBeneficio, $estado)
    {
        $idBeneficio = (int)$idBeneficio;

        $sql = "UPDATE beneficios_arrendador
                SET estado = ?
                WHERE id_beneficio = ?";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            $this->ultimoError = $this->conexion->error;
            return false;
        }

        $stmt->bind_param("si", $estado, $idBeneficio);

        if (!$stmt->execute()) {
            $this->ultimoError = $stmt->error;
            return false;
        }

        return true;
    }
}