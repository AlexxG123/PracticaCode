<?php
$errores = [];
$valores = ['nombre' => '', 'email' => '', 'asunto' => '', 'mensaje' => ''];
$enviado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Sanitizar entradas
    $valores['nombre']  = htmlspecialchars(trim($_POST['nombre']  ?? ''));
    $valores['email']   = htmlspecialchars(trim($_POST['email']   ?? ''));
    $valores['asunto']  = htmlspecialchars(trim($_POST['asunto']  ?? ''));
    $valores['mensaje'] = htmlspecialchars(trim($_POST['mensaje'] ?? ''));

    // 2. Validar
    if (strlen($valores['nombre']) < 2) {
        $errores[] = 'El nombre debe tener al menos 2 caracteres.';
    }
    if (!filter_var($valores['email'], FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El email no tiene un formato válido.';
    }
    if (empty($valores['mensaje'])) {
        $errores[] = 'El mensaje no puede estar vacío.';
    }

    // 3. Si todo OK, guardar y limpiar
    if (empty($errores)) {
        $linea = date('Y-m-d H:i:s') . " | " . $valores['nombre']
                . " <" . $valores['email'] . "> | "
                . $valores['asunto'] . " | " . $valores['mensaje'] . "\n";

        file_put_contents('mensajes.txt', $linea, FILE_APPEND);

        $enviado = true;
        $valores = array_fill_keys(array_keys($valores), '');  // limpiar form
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contáctanos</title>
    <!-- Enlazamos el archivo CSS externo -->
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <div class="container">
        <h1>Contáctanos</h1>

        <!-- Mostrar errores -->
        <?php if (!empty($errores)): ?>
            <div class="error-box">
                <h4>Errores en el formulario:</h4>
                <ul>
                    <?php foreach ($errores as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Mostrar mensaje de éxito -->
        <?php if ($enviado): ?>
            <div class="success-msg">✔ Mensaje recibido. ¡Gracias por contactarnos!</div>
        <?php endif; ?>

        <!-- Formulario -->
        <form method="POST" action="">
            <!-- Nombre -->
            <div class="form-group <?= in_array('El nombre debe tener al menos 2 caracteres.', $errores) ? 'input-error' : '' ?>">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($valores['nombre']) ?>" placeholder="Carlos Pérez">
            </div>

            <!-- Email -->
            <div class="form-group <?= in_array('El email no tiene un formato válido.', $errores) ? 'input-error' : '' ?>">
                <label for="email">Email</label>
                <input type="text" id="email" name="email" value="<?= htmlspecialchars($valores['email']) ?>" placeholder="ejemplo@correo.com">
            </div>

            <!-- Asunto (Select) -->
            <div class="form-group">
                <label for="asunto">Asunto</label>
                <select id="asunto" name="asunto">
                    <option value="Consulta" <?= $valores['asunto'] == 'Consulta' ? 'selected' : '' ?>>Consulta</option>
                    <option value="Soporte" <?= $valores['asunto'] == 'Soporte' ? 'selected' : '' ?>>Soporte</option>
                    <option value="Reporte" <?= $valores['asunto'] == 'Reporte' ? 'selected' : '' ?>>Reporte</option>
                    <option value="Otro" <?= $valores['asunto'] == 'Otro' ? 'selected' : '' ?>>Otro</option>
                </select>
            </div>

            <!-- Mensaje -->
            <div class="form-group <?= in_array('El mensaje no puede estar vacío.', $errores) ? 'input-error' : '' ?>">
                <label for="mensaje">Mensaje</label>
                <textarea id="mensaje" name="mensaje"><?= htmlspecialchars($valores['mensaje']) ?></textarea>
            </div>

            <button type="submit" class="btn-submit">Enviar</button>
        </form>
    </div>

</body>
</html>