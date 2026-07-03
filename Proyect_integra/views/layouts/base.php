<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apuntes INDEL</title>
    <link rel="stylesheet" href="public/css/styles.css">
</head>
<body>
    <header>
        <div class="container header-content">
            <a href="index.php" class="brand">Apuntes INDEL</a>
            <nav>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="user-name">👤 <?= htmlspecialchars($_SESSION['nombre']) ?></span>
                    <a href="index.php?accion=logout" class="btn btn-danger">Cerrar sesión</a>
                <?php else: ?>
                    <a href="index.php?accion=login" class="btn">Iniciar sesión</a>
                    <a href="index.php?accion=registro" class="btn btn-outline">Registrarse</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="container">
        <!-- Aquí el Controlador inyecta el contenido de la vista -->
        <?php require $contenido; ?>
    </main>
    <script src="public/js/app.js"></script>
</body>
</html>