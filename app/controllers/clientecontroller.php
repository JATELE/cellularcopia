<?php
require_once __DIR__ . "/../models/Clientes.php";

$objeto = new Clientes();

$accion = $_GET['accion'] ?? $_POST['accion'] ?? '';

switch ($accion) {

    case 'registrar':

        $dni = trim($_POST['dni'] ?? '');
        $nombres = trim($_POST['nombres'] ?? '');
        $direccion_actual = trim($_POST['direccion_actual'] ?? '');
        $edad = $_POST['edad'] ?? null;
        $numero_whatsapp = trim($_POST['numero_whatsapp'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $estado = $_POST['estado'] ?? 'ACTIVO';

        if ($dni === '' || $nombres === '') {
            header("Location: ../views/panel_clientes_registrar.php?error=campos");
            exit();
        }

        if ($objeto->existeDni($dni)) {
            header("Location: ../views/panel_clientes_registrar.php?error=dni");
            exit();
        }

        if ($email !== '' && $objeto->existeCorreo($email)) {
            header("Location: ../views/panel_clientes_registrar.php?error=correo");
            exit();
        }

        $registrado = $objeto->registrar_cliente(
            $dni,
            $nombres,
            $direccion_actual,
            $edad,
            $numero_whatsapp,
            $email,
            $estado
        );

        if ($registrado) {
            header("Location: ../views/panel_clientes_registrar.php?ok=1");
            exit();
        }

        header("Location: ../views/panel_clientes_registrar.php?error=registro");
        exit();

    case 'listar':

        $resultado = $objeto->listar_clientes();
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
        $resultado = $objeto->consultar_cliente($id);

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

        $id = $_POST['id'] ?? 0;
        $dni = trim($_POST['dni'] ?? '');
        $nombres = trim($_POST['nombres'] ?? '');
        $direccion_actual = trim($_POST['direccion_actual'] ?? '');
        $edad = $_POST['edad'] ?? null;
        $numero_whatsapp = trim($_POST['numero_whatsapp'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $estado = $_POST['estado'] ?? 'ACTIVO';

        if ((int)$id <= 0 || $dni === '' || $nombres === '') {
            echo "campos";
            exit();
        }

        if ($objeto->existeDniEnOtro($dni, $id)) {
            echo "dni";
            exit();
        }

        if ($email !== '' && $objeto->existeCorreoEnOtro($email, $id)) {
            echo "correo";
            exit();
        }

        echo $objeto->editar_cliente(
            $id,
            $dni,
            $nombres,
            $direccion_actual,
            $edad,
            $numero_whatsapp,
            $email,
            $estado
        ) ? "ok" : "error";

        exit();

    case 'eliminar':

        $id = $_POST['id'] ?? 0;

        if ((int)$id <= 0) {
            echo "error";
            exit();
        }

        if ($objeto->cliente_tiene_ventas($id) || $objeto->cliente_tiene_servicios($id)) {
            echo "relacion";
            exit();
        }

        echo $objeto->eliminar_cliente($id) ? "ok" : "error";
        exit();

    case 'cambiar_estado':

        $id = $_POST['id'] ?? 0;
        $estado = $_POST['estado'] ?? 'ACTIVO';

        if ((int)$id <= 0) {
            echo "error";
            exit();
        }

        echo $objeto->cambiar_estado_cliente($id, $estado) ? "ok" : "error";
        exit();

    default:
        echo "Acción no válida";
        exit();
}