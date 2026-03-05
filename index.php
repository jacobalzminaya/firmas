<?php
// Función para inicializar la base de datos si no existe
function inicializarBaseDatos() {
    try {
        $db = new PDO('sqlite:asistencia.db');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Verificar si la tabla empleados existe
        $tablas = $db->query("SELECT name FROM sqlite_master WHERE type='table' AND name='empleados'")->fetch();
        
        if (!$tablas) {
            // Crear tabla de empleados
            $db->exec("CREATE TABLE IF NOT EXISTS empleados (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nombre TEXT NOT NULL,
                departamento TEXT,
                activo INTEGER DEFAULT 1,
                creado_en DATETIME DEFAULT CURRENT_TIMESTAMP
            )");
            
            // Crear tabla de registros de asistencia
            $db->exec("CREATE TABLE IF NOT EXISTS registros (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                empleado_id INTEGER,
                tipo TEXT CHECK(tipo IN ('entrada', 'salida')),
                firma TEXT NOT NULL,
                fecha DATE DEFAULT CURRENT_DATE,
                hora TIME DEFAULT CURRENT_TIME,
                timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (empleado_id) REFERENCES empleados(id)
            )");
            
            // Insertar empleados de ejemplo
            $empleados = [
                ['Juan Pérez', 'Ventas'],
                ['María García', 'Marketing'],
                ['Carlos López', 'Tecnología'],
                ['Ana Martínez', 'Recursos Humanos'],
                ['Luis Rodríguez', 'Operaciones']
            ];
            
            $insert = $db->prepare("INSERT INTO empleados (nombre, departamento) VALUES (?, ?)");
            foreach ($empleados as $emp) {
                $insert->execute($emp);
            }
            
            return ['creada' => true, 'mensaje' => 'Base de datos creada con éxito con 5 empleados de ejemplo.'];
        }
        
        return ['creada' => false, 'mensaje' => ''];
        
    } catch (PDOException $e) {
        return ['error' => true, 'mensaje' => 'Error: ' . $e->getMessage()];
    }
}

// Intentar inicializar la base de datos
$resultado = inicializarBaseDatos();

// Si hubo error crítico, mostrarlo
if (isset($resultado['error'])) {
    die($resultado['mensaje']);
}

