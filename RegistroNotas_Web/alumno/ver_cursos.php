<?php
require_once __DIR__ . "/../config/conexion.php";
include_once __DIR__ . "/../includes/header.php";

$cursos = $conexion->query("SELECT nombre, creditos, semestre FROM cursos ORDER BY semestre, nombre");
?>
<section>
    <h2>Listado de Cursos</h2>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Créditos</th>
                <th>Semestre</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($cursos && $cursos->num_rows > 0): ?>
            <?php while ($c = $cursos->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($c['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($c['creditos']); ?></td>
                    <td><?php echo htmlspecialchars($c['semestre']); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="3">No hay cursos registrados.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>
<?php include_once __DIR__ . "/../includes/footer.php"; ?>
