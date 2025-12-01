<?php
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../config/conexion.php";
include_once __DIR__ . "/../includes/header.php";

// Cargar alumnos y cursos
$alumnos = $conexion->query("SELECT id_alumno, codigo, nombres, apellidos FROM alumnos ORDER BY codigo ASC");
$cursos  = $conexion->query("SELECT id_curso, nombre FROM cursos ORDER BY nombre ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_alumno = intval($_POST['id_alumno'] ?? 0);
    $id_curso = intval($_POST['id_curso'] ?? 0);
    $fecha = $_POST['fecha_matricula'] ?? date('Y-m-d');

    if ($id_alumno > 0 && $id_curso > 0) {
        $sql = "INSERT INTO matriculas (id_alumno, id_curso, fecha_matricula) VALUES (?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("iis", $id_alumno, $id_curso, $fecha);
        if ($stmt->execute()) {
            $mensaje = "Matrícula registrada correctamente.";
        } else {
            $mensaje = "Error al registrar matrícula: " . $conexion->error;
        }
    } else {
        $mensaje = "Debe seleccionar un alumno y un curso.";
    }
}

$matriculas = $conexion->query("
    SELECT m.id_matricula, a.codigo, a.nombres AS alumno, c.nombre AS curso, m.fecha_matricula
    FROM matriculas m
    JOIN alumnos a ON m.id_alumno = a.id_alumno
    JOIN cursos c ON m.id_curso = c.id_curso
    ORDER BY m.id_matricula DESC
");
?>
<section>
    <h2>Gestión de Matrículas</h2>
    <?php if (!empty($mensaje)): ?>
        <p class="msg"><?php echo htmlspecialchars($mensaje); ?></p>
    <?php endif; ?>

    <h3>Registrar nueva matrícula</h3>
    <form method="POST">
        <label>Alumno:</label>
        <select name="id_alumno" required>
            <option value="">Seleccione...</option>
            <?php if ($alumnos && $alumnos->num_rows > 0): ?>
                <?php while ($a = $alumnos->fetch_assoc()): ?>
                    <option value="<?php echo $a['id_alumno']; ?>">
                        <?php echo htmlspecialchars($a['codigo'] . " - " . $a['nombres'] . " " . $a['apellidos']); ?>
                    </option>
                <?php endwhile; ?>
            <?php endif; ?>
        </select>

        <label>Curso:</label>
        <select name="id_curso" required>
            <option value="">Seleccione...</option>
            <?php if ($cursos && $cursos->num_rows > 0): ?>
                <?php while ($c = $cursos->fetch_assoc()): ?>
                    <option value="<?php echo $c['id_curso']; ?>">
                        <?php echo htmlspecialchars($c['nombre']); ?>
                    </option>
                <?php endwhile; ?>
            <?php endif; ?>
        </select>

        <label>Fecha de matrícula:</label>
        <input type="date" name="fecha_matricula" value="<?php echo date('Y-m-d'); ?>">

        <button type="submit" class="btn">Guardar</button>
    </form>

    <h3>Listado de matrículas</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Alumno</th>
                <th>Curso</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($matriculas && $matriculas->num_rows > 0): ?>
            <?php while ($m = $matriculas->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($m['id_matricula']); ?></td>
                    <td><?php echo htmlspecialchars($m['codigo'] . " - " . $m['alumno']); ?></td>
                    <td><?php echo htmlspecialchars($m['curso']); ?></td>
                    <td><?php echo htmlspecialchars($m['fecha_matricula']); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="4">No hay matrículas registradas.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>
<?php include_once __DIR__ . "/../includes/footer.php"; ?>
