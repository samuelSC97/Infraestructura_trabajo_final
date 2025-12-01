<?php
require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../config/conexion.php";
include_once __DIR__ . "/../includes/header.php";

// Insertar nuevo profesor
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dni = trim($_POST['dni'] ?? '');
    $nombres = trim($_POST['nombres'] ?? '');
    $apellidos = trim($_POST['apellidos'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($dni !== '' && $nombres !== '' && $apellidos !== '') {
        $sql = "INSERT INTO profesores (dni, nombres, apellidos, email) VALUES (?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssss", $dni, $nombres, $apellidos, $email);
        if ($stmt->execute()) {
            $mensaje = "Profesor registrado correctamente.";
        } else {
            $mensaje = "Error al registrar profesor: " . $conexion->error;
        }
    } else {
        $mensaje = "DNI, nombres y apellidos son obligatorios.";
    }
}

// Listar profesores
$result = $conexion->query("SELECT id_profesor, dni, nombres, apellidos, email FROM profesores ORDER BY id_profesor ASC");
?>
<section>
    <h2>Gestión de Profesores</h2>
    <?php if (!empty($mensaje)): ?>
        <p class="msg"><?php echo htmlspecialchars($mensaje); ?></p>
    <?php endif; ?>

    <h3>Registrar nuevo profesor</h3>
    <form method="POST">
        <label>DNI:</label>
        <input type="text" name="dni" maxlength="8" required>

        <label>Nombres:</label>
        <input type="text" name="nombres" required>

        <label>Apellidos:</label>
        <input type="text" name="apellidos" required>

        <label>Email:</label>
        <input type="email" name="email">

        <button type="submit" class="btn">Guardar</button>
    </form>

    <h3>Listado de profesores</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>DNI</th>
                <th>Nombres</th>
                <th>Apellidos</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id_profesor']); ?></td>
                    <td><?php echo htmlspecialchars($row['dni']); ?></td>
                    <td><?php echo htmlspecialchars($row['nombres']); ?></td>
                    <td><?php echo htmlspecialchars($row['apellidos']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5">No hay profesores registrados.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>
<?php include_once __DIR__ . "/../includes/footer.php"; ?>
