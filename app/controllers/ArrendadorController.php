<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once("../models/Arrendador.php");

$obj = new Arrendador();

$accion = $_GET["accion"] ?? $_POST["accion"] ?? "";

switch ($accion) {

    case "registrar":

        $nombres = trim($_POST["nombres"] ?? "");
        $apellidos = trim($_POST["apellidos"] ?? "");
        $dni = trim($_POST["dni"] ?? "");
        $numero_whatsapp = trim($_POST["numero_whatsapp"] ?? "");
        $email = trim(strtolower($_POST["email"] ?? ""));
        $direccion = trim($_POST["direccion"] ?? "");
        $licencia_conducir = trim($_POST["licencia_conducir"] ?? "");
        $estado = $_POST["estado"] ?? "ACTIVO";

        if ($nombres === "" || $apellidos === "" || $dni === "" || $email === "") {
            header("Location: ../views/panel_arrendador_registra.php?error=1");
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header("Location: ../views/panel_arrendador_registra.php?error=2");
            exit;
        }

        if (!in_array($estado, ["ACTIVO", "BLOQUEADO"])) {
            $estado = "ACTIVO";
        }

        if ($obj->existe_dni($dni)) {
            header("Location: ../views/panel_arrendador_registra.php?error=3");
            exit;
        }

        if ($obj->existe_email($email)) {
            header("Location: ../views/panel_arrendador_registra.php?error=4");
            exit;
        }

        $resp = $obj->registrar_arrendador(
            $nombres,
            $apellidos,
            $dni,
            $numero_whatsapp,
            $email,
            $direccion,
            $licencia_conducir,
            $estado
        );

        if ($resp) {
            header("Location: ../views/panel_arrendador_registra.php?ok=1");
            exit;
        }

        header("Location: ../views/panel_arrendador_registra.php?error=5");
        exit;

    case "listar":

        $res = $obj->listar_arrendadores();
        $data = [];

        while ($fila = $res->fetch_assoc()) {
            $data[] = $fila;
        }

        header("Content-Type: application/json; charset=utf-8");
        echo json_encode($data);
        break;

    case "consultar":

        $id = $_GET["id"] ?? 0;
        $res = $obj->consultar_arrendador($id);
        $data = [];

        if ($res) {
            while ($fila = $res->fetch_assoc()) {
                $data[] = $fila;
            }
        }

        header("Content-Type: application/json; charset=utf-8");
        echo json_encode($data);
        break;

    case "editar":

        $id = $_POST["id_arrendador"] ?? 0;
        $nombres = trim($_POST["nombres"] ?? "");
        $apellidos = trim($_POST["apellidos"] ?? "");
        $dni = trim($_POST["dni"] ?? "");
        $numero_whatsapp = trim($_POST["numero_whatsapp"] ?? "");
        $email = trim(strtolower($_POST["email"] ?? ""));
        $direccion = trim($_POST["direccion"] ?? "");
        $licencia_conducir = trim($_POST["licencia_conducir"] ?? "");
        $estado = $_POST["estado"] ?? "ACTIVO";

        if ((int)$id <= 0 || $nombres === "" || $apellidos === "" || $dni === "" || $email === "") {
            echo "error|Completa los campos obligatorios";
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "error|Correo inv¨¢lido";
            exit;
        }

        if (!in_array($estado, ["ACTIVO", "BLOQUEADO"])) {
            $estado = "ACTIVO";
        }

        if ($obj->existe_dni($dni, $id)) {
            echo "error|Ya existe otro arrendador con ese DNI";
            exit;
        }

        if ($obj->existe_email($email, $id)) {
            echo "error|Ya existe otro arrendador con ese correo";
            exit;
        }

        $resp = $obj->editar_arrendador(
            $id,
            $nombres,
            $apellidos,
            $dni,
            $numero_whatsapp,
            $email,
            $direccion,
            $licencia_conducir,
            $estado
        );

        echo $resp ? "ok" : "error|No se pudo actualizar el arrendador";
        break;

    case "eliminar":

        $id = $_POST["id_arrendador"] ?? 0;

        if ((int)$id <= 0) {
            echo "error|Arrendador no v¨¢lido";
            exit;
        }

        if ($obj->tiene_productos($id)) {
            echo "error|No se puede eliminar porque este arrendador tiene autos registrados";
            exit;
        }

        echo $obj->eliminar_arrendador($id) ? "ok" : "error|No se pudo eliminar el arrendador";
        break;

    default:
        echo "Acci¨®n no v¨¢lida";
        break;
}
?>