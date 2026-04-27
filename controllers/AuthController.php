<?php
class AuthController {
    public function handle(string $page): void {
        match ($page) {
            'login'  => $this->login(),
            'logout' => $this->logout(),
        };
    }

    private function login(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $user     = User::findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id']       = $user['id'];
                $_SESSION['role']          = $user['role'];
                $_SESSION['name']          = $user['name'];
                $_SESSION['last_activity'] = time();

                match ($user['role']) {
                    'admin'     => redirect('admin.dashboard'),
                    'professor' => redirect('professor.grades'),
                    'student'   => redirect('student.dashboard'),
                };
            } else {
                flash('error', 'Invalid email or password.');
                redirect('login');
            }
        }
        include __DIR__ . '/../views/login.php';
    }

    private function logout(): void {
        session_destroy();
        redirect('login');
    }
}
