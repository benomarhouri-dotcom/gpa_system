<?php $pageTitle = 'Enrollments'; include __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
    <h1>Enrollments</h1>
    <p>Manage student semester enrollments</p>
</div>

<div class="col-2" style="align-items:start">
<!-- ── Student Picker ─────────────────────────────────────────────────── -->
<div class="card">
    <div class="card-header">Select Student</div>
    <div class="card-body">
        <form method="GET" action="index.php">
            <input type="hidden" name="page" value="admin.enrollments">
            <div class="mb-2">
                <label class="form-label">Student</label>
                <select class="form-select" name="student_id" onchange="this.form.submit()">
                    <option value="">-- Select a student --</option>
                    <?php foreach ($students as $s): ?>
                    <option value="<?= h($s['id']) ?>"
                            <?= ($studentId == $s['id']) ? 'selected' : '' ?>>
                        <?= h($s['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>

        <?php if ($studentId): ?>
        <form method="POST" action="index.php?page=admin.enrollments">
            <input type="hidden" name="student_id" value="<?= h($studentId) ?>">
            <p class="form-label mt-2">Semesters (check to enroll)</p>
            <div class="check-list mb-3">
                <?php foreach ($semesters as $sem): ?>
                <label>
                    <input type="checkbox" name="semester_ids[]"
                           value="<?= h($sem['id']) ?>"
                           <?= in_array($sem['id'], $enrolled) ? 'checked' : '' ?>>
                    <span><?= h($sem['label'].' '.$sem['academic_year']) ?></span>
                    <?php if ($sem['is_active']): ?>
                    <span class="badge badge-active" style="margin-left:auto">Active</span>
                    <?php endif; ?>
                </label>
                <?php endforeach; ?>
            </div>
            <button class="btn btn-primary">Save Enrollments</button>
        </form>
        <?php else: ?>
        <p class="text-muted mt-2">Select a student to manage their enrollments.</p>
        <?php endif; ?>
    </div>
</div>

<!-- ── Info ────────────────────────────────────────────────────────────── -->
<div class="card">
    <div class="card-header">How it works</div>
    <div class="card-body">
        <p class="text-muted" style="font-size:.875rem;line-height:1.6">
            Select a student from the list. All semesters are shown as checkboxes.
            <br><br>
            ✅ <strong>Checked</strong> = enrolled in that semester.<br>
            ☐ <strong>Unchecked</strong> = not enrolled (or will be removed if no grades exist).
            <br><br>
            ⚠️ Enrollments with existing grades cannot be removed — they will be skipped with a warning.
        </p>
    </div>
</div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
