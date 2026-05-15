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

    public function listar_categorias()
    {
        return $this->conexion->query("
            SELECT id_categoria, nombre_categoria 
            FROM categoria 
            WHERE estado = 'ACTIVO'
            ORDER BY nombre_categoria ASC
        ");
    }

    public function listar_proveedores()
    {
        return $this->conexion->query("
            SELECT id_proveedor, nombre_proveedor 
            FROM proveedor 
            WHERE estado = 'ACTIVO'
            ORDER BY nombre_proveedor ASC
        ");
    }

    public function registrar_producto(
        $id_categoria,
        $id_proveedor,
        $nombre_producto,
        $marca,
        $modelo,
        $color,
        $almacenamiento,
        $ram,
        $imei,
        $imagen,
        $precio_compra,
        $precio_venta,
        $stock,
        $estado
    ) {
        $sql = "INSERT INTO producto (
                    id_categoria,
                    id_proveedor,
                    nombre_producto,
                    marca,
                    modelo,
                    color,
                    almacenamiento,
                    ram,
                    imei,
                    imagen,
                    precio_compra,
                    precio_venta,
                    stock,
                    estado
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $id_categoria = (int)$id_categoria;
        $id_proveedor = ($id_proveedor === "" || $id_proveedor === null) ? null : (int)$id_proveedor;
        $precio_compra = (float)$precio_compra;
        $precio_venta = (float)$precio_venta;
        $stock = (int)$stock;

        $stmt->bind_param(
            "iissssssssddis",
            $id_categoria,
            $id_proveedor,
            $nombre_producto,
            $marca,
            $modelo,
            $color,
            $almacenamiento,
            $ram,
            $imei,
            $imagen,
            $precio_compra,
            $precio_venta,
            $stock,
            $estado
        );

        return $stmt->execute();
    }

    public function listar_productos()
    {
        $sql = "SELECT 
                    p.*,
                    c.nombre_categoria,
                    pr.nombre_proveedor
                FROM producto p
                INNER JOIN categoria c ON c.id_categoria = p.id_categoria
                LEFT JOIN proveedor pr ON pr.id_proveedor = p.id_proveedor
                ORDER BY p.id_producto DESC";

        return $this->conexion->query($sql);
    }

    public function consultar_producto($id)
    {
        $id = (int)$id;

        $sql = "SELECT 
                    p.*,
                    c.nombre_categoria,
                    pr.nombre_proveedor
                FROM producto p
                INNER JOIN categoria c ON c.id_categoria = p.id_categoria
                LEFT JOIN proveedor pr ON pr.id_proveedor = p.id_proveedor
                WHERE p.id_producto = ?
                LIMIT 1";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result();
    }

    public function editar_producto(
        $id_producto,
        $id_categoria,
        $id_proveedor,
        $nombre_producto,
        $marca,
        $modelo,
        $color,
        $almacenamiento,
        $ram,
        $imei,
        $imagen,
        $precio_compra,
        $precio_venta,
        $stock,
        $estado
    ) {
        $sql = "UPDATE producto SET
                    id_categoria = ?,
                    id_proveedor = ?,
                    nombre_producto = ?,
                    marca = ?,
                    modelo = ?,
                    color = ?,
                    almacenamiento = ?,
                    ram = ?,
                    imei = ?,
                    imagen = ?,
                    precio_compra = ?,
                    precio_venta = ?,
                    stock = ?,
                    estado = ?
                WHERE id_producto = ?";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $id_producto = (int)$id_producto;
        $id_categoria = (int)$id_categoria;
        $id_proveedor = ($id_proveedor === "" || $id_proveedor === null) ? null : (int)$id_proveedor;
        $precio_compra = (float)$precio_compra;
        $precio_venta = (float)$precio_venta;
        $stock = (int)$stock;

        $stmt->bind_param(
            "iissssssssddisi",
            $id_categoria,
            $id_proveedor,
            $nombre_producto,
            $marca,
            $modelo,
            $color,
            $almacenamiento,
            $ram,
            $imei,
            $imagen,
            $precio_compra,
            $precio_venta,
            $stock,
            $estado,
            $id_producto
        );

        return $stmt->execute();
    }

    public function cambiar_estado($id, $estado)
    {
        $id = (int)$id;

        $sql = "UPDATE producto SET estado = ? WHERE id_producto = ?";
        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("si", $estado, $id);
        return $stmt->execute();
    }

    public function eliminar_producto($id)
    {
        $id = (int)$id;

        $sql = "DELETE FROM producto WHERE id_producto = ?";
        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>