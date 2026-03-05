<?php
require_once 'db.php';

$hoy = date('Y-m-d');
$filtro_fecha = $_GET['fecha'] ?? $hoy;

// Obtener registros con info de empleados
$registros = $db->prepare("
    SELECT 
        r.*,
        e.nombre as empleado_nombre,
        e.departamento
    FROM registros r
    JOIN empleados e ON r.empleado_id = e.id
    WHERE r.fecha = ?
    ORDER BY r.timestamp DESC
");
$registros->execute([$filtro_fecha]);
$lista_registros = $registros->fetchAll();

// Estadísticas del día filtrado
$stats = $db->prepare("
    SELECT 
        COUNT(DISTINCT CASE WHEN tipo = 'entrada' THEN empleado_id END) as total_entradas,
        COUNT(DISTINCT CASE WHEN tipo = 'salida' THEN empleado_id END) as total_salidas
    FROM registros
    WHERE fecha = ?
");
$stats->execute([$filtro_fecha]);
$estadisticas = $stats->fetch();

$mensaje = '';
if (isset($_GET['registro']) && $_GET['registro'] == 'ok') {
    $tipo = $_GET['tipo'] == 'entrada' ? 'Entrada' : 'Salida';
    $mensaje = "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 10px; margin-bottom: 20px;'>
        ✅ ¡$tipo registrada correctamente!
    </div>";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visor de Registros - Asistencia</title>
    <link rel="stylesheet" href="styles.css">
    <meta http-equiv="refresh" content="10">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📋 Visor de Registros</h1>
            <p>Registros de Asistencia <span class="refresh-indicator"></span></p>
        </div>
        
        <div class="content">
            <?php echo $mensaje; ?>
            
            <div style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 20px;">
                <form method="GET" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                    <label><strong>📅 Fecha:</strong></label>
                    <input type="date" name="fecha" value="<?php echo $filtro_fecha; ?>" 
                           style="padding: 10px; border: 2px solid #ddd; border-radius: 5px;">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                    <a href="visor.php" class="btn btn-secondary">Hoy</a>
                </form>
            </div>

            <div class="stats-grid" style="grid-template-columns: repeat(2, 1fr);">
                <div class="stat-card" style="background: #28a745;">
                    <div class="stat-label">Entradas</div>
                    <div class="stat-number"><?php echo $estadisticas['total_entradas']; ?></div>
                </div>
                <div class="stat-card" style="background: #dc3545;">
                    <div class="stat-label">Salidas</div>
                    <div class="stat-number"><?php echo $estadisticas['total_salidas']; ?></div>
                </div>
            </div>

            <h2 style="margin: 30px 0 20px 0; color: #333;">
                Registros del <?php echo date('d/m/Y', strtotime($filtro_fecha)); ?>
            </h2>

            <?php if (empty($lista_registros)): ?>
                <div style="text-align: center; padding: 40px; color: #666;">
                    <span style="font-size: 4em;">📭</span>
                    <p>No hay registros para esta fecha.</p>
                </div>
            <?php else: ?>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Hora</th>
                                <th>Empleado</th>
                                <th>Departamento</th>
                                <th>Tipo</th>
                                <th>Firma Digital</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lista_registros as $reg): ?>
                            <tr>
                                <td><?php echo substr($reg['hora'], 0, 5); ?></td>
                                <td><strong><?php echo htmlspecialchars($reg['empleado_nombre']); ?></strong></td>
                                <td><?php echo htmlspecialchars($reg['departamento']); ?></td>
                                <td>
                                    <?php if ($reg['tipo'] == 'entrada'): ?>
                                        <span class="status-badge status-entrada">ENTRADA</span>
                                    <?php else: ?>
                                        <span class="status-badge status-salida">SALIDA</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <img src="<?php echo htmlspecialchars($reg['firma']); ?>" 
                                         alt="Firma" class="firma-img"
                                         onclick="this.style.maxWidth = this.style.maxWidth === '400px' ? '150px' : '400px'"
                                         style="cursor: zoom-in; transition: max-width 0.3s;">
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <div style="text-align: center; margin-top: 30px;">
                <a href="index.php" class="btn btn-secondary">← Volver al Menú</a>
            </div>
        </div>
    </div>
</body>
</html>