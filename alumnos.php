<?php
include 'conexion.php';

$mensaje = "";

if (isset($_GET['mensaje'])) {
    $mensaje = urldecode($_GET['mensaje']);
}

// 2. Manejo de la acción de ELIMINAR
if (isset($_GET['accion']) && $_GET['accion'] == 'eliminar' && isset($_GET['id'])) {
    $id_eliminar = $_GET['id'];
    $sql_delete = "DELETE FROM alumnos WHERE id_alumno = ?";
    
    try {
        $stmt = $pdo->prepare($sql_delete);
        $stmt->execute([$id_eliminar]);
        // Redirigimos para limpiar la URL y mostrar el mensaje
        header("Location: alumnos.php?mensaje=" . urlencode("✅ Alumno con ID **{$id_eliminar}** eliminado con éxito."));
        exit();
    } catch (PDOException $e) {
        $mensaje = "❌ Error al eliminar alumno: " . $e->getMessage();
    }
}

// 3. Lógica de VISUALIZACIÓN (READ)
$sql = "SELECT id_alumno, nombre, apellido, direccion, email, telefono, sexo, fecha_na FROM alumnos ORDER BY id_alumno ASC";
$stmt = $pdo->query($sql);
$alumnos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Alumnos</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <?php include 'index.html'; // Incluimos la barra de navegación ?>
    
    <div class="contenido">
        <h2>Gestión de Alumnos</h2>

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
            <a href="editar_alumnos.php" class="acciones" style="font-weight: bold; color: green;">➕ Añadir Nuevo Alumno</a>
        </p>

        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Email</th>
                        <th>Teléfono</th>
                        <th>Sexo</th>
                        <th>F. Nacimiento</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alumnos as $alumno): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($alumno['id_alumno']); ?></td>
                        <td><?php echo htmlspecialchars($alumno['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($alumno['apellido']); ?></td>
                        <td><?php echo htmlspecialchars($alumno['email']); ?></td>
                        <td><?php echo htmlspecialchars($alumno['telefono']); ?></td>
                        <td><?php echo htmlspecialchars($alumno['sexo']); ?></td>
                        <td><?php echo htmlspecialchars($alumno['fecha_na']); ?></td>
                        <td class="acciones">
                            <a href="editar_alumnos.php?id=<?php echo $alumno['id_alumno']; ?>">✏️ Editar</a>
                            
                            <a href="alumnos.php?accion=eliminar&id=<?php echo $alumno['id_alumno']; ?>" 
                               onclick="return confirm('¿Seguro que desea eliminar a <?php echo addslashes($alumno['nombre'] . ' ' . $alumno['apellido']); ?>?');" style="color: red;">🗑️ Eliminar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>