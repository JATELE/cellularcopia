<?php
require_once("conexion.php");

class Tiendas
{
    private $conexion;

    public function __construct()
    {
        $conexionObj = new Conexion();
        $conexionObj->conectar();
        $this->conexion = $conexionObj->getConexion();
    }

    public function registrar_tienda($nombre_tienda, $ciudad, $direccion, $ruc, $telefono, $google_maps)
    {
        $sql = "INSERT INTO tienda (nombre_tienda, ciudad, direccion, ruc, telefono, google_maps)
                VALUES (?,?,?,?,?,?)";

        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("ssssss", $nombre_tienda, $ciudad, $direccion, $ruc, $telefono, $google_maps);
        return $stmt->execute();
    }

    public function listar_tiendas()
    {
        return $this->conexion->query("SELECT * FROM tienda ORDER BY id_tienda DESC");
    }

    public function consultar_tienda($id)
    {
        $id = (int)$id;

        $sql = "SELECT * FROM tienda WHERE id_tienda = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function editar_tienda($id, $nombre_tienda, $ciudad, $direccion, $ruc, $telefono, $google_maps)
    {
        $id = (int)$id;

        $sql = "UPDATE tienda 
                SET nombre_tienda = ?,
                    ciudad = ?,
                    direccion = ?,
                    ruc = ?,
                    telefono = ?,
                    google_maps = ?
                WHERE id_tienda = ?";

        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("ssssssi", $nombre_tienda, $ciudad, $direccion, $ruc, $telefono, $google_maps, $id);
        return $stmt->execute();
    }

    public function eliminar_tienda($id)
    {
        $id = (int)$id;

        $sql = "DELETE FROM tienda WHERE id_tienda = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}