<h1>Inventario INDEL</h1>
<a href="index.php?accion=crear" class="btn btn-success">+ Nuevo producto</a>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php if (isset($productos) && count($productos) > 0): ?>
            <?php foreach ($productos as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td><?= htmlspecialchars($p['nombre']) ?></td>
                <td><?= htmlspecialchars(mb_strimwidth($p['descripcion'] ?? '', 0, 40, '...')) ?></td>
                <td>$<?= number_format($p['precio'], 2) ?></td>
                <td><?= $p['stock'] ?></td>
                <td>
                    <a href="index.php?accion=editar&id=<?= $p['id'] ?>" class="btn">Editar</a>
                    <a href="index.php?accion=eliminar&id=<?= $p['id'] ?>" class="btn btn-danger">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6" style="text-align:center; color:#888;">No hay productos registrados.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>