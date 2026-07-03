<?php
require_once __DIR__ . '/../models/Producto.php'; // Carga el archivo

use Models\Producto; // <--- IMPORTA la clase desde el namespace 'Models'

class ProductoController
{
    private $modelo;

    public function __construct() {
        // Ahora PHP sabe exactamente qué clase es 'Producto'
        $this->modelo = new Producto();
    }

    public function index() {
        $productos = $this->modelo->todos();
        $contenido = __DIR__ . '/../views/productos/index.php';
        require __DIR__ . '/../views/layouts/base.php';
    }

      public function crear() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->modelo->crear($_POST);
            header('Location: index.php');
            exit;
        }
        // ESTA ES LA LÍNEA MÁGICA QUE FALTABA
        $producto = null; 
        $contenido = __DIR__ . '/../views/productos/form.php';
        require __DIR__ . '/../views/layouts/base.php';
    }

        public function editar($id) {
        $producto = $this->modelo->buscar((int)$id);
        if (!$producto) { header('Location: index.php'); exit; }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->modelo->actualizar((int)$id, $_POST);
            header('Location: index.php');
            exit;
        }
        $contenido = __DIR__ . '/../views/productos/form.php';
        require __DIR__ . '/../views/layouts/base.php';
    }

    public function eliminar($id) {
        $producto = $this->modelo->buscar((int)$id);
        if (!$producto) { header('Location: index.php'); exit; }

        if (isset($_GET['confirm']) && $_GET['confirm'] === '1') {
            $this->modelo->eliminar((int)$id);
            header('Location: index.php');
            exit;
        }
        $contenido = __DIR__ . '/../views/productos/confirmar.php';
        require __DIR__ . '/../views/layouts/base.php';
    }
}
?>