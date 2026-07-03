<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario INDEL</title>
     <link rel="stylesheet" href="/php-misiones/GestorProductMVC/public/styles.css">
</head>
<body>
    <div class="container">
        <?php if (isset($contenido)): ?>
            <?php require $contenido; ?>
        <?php else: ?>
            <div style="color: #ff6b6b; text-align: center; padding: 20px; border: 1px solid #ff6b6b;">
                <h3>Error: Variable $contenido no definida</h3>
                <p>Esto sucede porque abriste este archivo directamente, o el <strong>Controlador</strong> no lo cargó correctamente.</p>
                <p><strong>Solución:</strong> Siempre debes abrir <code>index.php</code> en el navegador.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>