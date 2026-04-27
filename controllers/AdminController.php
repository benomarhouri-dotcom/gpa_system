<?php
class AdminController {
    public function handle(string $page): void {
        match ($page) {
            'admin.dashboard'    => $this->dashboard(),
            'admin.semesters'    => $this->semesters(),
            'admin.courses'      => $this->courses(),
            'admin.professors'   => $this->professors(),
            'admin.students'     => $this->students(),
            'admin.enrollments'  => $this->enrollments(),
            'admin.assignments'  => $this->assignments(),
            default              => redirect('admin.dashboard'),
        };
    }

    // ── Dashboard ─────────────────────────────────────────────────────────────
    private function dashboard(): void {
        $stats = [
            'students'   => User::countByRole('student'),
            'professors' => User::countByRole('professor'),
            'semesters'  => Semester::count(),
        ];
        $avgGpa = GPA::averagePerSemester();
        include __DIR__ . '/../views/admin/dashboard.php';
    }

    // ── Semesters ─────────────────────────────────────────────────────────────
    private function semesters(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            match ($action) {
                'save'   => $this->saveSemester(),
                'toggle' => $this->toggleSemester(),
                'delete' => $this->deleteSemester(),
                default  => null,
            };
        }
        $semesters = Semester::getAll();
        include __DIR__ . '/../views/admin/semesters.php';
    }

    private function saveSemester(): void {
        $label = trim($_POST['label'] ?? '');
        $year  = trim($_POST['academic_year'] ?? '');
        $id    = intval($_POST['id'] ?? 0) ?: null;

        if (!$label || !$year) {
            flash('error', 'Label and academic year are required.');
            redirect('admin.semesters');
        }

        $id ? Semester::update($id, $label, $year)
            : Semester::create($label, $year);
        flash('success', 'Semester saved successfully.');
        redirect('admin.semesters');
    }

    private function toggleSemester(): void {
        $id = intval($_POST['id'] ?? 0);
        Semester::setAllInactive();
        Semester::setActive($id);
        flash('success', 'Active semester updated.');
        redirect('admin.semesters');
    }

    private function deleteSemester(): void {
        $id = intval($_POST['id'] ?? 0);
        if (Course::countBySemester($id) > 0) {
            flash('error', 'Cannot delete: semester has linked courses.');
            redirect('admin.semesters');
        }
        if (Enrollment::countBySemester($id) > 0) {
            flash('error', 'Cannot delete: students are enrolled in this semester.');
            redirect('admin.semesters');
        }
        Semester::delete($id);
        flash('success', 'Semester deleted.');
        redirect('admin.semesters');
    }

    // ── Courses ───────────────────────────────────────────────────────────────
    private function courses(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            match ($action) {
                'save'   => $this->saveCourse(),
                'delete' => $this->deleteCourse(),
                default  => null,
            };
        }
        $courses   = Course::getAll();
        $semesters = Semester::getAll();
        include __DIR__ . '/../views/admin/courses.php';
    }

    private function saveCourse(): void {
        $name    = trim($_POST['name'] ?? '');
        $credits = intval($_POST['credits'] ?? 0);
        $semId   = intval($_POST['semester_id'] ?? 0);
        $id      = intval($_POST['id'] ?? 0) ?: null;

        if (!$name) { flash('error', 'Course name is required.'); redirect('admin.courses'); }
        if ($credits <= 0) { flash('error', 'Credits must be a positive integer.'); redirect('admin.courses'); }
        if (!$semId)  { flash('error', 'Semester is required.'); redirect('admin.courses'); }

        $id ? Course::update($id, $name, $credits, $semId)
            : Course::create($name, $credits, $semId);
        flash('success', 'Course saved successfully.');
        redirect('admin.courses');
    }

    private function deleteCourse(): void {
        $id = intval($_POST['id'] ?? 0);
        if (Grade::countByCourse($id) > 0) {
            flash('error', 'Cannot delete: grades exist for this course.');
            redirect('admin.courses');
        }
        Assignment::deleteForCourse($id);
        Course::delete($id);
        flash('success', 'Course deleted.');
        redirect('admin.courses');
    }

    // ── Professors ────────────────────────────────────────────────────────────
    private function professors(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            match ($action) {
                'save'   => $this->saveProfessor(),
                'delete' => $this->deleteProfessor(),
                default  => null,
            };
        }
        $professors = User::getAllByRole('professor');
        include __DIR__ . '/../views/admin/professors.php';
    }

    private function saveProfessor(): void {
        $name  = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pass  = $_POST['password'] ?? '';
        $id    = intval($_POST['id'] ?? 0) ?: null;

        if (!$name || !$email) { flash('error', 'Name and email are required.'); redirect('admin.professors'); }
        if (User::emailExists($email, $id)) { flash('error', 'Email already in use.'); redirect('admin.professors'); }

        if ($id) {
            User::update($id, $name, $email);
            if ($pass) User::updatePassword($id, password_hash($pass, PASSWORD_BCRYPT));
        } else {
            if (!$pass) { flash('error', 'Password is required for new accounts.'); redirect('admin.professors'); }
            User::create($name, $email, password_hash($pass, PASSWORD_BCRYPT), 'professor');
        }
        flash('success', 'Professor saved.');
        redirect('admin.professors');
    }

    private function deleteProfessor(): void {
        $id = intval($_POST['id'] ?? 0);
        pdo()->prepare('DELETE FROM assignments WHERE professor_id=?')->execute([$id]);
        User::delete($id);
        flash('success', 'Professor deleted.');
        redirect('admin.professors');
    }

    // ── Students ──────────────────────────────────────────────────────────────
    private function students(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            match ($action) {
                'save'   => $this->saveStudent(),
                'delete' => $this->deleteStudent(),
                default  => null,
            };
        }
        $students = User::getAllByRole('student');
        include __DIR__ . '/../views/admin/students.php';
    }

    private function saveStudent(): void {
        $name  = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pass  = $_POST['password'] ?? '';
        $id    = intval($_POST['id'] ?? 0) ?: null;

        if (!$name || !$email) { flash('error', 'Name and email are required.'); redirect('admin.students'); }
        if (User::emailExists($email, $id)) { flash('error', 'Email already in use.'); redirect('admin.students'); }

        if ($id) {
            User::update($id, $name, $email);
            if ($pass) User::updatePassword($id, password_hash($pass, PASSWORD_BCRYPT));
        } else {
            if (!$pass) { flash('error', 'Password is required for new accounts.'); redirect('admin.students'); }
            User::create($name, $email, password_hash($pass, PASSWORD_BCRYPT), 'student');
        }
        flash('success', 'Student saved.');
        redirect('admin.students');
    }

    private function deleteStudent(): void {
        $id = intval($_POST['id'] ?? 0);
        Grade::deleteByStudent($id);
        GPA::deleteByStudent($id);
        Enrollment::deleteAllForStudent($id);
        User::delete($id);
        flash('success', 'Student deleted.');
        redirect('admin.students');
    }

    // ── Enrollments ───────────────────────────────────────────────────────────
    private function enrollments(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->saveEnrollments();
        }
        $students  = User::getAllByRole('student');
        $semesters = Semester::getAll();
        $studentId = intval($_GET['student_id'] ?? 0);
        $enrolled  = $studentId ? Enrollment::getSemesterIds($studentId) : [];
        include __DIR__ . '/../views/admin/enrollments.php';
    }

    private function saveEnrollments(): void {
        $studentId  = intval($_POST['student_id'] ?? 0);
        $newIds     = array_map('intval', $_POST['semester_ids'] ?? []);
        $currentIds = Enrollment::getSemesterIds($studentId);

        $toAdd    = array_diff($newIds, $currentIds);
        $toRemove = array_diff($currentIds, $newIds);
        $warnings = [];

        foreach ($toAdd as $semId) {
            Enrollment::create($studentId, $semId);
        }
        foreach ($toRemove as $semId) {
            if (Grade::countByStudentSemester($studentId, $semId) > 0) {
                $sem = Semester::getById($semId);
                $warnings[] = "Kept enrollment in {$sem['label']} (has grades).";
            } else {
                Enrollment::delete($studentId, $semId);
            }
        }

        $msg = 'Enrollments updated.';
        if ($warnings) $msg .= ' Warning: ' . implode(' ', $warnings);
        flash($warnings ? 'warning' : 'success', $msg);
        redirect('admin.enrollments?student_id=' . $studentId);
    }

    // ── Assignments ───────────────────────────────────────────────────────────
    private function assignments(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            match ($action) {
                'save'   => $this->saveAssignment(),
                'delete' => $this->deleteAssignment(),
                default  => null,
            };
        }
        $assignments = Assignment::getAll();
        $professors  = User::getAllByRole('professor');
        $courses     = Course::getAll();
        $semesters   = Semester::getAll();
        include __DIR__ . '/../views/admin/assignments.php';
    }

    private function saveAssignment(): void {
        $profId   = intval($_POST['professor_id'] ?? 0);
        $courseId = intval($_POST['course_id'] ?? 0);
        $semId    = intval($_POST['semester_id'] ?? 0);

        if (Assignment::courseAlreadyAssigned($courseId, $semId)) {
            flash('error', 'This course already has a professor assigned for this semester.');
            redirect('admin.assignments');
        }
        if (Assignment::exists($profId, $courseId, $semId)) {
            flash('warning', 'This assignment already exists.');
            redirect('admin.assignments');
        }
        Assignment::create($profId, $courseId, $semId);
        flash('success', 'Assignment created.');
        redirect('admin.assignments');
    }

    private function deleteAssignment(): void {
        $id = intval($_POST['id'] ?? 0);
        Assignment::delete($id);
        flash('success', 'Assignment removed.');
        redirect('admin.assignments');
    }
}
