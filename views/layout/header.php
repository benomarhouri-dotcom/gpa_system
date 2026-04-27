<?php
// views/layout/header.php
// Variables expected: $pageTitle (string), $role (string), $activePage (string)
$role = $_SESSION['role'] ?? 'guest';
$name = $_SESSION['name'] ?? '';
$roleLabel = ucfirst($role);

$navItems = [
    'admin' => [
        ['page' => 'admin.dashboard',   'icon' => '🏠', 'label' => 'Dashboard'],
        ['page' => 'admin.semesters',   'icon' => '📅', 'label' => 'Semesters'],
        ['page' => 'admin.courses',     'icon' => '📚', 'label' => 'Courses'],
        ['page' => 'admin.professors',  'icon' => '👨‍🏫', 'label' => 'Professors'],
        ['page' => 'admin.students',    'icon' => '🎓', 'label' => 'Students'],
        ['page' => 'admin.enrollments', 'icon' => '📋', 'label' => 'Enrollments'],
        ['page' => 'admin.assignments', 'icon' => '🔗', 'label' => 'Assignments'],
    ],
    'professor' => [
        ['page' => 'professor.grades', 'icon' => '✏️', 'label' => 'Grade Entry'],
    ],
    'student' => [
        ['page' => 'student.dashboard', 'icon' => '🏠', 'label' => 'My Grades'],
        ['page' => 'student.history',   'icon' => '📊', 'label' => 'GPA History'],
    ],
];

$current = $_GET['page'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($pageTitle ?? 'GPA System') ?> — Academic GPA System</title>
<link rel="stylesheet" href="public/css/style.css">
</head>
<body>
<div class="app-layout">
<aside class="sidebar">
    <div class="sidebar-brand">
        <h2>🎓 GPA System</h2>
        <span><?= h($roleLabel) ?> Portal</span>
    </div>
    <div class="user-info">
        <p><?= h($name) ?></p>
        <span><?= h($roleLabel) ?></span>
    </div>
    <nav class="sidebar-nav">
        <?php foreach (($navItems[$role] ?? []) as $item): ?>
        <a href="index.php?page=<?= h($item['page']) ?>"
           class="<?= $current === $item['page'] ? 'active' : '' ?>">
            <span><?= $item['icon'] ?></span>
            <?= h($item['label']) ?>
        </a>
        <?php endforeach; ?>
    </nav>
    <div class="sidebar-footer">
        <a href="index.php?page=logout">⬅ Logout</a>
    </div>
</aside>
<main class="main-content">
<?= renderFlash() ?>
