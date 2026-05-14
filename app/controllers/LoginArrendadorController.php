<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_name("RENTAOO_ARRENDADOR");
session_start();

require_once("../models/conexion.php");

$email = trim(strtolower($_POST["user"] ?? ""));
$dni   = trim($_POST["pass"] ?? "");

if ($email === "" || $dni === "") {
    header("Location: /app/index.php?tipo=arrendador&error=1");
    exit;
}

$cn = new Conexion();
$cn->conectar();
$db = $cn->getConexion();

if (!$db) {
    header("Location: /app/index.php?tipo=arrendador&error=3");
    exit;
}

$sql = "SELECT 
            id_arrendador,
            nombres,
            apellidos,
            dni,
            numero_whatsapp,
            email,
            direccion,
            licencia_conducir,
            estado
        FROM arrendador
        WHERE LOWER(email) = ?
        LIMIT 1";

$stmt = $db->prepare($sql);

if (!$stmt) {
    header("Location: /app/index.php?tipo=arrendador&error=3");
    exit;
}

$stmt->bind_param("s", $email);
$stmt->execute();

$res = $stmt->get_result();
$arrendador = $res->fetch_assoc();

if ($arrendador) {
    $estado = strtoupper(trim((string)($arrendador["estado"] ?? "")));
    $dniBD = preg_replace('/\s+/', '', (string)($arrendador["dni"] ?? ""));
    $dniInput = preg_replace('/\s+/', '', $dni);

    if ($estado !== "ACTIVO") {
        header("Location: /app/index.php?tipo=arrendador&error=2");
        exit;
    }

    if ($dniBD === $dniInput) {
        session_regenerate_id(false);

        $_SESSION["arrendador_web"] = [
            "id_arrendador"      => $arrendador["id_arrendador"],
            "nombres"            => $arrendador["nombres"],
            "apellidos"          => $arrendador["apellidos"],
            "dni"                => $arrendador["dni"],
            "numero_whatsapp"    => $arrendador["numero_whatsapp"] ?? "",
            "email"              => $arrendador["email"],
            "direccion"          => $arrendador["direccion"] ?? "",
            "licencia_conducir"  => $arrendador["licencia_conducir"] ?? "",
            "estado"             => $arrendador["estado"] ?? ""
        ];

        $_SESSION["ultimo_movimiento_arrendador"] = time();

        header("Location: /WEB/LoginArrendador.php");
        exit;
    }
}

header("Location: /app/index.php?tipo=arrendador&error=3");
exit;