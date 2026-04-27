<?php
class ProfessorController {
    public function handle(string $page): void {
        match ($page) {
            'professor.grades' => $this->grades(),
            default            => redirect('professor.grades'),
        };
    }

    private function grades(): void {
        $profId    = $_SESSION['user_id'];
        $semesters = Assignment::getSemestersByProfessor($profId);
        include __DIR__ . '/../views/professor/grades.php';
    }
}
