<?php
session_start();
include_once __DIR__ . "/../includes/header.php";
?>
<section class="login-form">
    <h2>Login Profesor</h2>
    <form action="validar_login.php" method="POST">
        <label for="dni">DNI:</label>
        <input type="text" name="dni" id="dni" maxlength="8" required>

        <label for="password">Contraseña:</label>
        <input type="password" name="password" id="password" maxlength="8" required>

        <button type="submit" class="btn">Ingresar</button>
    </form>
</section>
<?php include_once __DIR__ . "/../includes/footer.php"; ?>
