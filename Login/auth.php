<?php
session_start();
require 'db.php';

function requireLogin(): void {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

function currentUser(): ?array {
    return $_SESSION['user_id'] ?? null
        ? ['id' => $_SESSION['user_id'], 'nombre' => $_SESSION['nombre']]
        : null;
}
?>