<div class="form-box">
    <h2>Crear cuenta</h2>
    <?php if (isset($error) && $error): ?>
        <div class="alert error"><?= $error ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label>Nombre completo</label>
            <input type="text" name="nombre" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Contraseña (mín. 8 caracteres)</label>
            <input type="password" name="password" minlength="8" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Registrarme</button>
    </form>
    <p class="text-center">¿Ya tienes cuenta? <a href="index.php?accion=login">Iniciar sesión</a></p>
</div>