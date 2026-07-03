<div class="form-box">
    <h2>Iniciar sesión</h2>
    <!-- Mostrar errores -->
    <?php if (isset($_GET['registrado'])): ?>
        <div class="alert success">¡Cuenta creada! Inicia sesión.</div>
    <?php endif; ?>
    <?php if (isset($error) && $error): ?>
        <div class="alert error"><?= $error ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Contraseña</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Entrar</button>
    </form>
    <p class="text-center">¿No tienes cuenta? <a href="index.php?accion=registro">Regístrate</a></p>
</div>