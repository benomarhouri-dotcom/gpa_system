<?php
session_start();
require_once __DIR__ . '/config.php';

// Auto-load all models and controllers
spl_autoload_register(function (string $class) {
    $dirs = [__DIR__ . '/models/', __DIR__ . '/controllers/'];
    foreach ($dirs as $dir) {
        $file = $dir . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$page = $_GET['page'] ?? 'login';

match (true) {
    in_array($page, ['login', 'logout'])    => (new AuthController())->handle($page),
    str_starts_with($page, 'admin.')        => (function () use ($page) {
                                                    requireRole('admin');
                                                    (new AdminController())->handle($page);
                                               })(),
    str_starts_with($page, 'professor.')    => (function () use ($page) {
                                                    requireRole('professor');
                                                    (new ProfessorController())->handle($page);
                                               })(),
    str_starts_with($page, 'student.')      => (function () use ($page) {
                                                    requireRole('student');
                                                    (new StudentController())->handle($page);
                                               })(),
    default                                 => redirect('login'),
};
