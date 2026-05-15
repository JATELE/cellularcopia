<?php
require_once("../models/Proveedores.php");

$objeto = new Proveedores();

$accion = $_GET['accion'] ?? $_POST['accion'] ?? '';

switch ($accion) {

    case 'registrar':

        $nombre_proveedor = trim($_POST['nombre_proveedor'] ?? '');
        $ruc = trim($_POST['ruc'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $direccion = trim($_POST['direccion'] ?? '');
        $ciudad = trim($_POST['ciudad'] ?? '');
        $estado = $_POST['estado'] ?? 'ACTIVO';

        if ($nombre_proveedor === '') {
            header("Location: ../views/panel_proveedores_registrar.php?error=campos");
            exit();
        }

        if (!in_array($estado, ['ACTIVO', 'INACTIVO'])) {
            $estado = 'ACTIVO';
        }

        if ($ruc !== '' && $objeto->existeRuc($ruc)) {
            header("Location: ../views/panel_proveedores_registrar.php?error=ruc");
            exit();
        }

        $registrado = $objeto->registrar_proveedor(
            $nombre_proveedor,
            $ruc,
            $telefono,
            $email,
            $direccion,
            $ciudad,
            $estado
        );

        if ($registrado) {
            header("Location: ../views/panel_proveedores_registrar.php?ok=1");
            exit();
        }

        header("Location: ../views/panel_proveedores_registrar.php?error=registro");
        exit();

    case 'listar':

        $resultado = $objeto->listar_proveedores();
        $datos = [];

        if ($resultado) {
            while ($fila = $resultado->fetch_assoc()) {
                $datos[] = $fila;
            }
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($datos, JSON_UNESCAPED_UNICODE);
        exit();

    case 'consultar':

        $id = $_GET['id'] ?? $_POST['id'] ?? 0;
        $resultado = $objeto->consultar_proveedor($id);

        $datos = [];

        if ($resultado) {
            while ($fila = $resultado->fetch_assoc()) {
                $datos[] = $fila;
            }
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($datos, JSON_UNESCAPED_UNICODE);
        exit();

    case 'editar':

        $id = $_POST['id_proveedor'] ?? $_POST['id'] ?? 0;
        $nombre_proveedor = trim($_POST['nombre_proveedor'] ?? '');
        $ruc = trim($_POST['ruc'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $direccion = trim($_POST['direccion'] ?? '');
        $ciudad = trim($_POST['ciudad'] ?? '');
        $estado = $_POST['estado'] ?? 'ACTIVO';

        if ((int)$id <= 0 || $nombre_proveedor === '') {
            echo "campos";
            exit();
        }

        if (!in_array($estado, ['ACTIVO', 'INACTIVO'])) {
            $estado = 'ACTIVO';
        }

        if ($ruc !== '' && $objeto->existeRucEnOtro($ruc, $id)) {
            echo "ruc";
            exit();
        }

        echo $objeto->editar_proveedor(
            $id,
            $nombre_proveedor,
            $ruc,
            $telefono,
            $email,
            $direccion,
            $ciudad,
            $estado
        ) ? "ok" : "error";

        exit();

    case 'eliminar':

        $id = $_POST['id'] ?? 0;

        if ((int)$id <= 0) {
            echo "error";
            exit();
        }

        if ($objeto->proveedor_tiene_productos($id)) {
            echo "relacion";
            exit();
        }

        echo $objeto->eliminar_proveedor($id) ? "ok" : "error";
        exit();

    case 'cambiar_estado':

        $id = $_POST['id'] ?? 0;
        $estado = $_POST['estado'] ?? 'ACTIVO';

        if ((int)$id <= 0) {
            echo "error";
            exit();
        }

        if (!in_array($estado, ['ACTIVO', 'INACTIVO'])) {
            echo "estado";
            exit();
        }

        echo $objeto->cambiar_estado_proveedor($id, $estado) ? "ok" : "error";
        exit();

    default:
        echo "Acción no válida";
        exit();
}
?>