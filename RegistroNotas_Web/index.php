<?php
session_start();
include_once __DIR__ . "/includes/header.php";
?>
<section class="home-options">
    <h2>¿Cómo deseas ingresar?</h2>
    <div class="options">
        <a class="btn" href="login/login_profesor.php">Ingresar como Profesor</a>
        <a class="btn secondary" href="alumno/dashboard.php">Ingresar como Alumno</a>
    </div>
</section>
<?php include_once __DIR__ . "/includes/footer.php"; ?>
