<?php
require_once("conexion.php");

class Productos
{
    private $conexion;

    public function __construct()
    {
        $cn = new Conexion();
        $cn->conectar();
        $this->conexion = $cn->getConexion();
    }

    public function listar_tiendas()
    {
        return $this->conexion->query("SELECT id_tienda, nombre_tienda FROM tienda ORDER BY nombre_tienda ASC");
    }

    public function registrar_producto(
    $id_tienda,
    $id_arrendador,
    $nombre_producto,
    $modelo,
    $anio,
    $marca,
    $categoria,
    $pasajeros,
    $transmision,
    $color,
    $placa,
    $imagen,
    $precio_dia,
    $precio_hora,
    $estado
) {
    $sql = "INSERT INTO producto
            (
                id_tienda,
                id_arrendador,
                nombre_producto,
                modelo,
                anio,
                marca,
                categoria,
                pasajeros,
                transmision,
                color,
                placa,
                imagen,
                precio_dia,
                precio_hora,
                estado
            )
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

    $stmt = $this->conexion->prepare($sql);
    if (!$stmt) return false;

    $id_tienda = ($id_tienda === "" || $id_tienda === null || (int)$id_tienda <= 0) ? null : (int)$id_tienda;
    $id_arrendador = ($id_arrendador === "" || $id_arrendador === null || (int)$id_arrendador <= 0) ? null : (int)$id_arrendador;

    $anio = ($anio === "" || $anio === null) ? null : (int)$anio;
    $pasajeros = ($pasajeros === "" || $pasajeros === null) ? null : (int)$pasajeros;
    $precio_dia = (float)$precio_dia;
    $precio_hora = (float)$precio_hora;

    $stmt->bind_param(
        "iissississssdds",
        $id_tienda,
        $id_arrendador,
        $nombre_producto,
        $modelo,
        $anio,
        $marca,
        $categoria,
        $pasajeros,
        $transmision,
        $color,
        $placa,
        $imagen,
        $precio_dia,
        $precio_hora,
        $estado
    );

    return $stmt->execute();
}

public function listar_productos()
{
    $sql = "SELECT 
                p.*,

                t.nombre_tienda,
                t.ciudad AS ciudad_tienda,

                a.nombres AS arrendador_nombres,
                a.apellidos AS arrendador_apellidos,
                a.dni AS dni_arrendador,
                a.numero_whatsapp AS whatsapp_arrendador,
                a.ciudad AS ciudad_arrendador,

                ROUND(AVG(ca.puntuacion),1) AS promedio_calificacion,
                COUNT(DISTINCT ca.id_calificacion) AS total_calificaciones,
                COUNT(DISTINCT r.id_reserva) AS total_reservas

            FROM producto p

            LEFT JOIN tienda t 
                ON t.id_tienda = p.id_tienda

            LEFT JOIN arrendador a 
                ON a.id_arrendador = p.id_arrendador

            LEFT JOIN calificaciones_auto ca
                ON ca.id_producto = p.id_producto

            LEFT JOIN reserva r
                ON r.id_producto = p.id_producto

            GROUP BY p.id_producto

            ORDER BY p.id_producto DESC";

    return $this->conexion->query($sql);
}
public function listar_productos_disponibles()
{
    $sql = "SELECT 
                p.*,
                t.nombre_tienda,
                t.ciudad AS ciudad_tienda,
                a.nombres AS arrendador_nombres,
                a.apellidos AS arrendador_apellidos,
                a.dni AS dni_arrendador,
                a.numero_whatsapp AS whatsapp_arrendador,
                a.ciudad AS ciudad_arrendador
            FROM producto p
            LEFT JOIN tienda t ON t.id_tienda = p.id_tienda
            LEFT JOIN arrendador a ON a.id_arrendador = p.id_arrendador
            WHERE p.estado = 'DISPONIBLE'
            ORDER BY p.id_producto DESC";

    return $this->conexion->query($sql);
}

public function consultar_producto($id)
{
    $id = (int)$id;

    $sql = "SELECT 
                p.*,
                t.nombre_tienda,
                t.ciudad AS ciudad_tienda,
                a.nombres AS arrendador_nombres,
                a.apellidos AS arrendador_apellidos,
                a.dni AS dni_arrendador,
                a.numero_whatsapp AS whatsapp_arrendador,
                a.ciudad AS ciudad_arrendador
            FROM producto p
            LEFT JOIN tienda t ON t.id_tienda = p.id_tienda
            LEFT JOIN arrendador a ON a.id_arrendador = p.id_arrendador
            WHERE p.id_producto = ?";

    $stmt = $this->conexion->prepare($sql);
    if (!$stmt) return false;

    $stmt->bind_param("i", $id);
    $stmt->execute();

    return $stmt->get_result();
}
    public function editar_producto(
        $id,
        $id_tienda,
        $nombre_producto,
        $modelo,
        $anio,
        $marca,
        $categoria,
        $pasajeros,
        $transmision,
        $color,
        $placa,
        $precio_dia,
        $precio_hora,
        $estado
    ) {
        $id = (int)$id;
        $id_tienda = (int)$id_tienda;
        $anio = ($anio === "" || $anio === null) ? null : (int)$anio;
        $pasajeros = ($pasajeros === "" || $pasajeros === null) ? null : (int)$pasajeros;
        $precio_dia = (float)$precio_dia;
        $precio_hora = (float)$precio_hora;

        $sql = "UPDATE producto SET
                    id_tienda = ?,
                    nombre_producto = ?,
                    modelo = ?,
                    anio = ?,
                    marca = ?,
                    categoria = ?,
                    pasajeros = ?,
                    transmision = ?,
                    color = ?,
                    placa = ?,
                    precio_dia = ?,
                    precio_hora = ?,
                    estado = ?
                WHERE id_producto = ?";

        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param(
            "issississsddsi",
            $id_tienda,
            $nombre_producto,
            $modelo,
            $anio,
            $marca,
            $categoria,
            $pasajeros,
            $transmision,
            $color,
            $placa,
            $precio_dia,
            $precio_hora,
            $estado,
            $id
        );

        return $stmt->execute();
    }

