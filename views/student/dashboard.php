<?php $pageTitle = 'My Grades'; include __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
    <h1>My Grades</h1>
    <p>Current semester overview</p>
</div>

<div id="studentDashboard">
    <p class="text-muted">Loading your grades…</p>
</div>

<script>
fetch('api/gpa.php?action=current')
    .then(r => r.json())
    .then(data => {
        const el = document.getElementById('studentDashboard');
        if (data.error) {
            el.innerHTML = `<div class="alert alert-warning">${data.error}</div>`;
            return;
        }

        const gpa = data.gpa ?? null;
        let gpaClass = 'gpa-fail', gpaLabel = 'Fail';
        if (gpa >= 3.7) { gpaClass = 'gpa-distinction'; gpaLabel = 'Distinction'; }
        else if (gpa >= 3.0) { gpaClass = 'gpa-merit'; gpaLabel = 'Merit'; }
        else if (gpa >= 2.0) { gpaClass = 'gpa-pass'; gpaLabel = 'Pass'; }

        let rows = data.courses.map(c => {
            const g = c.grade !== null ? c.grade : null;
            const gradeStr = g !== null ? g.toFixed(1) : '—';
            const badge = g !== null
                ? (g >= 3.0 ? 'badge-success' : g >= 2.0 ? 'badge-warning' : 'badge-danger')
                : 'badge-secondary';
            const label = g !== null
                ? (['F','D','C','B','A'][Math.round(g)] ?? g.toFixed(1))
                : 'Pending';
            return `<tr>
                <td><strong>${c.name}</strong></td>
                <td><span class="badge badge-info">${c.credits} cr</span></td>
                <td>${gradeStr}</td>
                <td><span class="badge ${badge}">${label}</span></td>
                <td>${g !== null ? (g * c.credits).toFixed(1) : '—'}</td>
            </tr>`;
        }).join('');

        el.innerHTML = `
        <div class="stats-grid" style="grid-template-columns:auto 1fr;margin-bottom:1.5rem">
            <div class="stat-card">
                <div>
                    <div class="gpa-badge ${gpaClass}">${gpa !== null ? gpa.toFixed(2) : '—'}</div>
                    <div class="stat-lbl">${gpa !== null ? gpaLabel : 'No grades yet'}</div>
                </div>
            </div>
            <div class="stat-card">
                <div>
                    <p style="margin:0;font-weight:600">${data.semester.label} — ${data.semester.academic_year}</p>
                    <p class="text-muted" style="margin:.25rem 0 0;font-size:.875rem">Current Semester</p>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">Course Grades</div>
            <div class="table-responsive">
                <table>
                    <thead><tr><th>Course</th><th>Credits</th><th>Grade</th><th>Letter</th><th>Points</th></tr></thead>
                    <tbody>${rows}</tbody>
                </table>
            </div>
        </div>`;
    })
    .catch(() => {
        document.getElementById('studentDashboard').innerHTML =
            '<div class="alert alert-danger">Failed to load grades. Please try again.</div>';
    });
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
