<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once __DIR__ . "/../config/conexion.php";

if (!isset($_POST['dni'], $_POST['password'])) {
    header("Location: login_profesor.php");
    exit;
}

$dni  = trim($_POST['dni']);
$pass = trim($_POST['password']);

$sql = "SELECT id_profesor, nombres, apellidos 
        FROM profesores 
        WHERE dni = ? AND dni = ? 
        LIMIT 1";

$stmt = $conexion->prepare($sql);
if (!$stmt) {
    die("Error en prepare(): " . $conexion->error);
}

$stmt->bind_param("ss", $dni, $pass);
$stmt->execute();

$stmt->bind_result($id, $nombres, $apellidos);

if ($stmt->fetch()) {
    $_SESSION['profesor_id'] = $id;
    $_SESSION['profesor_nombre'] = $nombres . " " . $apellidos;
    header("Location: ../profesor/dashboard.php");
    exit;
} else {
    $_SESSION['login_error'] = "DNI o contraseña incorrectos.";
    header("Location: login_profesor.php");
    exit;
}
