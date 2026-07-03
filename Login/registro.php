<?php
require 'db.php';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email  = trim($_POST['email'] ?? '');
    $pwd    = $_POST['password'] ?? '';
    $nombre = trim($_POST['nombre'] ?? '');

    if (strlen($pwd) < 8) {
        $error = 'La contraseña debe tener al menos 8 caracteres.';
    } else {
        try {
            $hash = password_hash($pwd, PASSWORD_DEFAULT);
            getDB()->prepare(
                'INSERT INTO usuarios (email, password_hash, nombre) VALUES (?, ?, ?)'
            )->execute([$email, $hash, $nombre]);

            header('Location: login.php?registrado=1');
            exit;
        } catch (PDOException $e) {
            $error = 'Ese email ya está registrado.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>Registro</h1>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="nombre">Nombre completo</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>

            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="password">Contraseña (mínimo 8 caracteres)</label>
                <input type="password" id="password" name="password" minlength="8" required>
            </div>

            <button type="submit" class="btn btn-success">Crear cuenta</button>
        </form>

        <div class="auth-links">
            ¿Ya tienes cuenta? <a href="login.php">Iniciar sesión</a>
        </div>
    </div>
</body>
</html>