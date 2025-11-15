<?php

include 'conexion.php'; 

$mensaje = "";
$calificacion_a_editar = null;
$es_edicion = false;


$alumnos = $pdo->query("SELECT id_alumno, nombre, apellido FROM alumnos ORDER BY apellido")->fetchAll(PDO::FETCH_ASSOC);
$docentes = $pdo->query("SELECT id_docente, nombre, apellido FROM docentes ORDER BY apellido")->fetchAll(PDO::FETCH_ASSOC);
$materias = $pdo->query("SELECT id_materia, nombre FROM materias ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);


if (isset($_GET['id'])) {
    $id_editar = $_GET['id'];
    $es_edicion = true;
    
    $sql_select = "SELECT id_calificacion, fecha_captura, id_docente, id_materia, id_alumno, calificacion FROM calificaciones WHERE id_calificacion = ?";
    $stmt = $pdo->prepare($sql_select);
    $stmt->execute([$id_editar]);
    $calificacion_a_editar = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$calificacion_a_editar) {
        $mensaje = "⚠️ Calificación no encontrada.";
        $es_edicion = false;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
 
    $id = $_POST['id_calificacion'] ?? null;

    $fecha_captura = trim($_POST['fecha_captura']) ?: date('Y-m-d'); 
    $id_docente = trim($_POST['id_docente']);
    $id_materia = trim($_POST['id_materia']);
    $id_alumno = trim($_POST['id_alumno']);
    $calificacion = trim($_POST['calificacion']);

    if ($id) {
     
        $sql = "UPDATE calificaciones SET fecha_captura=?, id_docente=?, id_materia=?, id_alumno=?, calificacion=? WHERE id_calificacion=?";
        $parametros = [$fecha_captura, $id_docente, $id_materia, $id_alumno, $calificacion, $id];
        $accion_texto = "actualizada";
    } else {
        
        $sql = "INSERT INTO calificaciones (fecha_captura, id_docente, id_materia, id_alumno, calificacion) 
                VALUES (?, ?, ?, ?, ?)";
        $parametros = [$fecha_captura, $id_docente, $id_materia, $id_alumno, $calificacion];
        $accion_texto = "añadida";
    }

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametros);
        $mensaje_exito = "✅ Calificación {$calificacion} {$accion_texto} con éxito.";
        
        
        header("Location: calificaciones.php?mensaje=" . urlencode($mensaje_exito));
        exit();

    } catch (PDOException $e) {
        $mensaje = "❌ Error al {$accion_texto} la calificación: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $es_edicion ? 'Editar Calificación' : 'Capturar Calificación'; ?></title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <?php include 'index.html';?>

    <div class="contenido">
        <h2><?php echo $es_edicion ? '✏️ Editar Calificación' : '➕ Capturar Nueva Calificación'; ?></h2>
        
        <?php if (!empty($mensaje)): ?>
            <div class="error"><?php echo $mensaje; ?></div>
        <?php endif; ?>

        <form method="POST" action="editar_calificaciones.php">
            
            <input type="hidden" name="id_calificacion" value="<?php echo htmlspecialchars($calificacion_a_editar['id_calificacion'] ?? ''); ?>">

            <label for="id_alumno">Alumno:</label>
            <select id="id_alumno" name="id_alumno" required>
                <option value="">-- Selecciona un Alumno --</option>
                <?php foreach ($alumnos as $alumno): 
                    $selected = ($calificacion_a_editar && $calificacion_a_editar['id_alumno'] == $alumno['id_alumno']) ? 'selected' : '';
                ?>
                    <option value="<?php echo $alumno['id_alumno']; ?>" <?php echo $selected; ?>>
                        <?php echo htmlspecialchars("{$alumno['apellido']} {$alumno['nombre']} ({$alumno['id_alumno']})"); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            
            <label for="id_materia">Materia:</label>
            <select id="id_materia" name="id_materia" required>
                <option value="">-- Selecciona una Materia --</option>
                <?php foreach ($materias as $materia): 
                    $selected = ($calificacion_a_editar && $calificacion_a_editar['id_materia'] == $materia['id_materia']) ? 'selected' : '';
                ?>
                    <option value="<?php echo $materia['id_materia']; ?>" <?php echo $selected; ?>>
                        <?php echo htmlspecialchars("{$materia['nombre']} ({$materia['id_materia']})"); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="id_docente">Docente:</label>
            <select id="id_docente" name="id_docente" required>
                <option value="">-- Selecciona un Docente --</option>
                <?php foreach ($docentes as $docente): 
                    $selected = ($calificacion_a_editar && $calificacion_a_editar['id_docente'] == $docente['id_docente']) ? 'selected' : '';
                ?>
                    <option value="<?php echo $docente['id_docente']; ?>" <?php echo $selected; ?>>
                        <?php echo htmlspecialchars("{$docente['apellido']} {$docente['nombre']} ({$docente['id_docente']})"); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            
            <label for="calificacion">Calificación:</label>
            <input type="number" id="calificacion" name="calificacion" step="0.1" min="0" max="10" 
                   value="<?php echo htmlspecialchars($calificacion_a_editar['calificacion'] ?? ''); ?>" required>
            
            <label for="fecha_captura">Fecha Captura:</label>
            <input type="date" id="fecha_captura" name="fecha_captura" 
                   value="<?php echo htmlspecialchars($calificacion_a_editar['fecha_captura'] ?? date('Y-m-d')); ?>">
            
            <br><br>
            <input type="submit" value="<?php echo $es_edicion ? 'Guardar Cambios' : 'Capturar Calificación'; ?>">
            <a href="calificaciones.php" class="cancelar-btn">Cancelar y Volver</a>
        </form>
    </div>
    <style>
        form select { width: 300px; padding: 8px; margin-top: 5px; margin-right: 20px; box-sizing: border-box; display: inline-block;}
        form label { display: inline-block; width: 120px; margin-top: 10px; font-weight: bold; }
        .cancelar-btn { margin-left: 10px; color: #dc3545; text-decoration: none; border: 1px solid #dc3545; padding: 8px 10px; border-radius: 4px; }
    </style>
</body>
</html>