<?php $pageTitle = 'Semesters'; include __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
    <h1>Semesters</h1>
    <p>Manage academic semesters</p>
</div>

<div class="col-2" style="align-items:start">
<!-- ── Add / Edit Form ──────────────────────────────────────────────────── -->
<div class="card">
    <div class="card-header">Add Semester</div>
    <div class="card-body">
        <form method="POST" action="index.php?page=admin.semesters">
            <input type="hidden" name="action" value="save">
            <div class="mb-2">
                <label class="form-label">Label (e.g. S1, S2)</label>
                <input class="form-control" name="label" placeholder="S1" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Academic Year (e.g. 2024/2025)</label>
                <input class="form-control" name="academic_year" placeholder="2024/2025" required>
            </div>
            <button class="btn btn-primary">Add Semester</button>
        </form>
    </div>
</div>

<!-- ── List ────────────────────────────────────────────────────────────── -->
<div class="card">
    <div class="card-header">All Semesters</div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Label</th>
                    <th>Year</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$semesters): ?>
            <tr><td colspan="4" class="text-muted text-center" style="padding:1.5rem">No semesters yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($semesters as $s): ?>
            <tr>
                <td class="fw-bold"><?= h($s['label']) ?></td>
                <td><?= h($s['academic_year']) ?></td>
                <td>
                    <span class="badge <?= $s['is_active'] ? 'badge-active' : 'badge-inactive' ?>">
                        <?= $s['is_active'] ? 'Active' : 'Inactive' ?>
                    </span>
                </td>
                <td>
                    <div class="d-flex gap-2">
                        <?php if (!$s['is_active']): ?>
                        <form method="POST" action="index.php?page=admin.semesters" style="display:inline">
                            <input type="hidden" name="action" value="toggle">
                            <input type="hidden" name="id" value="<?= h($s['id']) ?>">
                            <button class="btn btn-sm btn-success">Set Active</button>
                        </form>
                        <?php endif; ?>
                        <form method="POST" action="index.php?page=admin.semesters" style="display:inline"
                              onsubmit="return confirm('Delete this semester?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= h($s['id']) ?>">
                            <button class="btn btn-sm btn-danger">Delete</button>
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
