<?php
class StudentController {
    public function handle(string $page): void {
        match ($page) {
            'student.dashboard' => $this->dashboard(),
            'student.history'   => $this->history(),
            default             => redirect('student.dashboard'),
        };
    }

    private function dashboard(): void {
        include __DIR__ . '/../views/student/dashboard.php';
    }

    private function history(): void {
        include __DIR__ . '/../views/student/history.php';
    }
}
