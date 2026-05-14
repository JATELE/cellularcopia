<?php
session_name("RENTAOO_CLIENTE");
session_start();

unset($_SESSION["cliente_web"]);
unset($_SESSION["ultimo_movimiento_cliente"]);

session_destroy();

header("Location: /WEB/index.php");
exit;