// Conectar a la base de datos normalmente
try {
    $db = new PDO('sqlite:asistencia.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Obtener estadísticas del día
$hoy = date('Y-m-d');

// Total de empleados activos
$total_empleados = $db->query("SELECT COUNT(*) FROM empleados WHERE activo = 1")->fetchColumn();

// Entradas de hoy
$entradas_hoy = $db->prepare("SELECT COUNT(DISTINCT empleado_id) FROM registros WHERE fecha = ? AND tipo = 'entrada'");
$entradas_hoy->execute([$hoy]);
$total_entradas = $entradas_hoy->fetchColumn();

// Salidas de hoy
$salidas_hoy = $db->prepare("SELECT COUNT(DISTINCT empleado_id) FROM registros WHERE fecha = ? AND tipo = 'salida'");
$salidas_hoy->execute([$hoy]);
$total_salidas = $salidas_hoy->fetchColumn();

// Empleados con asistencia completa (entrada y salida)
$completos = $db->prepare("
    SELECT COUNT(*) FROM (
        SELECT empleado_id 
        FROM registros 
        WHERE fecha = ? 
        GROUP BY empleado_id 
        HAVING COUNT(DISTINCT tipo) = 2
    ) as completos
");
$completos->execute([$hoy]);
$total_completos = $completos->fetchColumn();

// Lista detallada de empleados y su estado
$empleados = $db->query("
    SELECT 
        e.id,
        e.nombre,
        e.departamento,
        MAX(CASE WHEN r.tipo = 'entrada' AND r.fecha = '$hoy' THEN r.hora END) as hora_entrada,
        MAX(CASE WHEN r.tipo = 'salida' AND r.fecha = '$hoy' THEN r.hora END) as hora_salida
    FROM empleados e
    LEFT JOIN registros r ON e.id = r.empleado_id AND r.fecha = '$hoy'
    WHERE e.activo = 1
    GROUP BY e.id
    ORDER BY e.nombre
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Asistencia - Menú Principal</title>
    <link rel="stylesheet" href="styles.css">
    <meta http-equiv="refresh" content="30">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 Sistema de Asistencia</h1>
            <p>Panel de Control - <?php echo date('d/m/Y'); ?> <span class="refresh-indicator"></span></p>
        </div>
        
        <div class="content">
            <?php if ($resultado['creada']): ?>
            <!-- Mensaje de confirmación cuando se crea la base de datos -->
            <div style="background: #d4edda; border: 2px solid #28a745; color: #155724; padding: 20px; border-radius: 10px; margin-bottom: 20px; animation: slideDown 0.5s ease;">
                <h3 style="margin: 0 0 10px 0;">✅ ¡Bienvenido!</h3>
                <p style="margin: 0;"><?php echo $resultado['mensaje']; ?></p>
                <small style="opacity: 0.8;">La base de datos se ha inicializado automáticamente.</small>
            </div>
            <style>
                @keyframes slideDown {
                    from { opacity: 0; transform: translateY(-20px); }
                    to { opacity: 1; transform: translateY(0); }
                }
            </style>
            <?php endif; ?>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Total Empleados</div>
                    <div class="stat-number"><?php echo $total_empleados; ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Entradas Registradas</div>
                    <div class="stat-number"><?php echo $total_entradas; ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Salidas Registradas</div>
                    <div class="stat-number"><?php echo $total_salidas; ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Jornada Completa</div>
                    <div class="stat-number"><?php echo $total_completos; ?></div>
                </div>
            </div>

            <h2 style="margin: 30px 0 20px 0; color: #333;">Estado de Empleados Hoy</h2>
            
            <?php foreach ($empleados as $emp): 
                $tiene_entrada = !empty($emp['hora_entrada']);
                $tiene_salida = !empty($emp['hora_salida']);
                
                if ($tiene_entrada && $tiene_salida) {
                    $clase = 'completo';
                    $estado = '✅ Jornada Completa';
                } elseif ($tiene_entrada) {
                    $clase = 'parcial';
                    $estado = '🟡 En Jornada';
                } else {
                    $clase = 'pendiente';
                    $estado = '🔴 Sin Registrar';
                }
            ?>
            <div class="empleado-status <?php echo $clase; ?>">
                <div>
                    <strong><?php echo htmlspecialchars($emp['nombre']); ?></strong>
                    <span style="color: #666; margin-left: 10px;"><?php echo htmlspecialchars($emp['departamento']); ?></span>
                </div>
                <div style="text-align: right;">
                    <div><?php echo $estado; ?></div>
                    <?php if ($tiene_entrada): ?>
                        <small>Entrada: <?php echo substr($emp['hora_entrada'], 0, 5); ?></small>
                    <?php endif; ?>
                    <?php if ($tiene_salida): ?>
                        <small> | Salida: <?php echo substr($emp['hora_salida'], 0, 5); ?></small>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>

            <div class="menu-grid" style="margin-top: 40px;">
                <a href="firmar.php?tipo=entrada" class="menu-card entrada">
                    <span style="font-size: 3em;">✅</span>
                    <h3>Registrar Entrada</h3>
                    <p>Firmar hora de entrada</p>
                </a>
                
                <a href="firmar.php?tipo=salida" class="menu-card salida">
                    <span style="font-size: 3em;">🚪</span>
                    <h3>Registrar Salida</h3>
                    <p>Firmar hora de salida</p>
                </a>
                
                <a href="visor.php" class="menu-card visor">
                    <span style="font-size: 3em;">📋</span>
                    <h3>Visor de Registros</h3>
                    <p>Ver todas las firmas</p>
                </a>
                
                <a href="empleados.php" class="menu-card admin">
                    <span style="font-size: 3em;">👥</span>
                    <h3>Gestionar Empleados</h3>
                    <p>Administrar personal</p>
                </a>
            </div>
        </div>
    </div>
</body>
</html>