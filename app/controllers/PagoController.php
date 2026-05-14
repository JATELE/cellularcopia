<?php
require_once("../models/Pagos.php");

$objeto = new Pagos();

$accion = $_GET['accion'] ?? $_POST['accion'] ?? '';

switch ($accion) {

    case 'registrar':
        $id_reserva = $_POST['id_reserva'] ?? 0;
        $monto = $_POST['monto'] ?? 0;
        $tipo_pago = $_POST['tipo_pago'] ?? '';
        $metodo_pago = $_POST['metodo_pago'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';

        $resp = $objeto->registrar_pago($id_reserva, $monto, $tipo_pago, $metodo_pago, $descripcion);

        if (!empty($resp["ok"])) {
            header("Location: ../views/panel_pagos_registrar.php?ok=1");
            exit();
        } else {
            $msg = urlencode($resp["msg"] ?? "No se pudo registrar");
            header("Location: ../views/panel_pagos_registrar.php?error=1&msg={$msg}");
            exit();
        }
        break;
    case 'listar_reservas':
        $res = $objeto->listar_reservas_combo();
        $datos = [];
        while ($fila = $res->fetch_assoc())
            $datos[] = $fila;
        header('Content-Type: application/json');
        echo json_encode($datos);
        break;

    case 'listar':
        $res = $objeto->listar_pagos();
        $datos = [];
        while ($fila = $res->fetch_assoc())
            $datos[] = $fila;
        header('Content-Type: application/json');
        echo json_encode($datos);
        break;

    case 'anular':
        $id = $_POST['id_pago'] ?? 0;
        echo $objeto->anular_pago($id) ? "ok" : "error";
        break;

    default:
        echo "Acción no válida";
        break;
}