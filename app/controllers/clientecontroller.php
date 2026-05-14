<?php
require_once __DIR__ . "/../models/Clientes.php";

$objeto = new Clientes();

$accion = $_GET['accion'] ?? $_POST['accion'] ?? '';

function subirImagen($inputName, $rutaDestino)
{
    if (!empty($_FILES[$inputName]['name'])) {
        $permitidos = ['image/jpeg', 'image/png', 'image/webp'];
        $tipo = $_FILES[$inputName]['type'];

        if (!in_array($tipo, $permitidos)) {
            die("Formato no permitido");
        }

        $extension = pathinfo($_FILES[$inputName]['name'], PATHINFO_EXTENSION);
        $nombreUnico = time() . "_" . uniqid() . "." . $extension;

        if (move_uploaded_file($_FILES[$inputName]['tmp_name'], $rutaDestino . $nombreUnico)) {
            return $nombreUnico;
        }

        return null;
    }

    return null;
}

switch ($accion) {

    case 'registrar':

        $dni = trim($_POST['dni'] ?? '');
        $nombres = trim($_POST['nombres'] ?? '');
        $direccion_actual = $_POST['direccion_actual'] ?? '';
        $edad = $_POST['edad'] ?? null;
        $numero_whatsapp = $_POST['numero_whatsapp'] ?? '';
        $email = trim($_POST['email'] ?? '');
        $licencia_numero = $_POST['licencia_numero'] ?? '';

        if ($objeto->existeCorreo($email)) {
            header("Location: /app/views/panel_clientes_registrar.php?error=correo");
            exit();
        }

        if ($objeto->existeDni($dni)) {
            header("Location: /app/views/panel_clientes_registrar.php?error=dni");
            exit();
        }

        $rutaDestino = __DIR__ . "/../../uploads/clientes/";

        if (!file_exists($rutaDestino)) {
            mkdir($rutaDestino, 0777, true);
        }

        $dni_foto_frontal = subirImagen('dni_foto_frontal', $rutaDestino);
        $dni_foto_posterior = subirImagen('dni_foto_posterior', $rutaDestino);
        $licencia_foto_frontal = subirImagen('licencia_foto_frontal', $rutaDestino);
        $licencia_foto_posterior = subirImagen('licencia_foto_posterior', $rutaDestino);

        if (
            $objeto->registrar_cliente_completo(
                $dni,
                $nombres,
                $direccion_actual,
                $edad,
                $numero_whatsapp,
                $email,
                $dni_foto_frontal,
                $dni_foto_posterior,
                $licencia_numero,
                $licencia_foto_frontal,
                $licencia_foto_posterior
            )
        ) {
            header("Location: /app/views/panel_clientes_registrar.php?ok=1");
            exit();
        } else {
            echo "error";
            exit();
        }

    case 'listar':

        $resultado = $objeto->listar_clientes();
        $datos = [];

        while ($fila = $resultado->fetch_assoc()) {
            $datos[] = $fila;
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($datos);
        exit();

    case 'consultar':

        $id = $_GET['id'] ?? 0;
        $resultado = $objeto->consultar_cliente($id);

        $datos = [];

        while ($fila = $resultado->fetch_assoc()) {
            $datos[] = $fila;
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($datos);
        exit();

    case 'eliminar':

        $id = $_POST['id'] ?? 0;

        if ($objeto->cliente_tiene_reservas($id)) {
            echo "relacion";
            exit();
        }

        echo $objeto->eliminar_cliente($id) ? "ok" : "error";
        exit();

    case 'editar':

        $id = $_POST['id'] ?? 0;
        $nombres = $_POST['nombres'] ?? '';
        $direccion_actual = $_POST['direccion_actual'] ?? '';
        $edad = $_POST['edad'] ?? null;
        $numero_whatsapp = $_POST['numero_whatsapp'] ?? '';
        $email = trim($_POST['email'] ?? '');
        $licencia_numero = $_POST['licencia_numero'] ?? '';
        $estado = $_POST['estado'] ?? 'ACTIVO';

        if ($objeto->existeCorreoEnOtro($email, $id)) {
            echo "correo";
            exit();
        }

        $rutaDestino = __DIR__ . "/../../uploads/clientes/";

        if (!file_exists($rutaDestino)) {
            mkdir($rutaDestino, 0777, true);
        }

        $dni_foto_frontal = subirImagen('dni_foto_frontal', $rutaDestino);
        $dni_foto_posterior = subirImagen('dni_foto_posterior', $rutaDestino);
        $licencia_foto_frontal = subirImagen('licencia_foto_frontal', $rutaDestino);
        $licencia_foto_posterior = subirImagen('licencia_foto_posterior', $rutaDestino);

        echo $objeto->editar_cliente_completo(
            $id,
            $nombres,
            $direccion_actual,
            $edad,
            $numero_whatsapp,
            $email,
            $licencia_numero,
            $estado,
            $dni_foto_frontal,
            $dni_foto_posterior,
            $licencia_foto_frontal,
            $licencia_foto_posterior
        ) ? "ok" : "error";
        exit();

    case 'cambiar_estado':

        $id = $_POST['id'] ?? 0;
        $estado = $_POST['estado'] ?? 'ACTIVO';

        echo $objeto->cambiar_estado_cliente($id, $estado) ? "ok" : "error";
        exit();

    default:
        echo "Acci¨®n no v¨¢lida";
        exit();
}