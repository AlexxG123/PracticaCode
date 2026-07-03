<?php
// index.php - punto de entrada
require_once 'config/database.php';
require_once 'models/Producto.php';
require_once 'controllers/ProductoController.php';
$accion = $_GET['accion'] ?? 'index';
$ctrl = new ProductoController();
match($accion) {
    'index' => $ctrl->index(),
    'crear' => $ctrl->crear(),
    'editar' => $ctrl->editar($_GET['id']),
    'eliminar' => $ctrl->eliminar($_GET['id']),
    default => http_response_code(404),
};