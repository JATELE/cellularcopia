<?php
require_once 'conexion.php';

class Usuario
{
    private $conexion;

    public function __construct()
    {
        $cn = new Conexion();
        $cn->conectar();
        $this->conexion = $cn->getConexion();
    }

    public function loginSeguro($user)
    {
        $sql = "SELECT * FROM tb_usuario WHERE usuario = ? LIMIT 1";
        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("s", $user);
        $stmt->execute();

        $resultado = $stmt->get_result();
        $fila = $resultado->fetch_assoc();

        $stmt->close();

        return $fila;
    }

    public function listar_roles()
    {
        return $this->conexion->query("SELECT id_rol, nombre_rol FROM tb_rol ORDER BY nombre_rol ASC");
    }

    public function registrar_usuario($nombre, $apellido, $usuario, $password, $telefono, $id_rol, $estado = 1)
    {
        $sql = "INSERT INTO tb_usuario
                (nombre, apellido, usuario, password, telefono, id_rol, estado)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $id_rol = (int)$id_rol;
        $estado = (int)$estado;

        $stmt->bind_param(
            "sssssii",
            $nombre,
            $apellido,
            $usuario,
            $password,
            $telefono,
            $id_rol,
            $estado
        );

        return $stmt->execute();
    }

    public function listar_usuarios()
    {
        $sql = "SELECT u.*, r.nombre_rol
                FROM tb_usuario u
                INNER JOIN tb_rol r ON r.id_rol = u.id_rol
                ORDER BY u.id_usuario DESC";

        return $this->conexion->query($sql);
    }

    public function consultar_usuario($id)
    {
        $id = (int)$id;

        $sql = "SELECT u.*, r.nombre_rol
                FROM tb_usuario u
                INNER JOIN tb_rol r ON r.id_rol = u.id_rol
                WHERE u.id_usuario = ?";

        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function editar_usuario($id, $nombre, $apellido, $usuario, $telefono, $id_rol, $estado)
    {
        $id = (int)$id;
        $id_rol = (int)$id_rol;
        $estado = (int)$estado;

        $sql = "UPDATE tb_usuario
                SET nombre = ?,
                    apellido = ?,
                    usuario = ?,
                    telefono = ?,
                    id_rol = ?,
                    estado = ?,
                    updated_at = NOW()
                WHERE id_usuario = ?";

        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "ssssiii",
            $nombre,
            $apellido,
            $usuario,
            $telefono,
            $id_rol,
            $estado,
            $id
        );

        return $stmt->execute();
    }

    public function actualizar_password($id, $password)
    {
        $id = (int)$id;

        $sql = "UPDATE tb_usuario
                SET password = ?,
                    updated_at = NOW()
                WHERE id_usuario = ?";

        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("si", $password, $id);
        return $stmt->execute();
    }

    public function cambiar_estado_usuario($id, $estado)
    {
        $id = (int)$id;
        $estado = (int)$estado;

        $sql = "UPDATE tb_usuario
                SET estado = ?,
                    updated_at = NOW()
                WHERE id_usuario = ?";

        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("ii", $estado, $id);
        return $stmt->execute();
    }

    public function eliminar_usuario($id)
    {
        $id = (int)$id;

        $sql = "DELETE FROM tb_usuario WHERE id_usuario = ?";
        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function existe_usuario($usuario, $idExcluir = 0)
    {
        $idExcluir = (int)$idExcluir;

        if ($idExcluir > 0) {
            $sql = "SELECT id_usuario FROM tb_usuario WHERE usuario = ? AND id_usuario <> ? LIMIT 1";
            $stmt = $this->conexion->prepare($sql);
            if (!$stmt) {
                return true;
            }
            $stmt->bind_param("si", $usuario, $idExcluir);
        } else {
            $sql = "SELECT id_usuario FROM tb_usuario WHERE usuario = ? LIMIT 1";
            $stmt = $this->conexion->prepare($sql);
            if (!$stmt) {
                return true;
            }
            $stmt->bind_param("s", $usuario);
        }

        $stmt->execute();
        $res = $stmt->get_result();
        return $res->num_rows > 0;
    }
}