<?php
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $empleado_id = $_POST['empleado_id'] ?? '';
    $tipo = $_POST['tipo'] ?? '';
    $firma_base64 = $_POST['firma'] ?? '';
    
    // Validaciones
    if (empty($empleado_id) || empty($tipo) || empty($firma_base64)) {
        die("Error: Datos incompletos. <a href='index.php'>Volver</a>");
    }
    
    if (!in_array($tipo, ['entrada', 'salida'])) {
        die("Error: Tipo de registro inválido. <a href='index.php'>Volver</a>");
    }
    
    // Verificar si ya existe un registro del mismo tipo hoy
    $hoy = date('Y-m-d');
    $check = $db->prepare("SELECT id FROM registros WHERE empleado_id = ? AND tipo = ? AND fecha = ?");
    $check->execute([$empleado_id, $tipo, $hoy]);
    
    if ($check->fetch()) {
        $tipo_texto = $tipo == 'entrada' ? 'entrada' : 'salida';
        die("Error: Ya has registrado tu $tipo_texto hoy. <a href='index.php'>Volver</a>");
    }
    
    try {
        $stmt = $db->prepare("INSERT INTO registros (empleado_id, tipo, firma, fecha, hora) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $empleado_id,
            $tipo,
            $firma_base64,
            $hoy,
            date('H:i:s')
        ]);
        
        // Redirigir al visor para mostrar el registro
        header("Location: visor.php?registro=ok&tipo=$tipo");
        exit;
        
    } catch (PDOException $e) {
        die("Error al guardar: " . $e->getMessage());
    }
} else {
    header('Location: index.php');
    exit;
}
?>