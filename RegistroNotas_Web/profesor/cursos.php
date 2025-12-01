<?php
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../config/conexion.php";
include_once __DIR__ . "/../includes/header.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $creditos = intval($_POST['creditos'] ?? 0);
    $semestre = trim($_POST['semestre'] ?? '');

    if ($nombre !== '' && $creditos > 0) {
        $sql = "INSERT INTO cursos (nombre, creditos, semestre) VALUES (?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("sis", $nombre, $creditos, $semestre);
        if ($stmt->execute()) {
            $mensaje = "Curso registrado correctamente.";
        } else {
            $mensaje = "Error al registrar curso: " . $conexion->error;
        }
    } else {
        $mensaje = "Nombre y créditos son obligatorios.";
    }
}

$result = $conexion->query("SELECT id_curso, nombre, creditos, semestre FROM cursos ORDER BY id_curso ASC");
?>
<section>
    <h2>Gestión de Cursos</h2>
    <?php if (!empty($mensaje)): ?>
        <p class="msg"><?php echo htmlspecialchars($mensaje); ?></p>
    <?php endif; ?>

    <h3>Registrar nuevo curso</h3>
    <form method="POST">
        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <label>Créditos:</label>
        <input type="number" name="creditos" min="1" required>

        <label>Semestre:</label>
        <input type="text" name="semestre" placeholder="2025-1">

        <button type="submit" class="btn">Guardar</button>
    </form>

    <h3>Listado de cursos</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Créditos</th>
                <th>Semestre</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id_curso']); ?></td>
                    <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($row['creditos']); ?></td>
                    <td><?php echo htmlspecialchars($row['semestre']); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="4">No hay cursos registrados.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>
<?php include_once __DIR__ . "/../includes/footer.php"; ?>
