<?php
class Course {
    public static function getAll(): array {
        $sql = 'SELECT c.*, s.label AS semester_label, s.academic_year
                FROM courses c
                JOIN semesters s ON s.id = c.semester_id
                ORDER BY s.academic_year DESC, s.label, c.name';
        return pdo()->query($sql)->fetchAll();
    }

    public static function getById(int $id): ?array {
        $stmt = pdo()->prepare('SELECT * FROM courses WHERE id=?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function getBySemester(int $semId): array {
        $stmt = pdo()->prepare('SELECT * FROM courses WHERE semester_id=? ORDER BY name');
        $stmt->execute([$semId]);
        return $stmt->fetchAll();
    }

    public static function create(string $name, int $credits, int $semId): void {
        pdo()->prepare('INSERT INTO courses (name, credits, semester_id) VALUES (?,?,?)')
             ->execute([$name, $credits, $semId]);
    }

    public static function update(int $id, string $name, int $credits, int $semId): void {
        pdo()->prepare('UPDATE courses SET name=?, credits=?, semester_id=? WHERE id=?')
             ->execute([$name, $credits, $semId, $id]);
    }

    public static function delete(int $id): void {
        pdo()->prepare('DELETE FROM courses WHERE id=?')->execute([$id]);
    }

    public static function countBySemester(int $semId): int {
        $stmt = pdo()->prepare('SELECT COUNT(*) FROM courses WHERE semester_id=?');
        $stmt->execute([$semId]);
        return (int)$stmt->fetchColumn();
    }

    /** Courses assigned to a professor for a given semester */
    public static function getByProfessorAndSemester(int $profId, int $semId): array {
        $sql = 'SELECT c.* FROM courses c
                JOIN assignments a ON a.course_id = c.id
                WHERE a.professor_id=? AND a.semester_id=?
                ORDER BY c.name';
        $stmt = pdo()->prepare($sql);
        $stmt->execute([$profId, $semId]);
        return $stmt->fetchAll();
    }
}
