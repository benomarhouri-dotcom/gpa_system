<?php $pageTitle = 'Students'; include __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
    <h1>Students</h1>
    <p>Manage student accounts</p>
</div>

<div class="col-2" style="align-items:start">
<!-- ── Form ─────────────────────────────────────────────────────────────── -->
<div class="card">
    <div class="card-header">Add Student</div>
    <div class="card-body">
        <form method="POST" action="index.php?page=admin.students">
            <input type="hidden" name="action" value="save">
            <div class="mb-2">
                <label class="form-label">Full Name</label>
                <input class="form-control" name="name" placeholder="Amira Kaci" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Email</label>
                <input class="form-control" type="email" name="email" placeholder="student@school.dz" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Password</label>
                <input class="form-control" type="password" name="password" placeholder="Temporary password" required>
            </div>
            <button class="btn btn-primary">Add Student</button>
        </form>
    </div>
</div>

<!-- ── List ─────────────────────────────────────────────────────────────── -->
<div class="card">
    <div class="card-header">All Students (<?= count($students) ?>)</div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr><th>Name</th><th>Email</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php if (!$students): ?>
            <tr><td colspan="3" class="text-muted text-center" style="padding:1.5rem">No students yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($students as $s): ?>
            <tr>
                <td class="fw-bold"><?= h($s['name']) ?></td>
                <td class="text-muted"><?= h($s['email']) ?></td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="index.php?page=admin.enrollments&student_id=<?= h($s['id']) ?>"
                           class="btn btn-xs btn-outline">Enroll</a>
                        <form method="POST" action="index.php?page=admin.students" style="display:inline"
                              onsubmit="return confirm('Delete student and all their data?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= h($s['id']) ?>">
                            <button class="btn btn-xs btn-danger">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
