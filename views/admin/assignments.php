<?php $pageTitle = 'Assignments'; include __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
    <h1>Professor Assignments</h1>
    <p>Assign professors to courses per semester</p>
</div>

<div class="col-2" style="align-items:start">
<!-- ── Form ─────────────────────────────────────────────────────────────── -->
<div class="card">
    <div class="card-header">Create Assignment</div>
    <div class="card-body">
        <form method="POST" action="index.php?page=admin.assignments">
            <input type="hidden" name="action" value="save">
            <div class="mb-2">
                <label class="form-label">Professor</label>
                <select class="form-select" name="professor_id" required>
                    <option value="">-- Select professor --</option>
                    <?php foreach ($professors as $p): ?>
                    <option value="<?= h($p['id']) ?>"><?= h($p['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-2">
                <label class="form-label">Course</label>
                <select class="form-select" name="course_id" required>
                    <option value="">-- Select course --</option>
                    <?php foreach ($courses as $c): ?>
                    <option value="<?= h($c['id']) ?>"><?= h($c['name'].' ('.$c['semester_label'].' '.$c['academic_year'].')') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-2">
                <label class="form-label">Semester</label>
                <select class="form-select" name="semester_id" required>
                    <option value="">-- Select semester --</option>
                    <?php foreach ($semesters as $s): ?>
                    <option value="<?= h($s['id']) ?>"><?= h($s['label'].' '.$s['academic_year']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="btn btn-primary">Assign Professor</button>
        </form>
    </div>
</div>

<!-- ── List ─────────────────────────────────────────────────────────────── -->
<div class="card">
    <div class="card-header">All Assignments</div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr><th>Professor</th><th>Course</th><th>Semester</th><th></th></tr>
            </thead>
            <tbody>
            <?php if (!$assignments): ?>
            <tr><td colspan="4" class="text-muted text-center" style="padding:1.5rem">No assignments yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($assignments as $a): ?>
            <tr>
                <td><?= h($a['professor_name']) ?></td>
                <td><?= h($a['course_name']) ?></td>
                <td><?= h($a['semester_label'].' '.$a['academic_year']) ?></td>
                <td>
                    <form method="POST" action="index.php?page=admin.assignments" style="display:inline"
                          onsubmit="return confirm('Remove this assignment?')">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= h($a['id']) ?>">
                        <button class="btn btn-xs btn-danger">Remove</button>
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
