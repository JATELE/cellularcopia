<?php
require_once("conexion.php");

class Arrendador
{
    private $conexion;

    public function __construct()
    {
        $cn = new Conexion();
        $cn->conectar();
        $this->conexion = $cn->getConexion();
    }

    public function registrar_arrendador($nombres, $apellidos, $dni, $numero_whatsapp, $email, $direccion, $licencia_conducir, $estado)
    {
        $sql = "INSERT INTO arrendador
                (nombres, apellidos, dni, numero_whatsapp, email, direccion, licencia_conducir, estado)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param("ssssssss", $nombres, $apellidos, $dni, $numero_whatsapp, $email, $direccion, $licencia_conducir, $estado);
        return $stmt->execute();
    }

    public function listar_arrendadores()
    {
        $sql = "SELECT * FROM arrendador ORDER BY id_arrendador DESC";
        return $this->conexion->query($sql);
    }

    public function consultar_arrendador($id)
    {
        $id = (int)$id;

        $sql = "SELECT * FROM arrendador WHERE id_arrendador = ? LIMIT 1";
        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) return false;

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result();
    }

    public function editar_arrendador($id, $nombres, $apellidos, $dni, $numero_whatsapp, $email, $direccion, $licencia_conducir, $estado)
    {
        $id = (int)$id;

        $sql = "UPDATE arrendador SET
                    nombres = ?,
                    apellidos = ?,
                    dni = ?,
                    numero_whatsapp = ?,
                    email = ?,
                    direccion = ?,
                    licencia_conducir = ?,
                    estado = ?
                WHERE id_arrendador = ?";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) return false;

        $stmt->bind_param(
            "ssssssssi",
            $nombres,
            $apellidos,
            $dni,
            $numero_whatsapp,
            $email,
            $direccion,
            $licencia_conducir,
            $estado,
            $id
        );

        return $stmt->execute();
    }

    public function tiene_productos($id)
    {
        $id = (int)$id;

        $sql = "SELECT COUNT(*) AS total FROM producto WHERE id_arrendador = ?";
        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) return true;

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $row = $stmt->get_result()->fetch_assoc();

        return ((int)($row["total"] ?? 0)) > 0;
    }

    public function eliminar_arrendador($id)
    {
        $id = (int)$id;

        if ($this->tiene_productos($id)) {
            return false;
        }

        $sql = "DELETE FROM arrendador WHERE id_arrendador = ?";
        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) return false;

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function existe_dni($dni, $id_ignorar = 0)
    {
        $id_ignorar = (int)$id_ignorar;

        $sql = "SELECT id_arrendador 
                FROM arrendador 
                WHERE dni = ?
                  AND id_arrendador <> ?
                LIMIT 1";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) return true;

        $stmt->bind_param("si", $dni, $id_ignorar);
        $stmt->execute();

        $res = $stmt->get_result();

        return $res && $res->num_rows > 0;
    }

    public function existe_email($email, $id_ignorar = 0)
    {
        $id_ignorar = (int)$id_ignorar;

        $sql = "SELECT id_arrendador 
                FROM arrendador 
                WHERE email = ?
                  AND id_arrendador <> ?
                LIMIT 1";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) return true;

        $stmt->bind_param("si", $email, $id_ignorar);
        $stmt->execute();

        $res = $stmt->get_result();

        return $res && $res->num_rows > 0;
    }
}
?>