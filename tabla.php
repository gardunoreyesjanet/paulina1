<?php
// tabla.php (Muestra la lista de registros y maneja la eliminación)
include 'conexion.php'; // Incluimos la conexión

$NOMBRE_TABLA = "tabla"; // Usamos 'registro' como nombre de tabla de ejemplo

$mensaje = "";

// 1. Manejo de mensajes de redirección
if (isset($_GET['mensaje'])) {
    $mensaje = urldecode($_GET['mensaje']);
}

// 2. Manejo de la acción de ELIMINAR
if (isset($_GET['accion']) && $_GET['accion'] == 'eliminar' && isset($_GET['id'])) {
    $id_eliminar = $_GET['id'];
    $sql_delete = "DELETE FROM {$NOMBRE_TABLA} WHERE id_alumno = ?";
    
    try {
        $stmt = $pdo->prepare($sql_delete);
        $stmt->execute([$id_eliminar]);
        
        // Redirigimos para limpiar la URL y mostrar el mensaje
        header("Location: tabla.php?mensaje=" . urlencode("✅ Registro con ID **{$id_eliminar}** eliminado con éxito."));
        exit();
    } catch (PDOException $e) {
        $mensaje = "❌ Error al eliminar el registro: " . $e->getMessage();
    }
}

// 3. Lógica de VISUALIZACIÓN (READ)
$sql = "SELECT id_alumno, nombre, edad, telefono FROM {$NOMBRE_TABLA} ORDER BY id_alumno ASC";
$stmt = $pdo->query($sql);
$registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Tabla de Prueba</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <?php include 'index.html'; // Incluimos la barra de navegación ?>
    
    <div class="contenido">
        <h2>Gestión de Tabla de Prueba (<?php echo $NOMBRE_TABLA; ?>)</h2>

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
            <a href="editar_tabla.php" class="acciones" style="font-weight: bold; color: green;">➕ Añadir Nuevo Registro</a>
        </p>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Edad</th>
                    <th>Teléfono</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($registros as $registro): ?>
                <tr>
                    <td><?php echo htmlspecialchars($registro['id_alumno']); ?></td>
                    <td><?php echo htmlspecialchars($registro['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($registro['edad']); ?></td>
                    <td><?php echo htmlspecialchars($registro['telefono']); ?></td>
                    <td class="acciones">
                        <a href="editar_tabla.php?id=<?php echo $registro['id_alumno']; ?>">✏️ Editar</a>
                        
                        <a href="tabla.php?accion=eliminar&id=<?php echo $registro['id_alumno']; ?>" 
                           onclick="return confirm('¿Seguro que desea eliminar el registro de <?php echo addslashes($registro['nombre']); ?>?');" style="color: red;">🗑️ Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>