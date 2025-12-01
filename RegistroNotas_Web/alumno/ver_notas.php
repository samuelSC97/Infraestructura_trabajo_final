<?php
require_once __DIR__ . "/../config/conexion.php";
include_once __DIR__ . "/../includes/header.php";

$codigo = trim($_GET['codigo'] ?? '');
$notas = null;
if ($codigo !== '') {
    $stmt = $conexion->prepare("
        SELECT a.codigo, a.nombres AS alumno, c.nombre AS curso, e.nombre AS evaluacion, n.nota
        FROM notas n
        JOIN alumnos a ON n.id_alumno = a.id_alumno
        JOIN evaluaciones e ON n.id_evaluacion = e.id_evaluacion
        JOIN cursos c ON e.id_curso = c.id_curso
        WHERE a.codigo = ?
        ORDER BY c.nombre, e.nombre
    ");
    $stmt->bind_param("s", $codigo);
    $stmt->execute();
    $notas = $stmt->get_result();
}
?>
<section>
    <h2>Consulta de Notas por Alumno</h2>
    <form method="GET">
        <label for="codigo">Código de alumno:</label>
        <input type="text" name="codigo" id="codigo" value="<?php echo htmlspecialchars($codigo); ?>" required>
        <button type="submit" class="btn">Buscar</button>
    </form>

    <?php if ($codigo !== ''): ?>
        <h3>Resultados para: <?php echo htmlspecialchars($codigo); ?></h3>
        <table>
            <thead>
                <tr>
                    <th>Alumno</th>
                    <th>Curso</th>
                    <th>Evaluación</th>
                    <th>Nota</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($notas && $notas->num_rows > 0): ?>
                <?php while ($n = $notas->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($n['alumno']); ?></td>
                        <td><?php echo htmlspecialchars($n['curso']); ?></td>
                        <td><?php echo htmlspecialchars($n['evaluacion']); ?></td>
                        <td><?php echo htmlspecialchars($n['nota']); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4">No se encontraron notas para este código.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
<?php include_once __DIR__ . "/../includes/footer.php"; ?>
