<?php

require_once("../models/BeneficiosArrendador.php");

$modelo = new BeneficiosArrendador();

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

        responderJSON(true, 'Beneficios cargados correctamente.', [
            'data' => $datos
        ]);
        break;

    case 'listar_empresas':
        $resultado = $modelo->listarEmpresasActivas();
        $empresas = resultToArray($resultado);

        responderJSON(true, 'Empresas cargadas correctamente.', [
            'data' => $empresas
        ]);
        break;

    case 'obtener':
        $idBeneficio = intval($_GET['id_beneficio'] ?? 0);

        if ($idBeneficio <= 0) {
            responderJSON(false, 'ID de beneficio inválido.');
        }

        $resultado = $modelo->obtenerPorId($idBeneficio);

        if (!$resultado || $resultado->num_rows === 0) {
            responderJSON(false, 'No se encontró el beneficio.');
        }

        $beneficio = $resultado->fetch_assoc();

        responderJSON(true, 'Beneficio encontrado.', [
            'data' => $beneficio
        ]);
        break;

    case 'registrar':
        $idEmpresa = intval($_POST['id_empresa'] ?? 0);
        $titulo = limpiarTexto($_POST['titulo'] ?? '');
        $descripcion = limpiarTexto($_POST['descripcion'] ?? '');
        $tipoBeneficio = limpiarTexto($_POST['tipo_beneficio'] ?? '');
        $valorBeneficio = limpiarTexto($_POST['valor_beneficio'] ?? '');
        $nivelRequerido = limpiarTexto($_POST['nivel_requerido'] ?? '');
        $reservasMinimas = intval($_POST['reservas_minimas'] ?? 0);
        $calificacionMinima = floatval($_POST['calificacion_minima'] ?? 0);
        $fechaInicio = limpiarTexto($_POST['fecha_inicio'] ?? '');
        $fechaFin = limpiarTexto($_POST['fecha_fin'] ?? '');
        $cantidadTotal = intval($_POST['cantidad_total'] ?? 1);
        $estado = limpiarTexto($_POST['estado'] ?? 'ACTIVO');

        $tiposValidos = ['DESCUENTO', 'SERVICIO_GRATIS', 'PROMOCION', 'CUPON', 'BONO', 'OTRO'];
        $nivelesValidos = ['BRONCE', 'PLATA', 'ORO', 'ELITE'];

        if ($idEmpresa <= 0) responderJSON(false, 'Selecciona una empresa aliada.');
        if ($titulo === '') responderJSON(false, 'Ingresa el título del beneficio.');
        if (!in_array($tipoBeneficio, $tiposValidos, true)) responderJSON(false, 'Selecciona un tipo de beneficio válido.');
        if (!in_array($nivelRequerido, $nivelesValidos, true)) responderJSON(false, 'Selecciona un nivel requerido válido.');
        if ($reservasMinimas < 0) responderJSON(false, 'Las reservas mínimas no pueden ser negativas.');
        if ($calificacionMinima < 0 || $calificacionMinima > 5) responderJSON(false, 'La calificación mínima debe estar entre 0 y 5.');
        if ($cantidadTotal <= 0) responderJSON(false, 'La cantidad de cupos debe ser mayor a 0.');
        if ($fechaInicio === '') responderJSON(false, 'Selecciona la fecha de inicio.');
        if ($fechaFin === '') responderJSON(false, 'Selecciona la fecha fin.');
        if ($fechaInicio > $fechaFin) responderJSON(false, 'La fecha de inicio no puede ser mayor que la fecha fin.');

        if (!in_array($estado, ['ACTIVO', 'INACTIVO'], true)) {
            $estado = 'ACTIVO';
        }

        $ok = $modelo->registrar(
            $idEmpresa,
            $titulo,
            $descripcion,
            $tipoBeneficio,
            $valorBeneficio,
            $nivelRequerido,
            $reservasMinimas,
            $calificacionMinima,
            $fechaInicio,
            $fechaFin,
            $cantidadTotal,
            $estado
        );

        responderJSON(
            $ok,
            $ok ? 'Beneficio registrado correctamente.' : 'No se pudo registrar el beneficio.'
        );
        break;

    case 'actualizar':
        $idBeneficio = intval($_POST['id_beneficio'] ?? 0);
        $idEmpresa = intval($_POST['id_empresa'] ?? 0);
        $titulo = limpiarTexto($_POST['titulo'] ?? '');
        $descripcion = limpiarTexto($_POST['descripcion'] ?? '');
        $tipoBeneficio = limpiarTexto($_POST['tipo_beneficio'] ?? '');
        $valorBeneficio = limpiarTexto($_POST['valor_beneficio'] ?? '');
        $nivelRequerido = limpiarTexto($_POST['nivel_requerido'] ?? '');
        $reservasMinimas = intval($_POST['reservas_minimas'] ?? 0);
        $calificacionMinima = floatval($_POST['calificacion_minima'] ?? 0);
        $fechaInicio = limpiarTexto($_POST['fecha_inicio'] ?? '');
        $fechaFin = limpiarTexto($_POST['fecha_fin'] ?? '');
        $cantidadTotal = intval($_POST['cantidad_total'] ?? 1);
        $estado = limpiarTexto($_POST['estado'] ?? 'ACTIVO');

        $tiposValidos = ['DESCUENTO', 'SERVICIO_GRATIS', 'PROMOCION', 'CUPON', 'BONO', 'OTRO'];
        $nivelesValidos = ['BRONCE', 'PLATA', 'ORO', 'ELITE'];

        if ($idBeneficio <= 0) responderJSON(false, 'ID de beneficio inválido.');
        if ($idEmpresa <= 0) responderJSON(false, 'Selecciona una empresa aliada.');
        if ($titulo === '') responderJSON(false, 'Ingresa el título del beneficio.');
        if (!in_array($tipoBeneficio, $tiposValidos, true)) responderJSON(false, 'Selecciona un tipo de beneficio válido.');
        if (!in_array($nivelRequerido, $nivelesValidos, true)) responderJSON(false, 'Selecciona un nivel requerido válido.');
        if ($reservasMinimas < 0) responderJSON(false, 'Las reservas mínimas no pueden ser negativas.');
        if ($calificacionMinima < 0 || $calificacionMinima > 5) responderJSON(false, 'La calificación mínima debe estar entre 0 y 5.');
        if ($cantidadTotal <= 0) responderJSON(false, 'La cantidad de cupos debe ser mayor a 0.');
        if ($fechaInicio === '') responderJSON(false, 'Selecciona la fecha de inicio.');
        if ($fechaFin === '') responderJSON(false, 'Selecciona la fecha fin.');
        if ($fechaInicio > $fechaFin) responderJSON(false, 'La fecha de inicio no puede ser mayor que la fecha fin.');

        if (!in_array($estado, ['ACTIVO', 'INACTIVO'], true)) {
            $estado = 'ACTIVO';
        }

        $ok = $modelo->actualizar(
            $idBeneficio,
            $idEmpresa,
            $titulo,
            $descripcion,
            $tipoBeneficio,
            $valorBeneficio,
            $nivelRequerido,
            $reservasMinimas,
            $calificacionMinima,
            $fechaInicio,
            $fechaFin,
            $cantidadTotal,
            $estado
        );

        responderJSON(
            $ok,
            $ok ? 'Beneficio actualizado correctamente.' : 'No se pudo actualizar el beneficio.'
        );
        break;

    case 'eliminar':
        $idBeneficio = intval($_POST['id_beneficio'] ?? 0);

        if ($idBeneficio <= 0) {
            responderJSON(false, 'ID de beneficio inválido.');
        }

        $ok = $modelo->eliminar($idBeneficio);

        responderJSON(
            $ok,
            $ok ? 'Beneficio eliminado correctamente.' : 'No se pudo eliminar el beneficio.'
        );
        break;

    case 'cambiar_estado':
        $idBeneficio = intval($_POST['id_beneficio'] ?? 0);
        $estado = limpiarTexto($_POST['estado'] ?? '');

        if ($idBeneficio <= 0) {
            responderJSON(false, 'ID de beneficio inválido.');
        }

        if (!in_array($estado, ['ACTIVO', 'INACTIVO'], true)) {
            responderJSON(false, 'Estado inválido.');
        }

        $ok = $modelo->cambiarEstado($idBeneficio, $estado);

        responderJSON(
            $ok,
            $ok ? 'Estado actualizado correctamente.' : 'No se pudo actualizar el estado.'
        );
        break;

    default:
        responderJSON(false, 'Acción no válida.');
        break;
}