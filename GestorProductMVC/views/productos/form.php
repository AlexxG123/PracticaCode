<?php
// Verificamos si el producto existe
$esEditar = isset($producto) && !empty($producto);
$titulo = $esEditar ? 'Editar Producto' : 'Nuevo Producto';
$accion = $esEditar ? "index.php?accion=editar&id={$producto['id']}" : 'index.php?accion=crear';
$nombre = $esEditar ? htmlspecialchars($producto['nombre']) : '';
$descripcion = $esEditar ? htmlspecialchars($producto['descripcion']) : '';
$precio = $esEditar ? htmlspecialchars($producto['precio']) : '';
$stock = $esEditar ? htmlspecialchars($producto['stock']) : '';
?>
<h1><?= $titulo ?></h1>
<form method="POST" action="<?= $accion ?>">
    <div class="form-group">
        <label for="nombre">Nombre del producto</label>
        <input type="text" id="nombre" name="nombre" value="<?= $nombre ?>" required>
    </div>
    <div class="form-group">
        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion" required><?= $descripcion ?></textarea>
    </div>
    <div class="form-group">
        <label for="precio">Precio ($)</label>
        <input type="number" id="precio" name="precio" step="0.01" min="0" value="<?= $precio ?>" required>
    </div>
    <div class="form-group">
        <label for="stock">Stock</label>
        <input type="number" id="stock" name="stock" min="0" value="<?= $stock ?>" required>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn btn-success">Guardar producto</button>
        <a href="index.php" class="btn">Cancelar</a>
    </div>
</form>