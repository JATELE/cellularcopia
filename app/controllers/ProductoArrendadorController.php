<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);


session_name("RENTAOO_ARRENDADOR");
session_start();

require_once("../models/Productos.php");
require_once("../models/conexion.php");

header('Content-Type: application/json; charset=utf-8');

function responder($ok, $msg = "", $data = null)
{
    echo json_encode([
        "ok" => $ok,
        "msg" => $msg,
        "data" => $data
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!isset($_SESSION["arrendador_web"])) {
    responder(false, "Sesión no válida. Inicia sesión nuevamente.");
}

$arrendador = $_SESSION["arrendador_web"];
$id_arrendador = (int)($arrendador["id_arrendador"] ?? 0);

if ($id_arrendador <= 0) {
    responder(false, "Arrendador no válido.");
}

$accion = $_GET["accion"] ?? $_POST["accion"] ?? "";

$obj = new Productos();

$cn = new Conexion();
$cn->conectar();
$db = $cn->getConexion();

if (!$db) {
    responder(false, "Error de conexión a la base de datos.");
}

function subirImagenArrendador($inputName, $rutaDestino)
{
    if (empty($_FILES[$inputName]["name"])) {
        return null;
    }

    $permitidos = ["image/jpeg", "image/png", "image/webp"];
    $tipo = $_FILES[$inputName]["type"];

    if (!in_array($tipo, $permitidos)) {
        responder(false, "Formato de imagen no permitido. Usa JPG, PNG o WEBP.");
    }

    if (!file_exists($rutaDestino)) {
        mkdir($rutaDestino, 0777, true);
    }

    $extension = strtolower(pathinfo($_FILES[$inputName]["name"], PATHINFO_EXTENSION));
    $nombreUnico = "arrendador_" . time() . "_" . uniqid() . "." . $extension;

    if (move_uploaded_file($_FILES[$inputName]["tmp_name"], $rutaDestino . $nombreUnico)) {
        return $nombreUnico;
    }

    responder(false, "No se pudo subir la imagen.");
}

switch ($accion) {

    case "listar_mis_autos":
        $res = $obj->listar_productos_arrendador($id_arrendador);

        $data = [];
        if ($res) {
            while ($fila = $res->fetch_assoc()) {
                $data[] = $fila;
            }
        }

        responder(true, "Autos cargados correctamente.", $data);
        break;

    case "registrar_mi_auto":
        $nombre_producto = trim($_POST["nombre_producto"] ?? "");
        $modelo = trim($_POST["modelo"] ?? "");
        $anio = $_POST["anio"] ?? null;
        $marca = trim($_POST["marca"] ?? "");
        $categoria = trim($_POST["categoria"] ?? "");
        $pasajeros = $_POST["pasajeros"] ?? null;
        $transmision = trim($_POST["transmision"] ?? "");
        $color = trim($_POST["color"] ?? "");
        $placa = trim($_POST["placa"] ?? "");
        $precio_dia = (float)($_POST["precio_dia"] ?? 0);
        $precio_hora = (float)($_POST["precio_hora"] ?? 0);
        $estado = $_POST["estado"] ?? "DISPONIBLE";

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
            responder(false, "Completa los campos obligatorios.");
        }
        

        if (!in_array($estado, ["DISPONIBLE", "NO_DISPONIBLE"])) {
            $estado = "DISPONIBLE";
        }
        if ($obj->existe_placa_arrendador($placa)) {
    responder(false, "La placa ya está registrada en el sistema.");
}

        $rutaDestino = __DIR__ . "/../../uploads/productos/";
        $imagen = subirImagenArrendador("imagen", $rutaDestino);

        $ok = $obj->registrar_producto(
            null,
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
        

        responder($ok, $ok ? "Auto registrado correctamente." : "No se pudo registrar el auto.");
        break;

    case "consultar_mi_auto":
        $id_producto = (int)($_GET["id_producto"] ?? $_POST["id_producto"] ?? 0);

        if ($id_producto <= 0) {
            responder(false, "Auto no válido.");
        }

        $res = $obj->consultar_producto_arrendador($id_producto, $id_arrendador);

        $data = [];
        if ($res) {
            while ($fila = $res->fetch_assoc()) {
                $data[] = $fila;
            }
        }

        if (empty($data)) {
            responder(false, "No tienes permiso para consultar este auto.");
        }

        responder(true, "Auto encontrado.", $data[0]);
        break;

    case "editar_mi_auto":
        $id_producto = (int)($_POST["id_producto"] ?? 0);

        if ($id_producto <= 0) {
            responder(false, "Auto no válido.");
        }

        $resValidar = $obj->consultar_producto_arrendador($id_producto, $id_arrendador);
        $autoActual = $resValidar ? $resValidar->fetch_assoc() : null;

        if (!$autoActual) {
            responder(false, "No tienes permiso para editar este auto.");
        }


        $nombre_producto = trim($_POST["nombre_producto"] ?? "");
        $modelo = trim($_POST["modelo"] ?? "");
        $anio = $_POST["anio"] ?? null;
        $marca = trim($_POST["marca"] ?? "");
        $categoria = trim($_POST["categoria"] ?? "");
        $pasajeros = $_POST["pasajeros"] ?? null;
        $transmision = trim($_POST["transmision"] ?? "");
        $color = trim($_POST["color"] ?? "");
        $placa = trim($_POST["placa"] ?? "");
        $precio_dia = (float)($_POST["precio_dia"] ?? 0);
        $precio_hora = (float)($_POST["precio_hora"] ?? 0);
        $estado = $_POST["estado"] ?? "DISPONIBLE";
        $imagen_actual = $_POST["imagen_actual"] ?? ($autoActual["imagen"] ?? "");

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
    responder(false, "Completa los campos obligatorios.");
}

if ($obj->existe_placa_arrendador($placa, $id_producto)) {
    responder(false, "Esa placa ya pertenece a otro auto.");
}

        if (!in_array($estado, ["DISPONIBLE", "NO_DISPONIBLE"])) {
            $estado = "DISPONIBLE";
        }

        $nuevaImagen = $imagen_actual;
        $rutaUploads = __DIR__ . "/../../uploads/productos/";

        if (!file_exists($rutaUploads)) {
            mkdir($rutaUploads, 0777, true);
        }

        if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] === 0) {
            $permitidos = ["jpg", "jpeg", "png", "webp"];
            $extension = strtolower(pathinfo($_FILES["imagen"]["name"], PATHINFO_EXTENSION));

            if (!in_array($extension, $permitidos)) {
                responder(false, "Formato de imagen no permitido.");
            }

            $nuevoNombre = "arrendador_" . time() . "_" . rand(1000, 9999) . "." . $extension;
            $rutaDestino = $rutaUploads . $nuevoNombre;

            if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $rutaDestino)) {
                $nuevaImagen = $nuevoNombre;

                if (!empty($imagen_actual)) {
                    $rutaAnterior = $rutaUploads . $imagen_actual;
                    if (file_exists($rutaAnterior)) {
                        @unlink($rutaAnterior);
                    }
                }
            } else {
                responder(false, "No se pudo actualizar la imagen.");
            }
        }

        $ok = $obj->editar_producto_arrendador(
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
            $nuevaImagen
        );

        responder($ok, $ok ? "Auto actualizado correctamente." : "No se pudo actualizar el auto.");
        break;

    case "eliminar_mi_auto":
        $id_producto = (int)($_POST["id_producto"] ?? 0);

        if ($id_producto <= 0) {
            responder(false, "Auto no válido.");
        }

        $ok = $obj->eliminar_producto_arrendador($id_producto, $id_arrendador);

        responder($ok, $ok ? "Auto eliminado correctamente." : "No se pudo eliminar el auto.");
        break;

    case "cambiar_estado_mi_auto":
        $id_producto = (int)($_POST["id_producto"] ?? 0);
        $estado = $_POST["estado"] ?? "";

        if ($id_producto <= 0) {
            responder(false, "Auto no válido.");
        }

        if (!in_array($estado, ["DISPONIBLE", "NO_DISPONIBLE"])) {
            responder(false, "Estado no válido.");
        }

        $ok = $obj->cambiar_estado_arrendador($id_producto, $id_arrendador, $estado);

        responder($ok, $ok ? "Estado actualizado correctamente." : "No se pudo cambiar el estado.");
        break;

    case "bloquear_mi_auto":
        $id_producto = (int)($_POST["id_producto"] ?? 0);
        $fecha_inicio = trim($_POST["fecha_inicio"] ?? "");
        $fecha_fin = trim($_POST["fecha_fin"] ?? "");
        $motivo = trim($_POST["motivo"] ?? "");

        if ($id_producto <= 0 || $fecha_inicio === "" || $fecha_fin === "") {
            responder(false, "Completa las fechas del bloqueo.");
        }

        $resValidar = $obj->consultar_producto_arrendador($id_producto, $id_arrendador);
        $auto = $resValidar ? $resValidar->fetch_assoc() : null;

        if (!$auto) {
            responder(false, "No tienes permiso para bloquear este auto.");
        }

        $fecha_inicio_sql = str_replace("T", " ", $fecha_inicio) . ":00";
        $fecha_fin_sql = str_replace("T", " ", $fecha_fin) . ":00";

        if (strtotime($fecha_inicio_sql) >= strtotime($fecha_fin_sql)) {
            responder(false, "La fecha de inicio debe ser menor que la fecha fin.");
        }

        $sql = "INSERT INTO bloqueo_auto 
                (id_producto, fecha_inicio, fecha_fin, motivo, estado)
                VALUES (?, ?, ?, ?, 'ACTIVO')";

        $stmt = $db->prepare($sql);

        if (!$stmt) {
            responder(false, "Error al preparar el bloqueo: " . $db->error);
        }

        $stmt->bind_param("isss", $id_producto, $fecha_inicio_sql, $fecha_fin_sql, $motivo);

        if ($stmt->execute()) {
            responder(true, "Auto bloqueado correctamente por el rango seleccionado.");
        }

        responder(false, "No se pudo bloquear el auto: " . $stmt->error);
        break;

    default:
        responder(false, "Acción no válida.");
        break;
}