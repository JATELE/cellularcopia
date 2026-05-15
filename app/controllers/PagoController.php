<?php
require_once __DIR__ . "/../models/Pagos.php";

$objeto = new Pagos();

$accion = $_GET['accion'] ?? $_POST['accion'] ?? '';

switch ($accion) {

    case 'registrar':

        $tipo_pago = $_POST['tipo_pago'] ?? '';
        $id_venta = $_POST['id_venta'] ?? null;
        $id_servicio = $_POST['id_servicio'] ?? null;
        $metodo_pago = $_POST['metodo_pago'] ?? '';
        $monto = $_POST['monto'] ?? 0;
        $observaciones = trim($_POST['observaciones'] ?? '');

        $resp = $objeto->registrar_pago(
            $id_venta,
            $id_servicio,
            $tipo_pago,
            $metodo_pago,
            $monto,
            $observaciones
        );

        if (!empty($resp["ok"])) {
            header("Location: ../views/panel_pagos_registrar.php?ok=1");
            exit();
        }

        $msg = urlencode($resp["msg"] ?? "No se pudo registrar");
        header("Location: ../views/panel_pagos_registrar.php?error=1&msg={$msg}");
        exit();

    case 'listar_ventas':

        $res = $objeto->listar_ventas_combo();
        $datos = [];

        if ($res) {
            while ($fila = $res->fetch_assoc()) {
                $datos[] = $fila;
            }
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($datos, JSON_UNESCAPED_UNICODE);
        exit();

    case 'listar_servicios':

        $res = $objeto->listar_servicios_combo();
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

        $res = $objeto->listar_pagos();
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

        $id = $_POST['id_pago'] ?? 0;

        echo $objeto->anular_pago($id) ? "ok" : "error";
        exit();

    default:
        echo "Acción no válida";
        exit();
}