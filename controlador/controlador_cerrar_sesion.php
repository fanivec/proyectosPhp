<?php 
session_start();
session_destroy();

header("Location: /sis_asistencia/vista/login/login.php");
exit();
?>