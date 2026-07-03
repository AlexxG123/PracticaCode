<?php
require_once 'helpers/auth.php';
require_once 'controllers/AuthController.php';
require_once 'controllers/ApunteController.php';

$accion = $_GET['accion'] ?? 'home';
$ctrlAuth = new AuthController();
$ctrlApunte = new ApunteController();

match($accion) {
    'home' => $ctrlAuth->home(),
    'login' => $ctrlAuth->login(),
    'registro' => $ctrlAuth->registro(),
    'logout' => $ctrlAuth->logout(),
    'apuntes_index' => $ctrlApunte->index(),
    'apuntes_crear' => $ctrlApunte->crear(),
    'apuntes_editar' => $ctrlApunte->editar($_GET['id']),
    'apuntes_ver' => $ctrlApunte->ver($_GET['id']),
    'apuntes_eliminar' => $ctrlApunte->eliminar($_GET['id']),
    default => http_response_code(404)
};
?>