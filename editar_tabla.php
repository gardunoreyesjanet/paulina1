<?php
include 'conexion.php';

$NOMBRE_TABLA = "registro"; 

$mensaje = "";
$registro_a_editar = null;
$es_edicion = false;


if (isset($_GET['id'])) {
    $id_editar = $_GET['id'];
    $es_edicion = true;
    
    $sql_select = "SELECT id_alumno, nombre, edad, telefono FROM {$NOMBRE_TABLA} WHERE id_alumno = ?";
    $stmt = $pdo->prepare($sql_select);
    $stmt->execute([$id_editar]);
    $registro_a_editar = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$registro_a_editar) {
        $mensaje = "⚠️ Registro no encontrado.";
        $es_edicion = false;
    }
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // limpiar datos
    $id = $_POST['id_alumno'] ?? null;
    $nombre = trim($_POST['nombre']);
    $edad = trim($_POST['edad']);
    $telefono = trim($_POST['telefono']);

    if ($id) {
        // actualizar
        $sql = "UPDATE {$NOMBRE_TABLA} SET nombre=?, edad=?, telefono=? WHERE id_alumno=?";
        $parametros = [$nombre, $edad, $telefono, $id];
        $accion_texto = "actualizado";
    } else {
        // insertar
        $sql = "INSERT INTO {$NOMBRE_TABLA} (nombre, edad, telefono) 
                VALUES (?, ?, ?)";
        $parametros = [$nombre, $edad, $telefono];
        $accion_texto = "añadido";
    }

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametros);
        $mensaje_exito = "✅ Registro para **{$nombre}** {$accion_texto} con éxito.";
        
        header("Location: tabla.php?mensaje=" . urlencode($mensaje_exito));
        exit();

    } catch (PDOException $e) {
        $mensaje = "❌ Error al {$accion_texto} el registro: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $es_edicion ? 'Editar Registro' : 'Añadir Registro'; ?></title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <?php include 'index.html';?>

    <div class="contenido">
        <h2><?php echo $es_edicion ? '✏️ Editar Registro' : '➕ Añadir Nuevo Registro'; ?></h2>
        
        <?php if (!empty($mensaje)): ?>
            <div class="error"><?php echo $mensaje; ?></div>
        <?php endif; ?>

        <form method="POST" action="editar_tabla.php">
            
            <input type="hidden" name="id_alumno" value="<?php echo htmlspecialchars($registro_a_editar['id_alumno'] ?? ''); ?>">

            <label>Nombre:</label><input type="text" name="nombre" value="<?php echo htmlspecialchars($registro_a_editar['nombre'] ?? ''); ?>" required>
            <label>Edad:</label><input type="number" name="edad" value="<?php echo htmlspecialchars($registro_a_editar['edad'] ?? ''); ?>" required min="0">
            <label>Teléfono:</label><input type="text" name="telefono" value="<?php echo htmlspecialchars($registro_a_editar['telefono'] ?? ''); ?>">
            
            <br><br>
            <input type="submit" value="<?php echo $es_edicion ? 'Guardar Cambios' : 'Guardar Registro'; ?>">
            <a href="tabla.php" class="cancelar-btn">Cancelar y Volver</a>
        </form>
    </div>

    <style>
        form label { display: inline-block; width: 120px; margin-top: 10px; font-weight: bold; }
        form input[type="text"], form input[type="number"] { padding: 8px; margin-top: 5px; margin-right: 20px; width: 200px; box-sizing: border-box; }
        .cancelar-btn { margin-left: 10px; color: #dc3545; text-decoration: none; border: 1px solid #dc3545; padding: 8px 10px; border-radius: 4px; }
    </style>
</body>
</html>