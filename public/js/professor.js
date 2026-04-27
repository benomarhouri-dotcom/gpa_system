$(document).ready(function () {

    // ── Step 1: Semester selected → load courses ──────────────────────────────
    $('#semesterSelect').change(function () {
        const semId = $(this).val();
        if (!semId) {
            $('#courseSelect').prop('disabled', true).html('<option value="">-- Select a semester first --</option>');
            $('#gradeTable').hide();
            return;
        }

        $.get('api/grades.php', { action: 'courses', semester_id: semId }, function (data) {
            let opts = '<option value="">-- Select course --</option>';
            $.each(data, function (i, c) {
                opts += `<option value="${c.id}">${c.name} (${c.credits} credits)</option>`;
            });
            $('#courseSelect').html(opts).prop('disabled', false);
            $('#gradeTable').hide();
            $('#feedback').html('');
        }, 'json').fail(function () {
            showFeedback('danger', 'Failed to load courses.');
        });
    });

    // ── Step 2: Course selected → load student table ──────────────────────────
    $('#courseSelect').change(function () {
        const semId    = $('#semesterSelect').val();
        const courseId = $(this).val();
        if (!courseId) { $('#gradeTable').hide(); return; }

        $.get('api/grades.php', { action: 'students', semester_id: semId, course_id: courseId },
            function (students) {
                if (students.error) {
                    showFeedback('danger', students.error);
                    return;
                }
                if (!students.length) {
                    showFeedback('warning', 'No students are enrolled in this semester.');
                    $('#gradeTable').hide();
                    return;
                }

                let html = '';
                $.each(students, function (i, s) {
                    html += `<tr>
                        <td><strong>${escapeHtml(s.name)}</strong></td>
                        <td class="text-muted">${s.id}</td>
                        <td>
                            <select class="form-select grade-select grade-input"
                                    data-student="${s.id}">
                                ${buildOptions(s.grade)}
                            </select>
                        </td>
                    </tr>`;
                });

                $('#gradeTable').find('tbody').html(html);
                $('#gradeTable').show();
                $('#feedback').html('');
            }, 'json'
        ).fail(function () {
            showFeedback('danger', 'Failed to load students.');
        });
    });

    // ── Step 3: Save grades ───────────────────────────────────────────────────
    $('#saveBtn').click(function () {
        const semId    = $('#semesterSelect').val();
        const courseId = $('#courseSelect').val();

        if (!semId || !courseId) {
            showFeedback('warning', 'Please select a semester and course first.');
            return;
        }

        const grades = [];
        $('.grade-input').each(function () {
            grades.push({
                student_id: $(this).data('student'),
                grade:      $(this).val()
            });
        });

        $.post('api/grades.php',
            { action: 'save', semester_id: semId, course_id: courseId, grades: grades },
            function (res) {
                if (res.success) {
                    showFeedback('success', `✅ ${res.saved} grade(s) saved successfully.`);
                } else {
                    showFeedback('danger', res.error || 'An error occurred.');
                }
            }, 'json'
        ).fail(function () {
            showFeedback('danger', 'Failed to save grades. Please try again.');
        });
    });

    // ── Helpers ───────────────────────────────────────────────────────────────
    function buildOptions(selected) {
        const opts = [
            ['', '-- Grade --'],
            ['4.0', 'A (4.0)'],
            ['3.0', 'B (3.0)'],
            ['2.0', 'C (2.0)'],
            ['1.0', 'D (1.0)'],
            ['0.0', 'F (0.0)'],
        ];
        return opts.map(o => {
            const sel = (String(o[0]) === String(selected)) ? ' selected' : '';
            return `<option value="${o[0]}"${sel}>${o[1]}</option>`;
        }).join('');
    }

    function showFeedback(type, msg) {
        const cls = { success: 'alert-success', danger: 'alert-danger', warning: 'alert-warning', info: 'alert-info' }[type] || 'alert-info';
        $('#feedback').html(`<div class="alert ${cls}">${msg}</div>`);
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.appendChild(document.createTextNode(str));
        return div.innerHTML;
    }
});
