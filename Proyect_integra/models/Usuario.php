<?php
require_once __DIR__ . '/../config/database.php';

class Usuario
{
    public function buscarPorEmail(string $email): ?array {
        $stmt = getDB()->prepare('SELECT * FROM usuarios WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public function crear(array $datos): int {
        $hash = password_hash($datos['password'], PASSWORD_DEFAULT);
        $stmt = getDB()->prepare(
            'INSERT INTO usuarios (nombre, email, password_hash) VALUES (?, ?, ?)'
        );
        $stmt->execute([$datos['nombre'], $datos['email'], $hash]);
        return (int) getDB()->lastInsertId();
    }
}
?>