<?php $pageTitle = 'Courses'; include __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
    <h1>Courses</h1>
    <p>Manage courses linked to semesters</p>
</div>

<div class="col-2" style="align-items:start">
<!-- ── Form ─────────────────────────────────────────────────────────────── -->
<div class="card">
    <div class="card-header">Add Course</div>
    <div class="card-body">
        <form method="POST" action="index.php?page=admin.courses">
            <input type="hidden" name="action" value="save">
            <div class="mb-2">
                <label class="form-label">Course Name</label>
                <input class="form-control" name="name" placeholder="e.g. Algorithms" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Credits</label>
                <input class="form-control" type="number" name="credits" min="1" max="10" placeholder="3" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Semester</label>
                <select class="form-select" name="semester_id" required>
                    <option value="">-- Select Semester --</option>
                    <?php foreach ($semesters as $s): ?>
                    <option value="<?= h($s['id']) ?>"><?= h($s['label'].' '.$s['academic_year']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn btn-primary">Add Course</button>
        </form>
    </div>
</div>

<!-- ── List ─────────────────────────────────────────────────────────────── -->
<div class="card">
    <div class="card-header">All Courses</div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr><th>Course</th><th>Credits</th><th>Semester</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php if (!$courses): ?>
            <tr><td colspan="4" class="text-muted text-center" style="padding:1.5rem">No courses yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($courses as $c): ?>
            <tr>
                <td class="fw-bold"><?= h($c['name']) ?></td>
                <td><span class="badge badge-info"><?= h($c['credits']) ?> cr</span></td>
                <td><?= h($c['semester_label'].' '.$c['academic_year']) ?></td>
                <td>
                    <form method="POST" action="index.php?page=admin.courses" style="display:inline"
                          onsubmit="return confirm('Delete this course and all its assignments?')">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= h($c['id']) ?>">
                        <button class="btn btn-xs btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
