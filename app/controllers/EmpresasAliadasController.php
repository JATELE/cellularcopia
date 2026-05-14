<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once("../models/EmpresasAliadas.php");

$obj = new EmpresasAliadas();

$accion = $_GET["accion"] ?? $_POST["accion"] ?? "";

$rutaUploads = __DIR__ . "/../../uploads/empresas_aliadas/";

function subirImagenEmpresa($inputName, $rutaDestino)
{
    if (!isset($_FILES[$inputName]) || empty($_FILES[$inputName]["name"])) {
        return null;
    }

    $permitidos = ["image/jpeg", "image/png", "image/webp"];
    $tipo = $_FILES[$inputName]["type"];

    if (!in_array($tipo, $permitidos)) {
        return "FORMATO_INVALIDO";
    }

    if (!file_exists($rutaDestino)) {
        mkdir($rutaDestino, 0777, true);
    }

    $extension = strtolower(pathinfo($_FILES[$inputName]["name"], PATHINFO_EXTENSION));
    $nombreUnico = $inputName . "_" . time() . "_" . uniqid() . "." . $extension;

    if (move_uploaded_file($_FILES[$inputName]["tmp_name"], $rutaDestino . $nombreUnico)) {
        return $nombreUnico;
    }

    return null;
}

switch ($accion) {

    case "registrar":

    $nombre_empresa = trim($_POST["nombre_empresa"] ?? "");
    $tipo_empresa = trim($_POST["tipo_empresa"] ?? "OTRO");
    $ruc = trim($_POST["ruc"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $direccion = trim($_POST["direccion"] ?? "");
    $ciudad = trim($_POST["ciudad"] ?? "");
    $google_maps = trim($_POST["google_maps"] ?? "");
    $descripcion = trim($_POST["descripcion"] ?? "");
    $estado = trim($_POST["estado"] ?? "ACTIVO");

    if ($nombre_empresa === "") {
        header("Location: ../views/panel_empresas_aliadas_registrar.php?error=2");
        exit;
    }

    $tiposValidos = [
        "LAVADERO",
        "TALLER",
        "LUBRICENTRO",
        "DETAILING",
        "LLANTERIA",
        "SEGURO",
        "GRUA",
        "REPUESTOS",
        "OTRO"
    ];

    if (!in_array($tipo_empresa, $tiposValidos)) {
        $tipo_empresa = "OTRO";
    }

    if (!in_array($estado, ["ACTIVO", "INACTIVO"])) {
        $estado = "ACTIVO";
    }

    $logo = subirImagenEmpresa("logo", $rutaUploads);
    $imagen_local = subirImagenEmpresa("imagen_local", $rutaUploads);

    if ($logo === "FORMATO_INVALIDO" || $imagen_local === "FORMATO_INVALIDO") {
        header("Location: ../views/panel_empresas_aliadas_registrar.php?error=3");
        exit;
    }

    $ok = $obj->registrar_empresa(
        $nombre_empresa,
        $tipo_empresa,
        $ruc,
        $telefono,
        $email,
        $direccion,
        $ciudad,
        $logo,
        $imagen_local,
        $google_maps,
        $descripcion,
        $estado
    );

    if ($ok) {
        header("Location: ../views/panel_empresas_aliadas_registrar.php?ok=1");
        exit;
    }

    header("Location: ../views/panel_empresas_aliadas_registrar.php?error=1");
    exit;

    break;

    case "listar":

        $res = $obj->listar_empresas();
        $data = [];

        while ($fila = $res->fetch_assoc()) {
            $data[] = $fila;
        }

        header("Content-Type: application/json; charset=utf-8");
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        break;

    case "consultar":

        $id_empresa = (int)($_GET["id"] ?? 0);

        if ($id_empresa <= 0) {
            echo json_encode([]);
            exit;
        }

        $empresa = $obj->obtener_empresa($id_empresa);

        header("Content-Type: application/json; charset=utf-8");
        echo json_encode($empresa ? [$empresa] : [], JSON_UNESCAPED_UNICODE);
        break;

    case "editar":

        $id_empresa = (int)($_POST["id_empresa"] ?? 0);

        $nombre_empresa = trim($_POST["nombre_empresa"] ?? "");
        $tipo_empresa = trim($_POST["tipo_empresa"] ?? "OTRO");
        $ruc = trim($_POST["ruc"] ?? "");
        $telefono = trim($_POST["telefono"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $direccion = trim($_POST["direccion"] ?? "");
        $ciudad = trim($_POST["ciudad"] ?? "");
        $google_maps = trim($_POST["google_maps"] ?? "");
        $descripcion = trim($_POST["descripcion"] ?? "");
        $estado = trim($_POST["estado"] ?? "ACTIVO");

        $logo_actual = trim($_POST["logo_actual"] ?? "");
        $imagen_local_actual = trim($_POST["imagen_local_actual"] ?? "");

        if ($id_empresa <= 0) {
            echo "error|Empresa inválida";
            exit;
        }

        if ($nombre_empresa === "") {
            echo "error|Ingrese el nombre de la empresa aliada";
            exit;
        }

        $tiposValidos = [
            "LAVADERO",
            "TALLER",
            "LUBRICENTRO",
            "DETAILING",
            "LLANTERIA",
            "SEGURO",
            "GRUA",
            "REPUESTOS",
            "OTRO"
        ];

        if (!in_array($tipo_empresa, $tiposValidos)) {
            $tipo_empresa = "OTRO";
        }

        if (!in_array($estado, ["ACTIVO", "INACTIVO"])) {
            $estado = "ACTIVO";
        }

        $nuevoLogo = subirImagenEmpresa("logo", $rutaUploads);
        $nuevaImagenLocal = subirImagenEmpresa("imagen_local", $rutaUploads);

        if ($nuevoLogo === "FORMATO_INVALIDO" || $nuevaImagenLocal === "FORMATO_INVALIDO") {
            echo "error|Solo se permiten imágenes JPG, PNG o WEBP";
            exit;
        }

        $logo = $nuevoLogo ?: $logo_actual;
        $imagen_local = $nuevaImagenLocal ?: $imagen_local_actual;

        if ($nuevoLogo && $logo_actual !== "") {
            $rutaAnterior = $rutaUploads . $logo_actual;
            if (file_exists($rutaAnterior)) {
                @unlink($rutaAnterior);
            }
        }

        if ($nuevaImagenLocal && $imagen_local_actual !== "") {
            $rutaAnterior = $rutaUploads . $imagen_local_actual;
            if (file_exists($rutaAnterior)) {
                @unlink($rutaAnterior);
            }
        }

        $ok = $obj->editar_empresa(
            $id_empresa,
            $nombre_empresa,
            $tipo_empresa,
            $ruc,
            $telefono,
            $email,
            $direccion,
            $ciudad,
            $logo,
            $imagen_local,
            $google_maps,
            $descripcion,
            $estado
        );

        echo $ok ? "ok" : "error|No se pudo actualizar la empresa aliada";
        break;

    case "eliminar":

        $id_empresa = (int)($_POST["id"] ?? 0);

        if ($id_empresa <= 0) {
            echo "error|Empresa inválida";
            exit;
        }

        $empresa = $obj->obtener_empresa($id_empresa);

        $ok = $obj->eliminar_empresa($id_empresa);

        if ($ok && $empresa) {
            if (!empty($empresa["logo"])) {
                $rutaLogo = $rutaUploads . $empresa["logo"];
                if (file_exists($rutaLogo)) {
                    @unlink($rutaLogo);
                }
            }

            if (!empty($empresa["imagen_local"])) {
                $rutaImagen = $rutaUploads . $empresa["imagen_local"];
                if (file_exists($rutaImagen)) {
                    @unlink($rutaImagen);
                }
            }
        }

        echo $ok ? "ok" : "error|No se pudo eliminar la empresa aliada";
        break;

    case "cambiar_estado":

        $id_empresa = (int)($_POST["id"] ?? 0);
        $estado = trim($_POST["estado"] ?? "");

        if ($id_empresa <= 0) {
            echo "error|Empresa inválida";
            exit;
        }

        if (!in_array($estado, ["ACTIVO", "INACTIVO"])) {
            echo "error|Estado inválido";
            exit;
        }

        $empresa = $obj->obtener_empresa($id_empresa);

        if (!$empresa) {
            echo "error|Empresa no encontrada";
            exit;
        }

        $ok = $obj->editar_empresa(
            $id_empresa,
            $empresa["nombre_empresa"],
            $empresa["tipo_empresa"],
            $empresa["ruc"],
            $empresa["telefono"],
            $empresa["email"],
            $empresa["direccion"],
            $empresa["ciudad"],
            $empresa["logo"],
            $empresa["imagen_local"],
            $empresa["google_maps"],
            $empresa["descripcion"],
            $estado
        );

        echo $ok ? "ok" : "error|No se pudo cambiar el estado";
        break;

    default:
        echo "error|Acción no válida";
        break;
}
?>