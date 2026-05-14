<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once("../models/Productos.php");
require_once("../models/conexion.php");

$obj = new Productos();

$cn = new Conexion();
$cn->conectar();
$db = $cn->getConexion();

$accion = $_GET['accion'] ?? $_POST['accion'] ?? '';

function subirImagenProducto($inputName, $rutaDestino)
{
    if (!empty($_FILES[$inputName]['name'])) {

        $permitidos = ['image/jpeg', 'image/png', 'image/webp'];
        $tipo = $_FILES[$inputName]['type'];

        if (!in_array($tipo, $permitidos)) {
            die("Formato no permitido");
        }

        if (!file_exists($rutaDestino)) {
            mkdir($rutaDestino, 0777, true);
        }

        $extension = strtolower(pathinfo($_FILES[$inputName]['name'], PATHINFO_EXTENSION));
        $nombreUnico = time() . "_" . uniqid() . "." . $extension;

        if (move_uploaded_file($_FILES[$inputName]['tmp_name'], $rutaDestino . $nombreUnico)) {
            return $nombreUnico;
        }
    }
    return null;
}

switch ($accion) {

    case 'registrar':

    $tipo_propietario = $_POST['tipo_propietario'] ?? 'TIENDA';

    $id_tienda = $_POST['id_tienda'] ?? null;
    $id_arrendador = $_POST['id_arrendador'] ?? null;

    if ($tipo_propietario === 'ARRENDADOR') {
        $id_tienda = null;
        $id_arrendador = (int)$id_arrendador;

        if ($id_arrendador <= 0) {
            echo "error|Seleccione un arrendador válido";
            exit;
        }
    } else {
        $id_tienda = (int)$id_tienda;
        $id_arrendador = null;

        if ($id_tienda <= 0) {
            echo "error|Seleccione una tienda válida";
            exit;
        }
    }

    $nombre_producto = trim($_POST['nombre_producto'] ?? '');
    $modelo = trim($_POST['modelo'] ?? '');
    $anio = $_POST['anio'] ?? null;
    $marca = trim($_POST['marca'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $pasajeros = $_POST['pasajeros'] ?? null;
    $transmision = trim($_POST['transmision'] ?? '');
    $color = trim($_POST['color'] ?? '');
    $placa = trim($_POST['placa'] ?? '');
    $precio_dia = (float)($_POST['precio_dia'] ?? 0);
    $precio_hora = (float)($_POST['precio_hora'] ?? 0);
    $estado = $_POST['estado'] ?? 'DISPONIBLE';

    if (
        $nombre_producto === "" ||
        $modelo === "" ||
        $marca === "" ||
        $categoria === "" ||
        $transmision === "" ||
        $placa === "" ||
        $precio_dia <= 0 ||
        $precio_hora <= 0
    ) {
        echo "error|Complete los campos obligatorios";
        exit;
    }

    if (!in_array($estado, ['DISPONIBLE', 'NO_DISPONIBLE'])) {
        $estado = 'DISPONIBLE';
    }

    $rutaDestino = __DIR__ . "/../../uploads/productos/";
    $imagen = subirImagenProducto('imagen', $rutaDestino);

    echo $obj->registrar_producto(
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
    ) ? "ok" : "error|No se pudo registrar el producto";

    break;

    case 'listar':
        $res = $obj->listar_productos();
        $data = [];
        while ($fila = $res->fetch_assoc()) {
            $data[] = $fila;
        }
        header('Content-Type: application/json');
        echo json_encode($data);
        break;

    case 'listar_disponibles':
        $res = $obj->listar_productos_disponibles();
        $data = [];
        while ($fila = $res->fetch_assoc()) {
            $data[] = $fila;
        }
        header('Content-Type: application/json');
        echo json_encode($data);
        break;

    case 'consultar':
        $id = $_GET['id'] ?? 0;
        $res = $obj->consultar_producto($id);
        $data = [];
        while ($fila = $res->fetch_assoc()) {
            $data[] = $fila;
        }
        header('Content-Type: application/json');
        echo json_encode($data);
        break;

    case "editar":
        $id = $_POST["id"] ?? 0;
        $id_tienda = $_POST["id_tienda"] ?? 0;
        $nombre_producto = trim($_POST["nombre_producto"] ?? '');
        $modelo = trim($_POST["modelo"] ?? '');
        $anio = $_POST["anio"] ?? null;
        $marca = trim($_POST["marca"] ?? '');
        $categoria = trim($_POST["categoria"] ?? '');
        $pasajeros = $_POST["pasajeros"] ?? null;
        $transmision = trim($_POST["transmision"] ?? '');
        $color = trim($_POST["color"] ?? '');
        $placa = trim($_POST["placa"] ?? '');
        $precio_dia = (float)($_POST["precio_dia"] ?? 0);
        $precio_hora = (float)($_POST["precio_hora"] ?? 0);
        $estado = $_POST["estado"] ?? 'DISPONIBLE';
        $imagen_actual = $_POST["imagen_actual"] ?? "";

        $nuevaImagen = $imagen_actual;
        $rutaUploads = __DIR__ . "/../../uploads/productos/";

        if (!file_exists($rutaUploads)) {
            mkdir($rutaUploads, 0777, true);
        }

        if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] === 0) {
            $nombreTmp = $_FILES["imagen"]["tmp_name"];
            $nombreOriginal = $_FILES["imagen"]["name"];
            $extension = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));

            $extPermitidas = ["jpg", "jpeg", "png", "webp"];

            if (!in_array($extension, $extPermitidas)) {
                die("Formato de imagen no permitido");
            }

            $nuevoNombre = "producto_" . time() . "_" . rand(1000, 9999) . "." . $extension;
            $rutaDestino = $rutaUploads . $nuevoNombre;

            if (move_uploaded_file($nombreTmp, $rutaDestino)) {
                $nuevaImagen = $nuevoNombre;

                if (!empty($imagen_actual)) {
                    $rutaAnterior = $rutaUploads . $imagen_actual;
                    if (file_exists($rutaAnterior)) {
                        @unlink($rutaAnterior);
                    }
                }
            } else {
                die("No se pudo mover la nueva imagen");
            }
        }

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
                    estado = ?,
                    imagen = ?
                WHERE id_producto = ?";

        $stmt = $db->prepare($sql);

        if (!$stmt) {
            die("Error en prepare: " . $db->error);
        }

        $id_tienda = (int)$id_tienda;
        $anio = ($anio === "" || $anio === null) ? null : (int)$anio;
        $pasajeros = ($pasajeros === "" || $pasajeros === null) ? null : (int)$pasajeros;

        $stmt->bind_param(
            "issississsddssi",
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
            $nuevaImagen,
            $id
        );

        echo $stmt->execute() ? "ok" : "error: " . $stmt->error;
        exit;
        break;

    case "eliminar":
        $id = $_POST["id"] ?? 0;
        echo $obj->eliminar_producto($id) ? "ok" : "error";
        break;

    case "cambiar_estado":
        $id = $_POST["id"] ?? 0;
        $estado = $_POST["estado"] ?? '';
        echo $obj->cambiar_estado($id, $estado) ? "ok" : "error";
        break;
}
?>