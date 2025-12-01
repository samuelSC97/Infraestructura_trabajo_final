<?php
require_once __DIR__ . "/../includes/auth.php";
include_once __DIR__ . "/../includes/header.php";
?>
<section>
    <h2>Panel del Profesor</h2>
    <p>Bienvenido, <?php echo htmlspecialchars($_SESSION['profesor_nombre'] ?? 'Profesor'); ?>.</p>
    <ul class="menu-list">
        <li><a href="profesores.php">Gestionar Profesores</a></li>
        <li><a href="alumnos.php">Gestionar Alumnos</a></li>
        <li><a href="cursos.php">Gestionar Cursos</a></li>
        <li><a href="matriculas.php">Gestionar Matrículas</a></li>
        <li><a href="notas.php">Gestionar Notas</a></li>
    </ul>
</section>
<?php include_once __DIR__ . "/../includes/footer.php"; ?>
