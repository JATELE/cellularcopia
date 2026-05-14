<?php
if (session_status() === PHP_SESSION_NONE) {
    session_name("RENTAOO_ADMIN");
    session_start();
}

$tiempoMaximoInactividad = 900;

if (!isset($_SESSION["usuario_sesion"])) {
    header("Location: /app/views/login.php");
    exit();
}

if (isset($_SESSION["ultimo_movimiento"])) {
    $tiempoInactivo = time() - $_SESSION["ultimo_movimiento"];

    if ($tiempoInactivo > $tiempoMaximoInactividad) {
        $_SESSION = [];
        session_destroy();

        header("Location: /app/views/login.php?sesion=expirada");
        exit();
    }
}

$_SESSION["ultimo_movimiento"] = time();