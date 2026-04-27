<?php
class User {
    public static function findByEmail(string $email): ?array {
        $stmt = pdo()->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public static function findById(int $id): ?array {
        $stmt = pdo()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function emailExists(string $email, ?int $excludeId = null): bool {
        if ($excludeId) {
            $stmt = pdo()->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
            $stmt->execute([$email, $excludeId]);
        } else {
            $stmt = pdo()->prepare('SELECT id FROM users WHERE email = ?');
            $stmt->execute([$email]);
        }
        return (bool)$stmt->fetch();
    }

    public static function create(string $name, string $email, string $hash, string $role): int {
        $stmt = pdo()->prepare('INSERT INTO users (name, email, password, role) VALUES (?,?,?,?)');
        $stmt->execute([$name, $email, $hash, $role]);
        return (int)pdo()->lastInsertId();
    }

    public static function update(int $id, string $name, string $email): void {
        pdo()->prepare('UPDATE users SET name=?, email=? WHERE id=?')
             ->execute([$name, $email, $id]);
    }

    public static function updatePassword(int $id, string $hash): void {
        pdo()->prepare('UPDATE users SET password=? WHERE id=?')
             ->execute([$hash, $id]);
    }

    public static function delete(int $id): void {
        pdo()->prepare('DELETE FROM users WHERE id=?')->execute([$id]);
    }

    public static function getAllByRole(string $role): array {
        $stmt = pdo()->prepare('SELECT * FROM users WHERE role=? ORDER BY name');
        $stmt->execute([$role]);
        return $stmt->fetchAll();
    }

    /** Summary counts for admin dashboard */
    public static function countByRole(string $role): int {
        $stmt = pdo()->prepare('SELECT COUNT(*) FROM users WHERE role=?');
        $stmt->execute([$role]);
        return (int)$stmt->fetchColumn();
    }
}
