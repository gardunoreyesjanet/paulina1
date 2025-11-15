<?php
// docente_materia.php — Gestión completa (listar, editar, eliminar)
include 'conexion.php';
session_start(); // opcional, si luego quieres proteger las acciones

$mensaje = "";

// ===============================
// 1. MENSAJE DE REDIRECCIÓN
// ===============================
if (isset($_GET['mensaje'])) {
    $mensaje = urldecode($_GET['mensaje']);
}

// ===============================
// 2. ELIMINAR ASIGNACIÓN
// ===============================
if (isset($_GET['accion']) && $_GET['accion'] === 'eliminar' && isset($_GET['docente_id']) && isset($_GET['materia_id'])) {
    $docente_id = $_GET['docente_id'];
    $materia_id = $_GET['materia_id'];

    $sql_delete = "DELETE FROM docente_materia WHERE id_docente = ? AND id_materia = ?";
    try {
        $stmt = $pdo->prepare($sql_delete);
        $stmt->execute([$docente_id, $materia_id]);

        $mensaje_exito = "✅ Asignación eliminada con éxito.";
        header("Location: docente_materia.php?mensaje=" . urlencode($mensaje_exito));
        exit();
    } catch (PDOException $e) {
        $mensaje = "❌ Error al eliminar: " . $e->getMessage();
    }
}

// ===============================
// 3. ACTUALIZAR (EDITAR) ASIGNACIÓN
// ===============================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editar'])) {
    $docente_id_old = $_POST['docente_id_old'];
    $materia_id_old = $_POST['materia_id_old'];
    $docente_id_new = $_POST['docente_id'];
    $materia_id_new = $_POST['materia_id'];

    try {
        $sql_update = "UPDATE docente_materia 
                       SET id_docente = ?, id_materia = ? 
                       WHERE id_docente = ? AND id_materia = ?";
        $stmt = $pdo->prepare($sql_update);
        $stmt->execute([$docente_id_new, $materia_id_new, $docente_id_old, $materia_id_old]);

        $mensaje_exito = "✅ Asignación actualizada correctamente.";
        header("Location: docente_materia.php?mensaje=" . urlencode($mensaje_exito));
        exit();
    } catch (PDOException $e) {
        $mensaje = "❌ Error al editar: " . $e->getMessage();
    }
}

// ===============================
// 4. CONSULTAR ASIGNACIONES (LISTAR)
// ===============================
$sql = "
    SELECT 
        dm.id_docente, dm.id_materia, dm.fecha_asignacion,
        d.nombre AS nombre_docente, d.apellido AS apellido_docente,
        m.nombre AS nombre_materia
    FROM docente_materia dm
    JOIN docentes d ON dm.id_docente = d.id_docente
    JOIN materias m ON dm.id_materia = m.id_materia
    ORDER BY d.apellido, m.nombre
";
$stmt = $pdo->query($sql);
$asignaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ===============================
// 5. DATOS PARA SELECTS DE EDICIÓN
// ===============================
$docentes = $pdo->query("SELECT id_docente, nombre, apellido FROM docentes ORDER BY apellido")->fetchAll(PDO::FETCH_ASSOC);
$materias = $pdo->query("SELECT id_materia, nombre FROM materias ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión Docente-Materia</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .exito {background:#e0f7e9;color:#2e7d32;padding:10px;border-radius:5px;}
        .error {background:#fdecea;color:#c62828;padding:10px;border-radius:5px;}
        table {border-collapse: collapse;width: 100%;}
        th, td {border:1px solid #ccc;padding:8px;text-align:left;}
        th {background:#f0f0f0;}
        .acciones a {margin-right:10px;}
        form.inline {display:inline;}
        select {padding:4px;}
    </style>
</head>
<body>
    <?php include 'index.html'; ?>

    <div class="contenido">
        <h2>Gestión de Asignaciones Docente-Materia</h2>

        <?php if (!empty($mensaje)): ?>
            <?php $clase = (strpos($mensaje, '❌') !== false) ? 'error' : 'exito'; ?>
            <div class="<?php echo $clase; ?>"><?php echo $mensaje; ?></div>
        <?php endif; ?>

        <p>
            <a href="editar_docente_materia.php" class="acciones" style="font-weight:bold;color:green;">➕ Nueva Asignación</a>
        </p>

        <table>
            <thead>
                <tr>
                    <th>Docente</th>
                    <th>Materia</th>
                    <th>Fecha Asignación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($asignaciones)): ?>
                    <tr><td colspan="4" style="text-align:center;">No hay asignaciones registradas.</td></tr>
                <?php else: ?>
                    <?php foreach ($asignaciones as $asignacion): ?>
                        <tr>
                            <form method="POST" class="inline">
                                <td>
                                    <input type="hidden" name="docente_id_old" value="<?php echo $asignacion['id_docente']; ?>">
                                    <input type="hidden" name="materia_id_old" value="<?php echo $asignacion['id_materia']; ?>">
                                    <select name="docente_id" required>
                                        <?php foreach ($docentes as $docente): ?>
                                            <option value="<?php echo $docente['id_docente']; ?>"
                                                <?php if ($docente['id_docente'] == $asignacion['id_docente']) echo 'selected'; ?>>
                                                <?php echo "{$docente['apellido']} {$docente['nombre']} ({$docente['id_docente']})"; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td>
                                    <select name="materia_id" required>
                                        <?php foreach ($materias as $materia): ?>
                                            <option value="<?php echo $materia['id_materia']; ?>"
                                                <?php if ($materia['id_materia'] == $asignacion['id_materia']) echo 'selected'; ?>>
                                                <?php echo "{$materia['nombre']} ({$materia['id_materia']})"; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td><?php echo htmlspecialchars($asignacion['fecha_asignacion']); ?></td>
                                <td class="acciones">
                                    <button type="submit" name="editar" style="color:blue;">✏ Guardar</button>
                                    <a href="docente_materia.php?accion=eliminar&docente_id=<?php echo $asignacion['id_docente']; ?>&materia_id=<?php echo $asignacion['id_materia']; ?>" 
                                       onclick="return confirm('¿Eliminar la asignación de <?php echo addslashes($asignacion['apellido_docente']); ?> a <?php echo addslashes($asignacion['nombre_materia']); ?>?');" 
                                       style="color:red;">🗑 Eliminar</a>
                                </td>
                            </form>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>