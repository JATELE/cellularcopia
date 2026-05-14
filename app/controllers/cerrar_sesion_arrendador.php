<?php
session_name("RENTAOO_ARRENDADOR");
session_start();

unset($_SESSION["arrendador_web"]);
unset($_SESSION["ultimo_movimiento_arrendador"]);

session_destroy();

header("Location: /app/index.php?tipo=arrendador");
exit;