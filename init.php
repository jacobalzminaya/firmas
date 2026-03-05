<?php
// Ejecutar este archivo primero para crear la base de datos
try {
    $db = new PDO('sqlite:asistencia.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Tabla de empleados
    $db->exec("CREATE TABLE IF NOT EXISTS empleados (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nombre TEXT NOT NULL,
        departamento TEXT,
        activo INTEGER DEFAULT 1,
        creado_en DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Tabla de registros de asistencia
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
    
    // Insertar empleados de ejemplo si no existen
    $stmt = $db->query("SELECT COUNT(*) FROM empleados");
    if ($stmt->fetchColumn() == 0) {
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
        echo "✅ Base de datos creada con empleados de ejemplo.<br>";
    } else {
        echo "✅ Base de datos ya existe.<br>";
    }
    
    echo "<a href='index.php'>Ir al menú principal</a>";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>