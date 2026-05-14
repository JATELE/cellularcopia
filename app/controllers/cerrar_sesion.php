<?php
session_name("RENTAOO_ADMIN");
session_start();

$_SESSION = [];
session_destroy();

header("Location: ../index.php");
exit;