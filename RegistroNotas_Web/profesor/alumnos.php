<?php
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../config/conexion.php";
include_once __DIR__ . "/../includes/header.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = trim($_POST['codigo'] ?? '');
    $nombres = trim($_POST['nombres'] ?? '');
    $apellidos = trim($_POST['apellidos'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($codigo !== '' && $nombres !== '' && $apellidos !== '') {
        $sql = "INSERT INTO alumnos (codigo, nombres, apellidos, email) VALUES (?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssss", $codigo, $nombres, $apellidos, $email);
        if ($stmt->execute()) {
            $mensaje = "Alumno registrado correctamente.";
        } else {
            $mensaje = "Error al registrar alumno: " . $conexion->error;
        }
    } else {
        $mensaje = "Código, nombres y apellidos son obligatorios.";
    }
}

$result = $conexion->query("SELECT id_alumno, codigo, nombres, apellidos, email FROM alumnos ORDER BY id_alumno ASC");
?>
<section>
    <h2>Gestión de Alumnos</h2>
    <?php if (!empty($mensaje)): ?>
        <p class="msg"><?php echo htmlspecialchars($mensaje); ?></p>
    <?php endif; ?>

    <h3>Registrar nuevo alumno</h3>
    <form method="POST">
        <label>Código:</label>
        <input type="text" name="codigo" maxlength="12" required>

        <label>Nombres:</label>
        <input type="text" name="nombres" required>

        <label>Apellidos:</label>
        <input type="text" name="apellidos" required>

        <label>Email:</label>
        <input type="email" name="email">

        <button type="submit" class="btn">Guardar</button>
    </form>

    <h3>Listado de alumnos</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Código</th>
                <th>Nombres</th>
                <th>Apellidos</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id_alumno']); ?></td>
                    <td><?php echo htmlspecialchars($row['codigo']); ?></td>
                    <td><?php echo htmlspecialchars($row['nombres']); ?></td>
                    <td><?php echo htmlspecialchars($row['apellidos']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5">No hay alumnos registrados.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>
<?php include_once __DIR__ . "/../includes/footer.php"; ?>
