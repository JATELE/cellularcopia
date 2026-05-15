<?php
require_once("conexion.php");

class Proveedores
{
    private $conexion;

    public function __construct()
    {
        $conexionObj = new Conexion();
        $conexionObj->conectar();
        $this->conexion = $conexionObj->getConexion();
    }

    public function registrar_proveedor($nombre_proveedor, $ruc, $telefono, $email, $direccion, $ciudad, $estado)
    {
        $sql = "INSERT INTO proveedor 
                (nombre_proveedor, ruc, telefono, email, direccion, ciudad, estado)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "sssssss",
            $nombre_proveedor,
            $ruc,
            $telefono,
            $email,
            $direccion,
            $ciudad,
            $estado
        );

        return $stmt->execute();
    }

    public function listar_proveedores()
    {
        $sql = "SELECT *
                FROM proveedor
                ORDER BY id_proveedor DESC";

        return $this->conexion->query($sql);
    }

    public function consultar_proveedor($id)
    {
        $id = (int)$id;

        $sql = "SELECT *
                FROM proveedor
                WHERE id_proveedor = ?
                LIMIT 1";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result();
    }

    public function editar_proveedor($id, $nombre_proveedor, $ruc, $telefono, $email, $direccion, $ciudad, $estado)
    {
        $id = (int)$id;

        $sql = "UPDATE proveedor
                SET nombre_proveedor = ?,
                    ruc = ?,
                    telefono = ?,
                    email = ?,
                    direccion = ?,
                    ciudad = ?,
                    estado = ?
                WHERE id_proveedor = ?";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "sssssssi",
            $nombre_proveedor,
            $ruc,
            $telefono,
            $email,
            $direccion,
            $ciudad,
            $estado,
            $id
        );

        return $stmt->execute();
    }

    public function eliminar_proveedor($id)
    {
        $id = (int)$id;

        $sql = "DELETE FROM proveedor
                WHERE id_proveedor = ?";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    public function cambiar_estado_proveedor($id, $estado)
    {
        $id = (int)$id;

        $sql = "UPDATE proveedor
                SET estado = ?
                WHERE id_proveedor = ?";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("si", $estado, $id);

        return $stmt->execute();
    }

    public function existeRuc($ruc)
    {
        if ($ruc === "") {
            return false;
        }

        $sql = "SELECT id_proveedor
                FROM proveedor
                WHERE TRIM(ruc) = TRIM(?)
                LIMIT 1";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("s", $ruc);
        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->num_rows > 0;
    }

    public function existeRucEnOtro($ruc, $id)
    {
        if ($ruc === "") {
            return false;
        }

        $id = (int)$id;

        $sql = "SELECT id_proveedor
                FROM proveedor
                WHERE TRIM(ruc) = TRIM(?)
                AND id_proveedor != ?
                LIMIT 1";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("si", $ruc, $id);
        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->num_rows > 0;
    }

    public function proveedor_tiene_productos($id)
    {
        $id = (int)$id;

        $sql = "SELECT id_producto
                FROM producto
                WHERE id_proveedor = ?
                LIMIT 1";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->num_rows > 0;
    }
}
?>