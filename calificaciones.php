<?php
// calificaciones.php (Muestra la lista de calificaciones y maneja la eliminación)
include 'conexion.php'; // Incluimos la conexión

$mensaje = "";

// 1. Manejo de la acción de ELIMINAR
if (isset($_GET['accion']) && $_GET['accion'] == 'eliminar' && isset($_GET['id'])) {
    $id_eliminar = $_GET['id'];
    $sql_delete = "DELETE FROM calificaciones WHERE id_calificacion = ?";
    
    try {
        $stmt = $pdo->prepare($sql_delete);
        $stmt->execute([$id_eliminar]);
        $mensaje = "✅ Calificación con ID **{$id_eliminar}** eliminada con éxito.";
    } catch (PDOException $e) {
        $mensaje = "❌ Error al eliminar la calificación: " . $e->getMessage();
    }
}

// 2. Lógica de VISUALIZACIÓN (READ)
// Usamos JOIN para obtener los nombres en lugar de solo los IDs
$sql = "
    SELECT 
        c.id_calificacion, c.fecha_captura, c.calificacion,
        a.nombre AS nombre_alumno, a.apellido AS apellido_alumno,
        d.nombre AS nombre_docente,
        m.nombre AS nombre_materia
    FROM calificaciones c
    JOIN alumnos a ON c.id_alumno = a.id_alumno
    JOIN docentes d ON c.id_docente = d.id_docente
    JOIN materias m ON c.id_materia = m.id_materia
    ORDER BY c.fecha_captura DESC
";
$stmt = $pdo->query($sql);
$calificaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Calificaciones</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <?php include 'index.html'; ?>
    
    <div class="contenido">
        <h2>Gestión de Calificaciones</h2>

        <?php 
        // Mostrar mensajes de éxito o error
        if (!empty($mensaje)): 
            $clase = (strpos($mensaje, '❌') !== false) ? 'error' : 'exito';
        ?>
            <div class="<?php echo $clase; ?>">
                <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>
        
        <p>
            <a href="editar_calificaciones.php" class="acciones" style="font-weight: bold; color: green;">➕ Capturar Nueva Calificación</a>
        </p>

        <table>
            <thead>
                <tr>
                    <th>ID Calificación</th>
                    <th>Alumno</th>
                    <th>Materia</th>
                    <th>Calificación</th>
                    <th>Docente</th>
                    <th>Fecha Captura</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($calificaciones as $c): ?>
                <tr>
                    <td><?php echo htmlspecialchars($c['id_calificacion']); ?></td>
                    <td><?php echo htmlspecialchars($c['nombre_alumno'] . ' ' . $c['apellido_alumno']); ?></td>
                    <td><?php echo htmlspecialchars($c['nombre_materia']); ?></td>
                    <td>**<?php echo htmlspecialchars($c['calificacion']); ?>**</td>
                    <td><?php echo htmlspecialchars($c['nombre_docente']); ?></td>
                    <td><?php echo htmlspecialchars($c['fecha_captura']); ?></td>
                    <td class="acciones">
                        <a href="editar_calificaciones.php?id=<?php echo $c['id_calificacion']; ?>">✏️ Editar</a>
                        
                        <a href="calificaciones.php?accion=eliminar&id=<?php echo $c['id_calificacion']; ?>" 
                           onclick="return confirm('¿Seguro que desea eliminar esta calificación?');" style="color: red;">🗑️ Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>