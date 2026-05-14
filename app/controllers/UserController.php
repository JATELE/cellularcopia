<?php
require_once("../models/Usuario.php");

$objeto = new Usuario();

$accion = $_GET['accion'] ?? $_POST['accion'] ?? '';

switch ($accion) {

    case 'registrar':

        $nombre   = trim($_POST['nombre'] ?? '');
        $apellido = trim($_POST['apellido'] ?? '');
        $usuario  = trim($_POST['usuario'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $id_rol   = (int)($_POST['id_rol'] ?? 0);
        $estado   = (int)($_POST['estado'] ?? 1);

        if ($nombre === '' || $apellido === '' || $usuario === '' || $password === '' || $id_rol <= 0) {
            header("Location: ../views/panel_usuarios_registrar.php?error=1");
            exit();
        }

        if ($objeto->existe_usuario($usuario)) {
            header("Location: ../views/panel_usuarios_registrar.php?error=2");
            exit();
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        if ($objeto->registrar_usuario($nombre, $apellido, $usuario, $passwordHash, $telefono, $id_rol, $estado)) {
            header("Location: ../views/panel_usuarios_registrar.php?ok=1");
            exit();
        } else {
            header("Location: ../views/panel_usuarios_registrar.php?error=1");
            exit();
        }

        break;

    case 'listar':

        $resultado = $objeto->listar_usuarios();
        $datos = [];

        while ($fila = $resultado->fetch_assoc()) {
            $fila['password'] = '';
            $datos[] = $fila;
        }

        header('Content-Type: application/json');
        echo json_encode($datos);
        break;

    case 'consultar':

        $id = $_GET['id'] ?? 0;
        $resultado = $objeto->consultar_usuario($id);

        $datos = [];
        while ($fila = $resultado->fetch_assoc()) {
            $fila['password'] = '';
            $datos[] = $fila;
        }

        header('Content-Type: application/json');
        echo json_encode($datos);
        break;

    case 'editar':

        $id       = (int)($_POST['id_usuario'] ?? 0);
        $nombre   = trim($_POST['nombre'] ?? '');
        $apellido = trim($_POST['apellido'] ?? '');
        $usuario  = trim($_POST['usuario'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $id_rol   = (int)($_POST['id_rol'] ?? 0);
        $estado   = (int)($_POST['estado'] ?? 1);
        $password = trim($_POST['password'] ?? '');

        if ($id <= 0 || $nombre === '' || $apellido === '' || $usuario === '' || $id_rol <= 0) {
            echo "error";
            exit();
        }

        if ($objeto->existe_usuario($usuario, $id)) {
            echo "duplicado";
            exit();
        }

        $ok = $objeto->editar_usuario($id, $nombre, $apellido, $usuario, $telefono, $id_rol, $estado);

        if ($ok && $password !== '') {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $ok = $objeto->actualizar_password($id, $passwordHash);
        }

        echo $ok ? "ok" : "error";
        break;

    case 'eliminar':

        $id = (int)($_POST['id'] ?? 0);

        if ($objeto->eliminar_usuario($id)) {
            echo "ok";
        } else {
            echo "error";
        }
        break;

    case 'cambiar_estado':

        $id = (int)($_POST['id'] ?? 0);
        $estado = (int)($_POST['estado'] ?? 0);

        echo $objeto->cambiar_estado_usuario($id, $estado) ? "ok" : "error";
        break;

    default:
        echo "Acción no válida";
        break;
}