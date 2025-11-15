<?php
// editar_materias.php (Maneja la inserción y modificación de materias)
include 'conexion.php'; // Incluimos la conexión

$mensaje = "";
$materia_a_editar = null;
$es_edicion = false;

// 1. Lógica: Cargar datos si es una EDICIÓN
if (isset($_GET['id'])) {
    $id_editar = $_GET['id'];
    $es_edicion = true;
    
    $sql_select = "SELECT id_materia, nombre, descripcion, creditos, horas FROM materias WHERE id_materia = ?";
    $stmt = $pdo->prepare($sql_select);
    $stmt->execute([$id_editar]);
    $materia_a_editar = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$materia_a_editar) {
        $mensaje = "⚠️ Materia no encontrada.";
    }
}

// 2. Lógica: Procesar el formulario POST (Insertar o Actualizar)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Recoger y limpiar datos
    $id = $_POST['id_materia'] ?? null;
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $creditos = trim($_POST['creditos']);
    $horas = trim($_POST['horas']);

    if ($id) {
        // ACTUALIZACIÓN (UPDATE)
        $sql = "UPDATE materias SET nombre=?, descripcion=?, creditos=?, horas=? WHERE id_materia=?";
        $parametros = [$nombre, $descripcion, $creditos, $horas, $id];
        $accion_texto = "actualizada";
    } else {
        // INSERCIÓN (INSERT)
        $sql = "INSERT INTO materias (nombre, descripcion, creditos, horas) 
                VALUES (?, ?, ?, ?)";
        $parametros = [$nombre, $descripcion, $creditos, $horas];
        $accion_texto = "añadida";
    }

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametros);
        $mensaje_exito = "✅ Materia **{$nombre}** {$accion_texto} con éxito.";
        
        // Redirigir a la lista tras guardar para evitar reenvío de formulario
        header("Location: materias.php?mensaje=" . urlencode($mensaje_exito));
        exit();

    } catch (PDOException $e) {
        $mensaje = "❌ Error al {$accion_texto} materia: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $es_edicion ? 'Editar Materia' : 'Añadir Materia'; ?></title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <?php include 'index.html'; // Incluimos el menú ?>

    <div class="contenido">
        <h2><?php echo $es_edicion ? '✏️ Editar Materia' : '➕ Añadir Nueva Materia'; ?></h2>
        
        <?php if (!empty($mensaje)): ?>
            <div class="error"><?php echo $mensaje; ?></div>
        <?php endif; ?>

        <form method="POST" action="editar_materias.php">
            
            <input type="hidden" name="id_materia" value="<?php echo htmlspecialchars($materia_a_editar['id_materia'] ?? ''); ?>">

            <label>Nombre:</label><input type="text" name="nombre" value="<?php echo htmlspecialchars($materia_a_editar['nombre'] ?? ''); ?>" required>
            <label>Descripción:</label><input type="text" name="descripcion" value="<?php echo htmlspecialchars($materia_a_editar['descripcion'] ?? ''); ?>">
            <label>Créditos:</label><input type="number" name="creditos" value="<?php echo htmlspecialchars($materia_a_editar['creditos'] ?? ''); ?>" required>
            <label>Horas:</label><input type="number" name="horas" value="<?php echo htmlspecialchars($materia_a_editar['horas'] ?? ''); ?>" required>
            
            <br><br>
            <input type="submit" value="<?php echo $es_edicion ? 'Guardar Cambios' : 'Guardar Materia'; ?>">
            <a href="materias.php" class="cancelar-btn">Cancelar y Volver</a>
        </form>
    </div>

    <style>
        .cancelar-btn { margin-left: 10px; color: #dc3545; text-decoration: none; border: 1px solid #dc3545; padding: 8px 10px; border-radius: 4px; }
    </style>
</body>
</html>