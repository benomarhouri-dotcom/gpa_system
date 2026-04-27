<?php $pageTitle = 'Dashboard'; include __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
    <h1>Admin Dashboard</h1>
    <p>Overview of the academic management system</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">🎓</div>
        <div>
            <div class="stat-val"><?= h($stats['students']) ?></div>
            <div class="stat-lbl">Students</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">👨‍🏫</div>
        <div>
            <div class="stat-val"><?= h($stats['professors']) ?></div>
            <div class="stat-lbl">Professors</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon amber">📅</div>
        <div>
            <div class="stat-val"><?= h($stats['semesters']) ?></div>
            <div class="stat-lbl">Semesters</div>
        </div>
    </div>
</div>

<?php if ($avgGpa): ?>
<div class="card mb-3">
    <div class="card-header">Average GPA per Semester</div>
    <div class="card-body">
        <canvas id="gpaChart" height="90"></canvas>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('gpaChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_map(fn($r) => $r['label'].' '.$r['academic_year'], $avgGpa)) ?>,
        datasets: [{
            label: 'Average GPA',
            data: <?= json_encode(array_column($avgGpa, 'avg_gpa')) ?>,
            backgroundColor: 'rgba(26,86,219,.75)',
            borderRadius: 6,
        }]
    },
    options: {
        scales: {
            y: { min: 0, max: 4, grid: { color: '#f0f4f8' } },
            x: { grid: { display: false } }
        },
        plugins: { legend: { display: false } }
    }
});
</script>
<?php endif; ?>

<div class="card">
    <div class="card-header">Quick Links</div>
    <div class="card-body">
        <div class="d-flex gap-2" style="flex-wrap:wrap">
            <a href="index.php?page=admin.semesters"   class="btn btn-outline">📅 Manage Semesters</a>
            <a href="index.php?page=admin.courses"     class="btn btn-outline">📚 Manage Courses</a>
            <a href="index.php?page=admin.professors"  class="btn btn-outline">👨‍🏫 Manage Professors</a>
            <a href="index.php?page=admin.students"    class="btn btn-outline">🎓 Manage Students</a>
            <a href="index.php?page=admin.enrollments" class="btn btn-outline">📋 Enrollments</a>
            <a href="index.php?page=admin.assignments" class="btn btn-outline">🔗 Assignments</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
