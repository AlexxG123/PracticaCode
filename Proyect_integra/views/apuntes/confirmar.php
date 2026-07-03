<?php $contenido = __DIR__ . '/confirmar.php'; require __DIR__ . '/../layouts/base.php'; return; ?>

<div class="confirm-box">
    <h2>¿Eliminar apunte?</h2>
    <p>Estás a punto de borrar el apunte: <strong>"<?= htmlspecialchars($apunte['titulo']) ?>"</strong>.</p>
    <div class="form-actions">
        <a href="index.php?accion=apuntes_eliminar&id=<?= $apunte['id'] ?>&confirm=1" class="btn btn-danger">Sí, eliminar</a>
        <a href="index.php?accion=apuntes_index" class="btn btn-outline">Cancelar</a>
    </div>
</div>