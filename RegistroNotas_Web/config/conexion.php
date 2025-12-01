<?php
// Desactivar excepciones automáticas de mysqli (para poder manejar el failover)
mysqli_report(MYSQLI_REPORT_OFF);

$hostA = "127.0.0.1";
$portA = 3306;

$hostB = "127.0.0.1";
$portB = 3307;

$user = "root";
$pass = "rootpassword";
$db   = "registroNotas";

// Intentar conectar al contenedor A (profesor_A)
$conexion = @new mysqli($hostA, $user, $pass, $db, $portA);

if ($conexion->connect_errno) {
    // Si A falla, intentar con el contenedor B (profesor_B)
    $conexion = @new mysqli($hostB, $user, $pass, $db, $portB);

    if ($conexion->connect_errno) {
        // Si también falla B, entonces sí mostramos error
        die("❌ Error de conexión a MySQL (profesor_A y profesor_B caídos)");
    }
}

$conexion->set_charset("utf8");
