<?php
// editar_docentes.php (Maneja la inserción y modificación de docentes)
include 'conexion.php'; // Incluimos la conexión

$mensaje = "";
$docente_a_editar = null;
$es_edicion = false;

// 1. Lógica: Cargar datos si es una EDICIÓN
if (isset($_GET['id'])) {
    $id_editar = $_GET['id'];
    $es_edicion = true;
    
    $sql_select = "SELECT id_docente, nombre, apellido, especialidad, telefono, fecha_cont FROM docentes WHERE id_docente = ?";
    $stmt = $pdo->prepare($sql_select);
    $stmt->execute([$id_editar]);
    $docente_a_editar = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$docente_a_editar) {
        $mensaje = "⚠️ Docente no encontrado.";
    }
}

// 2. Lógica: Procesar el formulario POST (Insertar o Actualizar)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Recoger y limpiar datos, usando los nombres exactos de la tabla
    $id = $_POST['id_docente'] ?? null;
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $especialidad = trim($_POST['especialidad']);
    $telefono = trim($_POST['telefono']);
    $fecha_cont = trim($_POST['fecha_cont']);

    if ($id) {
        // ACTUALIZACIÓN (UPDATE)
        $sql = "UPDATE docentes SET nombre=?, apellido=?, especialidad=?, telefono=?, fecha_cont=? WHERE id_docente=?";
        $parametros = [$nombre, $apellido, $especialidad, $telefono, $fecha_cont, $id];
        $accion_texto = "actualizado";
    } else {
        // INSERCIÓN (INSERT)
        $sql = "INSERT INTO docentes (nombre, apellido, especialidad, telefono, fecha_cont) 
                VALUES (?, ?, ?, ?, ?)";
        $parametros = [$nombre, $apellido, $especialidad, $telefono, $fecha_cont];
        $accion_texto = "añadido";
    }

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametros);
        $mensaje_exito = "✅ Docente **{$nombre} {$apellido}** {$accion_texto} con éxito.";
        
        // Redirigir a la lista tras guardar para evitar reenvío de formulario
        // Pasamos el mensaje por URL para que docentes.php lo muestre
        header("Location: docentes.php?mensaje=" . urlencode($mensaje_exito));
        exit();

    } catch (PDOException $e) {
        $mensaje = "❌ Error al {$accion_texto} docente: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $es_edicion ? 'Editar Docente' : 'Añadir Docente'; ?></title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <?php include 'index.html'; // Incluimos el menú ?>

    <div class="contenido">
        <h2><?php echo $es_edicion ? '✏️ Editar Docente' : '➕ Añadir Nuevo Docente'; ?></h2>
        
        <?php if (!empty($mensaje)): ?>
            <div class="error"><?php echo $mensaje; ?></div>
        <?php endif; ?>

        <form method="POST" action="editar_docentes.php">
            
            <input type="hidden" name="id_docente" value="<?php echo htmlspecialchars($docente_a_editar['id_docente'] ?? ''); ?>">
<label>id:</label><input type="text" name="id" value="<?php echo htmlspecialchars($docente_a_editar['id'] ?? ''); ?>" required>
            <label>Nombre:</label><input type="text" name="nombre" value="<?php echo htmlspecialchars($docente_a_editar['nombre'] ?? ''); ?>" required>
            <label>Apellido:</label><input type="text" name="apellido" value="<?php echo htmlspecialchars($docente_a_editar['apellido'] ?? ''); ?>" required>
            <label>Especialidad:</label><input type="text" name="especialidad" value="<?php echo htmlspecialchars($docente_a_editar['especialidad'] ?? ''); ?>">
            <label>Teléfono:</label><input type="text" name="telefono" value="<?php echo htmlspecialchars($docente_a_editar['telefono'] ?? ''); ?>">
            <label>Fecha Cont.:</label><input type="date" name="fecha_cont" value="<?php echo htmlspecialchars($docente_a_editar['fecha_cont'] ?? ''); ?>" placeholder="AAAA-MM-DD">
            
            <br><br>
            <input type="submit" value="<?php echo $es_edicion ? 'Guardar Cambios' : 'Guardar Docente'; ?>">
            <a href="docentes.php" class="cancelar-btn">Cancelar y Volver</a>
        </form>
    </div>

    <style>
        .cancelar-btn { margin-left: 10px; color: #dc3545; text-decoration: none; border: 1px solid #dc3545; padding: 8px 10px; border-radius: 4px; }
    </style>
</body>
</html>