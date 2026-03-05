<?php
require_once 'db.php';

$tipo = isset($_GET['tipo']) ? $_GET['tipo'] : 'entrada';
if (!in_array($tipo, ['entrada', 'salida'])) {
    $tipo = 'entrada';
}

// Obtener empleados
$empleados = $db->query("SELECT id, nombre, departamento FROM empleados WHERE activo = 1 ORDER BY nombre")->fetchAll();

$titulo = $tipo == 'entrada' ? 'Registrar Entrada' : 'Registrar Salida';
$color = $tipo == 'entrada' ? '#28a745' : '#dc3545';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo; ?> - Firma Digital</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .tipo-indicator {
            background: <?php echo $color; ?>;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            display: inline-block;
            margin-bottom: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📝 <?php echo $titulo; ?></h1>
            <p>Sistema de Firma Digital</p>
        </div>
        
        <div class="content">
            <div style="text-align: center;">
                <span class="tipo-indicator"><?php echo strtoupper($tipo); ?></span>
            </div>

            <form id="firmaForm" method="POST" action="guardar_firma.php">
                <input type="hidden" name="tipo" value="<?php echo $tipo; ?>">
                <input type="hidden" name="firma" id="firmaInput">
                
                <select name="empleado_id" class="empleado-select" required>
                    <option value="">👤 Selecciona tu nombre...</option>
                    <?php foreach ($empleados as $emp): ?>
                    <option value="<?php echo $emp['id']; ?>">
                        <?php echo htmlspecialchars($emp['nombre'] . ' - ' . $emp['departamento']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>

                <div class="firma-container">
                    <h3 style="margin-bottom: 15px; color: #333;">Firma aquí con el mouse:</h3>
                    <canvas id="canvas" width="800" height="300"></canvas>
                    
                    <div class="controls">
                        <button type="button" class="btn btn-secondary" onclick="limpiarFirma()">
                            🧹 Limpiar
                        </button>
                        <button type="submit" class="btn btn-primary" id="btnGuardar" disabled>
                            💾 Guardar <?php echo ucfirst($tipo); ?>
                        </button>
                    </div>
                </div>
            </form>

            <div style="text-align: center; margin-top: 30px;">
                <a href="index.php" class="btn btn-secondary">← Volver al Menú</a>
            </div>
        </div>
    </div>

    <script>
        const canvas = document.getElementById('canvas');
        const ctx = canvas.getContext('2d');
        const firmaInput = document.getElementById('firmaInput');
        const btnGuardar = document.getElementById('btnGuardar');
        
        let isDrawing = false;
        let hasDrawing = false;
        
        // Configurar línea
        ctx.strokeStyle = '#000';
        ctx.lineWidth = 2;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
        
        // Eventos del mouse
        canvas.addEventListener('mousedown', startDrawing);
        canvas.addEventListener('mousemove', draw);
        canvas.addEventListener('mouseup', stopDrawing);
        canvas.addEventListener('mouseout', stopDrawing);
        
        // Eventos táctiles (para tablets)
        canvas.addEventListener('touchstart', handleTouch);
        canvas.addEventListener('touchmove', handleTouch);
        canvas.addEventListener('touchend', stopDrawing);
        
        function startDrawing(e) {
            isDrawing = true;
            const rect = canvas.getBoundingClientRect();
            ctx.beginPath();
            ctx.moveTo(e.clientX - rect.left, e.clientY - rect.top);
        }
        
        function draw(e) {
            if (!isDrawing) return;
            
            const rect = canvas.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            ctx.lineTo(x, y);
            ctx.stroke();
            hasDrawing = true;
            updateFirma();
        }
        
        function stopDrawing() {
            isDrawing = false;
            ctx.beginPath();
        }
        
        function handleTouch(e) {
            e.preventDefault();
            const touch = e.touches[0];
            const mouseEvent = new MouseEvent(e.type === 'touchstart' ? 'mousedown' : 'mousemove', {
                clientX: touch.clientX,
                clientY: touch.clientY
            });
            canvas.dispatchEvent(mouseEvent);
        }
        
        function updateFirma() {
            if (hasDrawing) {
                firmaInput.value = canvas.toDataURL('image/png');
                btnGuardar.disabled = false;
            }
        }
        
        function limpiarFirma() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            hasDrawing = false;
            firmaInput.value = '';
            btnGuardar.disabled = true;
        }
        
        // Validar antes de enviar
        document.getElementById('firmaForm').addEventListener('submit', function(e) {
            if (!hasDrawing) {
                e.preventDefault();
                alert('Por favor, realice su firma antes de guardar.');
                return false;
            }
            
            if (!document.querySelector('select[name="empleado_id"]').value) {
                e.preventDefault();
                alert('Por favor, seleccione su nombre.');
                return false;
            }
        });
    </script>
</body>
</html>