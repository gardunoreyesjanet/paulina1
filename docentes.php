<?php

include 'conexion.php'; 


$mensaje = "";


if (isset($_GET['accion']) && $_GET['accion'] == 'eliminar' && isset($_GET['id'])) {
    $id_eliminar = $_GET['id'];
    $sql_delete = "DELETE FROM docentes WHERE id_docente = ?";
    
    try {
        $stmt = $pdo->prepare($sql_delete);
        $stmt->execute([$id_eliminar]);
        $mensaje = "✅ Docente con ID **{$id_eliminar}** eliminado con éxito.";
    } catch (PDOException $e) {
        $mensaje = "❌ Error al eliminar docente: " . $e->getMessage();
    }
}


$sql = "SELECT id_docente, nombre, apellido, especialidad, telefono, fecha_cont FROM docentes ORDER BY id_docente ASC";
$stmt = $pdo->query($sql);
$docentes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Docentes</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <?php include 'index.html';  ?>
    
    <div class="contenido">
        <h2>Gestión de Docentes</h2>

        <?php 
        
        if (!empty($mensaje)): 
            $clase = (strpos($mensaje, '❌') !== false) ? 'error' : 'exito';
        ?>
            <div class="<?php echo $clase; ?>">
                <?php echo $mensaje; ?>
            </div>
        <?php endif; ?>
        
        <p>
            <a href="editar_docentes.php" class="acciones" style="font-weight: bold; color: green;">➕ Añadir Nuevo Docente</a>
        </p>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Especialidad</th>
                    <th>Teléfono</th>
                    <th>Fecha Contratación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($docentes as $docente): ?>
                <tr>
                    <td><?php echo htmlspecialchars($docente['id_docente']); ?></td>
                    <td><?php echo htmlspecialchars($docente['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($docente['apellido']); ?></td>
                    <td><?php echo htmlspecialchars($docente['especialidad']); ?></td>
                    <td><?php echo htmlspecialchars($docente['telefono']); ?></td>
                    <td><?php echo htmlspecialchars($docente['fecha_cont']); ?></td>
                    <td class="acciones">
                        <a href="editar_docentes.php?id=<?php echo $docente['id_docente']; ?>">✏️ Editar</a>
                        
                        <a href="docentes.php?accion=eliminar&id=<?php echo $docente['id_docente']; ?>" 
                           onclick="return confirm('¿Seguro que desea eliminar a <?php echo addslashes($docente['nombre'] . ' ' . $docente['apellido']); ?>?');" style="color: red;">🗑️ Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>