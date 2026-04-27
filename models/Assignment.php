<?php
class Assignment {
    public static function getAll(): array {
        $sql = 'SELECT a.*, u.name AS professor_name, c.name AS course_name,
                       s.label AS semester_label, s.academic_year
                FROM assignments a
                JOIN users u     ON u.id = a.professor_id
                JOIN courses c   ON c.id = a.course_id
                JOIN semesters s ON s.id = a.semester_id
                ORDER BY s.academic_year DESC, s.label, c.name';
        return pdo()->query($sql)->fetchAll();
    }

    public static function exists(int $profId, int $courseId, int $semId): bool {
        $stmt = pdo()->prepare(
            'SELECT id FROM assignments WHERE professor_id=? AND course_id=? AND semester_id=?'
        );
        $stmt->execute([$profId, $courseId, $semId]);
        return (bool)$stmt->fetch();
    }

    public static function courseAlreadyAssigned(int $courseId, int $semId): bool {
        $stmt = pdo()->prepare(
            'SELECT id FROM assignments WHERE course_id=? AND semester_id=?'
        );
        $stmt->execute([$courseId, $semId]);
        return (bool)$stmt->fetch();
    }

    public static function create(int $profId, int $courseId, int $semId): void {
        pdo()->prepare(
            'INSERT INTO assignments (professor_id, course_id, semester_id) VALUES (?,?,?)'
        )->execute([$profId, $courseId, $semId]);
    }

    public static function delete(int $id): void {
        pdo()->prepare('DELETE FROM assignments WHERE id=?')->execute([$id]);
    }

    /** Semesters that have at least one assignment for this professor */
    public static function getSemestersByProfessor(int $profId): array {
        $sql = 'SELECT DISTINCT s.* FROM semesters s
                JOIN assignments a ON a.semester_id = s.id
                WHERE a.professor_id=?
                ORDER BY s.academic_year DESC, s.label';
        $stmt = pdo()->prepare($sql);
        $stmt->execute([$profId]);
        return $stmt->fetchAll();
    }

    public static function deleteForCourse(int $courseId): void {
        pdo()->prepare('DELETE FROM assignments WHERE course_id=?')->execute([$courseId]);
    }
}
