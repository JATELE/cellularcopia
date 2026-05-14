<?php
require_once("conexion.php");

class EmpresasAliadas
{
    private $conexion;

    public function __construct()
    {
        $cn = new Conexion();
        $cn->conectar();
        $this->conexion = $cn->getConexion();
    }

    public function listar_empresas()
    {
        $sql = "SELECT * 
                FROM empresas_aliadas
                ORDER BY id_empresa DESC";

        return $this->conexion->query($sql);
    }

    public function registrar_empresa(
        $nombre_empresa,
        $tipo_empresa,
        $ruc,
        $telefono,
        $email,
        $direccion,
        $ciudad,
        $logo,
        $imagen_local,
        $google_maps,
        $descripcion,
        $estado
    ) {
        $sql = "INSERT INTO empresas_aliadas (
                    nombre_empresa,
                    tipo_empresa,
                    ruc,
                    telefono,
                    email,
                    direccion,
                    ciudad,
                    logo,
                    imagen_local,
                    google_maps,
                    descripcion,
                    estado
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param(
            "ssssssssssss",
            $nombre_empresa,
            $tipo_empresa,
            $ruc,
            $telefono,
            $email,
            $direccion,
            $ciudad,
            $logo,
            $imagen_local,
            $google_maps,
            $descripcion,
            $estado
        );

        return $stmt->execute();
    }

    public function obtener_empresa($id_empresa)
    {
        $sql = "SELECT *
                FROM empresas_aliadas
                WHERE id_empresa = ?";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $id_empresa);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function editar_empresa(
        $id_empresa,
        $nombre_empresa,
        $tipo_empresa,
        $ruc,
        $telefono,
        $email,
        $direccion,
        $ciudad,
        $logo,
        $imagen_local,
        $google_maps,
        $descripcion,
        $estado
    ) {
        $sql = "UPDATE empresas_aliadas
                SET
                    nombre_empresa = ?,
                    tipo_empresa = ?,
                    ruc = ?,
                    telefono = ?,
                    email = ?,
                    direccion = ?,
                    ciudad = ?,
                    logo = ?,
                    imagen_local = ?,
                    google_maps = ?,
                    descripcion = ?,
                    estado = ?
                WHERE id_empresa = ?";

        $stmt = $this->conexion->prepare($sql);

        $stmt->bind_param(
            "ssssssssssssi",
            $nombre_empresa,
            $tipo_empresa,
            $ruc,
            $telefono,
            $email,
            $direccion,
            $ciudad,
            $logo,
            $imagen_local,
            $google_maps,
            $descripcion,
            $estado,
            $id_empresa
        );

        return $stmt->execute();
    }

    public function eliminar_empresa($id_empresa)
    {
        $sql = "DELETE FROM empresas_aliadas
                WHERE id_empresa = ?";

        $stmt = $this->conexion->prepare($sql);
        $stmt->bind_param("i", $id_empresa);

        return $stmt->execute();
    }
}
?>