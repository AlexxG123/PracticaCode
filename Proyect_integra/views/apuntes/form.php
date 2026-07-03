<?php 
$esEditar = isset($apunte); 
?>
<h2><?= $esEditar ? 'Editar apunte' : 'Nuevo apunte' ?></h2>
<form method="POST">
    <div class="form-group">
        <label>Título</label>
        <input type="text" name="titulo" value="<?= $esEditar ? htmlspecialchars($apunte['titulo']) : '' ?>" required>
    </div>
    <div class="form-group">
        <label>Materia</label>
        <input type="text" name="materia" value="<?= $esEditar ? htmlspecialchars($apunte['materia']) : '' ?>" required>
    </div>
    <div class="form-group">
        <label>Contenido</label>
        <textarea name="contenido" id="texto-contenido" required><?= $esEditar ? htmlspecialchars($apunte['contenido']) : '' ?></textarea>
        <div class="counter-box"><span id="contador-letras">0</span> caracteres</div>
    </div>
    <button type="submit" class="btn btn-success">Guardar</button>
    <a href="index.php?accion=apuntes_index" class="btn btn-outline">Cancelar</a>
</form>