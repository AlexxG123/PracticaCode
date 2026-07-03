<?php
require_once __DIR__ . '/../config/database.php';

class Apunte
{
    public function todos(int $usuario_id): array {
        $stmt = getDB()->prepare('SELECT * FROM apuntes WHERE usuario_id = ? ORDER BY id DESC');
        $stmt->execute([$usuario_id]);
        return $stmt->fetchAll();
    }

    public function buscar(int $id, int $usuario_id): ?array {
        // Seguridad: exige el usuario_id
        $stmt = getDB()->prepare('SELECT * FROM apuntes WHERE id = ? AND usuario_id = ?');
        $stmt->execute([$id, $usuario_id]);
        return $stmt->fetch() ?: null;
    }

    public function crear(array $datos, int $usuario_id): int {
        $stmt = getDB()->prepare(
            'INSERT INTO apuntes (usuario_id, titulo, materia, contenido) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$usuario_id, $datos['titulo'], $datos['materia'], $datos['contenido']]);
        return (int) getDB()->lastInsertId();
    }

    public function actualizar(int $id, array $datos, int $usuario_id): bool {
        // Seguridad: exige el usuario_id
        $stmt = getDB()->prepare(
            'UPDATE apuntes SET titulo=?, materia=?, contenido=? WHERE id=? AND usuario_id=?'
        );
        return $stmt->execute([$datos['titulo'], $datos['materia'], $datos['contenido'], $id, $usuario_id]);
    }

    public function eliminar(int $id, int $usuario_id): bool {
        // Seguridad: exige el usuario_id
        $stmt = getDB()->prepare('DELETE FROM apuntes WHERE id = ? AND usuario_id = ?');
        return $stmt->execute([$id, $usuario_id]);
    }
}
?>