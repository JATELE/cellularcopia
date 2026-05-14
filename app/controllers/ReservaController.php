<?php
require_once("../models/Reservas.php");

$objeto = new Reservas();

$accion = $_GET['accion'] ?? $_POST['accion'] ?? '';

function dtlocal_to_sql($val)
{
    $val = trim($val ?? '');
    if ($val === '') {
        return '';
    }
    return str_replace("T", " ", $val) . ":00";
}

switch ($accion) {
    case 'registrar':

        $id_producto = $_POST['id_producto'] ?? 0;
        $id_cliente = $_POST['id_cliente'] ?? 0;

        $fecha_reserva = dtlocal_to_sql($_POST['fecha_reserva'] ?? '');
        $fecha_inicio = dtlocal_to_sql($_POST['fecha_inicio'] ?? '');
        $fecha_fin = dtlocal_to_sql($_POST['fecha_fin'] ?? '');

        $tipo_reserva = $_POST['tipo_reserva'] ?? 'DIA';

        $km_inicio = $_POST['km_inicio'] ?? null;
        $deposito = $_POST['deposito'] ?? 0;
        $observaciones = $_POST['observaciones'] ?? '';
        $estado_vehiculo_salida = $_POST['estado_vehiculo_salida'] ?? '';

        if (
            (int)$id_producto <= 0 ||
            (int)$id_cliente <= 0 ||
            $fecha_reserva === '' ||
            $fecha_inicio === '' ||
            $fecha_fin === ''
        ) {
            header("Location: ../views/panel_reservas_registrar.php?error=1");
            exit();
        }

        if (!in_array($tipo_reserva, ['HORA', 'DIA'])) {
            header("Location: ../views/panel_reservas_registrar.php?error=1");
            exit();
        }

        if (strtotime($fecha_inicio) >= strtotime($fecha_fin)) {
            header("Location: ../views/panel_reservas_registrar.php?error=2");
            exit();
        }

        $resp = $objeto->registrar_reserva_auto(
            $id_producto,
            $id_cliente,
            $fecha_reserva,
            $fecha_inicio,
            $fecha_fin,
            $tipo_reserva,
            $km_inicio,
            $deposito,
            $observaciones,
            $estado_vehiculo_salida
        );

        if ($resp["ok"]) {
            header("Location: ../views/panel_reservas_registrar.php?ok=1&monto=" . urlencode($resp["monto"]));
            exit();
        } else {
            header("Location: ../views/panel_reservas_registrar.php?error=3&msg=" . urlencode($resp["msg"] ?? "Error"));
            exit();
        }

        break;

    case 'listar_clientes':
        $res = $objeto->listar_clientes_combo();
        $datos = [];
        while ($fila = $res->fetch_assoc()) {
            $datos[] = $fila;
        }
        header('Content-Type: application/json');
        echo json_encode($datos);
        break;

    case 'listar_productos':
        $res = $objeto->listar_productos_combo();
        $datos = [];
        while ($fila = $res->fetch_assoc()) {
            $datos[] = $fila;
        }
        header('Content-Type: application/json');
        echo json_encode($datos);
        break;

    case 'fechas_ocupadas':
        $id_producto = $_GET['id_producto'] ?? 0;
        $fechas = $objeto->listar_fechas_ocupadas_producto($id_producto);

        header('Content-Type: application/json');
        echo json_encode($fechas);
        break;

    case 'listar_reporte':
        $resultado = $objeto->listar_reservas_reporte();
        $datos = [];
        while ($fila = $resultado->fetch_assoc()) {
            $datos[] = $fila;
        }

        header('Content-Type: application/json');
        echo json_encode($datos);
        break;

    case 'consultar_reserva':
        $id = $_GET['id'] ?? 0;
        $resultado = $objeto->consultar_reserva($id);

        $datos = [];
        while ($fila = $resultado->fetch_assoc()) {
            $datos[] = $fila;
        }

        header('Content-Type: application/json');
        echo json_encode($datos);
        break;

    case 'cambiar_estado':
        $id = $_POST['id_reserva'] ?? 0;
        $estado = $_POST['estado_reserva'] ?? 'PROCESO';

        $resp = $objeto->cambiar_estado_reserva($id, $estado);

        if ($resp["ok"]) {
            echo "ok";
        } else {
            echo "error|" . ($resp["msg"] ?? "Error");
        }
        break;

    default:
        echo "Acción no válida";
        break;
        case 'reservas_producto':
    $id_producto = $_GET['id_producto'] ?? 0;

    $resReservas = $objeto->listar_reservas_por_producto($id_producto);
    $reservas = [];

    if ($resReservas) {
        while ($fila = $resReservas->fetch_assoc()) {
            $reservas[] = $fila;
        }
    }

    $resBloqueos = $objeto->listar_bloqueos_por_producto($id_producto);
    $bloqueos = [];

    if ($resBloqueos) {
        while ($fila = $resBloqueos->fetch_assoc()) {
            $bloqueos[] = $fila;
        }
    }

    header('Content-Type: application/json');
    echo json_encode([
        "reservas" => $reservas,
        "bloqueos" => $bloqueos
    ]);
    break;

case 'bloquear_auto':
    $id_producto = $_POST['id_producto'] ?? 0;
    $fecha_inicio = dtlocal_to_sql($_POST['fecha_inicio'] ?? '');
    $fecha_fin = dtlocal_to_sql($_POST['fecha_fin'] ?? '');
    $motivo = $_POST['motivo'] ?? '';

    $resp = $objeto->bloquear_auto_fechas(
        $id_producto,
        $fecha_inicio,
        $fecha_fin,
        $motivo
    );

    if ($resp["ok"]) {
        echo "ok";
    } else {
        echo "error|" . ($resp["msg"] ?? "No se pudo bloquear el auto");
    }
    break;
}