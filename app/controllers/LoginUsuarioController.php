<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_name("RENTAOO_CLIENTE");
session_start();

require_once '../models/Clientes.php';

$email = trim(strtolower($_POST["user"] ?? ""));
$dni   = trim($_POST["pass"] ?? "");

if ($email === "" || $dni === "") {
    header('Location: /app/index.php?tipo=cliente&error=1');
    exit;
}

$obj = new Clientes();
$cliente = $obj->loginClientePorCorreo($email);

if ($cliente) {
    $estado = strtoupper(trim((string)($cliente['estado'] ?? '')));
    $dniBD = preg_replace('/\s+/', '', (string)($cliente['dni'] ?? ''));
    $dniInput = preg_replace('/\s+/', '', $dni);

    if ($estado !== 'ACTIVO') {
        header('Location: /app/index.php?tipo=cliente&error=2');
        exit;
    }

    if ($dniBD === $dniInput) {
        session_regenerate_id(false);

        $_SESSION["cliente_web"] = [
            "id_cliente"       => $cliente["id_cliente"],
            "dni"              => $cliente["dni"],
            "nombres"          => $cliente["nombres"],
            "email"            => $cliente["email"],
            "numero_whatsapp"  => $cliente["numero_whatsapp"] ?? "",
            "direccion_actual" => $cliente["direccion_actual"] ?? "",
            "estado"           => $cliente["estado"] ?? ""
        ];

        $_SESSION["ultimo_movimiento_cliente"] = time();

        header('Location: /WEB/LoginUsuario.php');
        exit;
    }
}

header('Location: /app/index.php?tipo=cliente&error=3');
exit;