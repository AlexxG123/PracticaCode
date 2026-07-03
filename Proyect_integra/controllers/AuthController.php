<?php
require_once __DIR__ . '/../models/Usuario.php';

class AuthController
{
    private $modeloUsuario;

    public function __construct() {
        $this->modeloUsuario = new Usuario();
    }

    public function home() {
        $contenido = __DIR__ . '/../views/home.php';
        require __DIR__ . '/../views/layouts/base.php';
    }

    public function login() {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $pwd = $_POST['password'] ?? '';
            $user = $this->modeloUsuario->buscarPorEmail($email);

            if ($user && password_verify($pwd, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nombre'] = $user['nombre'];
                header('Location: index.php?accion=apuntes_index');
                exit;
            }
            $error = 'Email o contraseña incorrectos.';
        }
        $contenido = __DIR__ . '/../views/auth/login.php';
        require __DIR__ . '/../views/layouts/base.php';
    }

    public function registro() {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $pwd = $_POST['password'] ?? '';

            if (strlen($pwd) < 8) {
                $error = 'La contraseña debe tener al menos 8 caracteres.';
            } elseif ($this->modeloUsuario->buscarPorEmail($email)) {
                $error = 'Ese email ya está registrado.';
            } else {
                $this->modeloUsuario->crear(['nombre' => $nombre, 'email' => $email, 'password' => $pwd]);
                header('Location: index.php?accion=login&registrado=1');
                exit;
            }
        }
        $contenido = __DIR__ . '/../views/auth/registro.php';
        require __DIR__ . '/../views/layouts/base.php';
    }

    public function logout() {
        session_destroy();
        header('Location: index.php?accion=home');
        exit;
    }
}
?>