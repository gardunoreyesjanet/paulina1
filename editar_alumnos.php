<?php
include 'conexion.php';

$mensaje = "";
$es_edicion = false;
$alumno = null;

// Verificar si se está editando un alumno
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $es_edicion = true;

    $sql = "SELECT * FROM alumnos WHERE id_alumno = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $alumno = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$alumno) {
        $mensaje = "⚠ Alumno no encontrado.";
        $es_edicion = false;
    }
} else {
    // Si es nuevo, obtener el próximo ID disponible
    $sql = "SELECT AUTO_INCREMENT FROM information_schema.TABLES 
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'alumnos'";
    $stmt = $pdo->query($sql);
    $prox_id = $stmt->fetchColumn();
}

// Procesar envío del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_alumno = $_POST['id_alumno'] ?? null;
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $direccion = trim($_POST['direccion']);
    $email = trim($_POST['email']);
    $fecha_na = trim($_POST['fecha_na']);
    $telefono = trim($_POST['telefono']);
    $sexo = trim($_POST['sexo']);

    try {
        if ($id_alumno && $es_edicion) {
            // Editar alumno existente
            $sql = "UPDATE alumnos 
                    SET nombre = ?, apellido = ?, direccion = ?, email = ?, fecha_na = ?, telefono = ?, sexo = ? 
                    WHERE id_alumno = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nombre, $apellido, $direccion, $email, $fecha_na, $telefono, $sexo, $id_alumno]);
            $mensaje_exito = "✏ Alumno actualizado correctamente.";
        } else {
            // Insertar nuevo alumno
            $sql = "INSERT INTO alumnos (nombre, apellido, direccion, email, fecha_na, telefono, sexo)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nombre, $apellido, $direccion, $email, $fecha_na, $telefono, $sexo]);

            $id_alumno = $pdo->lastInsertId();
            $mensaje_exito = "✅ Alumno añadido correctamente. ID: $id_alumno";
        }

        header("Location: alumnos.php?mensaje=" . urlencode($mensaje_exito));
        exit();

    } catch (PDOException $e) {
        $mensaje = "❌ Error al guardar el alumno: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $es_edicion ? 'Editar Alumno' : 'Añadir Alumno'; ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include 'index.html'; ?>

<div class="contenido">
    <h2><?php echo $es_edicion ? '✏ Editar Alumno' : '➕ Añadir Nuevo Alumno'; ?></h2>

    <?php if (!empty($mensaje)): ?>
        <div class="error"><?php echo $mensaje; ?></div>
    <?php endif; ?>

    <form method="POST" action="editar_alumnos.php<?php echo $es_edicion ? '?id=' . htmlspecialchars($alumno['id_alumno']) : ''; ?>">

        <label>ID Alumno:</label>
        <input type="text" name="id_alumno" value="<?php echo $es_edicion ? htmlspecialchars($alumno['id_alumno']) : $prox_id; ?>" readonly>
        <br>

        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?php echo htmlspecialchars($alumno['nombre'] ?? ''); ?>" required>

        <label>Apellido:</label>
        <input type="text" name="apellido" value="<?php echo htmlspecialchars($alumno['apellido'] ?? ''); ?>" required>

        <label>Dirección:</label>
        <input type="text" name="direccion" value="<?php echo htmlspecialchars($alumno['direccion'] ?? ''); ?>">

        <label>Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($alumno['email'] ?? ''); ?>">

        <label>Fecha de Nacimiento:</label>
        <input type="date" name="fecha_na" value="<?php echo htmlspecialchars($alumno['fecha_na'] ?? ''); ?>">

        <label>Teléfono:</label>
        <input type="text" name="telefono" value="<?php echo htmlspecialchars($alumno['telefono'] ?? ''); ?>">

        <label>Sexo:</label>
        <select name="sexo" required>
            <option value="">-- Selecciona --</option>
            <option value="H" <?php echo (isset($alumno['sexo']) && $alumno['sexo'] === 'H') ? 'selected' : ''; ?>>Hombre</option>
            <option value="M" <?php echo (isset($alumno['sexo']) && $alumno['sexo'] === 'M') ? 'selected' : ''; ?>>Mujer</option>
        </select>

        <br><br>
        <input type="submit" value="<?php echo $es_edicion ? 'Guardar Cambios' : 'Guardar Alumno'; ?>">
        <a href="alumnos.php" class="cancelar-btn">Cancelar</a>
    </form>
</div>

<style>
form label {
    display: inline-block;
    width: 150px;
    margin-top: 10px;
    font-weight: bold;
}
form input[type="text"], form input[type="email"], form input[type="date"], form select {
    padding: 8px;
    margin-top: 5px;
    margin-right: 20px;
    width: 220px;
    box-sizing: border-box;
}
.cancelar-btn {
    margin-left: 10px;
    color: #dc3545;
    text-decoration: none;
    border: 1px solid #dc3545;
    padding: 8px 10px;
    border-radius: 4px;
}
</style>
</body>
</html>