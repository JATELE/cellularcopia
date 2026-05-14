<?php

require_once("../models/BeneficiosUsados.php");

$modelo = new BeneficiosUsados();

$accion = $_GET['accion'] ?? $_POST['accion'] ?? '';

header('Content-Type: application/json; charset=utf-8');

function responderJSON($status, $mensaje, $extra = [])
{
    echo json_encode(array_merge([
        'status' => $status,
        'mensaje' => $mensaje
    ], $extra), JSON_UNESCAPED_UNICODE);
    exit;
}

function limpiarTexto($valor)
{
    return trim((string)$valor);
}

function resultToArray($resultado)
{
    $data = [];

    if ($resultado && $resultado instanceof mysqli_result) {
        while ($row = $resultado->fetch_assoc()) {
            $data[] = $row;
        }
    }

    return $data;
}

switch ($accion) {

    case 'listar':
        $resultado = $modelo->listar();
        $datos = resultToArray($resultado);

        responderJSON(true, 'Beneficios usados cargados correctamente.', [
            'data' => $datos
        ]);
        break;

    case 'obtener':
        $idUso = intval($_GET['id_uso'] ?? 0);

        if ($idUso <= 0) {
            responderJSON(false, 'ID inválido.');
        }

        $resultado = $modelo->obtenerPorId($idUso);

        if (!$resultado || $resultado->num_rows === 0) {
            responderJSON(false, 'No se encontró el registro.');
        }

        $detalle = $resultado->fetch_assoc();

        responderJSON(true, 'Detalle encontrado.', [
            'data' => $detalle
        ]);
        break;

    case 'cambiar_estado':
        $idUso = intval($_POST['id_uso'] ?? 0);
        $estado = limpiarTexto($_POST['estado'] ?? '');

        if ($idUso <= 0) {
            responderJSON(false, 'ID inválido.');
        }

        if (!in_array($estado, ['DISPONIBLE', 'USADO'], true)) {
            responderJSON(false, 'Estado inválido.');
        }

        $ok = $modelo->cambiarEstado($idUso, $estado);

        responderJSON(
            $ok,
            $ok ? 'Estado actualizado correctamente.' : 'No se pudo actualizar el estado.'
        );
        break;

    case 'eliminar':
        $idUso = intval($_POST['id_uso'] ?? 0);

        if ($idUso <= 0) {
            responderJSON(false, 'ID inválido.');
        }

        $ok = $modelo->eliminar($idUso);

        responderJSON(
            $ok,
            $ok ? 'Registro eliminado correctamente.' : 'No se pudo eliminar el registro.'
        );
        break;

    default:
        responderJSON(false, 'Acción no válida.');
        break;
}