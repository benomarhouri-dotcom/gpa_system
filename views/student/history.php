<?php $pageTitle = 'GPA History'; include __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
    <h1>GPA History</h1>
    <p>All semesters and grades</p>
</div>

<div class="d-flex gap-2 mb-3">
    <a href="api/gpa.php?action=export" class="btn btn-outline">⬇ Export CSV</a>
</div>

<div id="historyArea">
    <p class="text-muted">Loading history…</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4/dist/chart.umd.min.js"></script>
<script>
fetch('api/gpa.php?action=history')
    .then(r => r.json())
    .then(semesters => {
        const el = document.getElementById('historyArea');
        if (!semesters.length) {
            el.innerHTML = '<div class="alert alert-info">No enrolled semesters found.</div>';
            return;
        }

        // Build GPA chart data
        const chartLabels = semesters.map(s => `${s.label} ${s.academic_year}`);
        const chartData   = semesters.map(s => s.gpa ?? null);

        let html = `
        <div class="card mb-3">
            <div class="card-header">GPA Trend</div>
            <div class="card-body"><canvas id="gpaLineChart" height="80"></canvas></div>
        </div>`;

        semesters.forEach(sem => {
            const gpa = sem.gpa ?? null;
            let gpaClass = 'gpa-fail';
            if (gpa >= 3.7) gpaClass = 'gpa-distinction';
            else if (gpa >= 3.0) gpaClass = 'gpa-merit';
            else if (gpa >= 2.0) gpaClass = 'gpa-pass';

            let rows = (sem.courses || []).map(c => {
                const g = c.grade !== null ? parseFloat(c.grade) : null;
                const gradeStr = g !== null ? g.toFixed(1) : '—';
                const letters = ['F','D','C','B','A'];
                const letter  = g !== null ? (letters[Math.round(g)] ?? '?') : 'Pending';
                const badge   = g !== null
                    ? (g >= 3.0 ? 'badge-success' : g >= 2.0 ? 'badge-warning' : 'badge-danger')
                    : 'badge-secondary';
                return `<tr>
                    <td>${c.name}</td>
                    <td><span class="badge badge-info">${c.credits} cr</span></td>
                    <td>${gradeStr}</td>
                    <td><span class="badge ${badge}">${letter}</span></td>
                    <td>${g !== null ? (g * c.credits).toFixed(1) : '—'}</td>
                </tr>`;
            }).join('');

            html += `
            <div class="card mb-3">
                <div class="card-header">
                    ${sem.label} — ${sem.academic_year}
                    <span class="gpa-badge ${gpaClass}" style="font-size:1.25rem">
                        GPA: ${gpa !== null ? gpa.toFixed(2) : '—'}
                    </span>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead><tr><th>Course</th><th>Credits</th><th>Grade</th><th>Letter</th><th>Points</th></tr></thead>
                        <tbody>${rows || '<tr><td colspan="5" class="text-muted text-center" style="padding:1rem">No grades entered yet.</td></tr>'}</tbody>
                    </table>
                </div>
            </div>`;
        });

        el.innerHTML = html;

        // Render line chart
        new Chart(document.getElementById('gpaLineChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'GPA',
                    data: chartData,
                    borderColor: '#1a56db',
                    backgroundColor: 'rgba(26,86,219,.1)',
                    tension: .3,
                    fill: true,
                    pointBackgroundColor: '#1a56db',
                    pointRadius: 5,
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
    })
    .catch(() => {
        document.getElementById('historyArea').innerHTML =
            '<div class="alert alert-danger">Failed to load history.</div>';
    });
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
