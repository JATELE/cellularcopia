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

    public function registrar_cliente_completo(
        $dni,
        $nombres,
        $direccion_actual,
        $edad,
        $numero_whatsapp,
        $email,
        $dni_foto_frontal,
        $dni_foto_posterior,
        $licencia_numero,
        $licencia_foto_frontal,
        $licencia_foto_posterior
    ) {
        $edad = (is_numeric($edad) && $edad !== "") ? (int)$edad : null;

        $sql = "INSERT INTO cliente 
                (dni,nombres,direccion_actual,edad,numero_whatsapp,email,
                 dni_foto_frontal,dni_foto_posterior,
                 licencia_numero,licencia_foto_frontal,licencia_foto_posterior)
                VALUES (?,?,?,?,?,?,?,?,?,?,?)";

        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) {
            die("Error en prepare: " . $this->conexion->error);
        }

        $stmt->bind_param(
            "sssisssssss",
            $dni,
            $nombres,
            $direccion_actual,
            $edad,
            $numero_whatsapp,
            $email,
            $dni_foto_frontal,
            $dni_foto_posterior,
            $licencia_numero,
            $licencia_foto_frontal,
            $licencia_foto_posterior
        );

        return $stmt->execute();
    }

    public function editar_cliente_completo(
    $id,
    $nombres,
    $direccion_actual,
    $edad,
    $numero_whatsapp,
    $email,
    $licencia_numero,
    $estado,
    $dni_foto_frontal = null,
    $dni_foto_posterior = null,
    $licencia_foto_frontal = null,
    $licencia_foto_posterior = null
) {
    $id = (int)$id;
    $edad = (is_numeric($edad) && $edad !== "") ? (int)$edad : null;

    $sql = "UPDATE cliente 
            SET nombres = ?,
                direccion_actual = ?,
                edad = ?,
                numero_whatsapp = ?,
                email = ?,
                licencia_numero = ?,
                estado = ?";

    $params = [
        $nombres,
        $direccion_actual,
        $edad,
        $numero_whatsapp,
        $email,
        $licencia_numero,
        $estado
    ];

    $types = "ssissss";

    if ($dni_foto_frontal) {
        $sql .= ", dni_foto_frontal = ?";
        $params[] = $dni_foto_frontal;
        $types .= "s";
    }

    if ($dni_foto_posterior) {
        $sql .= ", dni_foto_posterior = ?";
        $params[] = $dni_foto_posterior;
        $types .= "s";
    }

    if ($licencia_foto_frontal) {
        $sql .= ", licencia_foto_frontal = ?";
        $params[] = $licencia_foto_frontal;
        $types .= "s";
    }

    if ($licencia_foto_posterior) {
        $sql .= ", licencia_foto_posterior = ?";
        $params[] = $licencia_foto_posterior;
        $types .= "s";
    }

    $sql .= " WHERE id_cliente = ?";
    $params[] = $id;
    $types .= "i";

    $stmt = $this->conexion->prepare($sql);

    if (!$stmt) {
        die("Error en editar_cliente_completo: " . $this->conexion->error);
    }

    $stmt->bind_param($types, ...$params);

    return $stmt->execute();
}

    public function cambiar_estado_cliente($id, $estado)
    {
        $id = (int)$id;

        $sql = "UPDATE cliente SET estado = ? WHERE id_cliente = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("si", $estado, $id);
        return $stmt->execute();
    }

    public function listar_clientes()
{
    $sql = "SELECT 
                c.*,
                IFNULL(ROUND(AVG(cc.puntuacion), 1), 0) AS promedio_cliente,
                COUNT(cc.id_calificacion) AS total_calificaciones
            FROM cliente c
            LEFT JOIN calificaciones_cliente cc
                ON cc.id_cliente = c.id_cliente
                AND cc.estado = 'VISIBLE'
            GROUP BY c.id_cliente
            ORDER BY c.id_cliente DESC";

    return $this->conexion->query($sql);
}

    public function eliminar_cliente($id)
    {
        $id = (int)$id;

        $sql = "DELETE FROM cliente WHERE id_cliente = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function consultar_cliente($id)
    {
        $id = (int)$id;

        $sql = "SELECT * FROM cliente WHERE id_cliente = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function loginClientePorCorreo($email)
    {
        $sql = "SELECT * 
                FROM cliente 
                WHERE TRIM(LOWER(email)) = TRIM(LOWER(?)) 
                LIMIT 1";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            die("Error en prepare loginClientePorCorreo: " . $this->conexion->error);
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();
    }

    public function existeCorreo($email)
    {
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
}