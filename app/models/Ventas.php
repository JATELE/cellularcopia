<?php
require_once("conexion.php");

class Ventas
{
    private $conexion;

    public function __construct()
    {
        $conexionObj = new Conexion();
        $conexionObj->conectar();
        $this->conexion = $conexionObj->getConexion();
    }

    public function listar_clientes_combo()
    {
        $sql = "SELECT id_cliente, dni, nombres, numero_whatsapp, email
                FROM cliente
                WHERE estado = 'ACTIVO'
                ORDER BY nombres ASC";

        return $this->conexion->query($sql);
    }

    public function listar_productos_combo()
    {
        $sql = "SELECT 
                    id_producto,
                    nombre_producto,
                    marca,
                    modelo,
                    imei,
                    precio_venta,
                    stock,
                    estado
                FROM producto
                WHERE estado = 'DISPONIBLE'
                AND stock > 0
                ORDER BY nombre_producto ASC";

        return $this->conexion->query($sql);
    }

    public function registrar_venta($id_cliente, $productos, $descuento, $metodo_pago, $observaciones)
    {
        $id_cliente = (int) $id_cliente;
        $descuento = is_numeric($descuento) ? round((float) $descuento, 2) : 0.00;

        $metodos = ['Efectivo', 'Tarjeta', 'Transferencia', 'Yape', 'Plin'];

        if ($id_cliente <= 0) {
            return ["ok" => false, "msg" => "Seleccione un cliente"];
        }

        if (!in_array($metodo_pago, $metodos)) {
            return ["ok" => false, "msg" => "Método de pago inválido"];
        }

        if (!is_array($productos) || count($productos) === 0) {
            return ["ok" => false, "msg" => "Agregue al menos un producto"];
        }

        $items = [];
        $subtotal = 0.00;

        foreach ($productos as $item) {
            $id_producto = (int) ($item["id_producto"] ?? 0);
            $cantidad = (int) ($item["cantidad"] ?? 0);

            if ($id_producto <= 0 || $cantidad <= 0) {
                return ["ok" => false, "msg" => "Producto o cantidad inválida"];
            }

            $producto = $this->obtener_producto_para_venta($id_producto);

            if (!$producto) {
                return ["ok" => false, "msg" => "Producto no encontrado"];
            }

            if ($producto["estado"] !== "DISPONIBLE") {
                return ["ok" => false, "msg" => "El producto no está disponible"];
            }

            if ((int) $producto["stock"] < $cantidad) {
                return [
                    "ok" => false,
                    "msg" => "Stock insuficiente para " . $producto["nombre_producto"]
                ];
            }

            $precio_unitario = round((float) $producto["precio_venta"], 2);
            $total_item = round($precio_unitario * $cantidad, 2);

            $subtotal += $total_item;

            $items[] = [
                "id_producto" => $id_producto,
                "cantidad" => $cantidad,
                "precio_unitario" => $precio_unitario,
                "total" => $total_item
            ];
        }

        if ($descuento < 0) {
            $descuento = 0.00;
        }

        if ($descuento > $subtotal) {
            return ["ok" => false, "msg" => "El descuento no puede ser mayor al subtotal"];
        }

        $total = round($subtotal - $descuento, 2);

        $this->conexion->begin_transaction();

        try {
            $sqlVenta = "INSERT INTO venta 
                         (id_cliente, subtotal, descuento, total, metodo_pago, estado, observaciones)
                         VALUES (?, ?, ?, ?, ?, 'REGISTRADA', ?)";

            $stmtVenta = $this->conexion->prepare($sqlVenta);

            if (!$stmtVenta) {
                throw new Exception("Error al preparar venta");
            }

            $stmtVenta->bind_param(
                "idddss",
                $id_cliente,
                $subtotal,
                $descuento,
                $total,
                $metodo_pago,
                $observaciones
            );

            if (!$stmtVenta->execute()) {
                throw new Exception("No se pudo registrar la venta");
            }

            $id_venta = $this->conexion->insert_id;

            foreach ($items as $item) {
                $sqlDetalle = "INSERT INTO detalle_venta
                               (id_venta, id_producto, cantidad, precio_unitario, total)
                               VALUES (?, ?, ?, ?, ?)";

                $stmtDetalle = $this->conexion->prepare($sqlDetalle);

                if (!$stmtDetalle) {
                    throw new Exception("Error al preparar detalle");
                }

                $stmtDetalle->bind_param(
                    "iiidd",
                    $id_venta,
                    $item["id_producto"],
                    $item["cantidad"],
                    $item["precio_unitario"],
                    $item["total"]
                );

                if (!$stmtDetalle->execute()) {
                    throw new Exception("No se pudo registrar detalle");
                }

                $sqlStock = "UPDATE producto
                             SET stock = stock - ?
                             WHERE id_producto = ?
                             AND stock >= ?";

                $stmtStock = $this->conexion->prepare($sqlStock);

                if (!$stmtStock) {
                    throw new Exception("Error al preparar stock");
                }

                $stmtStock->bind_param(
                    "iii",
                    $item["cantidad"],
                    $item["id_producto"],
                    $item["cantidad"]
                );

                if (!$stmtStock->execute() || $stmtStock->affected_rows <= 0) {
                    throw new Exception("No se pudo descontar stock");
                }
            }

            $this->conexion->commit();

            return [
                "ok" => true,
                "id_venta" => $id_venta
            ];

        } catch (Exception $e) {
            $this->conexion->rollback();

            return [
                "ok" => false,
                "msg" => $e->getMessage()
            ];
        }
    }

