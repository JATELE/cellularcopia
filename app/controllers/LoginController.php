<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_name("RENTAOO_ADMIN");
session_start();

require_once '../models/Usuario.php';

$user = trim($_POST["user"] ?? "");
$clave = trim($_POST["pass"] ?? "");

if ($user === "" || $clave === "") {
    header('Location: ../views/login.php?error=1');
    exit;
}

$obj = new Usuario();
$usuario = $obj->loginSeguro($user);

if ($usuario) {

    $passwordValido =
        password_verify($clave, $usuario['password']) ||
        $usuario['password'] === $clave;

    if ($passwordValido) {

        if ((int)$usuario['estado'] !== 1) {
            header('Location: ../views/login.php?error=2');
            exit;
        }

        session_regenerate_id(false);

        $_SESSION["usuario_sesion"] = [
            "id_usuario" => $usuario["id_usuario"],
            "nombre" => $usuario["nombre"],
            "apellido" => $usuario["apellido"],
            "usuario" => $usuario["usuario"],
            "telefono" => $usuario["telefono"] ?? "",
            "id_rol" => $usuario["id_rol"],
            "estado" => $usuario["estado"]
        ];

        $_SESSION["ultimo_movimiento"] = time();

        header('Location: ../views/dashboard.php');
        exit;
    }
}

header('Location: ../views/login.php?error=3');
exit;