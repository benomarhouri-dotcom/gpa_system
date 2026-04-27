<?php
class Enrollment {
    public static function getSemesterIds(int $studentId): array {
        $stmt = pdo()->prepare('SELECT semester_id FROM enrollments WHERE student_id=?');
        $stmt->execute([$studentId]);
        return array_column($stmt->fetchAll(), 'semester_id');
    }

    public static function getSemestersByStudent(int $studentId): array {
        $sql = 'SELECT s.* FROM semesters s
                JOIN enrollments e ON e.semester_id = s.id
                WHERE e.student_id=?
                ORDER BY s.academic_year DESC, s.label';
        $stmt = pdo()->prepare($sql);
        $stmt->execute([$studentId]);
        return $stmt->fetchAll();
    }

    public static function getStudentsBySemester(int $semId): array {
        $sql = 'SELECT u.id, u.name, u.email FROM users u
                JOIN enrollments e ON e.student_id = u.id
                WHERE e.semester_id=? AND u.role="student"
                ORDER BY u.name';
        $stmt = pdo()->prepare($sql);
        $stmt->execute([$semId]);
        return $stmt->fetchAll();
    }

    public static function exists(int $studentId, int $semId): bool {
        $stmt = pdo()->prepare('SELECT id FROM enrollments WHERE student_id=? AND semester_id=?');
        $stmt->execute([$studentId, $semId]);
        return (bool)$stmt->fetch();
    }

    public static function create(int $studentId, int $semId): void {
        pdo()->prepare('INSERT IGNORE INTO enrollments (student_id, semester_id) VALUES (?,?)')
             ->execute([$studentId, $semId]);
    }

    public static function delete(int $studentId, int $semId): void {
        pdo()->prepare('DELETE FROM enrollments WHERE student_id=? AND semester_id=?')
             ->execute([$studentId, $semId]);
    }

    public static function deleteAllForStudent(int $studentId): void {
        pdo()->prepare('DELETE FROM enrollments WHERE student_id=?')->execute([$studentId]);
    }

    public static function countBySemester(int $semId): int {
        $stmt = pdo()->prepare('SELECT COUNT(*) FROM enrollments WHERE semester_id=?');
        $stmt->execute([$semId]);
        return (int)$stmt->fetchColumn();
    }
}
