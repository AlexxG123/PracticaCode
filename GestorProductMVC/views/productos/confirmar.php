<?php if (!isset($producto)) { header('Location: index.php'); exit; } ?>
<h1>Eliminar Producto</h1>
<div class="alert alert-danger">
    <strong>¡Atención!</strong> Estás a punto de borrar un producto de forma permanente.
</div>
<div class="confirm-box">
    <p>¿Estás seguro de que deseas eliminar el producto <strong>"<?= htmlspecialchars($producto['nombre']) ?>"</strong>?</p>
    <div class="form-actions" style="justify-content: center;">
        <a href="index.php?accion=eliminar&id=<?= $producto['id'] ?>&confirm=1" class="btn btn-danger">Sí, eliminar</a>
        <a href="index.php" class="btn">Cancelar</a>
    </div>
</div>