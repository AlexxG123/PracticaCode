<?php $contenido = __DIR__ . '/ver.php'; require __DIR__ . '/../layouts/base.php'; return; ?>

<div class="ver-apunte">
    <div class="ver-header">
        <h2><?= htmlspecialchars($apunte['titulo']) ?></h2>
        <div class="ver-actions">
            <a href="index.php?accion=apuntes_editar&id=<?= $apunte['id'] ?>" class="btn">Editar</a>
            <a href="index.php?accion=apuntes_index" class="btn btn-outline">Volver</a>
        </div>
    </div>
    <div class="ver-meta">Materia: <?= htmlspecialchars($apunte['materia']) ?></div>
    <div class="ver-contenido"><?= nl2br(htmlspecialchars($apunte['contenido'])) ?></div>
</div>