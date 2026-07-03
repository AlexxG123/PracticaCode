<?php
require 'auth.php';
requireLogin();

$user = currentUser();

// CAMBIO 1: Agregamos 'email' a la consulta SQL
$stmt = getDB()->prepare('SELECT email, ultimo_login FROM usuarios WHERE id = ?');
$stmt->execute([$user['id']]);
$data = $stmt->fetch();

$ultimoLogin = $data['ultimo_login'] ?? 'Primera vez';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Usuario</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <div class="panel-header">
            <h2>Bienvenido, <?= htmlspecialchars($user['nombre']) ?></h2>
            <a href="logout.php" class="btn btn-danger btn-logout">Cerrar sesión</a>
        </div>

        <div class="panel-info">
            <!-- CAMBIO 2: Mostramos $data['email'] en lugar del ID -->
            <p><strong>Tu email:</strong> <?= htmlspecialchars($data['email']) ?></p>
            <p><strong>Último inicio de sesión:</strong> <?= htmlspecialchars($ultimoLogin) ?></p>
            <p style="margin-top: 20px;">Esta es una zona protegida. Solo los usuarios registrados pueden ver esto.</p>
        </div>
    </div>
</body>
</html>