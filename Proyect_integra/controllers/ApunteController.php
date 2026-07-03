<?php
require_once __DIR__ . '/../models/Apunte.php';

class ApunteController
{
    private $modeloApunte;

    public function __construct() {
        $this->modeloApunte = new Apunte();
    }

    public function index() {
        requireLogin();
        $usuario_id = $_SESSION['user_id'];
        $apuntes = $this->modeloApunte->todos($usuario_id);
        $contenido = __DIR__ . '/../views/apuntes/index.php';
        require __DIR__ . '/../views/layouts/base.php';
    }

    public function crear() {
        requireLogin();
        $usuario_id = $_SESSION['user_id'];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->modeloApunte->crear($_POST, $usuario_id);
            header('Location: index.php?accion=apuntes_index');
            exit;
        }
        $apunte = null;
        $contenido = __DIR__ . '/../views/apuntes/form.php';
        require __DIR__ . '/../views/layouts/base.php';
    }

    public function editar($id) {
        requireLogin();
        $usuario_id = $_SESSION['user_id'];
        $apunte = $this->modeloApunte->buscar((int)$id, $usuario_id);
        if (!$apunte) {
            header('Location: index.php?accion=apuntes_index');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->modeloApunte->actualizar((int)$id, $_POST, $usuario_id);
            header('Location: index.php?accion=apuntes_index');
            exit;
        }
        $contenido = __DIR__ . '/../views/apuntes/form.php';
        require __DIR__ . '/../views/layouts/base.php';
    }

    public function ver($id) {
        requireLogin();
        $usuario_id = $_SESSION['user_id'];
        $apunte = $this->modeloApunte->buscar((int)$id, $usuario_id);
        if (!$apunte) {
            header('Location: index.php?accion=apuntes_index');
            exit;
        }
        $contenido = __DIR__ . '/../views/apuntes/ver.php';
        require __DIR__ . '/../views/layouts/base.php';
    }

    public function eliminar($id) {
        requireLogin();
        $usuario_id = $_SESSION['user_id'];
        $apunte = $this->modeloApunte->buscar((int)$id, $usuario_id);
        if (!$apunte) {
            header('Location: index.php?accion=apuntes_index');
            exit;
        }
        if (isset($_GET['confirm']) && $_GET['confirm'] === '1') {
            $this->modeloApunte->eliminar((int)$id, $usuario_id);
            header('Location: index.php?accion=apuntes_index');
            exit;
        }
        $contenido = __DIR__ . '/../views/apuntes/confirmar.php';
        require __DIR__ . '/../views/layouts/base.php';
    }
}
?>