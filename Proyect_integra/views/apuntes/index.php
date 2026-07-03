<div class="dashboard-header">
    <h2>Mis apuntes · <span id="count-apuntes"><?= count($apuntes) ?></span> entradas</h2>
    <a href="index.php?accion=apuntes_crear" class="btn btn-success">+ Nuevo apunte</a>
</div>

<div class="search-wrapper">
    <input type="text" id="buscador-live" placeholder="🔍 Buscar en mis apuntes..." class="search-input">
</div>

<div class="apuntes-grid" id="apuntes-list">
    <?php if (isset($apuntes) && count($apuntes) > 0): ?>
        <?php foreach ($apuntes as $a): ?>
            <div class="apunte-card" data-titulo="<?= strtolower(htmlspecialchars($a['titulo'])) ?>" data-materia="<?= strtolower(htmlspecialchars($a['materia'])) ?>">
                <div class="apunte-content">
                    <h3><a href="index.php?accion=apuntes_ver&id=<?= $a['id'] ?>"><?= htmlspecialchars($a['titulo']) ?></a></h3>
                    <p class="meta"><?= htmlspecialchars($a['materia']) ?> · actualizado hace <?= time_elapsed($a['actualizado']) ?></p>
                </div>
                <div class="apunte-actions">
                    <a href="index.php?accion=apuntes_editar&id=<?= $a['id'] ?>" class="btn btn-sm btn-outline">✎</a>
                    <button onclick="confirmarEliminar(<?= $a['id'] ?>)" class="btn btn-sm btn-danger">✕</button>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="empty-state">No tienes apuntes aún. ¡Crea el primero!</div>
    <?php endif; ?>
</div>

<?php
// Función auxiliar para calcular el tiempo transcurrido
function time_elapsed($datetime) {
    $diff = time() - strtotime($datetime);
    if ($diff < 60) return 'hace ' . $diff . ' segundos';
    if ($diff < 3600) return 'hace ' . floor($diff/60) . ' minutos';
    if ($diff < 86400) return 'hace ' . floor($diff/3600) . ' horas';
    return 'hace ' . floor($diff/86400) . ' días';
}
?>