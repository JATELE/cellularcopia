<?php
require_once("conexion.php");

class Clientes
{
    private $conexion;

    public function __construct()
    {
        $conexionObj = new Conexion();
        $conexionObj->conectar();
        $this->conexion = $conexionObj->getConexion();
    }

    public function registrar_cliente(
        $dni,
        $nombres,
        $direccion_actual,
        $edad,
        $numero_whatsapp,
        $email,
        $estado = 'ACTIVO'
    ) {
        $edad = (is_numeric($edad) && $edad !== "") ? (int)$edad : null;

        $sql = "INSERT INTO cliente 
                (dni, nombres, direccion_actual, edad, numero_whatsapp, email, estado)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            die("Error en registrar_cliente: " . $this->conexion->error);
        }

        $stmt->bind_param(
            "sssisss",
            $dni,
            $nombres,
            $direccion_actual,
            $edad,
            $numero_whatsapp,
            $email,
            $estado
        );

        return $stmt->execute();
    }

    public function listar_clientes()
    {
        $sql = "SELECT *
                FROM cliente
                ORDER BY id_cliente DESC";

        return $this->conexion->query($sql);
    }

    public function consultar_cliente($id)
    {
        $id = (int)$id;

        $sql = "SELECT *
                FROM cliente
                WHERE id_cliente = ?
                LIMIT 1";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            die("Error en consultar_cliente: " . $this->conexion->error);
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result();
    }

    public function editar_cliente(
        $id,
        $dni,
        $nombres,
        $direccion_actual,
        $edad,
        $numero_whatsapp,
        $email,
        $estado
    ) {
        $id = (int)$id;
        $edad = (is_numeric($edad) && $edad !== "") ? (int)$edad : null;

        $sql = "UPDATE cliente 
                SET dni = ?,
                    nombres = ?,
                    direccion_actual = ?,
                    edad = ?,
                    numero_whatsapp = ?,
                    email = ?,
                    estado = ?
                WHERE id_cliente = ?";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            die("Error en editar_cliente: " . $this->conexion->error);
        }

        $stmt->bind_param(
            "sssisssi",
            $dni,
            $nombres,
            $direccion_actual,
            $edad,
            $numero_whatsapp,
            $email,
            $estado,
            $id
        );

        return $stmt->execute();
    }

    public function eliminar_cliente($id)
    {
        $id = (int)$id;

        $sql = "DELETE FROM cliente
                WHERE id_cliente = ?";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            die("Error en eliminar_cliente: " . $this->conexion->error);
        }

        $stmt->bind_param("i", $id);

        return $stmt->execute();
    }

    public function cambiar_estado_cliente($id, $estado)
    {
        $id = (int)$id;

        $sql = "UPDATE cliente
                SET estado = ?
                WHERE id_cliente = ?";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            die("Error en cambiar_estado_cliente: " . $this->conexion->error);
        }

        $stmt->bind_param("si", $estado, $id);

        return $stmt->execute();
    }

    public function existeCorreo($email)
    {
        if ($email === "") {
            return false;
        }

        $sql = "SELECT id_cliente
                FROM cliente
                WHERE TRIM(LOWER(email)) = TRIM(LOWER(?))
                LIMIT 1";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            die("Error en existeCorreo: " . $this->conexion->error);
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->num_rows > 0;
    }

    public function existeDni($dni)
    {
        $sql = "SELECT id_cliente
                FROM cliente
                WHERE TRIM(dni) = TRIM(?)
                LIMIT 1";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            die("Error en existeDni: " . $this->conexion->error);
        }

        $stmt->bind_param("s", $dni);
        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->num_rows > 0;
    }

    public function existeCorreoEnOtro($email, $id)
    {
        if ($email === "") {
            return false;
        }

        $id = (int)$id;

        $sql = "SELECT id_cliente
                FROM cliente
                WHERE TRIM(LOWER(email)) = TRIM(LOWER(?))
                AND id_cliente != ?
                LIMIT 1";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            die("Error en existeCorreoEnOtro: " . $this->conexion->error);
        }

        $stmt->bind_param("si", $email, $id);
        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->num_rows > 0;
    }

    public function existeDniEnOtro($dni, $id)
    {
        $id = (int)$id;

        $sql = "SELECT id_cliente
                FROM cliente
                WHERE TRIM(dni) = TRIM(?)
                AND id_cliente != ?
                LIMIT 1";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            die("Error en existeDniEnOtro: " . $this->conexion->error);
        }

        $stmt->bind_param("si", $dni, $id);
        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->num_rows > 0;
    }

    public function cliente_tiene_ventas($id)
    {
        $id = (int)$id;

        $sql = "SELECT id_venta
                FROM venta
                WHERE id_cliente = ?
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

    public function cliente_tiene_servicios($id)
    {
        $id = (int)$id;

        $sql = "SELECT id_servicio
                FROM servicio_tecnico
                WHERE id_cliente = ?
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

    public function loginClientePorCorreo($email)
    {
        $sql = "SELECT *
                FROM cliente
                WHERE TRIM(LOWER(email)) = TRIM(LOWER(?))
                LIMIT 1";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            die("Error en loginClientePorCorreo: " . $this->conexion->error);
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $resultado = $stmt->get_result();

        return $resultado->fetch_assoc();
    }
}