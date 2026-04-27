<?php
class Semester {
    public static function getAll(): array {
        return pdo()->query('SELECT * FROM semesters ORDER BY academic_year DESC, label')
                    ->fetchAll();
    }

    public static function getById(int $id): ?array {
        $stmt = pdo()->prepare('SELECT * FROM semesters WHERE id=?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function getActive(): ?array {
        $stmt = pdo()->query('SELECT * FROM semesters WHERE is_active=1 LIMIT 1');
        return $stmt->fetch() ?: null;
    }

    public static function create(string $label, string $year): void {
        pdo()->prepare('INSERT INTO semesters (label, academic_year) VALUES (?,?)')
             ->execute([$label, $year]);
    }

    public static function update(int $id, string $label, string $year): void {
        pdo()->prepare('UPDATE semesters SET label=?, academic_year=? WHERE id=?')
             ->execute([$label, $year, $id]);
    }

    public static function delete(int $id): void {
        pdo()->prepare('DELETE FROM semesters WHERE id=?')->execute([$id]);
    }

    public static function setAllInactive(): void {
        pdo()->query('UPDATE semesters SET is_active=0');
    }

    public static function setActive(int $id): void {
        pdo()->prepare('UPDATE semesters SET is_active=1 WHERE id=?')->execute([$id]);
    }

    public static function count(): int {
        return (int)pdo()->query('SELECT COUNT(*) FROM semesters')->fetchColumn();
    }
}
