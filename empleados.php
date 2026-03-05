<?php
require_once 'db.php';

// Agregar empleado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] == 'agregar') {
    $stmt = $db->prepare("INSERT INTO empleados (nombre, departamento) VALUES (?, ?)");
    $stmt->execute([$_POST['nombre'], $_POST['departamento']]);
    header('Location: empleados.php?msg=agregado');
    exit;
}

// Cambiar estado
if (isset($_GET['toggle'])) {
    $id = $_GET['toggle'];
    $db->prepare("UPDATE empleados SET activo = NOT activo WHERE id = ?")->execute([$id]);
    header('Location: empleados.php');
    exit;
}

$empleados = $db->query("SELECT * FROM empleados ORDER BY nombre")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Empleados</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>👥 Gestión de Empleados</h1>
            <p>Administrar Personal</p>
        </div>
        
        <div class="content">
            <?php if (isset($_GET['msg'])): ?>
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                ✅ Empleado agregado correctamente.
            </div>
            <?php endif; ?>

            <div style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 30px;">
                <h3 style="margin-bottom: 15px;">➕ Agregar Nuevo Empleado</h3>
                <form method="POST" style="display: grid; gap: 10px;">
                    <input type="hidden" name="accion" value="agregar">
                    <input type="text" name="nombre" placeholder="Nombre completo" required 
                           style="padding: 12px; border: 2px solid #ddd; border-radius: 5px;">
                    <input type="text" name="departamento" placeholder="Departamento" required
                           style="padding: 12px; border: 2px solid #ddd; border-radius: 5px;">
                    <button type="submit" class="btn btn-primary" style="justify-self: start;">
                        💾 Agregar Empleado
                    </button>
                </form>
            </div>

            <h3 style="margin-bottom: 20px;">Lista de Empleados</h3>
            
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Departamento</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($empleados as $emp): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($emp['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($emp['departamento']); ?></td>
                        <td>
                            <?php if ($emp['activo']): ?>
                                <span class="status-badge status-entrada">Activo</span>
                            <?php else: ?>
                                <span class="status-badge status-salida">Inactivo</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="?toggle=<?php echo $emp['id']; ?>" class="btn btn-secondary" style="padding: 5px 15px; font-size: 14px;">
                                <?php echo $emp['activo'] ? 'Desactivar' : 'Activar'; ?>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div style="text-align: center; margin-top: 30px;">
                <a href="index.php" class="btn btn-secondary">← Volver al Menú</a>
            </div>
        </div>
    </div>
</body>
</html>