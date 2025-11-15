<?php
// materias.php (Muestra la lista de materias y maneja la eliminación)
include 'conexion.php'; // Incluimos la conexión

// Inicializamos el mensaje de estado
$mensaje = "";

// 1. Manejo de la acción de ELIMINAR
if (isset($_GET['accion']) && $_GET['accion'] == 'eliminar' && isset($_GET['id'])) {
    $id_eliminar = $_GET['id'];
    $sql_delete = "DELETE FROM materias WHERE id_materia = ?";
    
    try {
        $stmt = $pdo->prepare($sql_delete);
        $stmt->execute([$id_eliminar]);
        $mensaje = "✅ Materia con ID **{$id_eliminar}** eliminada con éxito.";
    } catch (PDOException $e) {
        $mensaje = "❌ Error al eliminar materia: " . $e->getMessage();
    }
}


$sql = "SELECT id_materia, nombre, descripcion, creditos, horas FROM materias ORDER BY id_materia ASC";
$stmt = $pdo->query($sql);
$materias = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Materias</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <?php include 'index.html'; // barra de navegación ?>
    
    <div class="contenido">
        <h2>Gestión de Materias</h2>

        <?php 
        // Mostrar mensajes de correcto o error
        if (!empty($mensaje)): 
            $clase = (strpos($mensaje, '❌') !== false) ? 'error' : 'exito';
        ?>
            <div class="<?php echo $clase; ?>">
                <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>
        
        <p>
            <a href="editar_materias.php" class="acciones" style="font-weight: bold; color: green;">➕ Añadir Nueva Materia</a>
        </p>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Créditos</th>
                    <th>Horas</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($materias as $materia): ?>
                <tr>
                    <td><?php echo htmlspecialchars($materia['id_materia']); ?></td>
                    <td><?php echo htmlspecialchars($materia['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($materia['descripcion']); ?></td>
                    <td><?php echo htmlspecialchars($materia['creditos']); ?></td>
                    <td><?php echo htmlspecialchars($materia['horas']); ?></td>
                    <td class="acciones">
                        <a href="editar_materias.php?id=<?php echo $materia['id_materia']; ?>">✏️ Editar</a>
                        
                        <a href="materias.php?accion=eliminar&id=<?php echo $materia['id_materia']; ?>" 
                           onclick="return confirm('¿Seguro que desea eliminar la materia <?php echo addslashes($materia['nombre']); ?>?');" style="color: red;">🗑️ Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>