    public function cambiar_estado($id, $estado)
    {
        $id = (int)$id;
        $sql = "UPDATE producto SET estado = ? WHERE id_producto = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("si", $estado, $id);
        return $stmt->execute();
    }

    public function eliminar_producto($id)
    {
        $id = (int)$id;
        $sql = "DELETE FROM producto WHERE id_producto = ?";
        $stmt = $this->conexion->prepare($sql);
        if (!$stmt) return false;
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    public function listar_arrendadores()
{
    return $this->conexion->query("
        SELECT id_arrendador, nombres, apellidos, dni
        FROM arrendador
        WHERE estado = 'ACTIVO'
        ORDER BY nombres ASC
    ");
}
public function listar_productos_arrendador($id_arrendador)
{
    $id_arrendador = (int)$id_arrendador;

    $sql = "SELECT 
                p.*,
                CONCAT(a.nombres, ' ', a.apellidos) AS nombre_arrendador,
                a.ciudad AS ciudad_arrendador
            FROM producto p
            INNER JOIN arrendador a ON a.id_arrendador = p.id_arrendador
            WHERE p.id_arrendador = ?
            ORDER BY p.id_producto DESC";

    $stmt = $this->conexion->prepare($sql);
    if (!$stmt) return false;

    $stmt->bind_param("i", $id_arrendador);
    $stmt->execute();

    return $stmt->get_result();
}

public function consultar_producto_arrendador($id_producto, $id_arrendador)
{
    $id_producto = (int)$id_producto;
    $id_arrendador = (int)$id_arrendador;

    $sql = "SELECT 
                p.*,
                CONCAT(a.nombres, ' ', a.apellidos) AS nombre_arrendador,
                a.ciudad AS ciudad_arrendador
            FROM producto p
            INNER JOIN arrendador a ON a.id_arrendador = p.id_arrendador
            WHERE p.id_producto = ?
              AND p.id_arrendador = ?
            LIMIT 1";

    $stmt = $this->conexion->prepare($sql);
    if (!$stmt) return false;

    $stmt->bind_param("ii", $id_producto, $id_arrendador);
    $stmt->execute();

    return $stmt->get_result();
}

public function editar_producto_arrendador(
    $id_producto,
    $id_arrendador,
    $nombre_producto,
    $modelo,
    $anio,
    $marca,
    $categoria,
    $pasajeros,
    $transmision,
    $color,
    $placa,
    $precio_dia,
    $precio_hora,
    $estado,
    $imagen
) {
    $id_producto = (int)$id_producto;
    $id_arrendador = (int)$id_arrendador;
    $anio = ($anio === "" || $anio === null) ? null : (int)$anio;
    $pasajeros = ($pasajeros === "" || $pasajeros === null) ? null : (int)$pasajeros;
    $precio_dia = (float)$precio_dia;
    $precio_hora = (float)$precio_hora;

    $sql = "UPDATE producto SET
                nombre_producto = ?,
                modelo = ?,
                anio = ?,
                marca = ?,
                categoria = ?,
                pasajeros = ?,
                transmision = ?,
                color = ?,
                placa = ?,
                precio_dia = ?,
                precio_hora = ?,
                estado = ?,
                imagen = ?
            WHERE id_producto = ?
              AND id_arrendador = ?";

    $stmt = $this->conexion->prepare($sql);
    if (!$stmt) return false;

    $stmt->bind_param(
        "ssississsddssii",
        $nombre_producto,
        $modelo,
        $anio,
        $marca,
        $categoria,
        $pasajeros,
        $transmision,
        $color,
        $placa,
        $precio_dia,
        $precio_hora,
        $estado,
        $imagen,
        $id_producto,
        $id_arrendador
    );

    return $stmt->execute();
}

public function eliminar_producto_arrendador($id_producto, $id_arrendador)
{
    $id_producto = (int)$id_producto;
    $id_arrendador = (int)$id_arrendador;

    $sql = "DELETE FROM producto
            WHERE id_producto = ?
              AND id_arrendador = ?";

    $stmt = $this->conexion->prepare($sql);
    if (!$stmt) return false;

    $stmt->bind_param("ii", $id_producto, $id_arrendador);

    return $stmt->execute();
}

public function cambiar_estado_arrendador($id_producto, $id_arrendador, $estado)
{
    $id_producto = (int)$id_producto;
    $id_arrendador = (int)$id_arrendador;

    $sql = "UPDATE producto
            SET estado = ?
            WHERE id_producto = ?
              AND id_arrendador = ?";

    $stmt = $this->conexion->prepare($sql);
    if (!$stmt) return false;

    $stmt->bind_param("sii", $estado, $id_producto, $id_arrendador);

    return $stmt->execute();
}
public function existe_placa_arrendador($placa, $id_producto = 0)
{
    require_once("conexion.php");

    $cn = new Conexion();
    $cn->conectar();
    $db = $cn->getConexion();

    if (!$db) {
        return false;
    }

    // LIMPIAR PLACA
    $placa = trim($placa);

    // SI ES EDICIÓN (excluir el mismo producto)
    if ($id_producto > 0) {

        $sql = "SELECT id_producto 
                FROM producto 
                WHERE placa = ? 
                AND id_producto != ?
                LIMIT 1";

        $stmt = $db->prepare($sql);

        if (!$stmt) return false;

        $stmt->bind_param("si", $placa, $id_producto);

    } else {

        // SI ES REGISTRO NUEVO
        $sql = "SELECT id_producto 
                FROM producto 
                WHERE placa = ?
                LIMIT 1";

        $stmt = $db->prepare($sql);

        if (!$stmt) return false;

        $stmt->bind_param("s", $placa);
    }

    $stmt->execute();
    $res = $stmt->get_result();

    return ($res && $res->num_rows > 0);
}
}