<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Notas</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
<header>
    <h1>Sistema de Registro de Notas</h1>
    <nav>
        <a href="/index.php">Inicio</a>
        <?php if (isset($_SESSION['profesor_id'])): ?>
            <a href="/profesor/dashboard.php">Panel Profesor</a>
            <a href="/logout.php">Cerrar sesión</a>
        <?php else: ?>
            <a href="/login/login_profesor.php">Ingresar como Profesor</a>
            <a href="/alumno/dashboard.php">Ingresar como Alumno</a>
        <?php endif; ?>
    </nav>
</header>
<main>
