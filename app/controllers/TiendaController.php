<?php
require_once("../models/Tiendas.php");

$objeto = new Tiendas();

$accion = $_GET['accion'] ?? $_POST['accion'] ?? '';

switch ($accion) {

    case 'registrar':

        $nombre_tienda = trim($_POST['nombre_tienda'] ?? '');
        $ciudad        = trim($_POST['ciudad'] ?? '');
        $direccion     = trim($_POST['direccion'] ?? '');
        $ruc           = trim($_POST['ruc'] ?? '');
        $telefono      = trim($_POST['telefono'] ?? '');
        $google_maps   = trim($_POST['google_maps'] ?? '');

        if ($nombre_tienda === '' || $ciudad === '' || $direccion === '') {
            header("Location: ../views/panel_tienda_registrar.php?error=1");
            exit();
        }

        if ($objeto->registrar_tienda($nombre_tienda, $ciudad, $direccion, $ruc, $telefono, $google_maps)) {
            header("Location: ../views/panel_tienda_registrar.php?ok=1");
            exit();
        } else {
            header("Location: ../views/panel_tienda_registrar.php?error=1");
            exit();
        }

        break;

    case 'listar':

        $resultado = $objeto->listar_tiendas();
        $datos = [];

        while ($fila = $resultado->fetch_assoc()) {
            $datos[] = $fila;
        }

        header('Content-Type: application/json');
        echo json_encode($datos);
        break;

    case 'consultar':

        $id = $_GET['id'] ?? 0;
        $resultado = $objeto->consultar_tienda($id);

        $datos = [];
        while ($fila = $resultado->fetch_assoc()) {
            $datos[] = $fila;
        }

        header('Content-Type: application/json');
        echo json_encode($datos);
        break;

    case 'editar':

        $id            = $_POST['id_tienda'] ?? 0;
        $nombre_tienda = trim($_POST['nombre_tienda'] ?? '');
        $ciudad        = trim($_POST['ciudad'] ?? '');
        $direccion     = trim($_POST['direccion'] ?? '');
        $ruc           = trim($_POST['ruc'] ?? '');
        $telefono      = trim($_POST['telefono'] ?? '');
        $google_maps   = trim($_POST['google_maps'] ?? '');

        if ($id == 0 || $nombre_tienda === '' || $ciudad === '' || $direccion === '') {
            echo "error";
            exit();
        }

        if ($objeto->editar_tienda($id, $nombre_tienda, $ciudad, $direccion, $ruc, $telefono, $google_maps)) {
            echo "ok";
        } else {
            echo "error";
        }
        break;

    case 'eliminar':

        $id = $_POST['id'] ?? 0;

        if ($objeto->eliminar_tienda($id)) {
            echo "ok";
        } else {
            echo "error";
        }
        break;

    default:
        echo "Acci¨®n no v¨¢lida";
        break;
}