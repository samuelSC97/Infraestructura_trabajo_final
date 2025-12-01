<?php
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../config/conexion.php";
include_once __DIR__ . "/../includes/header.php";

$mensaje = "";

// Cargar alumnos
$alumnos = $conexion->query("
    SELECT id_alumno, codigo, nombres, apellidos
    FROM alumnos
    ORDER BY codigo
");

// Cargar evaluaciones
$evaluaciones = $conexion->query("
    SELECT e.id_evaluacion, e.nombre AS eval_nombre, c.nombre AS curso_nombre
    FROM evaluaciones e
    JOIN cursos c ON e.id_curso = c.id_curso
    ORDER BY c.nombre, e.nombre
");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_alumno = intval($_POST['id_alumno'] ?? 0);
    $id_evaluacion = intval($_POST['id_evaluacion'] ?? 0);
    $nota = floatval($_POST['nota'] ?? -1);

    if ($id_alumno > 0 && $id_evaluacion > 0 && $nota >= 0 && $nota <= 20) {

        // ✅ VERIFICAR SI YA EXISTE NOTA
        $verificar = $conexion->prepare("
            SELECT id_nota
            FROM notas
            WHERE id_alumno = ? AND id_evaluacion = ?
            LIMIT 1
        ");
        $verificar->bind_param("ii", $id_alumno, $id_evaluacion);
        $verificar->execute();
        $existe = $verificar->get_result();

        if ($existe->num_rows > 0) {
            // ❌ YA EXISTE
            $mensaje = "⚠️ La nota para esta evaluación ya fue registrada.";
        } else {
            // ✅ INSERTAR
            $insert = $conexion->prepare("
                INSERT INTO notas (id_alumno, id_evaluacion, nota)
                VALUES (?, ?, ?)
            ");
            $insert->bind_param("iid", $id_alumno, $id_evaluacion, $nota);

            if ($insert->execute()) {
                $mensaje = "✅ Nota registrada correctamente.";
            } else {
                $mensaje = "❌ Error al registrar la nota.";
            }
        }

    } else {
        $mensaje = "⚠️ Datos inválidos. Verifica la información.";
    }
}

// Listar notas
$notas = $conexion->query("
    SELECT n.id_nota,
           a.codigo,
           CONCAT(a.nombres, ' ', a.apellidos) AS alumno,
           c.nombre AS curso,
           e.nombre AS evaluacion,
           n.nota
    FROM notas n
    JOIN alumnos a ON n.id_alumno = a.id_alumno
    JOIN evaluaciones e ON n.id_evaluacion = e.id_evaluacion
    JOIN cursos c ON e.id_curso = c.id_curso
    ORDER BY a.codigo, c.nombre
");
?>

<section>
    <h2>Gestión de Notas</h2>

    <?php if (!empty($mensaje)): ?>
        <p class="msg"><?php echo htmlspecialchars($mensaje); ?></p>
    <?php endif; ?>

    <h3>Registrar nota</h3>
    <form method="POST">

        <label>Alumno:</label>
        <select name="id_alumno" required>
            <option value="">Seleccione alumno</option>
            <?php while ($a = $alumnos->fetch_assoc()): ?>
                <option value="<?php echo $a['id_alumno']; ?>">
                    <?php echo htmlspecialchars($a['codigo']." - ".$a['nombres']." ".$a['apellidos']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Evaluación:</label>
        <select name="id_evaluacion" required>
            <option value="">Seleccione evaluación</option>
            <?php while ($e = $evaluaciones->fetch_assoc()): ?>
                <option value="<?php echo $e['id_evaluacion']; ?>">
                    <?php echo htmlspecialchars($e['curso_nombre']." - ".$e['eval_nombre']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Nota (0–20):</label>
        <input type="number" name="nota" min="0" max="20" step="0.1" required>

        <button type="submit" class="btn">Guardar</button>
    </form>

    <h3>Listado de notas</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Alumno</th>
                <th>Curso</th>
                <th>Evaluación</th>
                <th>Nota</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($notas->num_rows > 0): ?>
            <?php while ($n = $notas->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $n['id_nota']; ?></td>
                    <td><?php echo htmlspecialchars($n['codigo']." - ".$n['alumno']); ?></td>
                    <td><?php echo htmlspecialchars($n['curso']); ?></td>
                    <td><?php echo htmlspecialchars($n['evaluacion']); ?></td>
                    <td><?php echo htmlspecialchars($n['nota']); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5">No hay notas registradas.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>

<?php include_once __DIR__ . "/../includes/footer.php"; ?>
