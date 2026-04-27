<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Semester.php';
require_once __DIR__ . '/../models/Course.php';
require_once __DIR__ . '/../models/Enrollment.php';
require_once __DIR__ . '/../models/Grade.php';
require_once __DIR__ . '/../models/GPA.php';

$action = $_GET['action'] ?? '';

// CSV export doesn't need JSON headers
if ($action === 'export') {
    requireRole('student');
    $studentId = $_SESSION['user_id'];
    $rows      = Grade::getAllWithDetailsByStudent($studentId);

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="gpa_history.csv"');

    $out = fopen('php://output', 'w');
    fputcsv($out, ['Semester', 'Academic Year', 'Course', 'Credits', 'Grade', 'Grade Points']);
    foreach ($rows as $row) {
        fputcsv($out, [
            $row['semester_label'],
            $row['academic_year'],
            $row['course_name'],
            $row['credits'],
            $row['grade'],
            round($row['grade'] * $row['credits'], 2),
        ]);
    }
    fclose($out);
    exit;
}

header('Content-Type: application/json');

switch ($action) {

    // ── Current semester grades + GPA ─────────────────────────────────────────
    case 'current':
        requireRole('student');
        $studentId = $_SESSION['user_id'];
        $semester  = Semester::getActive();

        if (!$semester) {
            echo json_encode(['error' => 'No active semester']);
            exit;
        }
        if (!Enrollment::exists($studentId, $semester['id'])) {
            echo json_encode(['error' => 'You are not enrolled in the active semester.']);
            exit;
        }

        $courses = Course::getBySemester($semester['id']);
        foreach ($courses as &$c) {
            $c['grade']        = Grade::get($studentId, $c['id'], $semester['id']);
            $c['grade_points'] = ($c['grade'] ?? 0) * $c['credits'];
        }

        $gpa = GPA::get($studentId, $semester['id']);
        echo json_encode(['semester' => $semester, 'courses' => $courses, 'gpa' => $gpa]);
        break;

    // ── Full history across all enrolled semesters ────────────────────────────
    case 'history':
        requireRole('student');
        $studentId = $_SESSION['user_id'];
        $semesters = Enrollment::getSemestersByStudent($studentId);

        foreach ($semesters as &$sem) {
            $sem['courses'] = Course::getBySemester($sem['id']);
            foreach ($sem['courses'] as &$c) {
                $c['grade']        = Grade::get($studentId, $c['id'], $sem['id']);
                $c['grade_points'] = ($c['grade'] ?? 0) * $c['credits'];
            }
            $sem['gpa'] = GPA::get($studentId, $sem['id']);
        }

        echo json_encode($semesters);
        break;

    default:
        http_response_code(400);
        echo json_encode(['error' => 'Unknown action']);
}
