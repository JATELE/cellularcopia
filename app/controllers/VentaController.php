<?php
require_once __DIR__ . "/../models/Ventas.php";

$objeto = new Ventas();

$accion = $_GET['accion'] ?? $_POST['accion'] ?? '';

switch ($accion) {

    case 'listar_clientes':

        $res = $objeto->listar_clientes_combo();
        $datos = [];

        if ($res) {
            while ($fila = $res->fetch_assoc()) {
                $datos[] = $fila;
            }
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($datos, JSON_UNESCAPED_UNICODE);
        exit();

    case 'listar_productos':

        $res = $objeto->listar_productos_combo();
        $datos = [];

        if ($res) {
            while ($fila = $res->fetch_assoc()) {
                $datos[] = $fila;
            }
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($datos, JSON_UNESCAPED_UNICODE);
        exit();
    case 'detalle_por_venta':

        $id_venta = $_GET['id_venta'] ?? 0;
        $res = $objeto->listar_detalle_por_venta($id_venta);
        $datos = [];

        if ($res) {
            while ($fila = $res->fetch_assoc()) {
                $datos[] = $fila;
            }
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($datos, JSON_UNESCAPED_UNICODE);
        exit();
    case 'listar_detalle':

        $res = $objeto->listar_detalle_ventas();
        $datos = [];

        if ($res) {
            while ($fila = $res->fetch_assoc()) {
                $datos[] = $fila;
            }
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($datos, JSON_UNESCAPED_UNICODE);
        exit();
    case 'listar':

        $res = $objeto->listar_ventas();
        $datos = [];

        if ($res) {
            while ($fila = $res->fetch_assoc()) {
                $datos[] = $fila;
            }
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($datos, JSON_UNESCAPED_UNICODE);
        exit();

    case 'anular':

        $id = $_POST['id_venta'] ?? 0;

        echo $objeto->anular_venta($id) ? "ok" : "error";
        exit();


    case 'registrar':

        $id_cliente = $_POST['id_cliente'] ?? 0;
        $descuento = $_POST['descuento'] ?? 0;
        $metodo_pago = $_POST['metodo_pago'] ?? '';
        $observaciones = trim($_POST['observaciones'] ?? '');

        $productosJson = $_POST['productos_json'] ?? '[]';
        $productos = json_decode($productosJson, true);

        if (!is_array($productos)) {
            $productos = [];
        }

        $resp = $objeto->registrar_venta(
            $id_cliente,
            $productos,
            $descuento,
            $metodo_pago,
            $observaciones
        );

        if (!empty($resp['ok'])) {
            header("Location: ../views/panel_ventas_registrar.php?ok=1&id_venta=" . $resp['id_venta']);
            exit();
        }

        $msg = urlencode($resp['msg'] ?? 'No se pudo registrar la venta');
        header("Location: ../views/panel_ventas_registrar.php?error=1&msg={$msg}");
        exit();

    default:
        echo "Acción no válida";
        exit();
}