    private function obtener_producto_para_venta($id_producto)
    {
        $id_producto = (int) $id_producto;

        $sql = "SELECT id_producto, nombre_producto, precio_venta, stock, estado
                FROM producto
                WHERE id_producto = ?
                LIMIT 1";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id_producto);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }
    public function listar_ventas()
    {
        $sql = "SELECT 
                v.id_venta,
                v.id_cliente,
                v.fecha_venta,
                v.subtotal,
                v.descuento,
                v.total,
                v.metodo_pago,
                v.estado,
                v.observaciones,
                c.nombres AS cliente_nombre,
                c.dni AS cliente_dni
            FROM venta v
            INNER JOIN cliente c ON c.id_cliente = v.id_cliente
            ORDER BY v.id_venta DESC";

        return $this->conexion->query($sql);
    }

    public function anular_venta($id_venta)
    {
        $id_venta = (int) $id_venta;

        $sql = "UPDATE venta 
            SET estado = 'ANULADA'
            WHERE id_venta = ?";

        $stmt = $this->conexion->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id_venta);
        return $stmt->execute();
    }
    public function listar_detalle_ventas()
{
    $sql = "SELECT 
                dv.id_detalle,
                dv.id_venta,
                dv.id_producto,
                dv.cantidad,
                dv.precio_unitario,
                dv.total,
                v.fecha_venta,
                v.estado AS estado_venta,
                v.metodo_pago,
                c.nombres AS cliente_nombre,
                c.dni AS cliente_dni,
                p.nombre_producto,
                p.marca,
                p.modelo,
                p.imei
            FROM detalle_venta dv
            INNER JOIN venta v ON v.id_venta = dv.id_venta
            INNER JOIN cliente c ON c.id_cliente = v.id_cliente
            INNER JOIN producto p ON p.id_producto = dv.id_producto
            ORDER BY dv.id_detalle DESC";

    return $this->conexion->query($sql);
}
public function listar_detalle_por_venta($id_venta)
{
    $id_venta = (int)$id_venta;

    $sql = "SELECT 
                dv.id_detalle,
                dv.id_venta,
                dv.id_producto,
                dv.cantidad,
                dv.precio_unitario,
                dv.total,
                p.nombre_producto,
                p.marca,
                p.modelo,
                p.imei,
                p.imagen
            FROM detalle_venta dv
            INNER JOIN producto p ON p.id_producto = dv.id_producto
            WHERE dv.id_venta = ?
            ORDER BY dv.id_detalle ASC";

    $stmt = $this->conexion->prepare($sql);

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param("i", $id_venta);
    $stmt->execute();

    return $stmt->get_result();
}
}
?>