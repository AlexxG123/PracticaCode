<?php
require 'db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];

// Obtener el nombre para mostrarlo en la confirmación
$stmt = getDB()->prepare('SELECT nombre FROM productos WHERE id = ?');
$stmt->execute([$id]);
$producto = $stmt->fetch();

if (!$producto) {
    header('Location: index.php');
    exit;
}

// Si el usuario confirma (con ?confirm=1)
if (isset($_GET['confirm']) && $_GET['confirm'] === '1') {
    $stmt = getDB()->prepare('DELETE FROM productos WHERE id = ?');
    $stmt->execute([$id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Producto</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1>Eliminar Producto</h1>
        
        <div class="alert alert-danger">
            <strong>¡Atención!</strong> Estás a punto de borrar un producto de forma permanente.
        </div>

        <div class="confirm-box">
            <p>¿Estás seguro de que deseas eliminar el producto <strong>"<?= htmlspecialchars($producto['nombre']) ?>"</strong>?</p>
            
            <div class="form-actions" style="justify-content: center;">
                <a href="eliminar.php?id=<?= $id ?>&confirm=1" class="btn btn-danger">Sí, eliminar</a>
                <a href="index.php" class="btn">Cancelar</a>
            </div>
        </div>
    </div>
</body>
</html>