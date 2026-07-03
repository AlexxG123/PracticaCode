<?php
session_start();
require 'db.php';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pwd   = $_POST['password'] ?? '';

    $stmt = getDB()->prepare('SELECT * FROM usuarios WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pwd, $user['password_hash'])) {
        // Credenciales OK — iniciar sesión
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nombre']  = $user['nombre'];

        // Actualizar último login
        getDB()->prepare('UPDATE usuarios SET ultimo_login = NOW() WHERE id = ?')
                  ->execute([$user['id']]);

        header('Location: panel.php');
        exit;
    } else {
        $error = 'Email o contraseña incorrectos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>Iniciar sesión</h1>

        <?php if (isset($_GET['registrado']) && $_GET['registrado'] === '1'): ?>
            <div class="alert alert-success">¡Cuenta creada exitosamente! Inicia sesión con tus datos.</div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn">Entrar</button>
        </form>

        <div class="auth-links">
            ¿No tienes cuenta? <a href="registro.php">Crear cuenta</a>
        </div>
    </div>
</body>
</html>