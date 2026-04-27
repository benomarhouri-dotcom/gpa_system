<?php
class GPA {
    public static function recompute(int $studentId, int $semId): void {
        $rows         = Grade::getAllWithCredits($studentId, $semId);
        $totalPoints  = 0.0;
        $totalCredits = 0;

        foreach ($rows as $row) {
            $totalPoints  += (float)$row['grade'] * (int)$row['credits'];
            $totalCredits += (int)$row['credits'];
        }

        if ($totalCredits > 0) {
            $gpa = round($totalPoints / $totalCredits, 2);
            self::upsert($studentId, $semId, $gpa);
        }
    }

    public static function get(int $studentId, int $semId): ?float {
        $stmt = pdo()->prepare(
            'SELECT gpa FROM gpa_records WHERE student_id=? AND semester_id=?'
        );
        $stmt->execute([$studentId, $semId]);
        $row = $stmt->fetch();
        return $row ? (float)$row['gpa'] : null;
    }

    public static function upsert(int $studentId, int $semId, float $gpa): void {
        $sql = 'INSERT INTO gpa_records (student_id, semester_id, gpa) VALUES (?,?,?)
                ON DUPLICATE KEY UPDATE gpa=VALUES(gpa)';
        pdo()->prepare($sql)->execute([$studentId, $semId, $gpa]);
    }

    public static function deleteByStudent(int $studentId): void {
        pdo()->prepare('DELETE FROM gpa_records WHERE student_id=?')->execute([$studentId]);
    }

    /** Average GPA per semester across all students (for admin dashboard chart) */
    public static function averagePerSemester(): array {
        $sql = 'SELECT s.label, s.academic_year, ROUND(AVG(g.gpa),2) AS avg_gpa
                FROM gpa_records g
                JOIN semesters s ON s.id = g.semester_id
                GROUP BY g.semester_id
                ORDER BY s.academic_year, s.label';
        return pdo()->query($sql)->fetchAll();
    }
}
