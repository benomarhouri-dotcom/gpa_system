<?php $pageTitle = 'Professors'; include __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
    <h1>Professors</h1>
    <p>Manage professor accounts</p>
</div>

<div class="col-2" style="align-items:start">
<!-- ── Form ─────────────────────────────────────────────────────────────── -->
<div class="card">
    <div class="card-header">Add Professor</div>
    <div class="card-body">
        <form method="POST" action="index.php?page=admin.professors">
            <input type="hidden" name="action" value="save">
            <div class="mb-2">
                <label class="form-label">Full Name</label>
                <input class="form-control" name="name" placeholder="Dr. Ahmed Bensalem" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Email</label>
                <input class="form-control" type="email" name="email" placeholder="prof@school.dz" required>
            </div>
            <div class="mb-2">
                <label class="form-label">Password</label>
                <input class="form-control" type="password" name="password" placeholder="Temporary password" required>
            </div>
            <button class="btn btn-primary">Add Professor</button>
        </form>
    </div>
</div>

<!-- ── List ─────────────────────────────────────────────────────────────── -->
<div class="card">
    <div class="card-header">All Professors (<?= count($professors) ?>)</div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr><th>Name</th><th>Email</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php if (!$professors): ?>
            <tr><td colspan="3" class="text-muted text-center" style="padding:1.5rem">No professors yet.</td></tr>
            <?php endif; ?>
            <?php foreach ($professors as $p): ?>
            <tr>
                <td class="fw-bold"><?= h($p['name']) ?></td>
                <td class="text-muted"><?= h($p['email']) ?></td>
                <td>
                    <form method="POST" action="index.php?page=admin.professors" style="display:inline"
                          onsubmit="return confirm('Delete this professor?')">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= h($p['id']) ?>">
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
