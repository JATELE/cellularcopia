<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once("../models/Productos.php");

$obj = new Productos();

$accion = $_GET['accion'] ?? $_POST['accion'] ?? '';

function subirImagenProducto($inputName, $rutaDestino)
{
    if (!empty($_FILES[$inputName]['name'])) {
        $permitidos = ['image/jpeg', 'image/png', 'image/webp'];
        $tipo = $_FILES[$inputName]['type'];

        if (!in_array($tipo, $permitidos)) {
            die("error|Formato de imagen no permitido");
        }

        if (!file_exists($rutaDestino)) {
            mkdir($rutaDestino, 0777, true);
        }

        $extension = strtolower(pathinfo($_FILES[$inputName]['name'], PATHINFO_EXTENSION));
        $nombreUnico = "producto_" . time() . "_" . uniqid() . "." . $extension;

        if (move_uploaded_file($_FILES[$inputName]['tmp_name'], $rutaDestino . $nombreUnico)) {
            return $nombreUnico;
        }
    }

    return null;
}

switch ($accion) {

    case 'registrar':
        $id_categoria = $_POST['id_categoria'] ?? 0;
        $id_proveedor = $_POST['id_proveedor'] ?? null;
        $nombre_producto = trim($_POST['nombre_producto'] ?? '');
        $marca = trim($_POST['marca'] ?? '');
        $modelo = trim($_POST['modelo'] ?? '');
        $color = trim($_POST['color'] ?? '');
        $almacenamiento = trim($_POST['almacenamiento'] ?? '');
        $ram = trim($_POST['ram'] ?? '');
        $imei = trim($_POST['imei'] ?? '');
        $precio_compra = (float)($_POST['precio_compra'] ?? 0);
        $precio_venta = (float)($_POST['precio_venta'] ?? 0);
        $stock = (int)($_POST['stock'] ?? 0);
        $estado = $_POST['estado'] ?? 'DISPONIBLE';

        if ((int)$id_categoria <= 0 || $nombre_producto === '') {
            echo "error|Complete los campos obligatorios";
            exit;
        }

        if (!in_array($estado, ['DISPONIBLE', 'AGOTADO', 'INACTIVO'])) {
            $estado = 'DISPONIBLE';
        }

        $rutaDestino = __DIR__ . "/../../uploads/productos/";
        $imagen = subirImagenProducto('imagen', $rutaDestino);

        echo $obj->registrar_producto(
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
        ) ? "ok" : "error|No se pudo registrar el producto";

        break;

    case 'listar':
        $res = $obj->listar_productos();
        $data = [];

        if ($res) {
            while ($fila = $res->fetch_assoc()) {
                $data[] = $fila;
            }
        }

        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($data);
        break;

    case 'consultar':
        $id = $_GET['id'] ?? $_POST['id'] ?? 0;
        $res = $obj->consultar_producto($id);
        $data = [];

        if ($res) {
            while ($fila = $res->fetch_assoc()) {
                $data[] = $fila;
            }
        }

        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($data);
        break;

    case 'editar':
        $id_producto = $_POST['id_producto'] ?? $_POST['id'] ?? 0;
        $id_categoria = $_POST['id_categoria'] ?? 0;
        $id_proveedor = $_POST['id_proveedor'] ?? null;
        $nombre_producto = trim($_POST['nombre_producto'] ?? '');
        $marca = trim($_POST['marca'] ?? '');
        $modelo = trim($_POST['modelo'] ?? '');
        $color = trim($_POST['color'] ?? '');
        $almacenamiento = trim($_POST['almacenamiento'] ?? '');
        $ram = trim($_POST['ram'] ?? '');
        $imei = trim($_POST['imei'] ?? '');
        $precio_compra = (float)($_POST['precio_compra'] ?? 0);
        $precio_venta = (float)($_POST['precio_venta'] ?? 0);
        $stock = (int)($_POST['stock'] ?? 0);
        $estado = $_POST['estado'] ?? 'DISPONIBLE';
        $imagen_actual = $_POST['imagen_actual'] ?? null;

        if ((int)$id_producto <= 0 || (int)$id_categoria <= 0 || $nombre_producto === '') {
            echo "error|Complete los campos obligatorios";
            exit;
        }

        if (!in_array($estado, ['DISPONIBLE', 'AGOTADO', 'INACTIVO'])) {
            $estado = 'DISPONIBLE';
        }

        $imagen = $imagen_actual;
        $rutaDestino = __DIR__ . "/../../uploads/productos/";

        if (!empty($_FILES['imagen']['name'])) {
            $nuevaImagen = subirImagenProducto('imagen', $rutaDestino);

            if ($nuevaImagen) {
                $imagen = $nuevaImagen;

                if (!empty($imagen_actual)) {
                    $rutaAnterior = $rutaDestino . $imagen_actual;

                    if (file_exists($rutaAnterior)) {
                        @unlink($rutaAnterior);
                    }
                }
            }
        }

        echo $obj->editar_producto(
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
        ) ? "ok" : "error|No se pudo editar el producto";

        break;

    case 'eliminar':
        $id = $_POST['id'] ?? 0;
        echo $obj->eliminar_producto($id) ? "ok" : "error|No se pudo eliminar";
        break;

    case 'cambiar_estado':
        $id = $_POST['id'] ?? 0;
        $estado = $_POST['estado'] ?? '';

        if (!in_array($estado, ['DISPONIBLE', 'AGOTADO', 'INACTIVO'])) {
            echo "error|Estado inválido";
            exit;
        }

        echo $obj->cambiar_estado($id, $estado) ? "ok" : "error|No se pudo cambiar estado";
        break;

    default:
        echo "error|Acción no válida";
        break;
}
?>