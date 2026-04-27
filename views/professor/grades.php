<?php $pageTitle = 'Grade Entry'; include __DIR__ . '/../layout/header.php'; ?>

<div class="page-header">
    <h1>Grade Entry</h1>
    <p>Select a semester and course to enter student grades</p>
</div>

<div class="card mb-3">
    <div class="card-header">Select Course</div>
    <div class="card-body">
        <div class="form-grid">
            <div>
                <label class="form-label">Semester</label>
                <select class="form-select" id="semesterSelect">
                    <option value="">-- Select semester --</option>
                    <?php foreach ($semesters as $s): ?>
                    <option value="<?= h($s['id']) ?>">
                        <?= h($s['label'].' '.$s['academic_year']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="form-label">Course</label>
                <select class="form-select" id="courseSelect" disabled>
                    <option value="">-- Select a semester first --</option>
                </select>
            </div>
        </div>
    </div>
</div>

<div id="feedback"></div>

<div class="card" id="gradeTable">
    <div class="card-header">
        Student Grades
        <button class="btn btn-success btn-sm" id="saveBtn">💾 Save Grades</button>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Student ID</th>
                    <th>Grade</th>
                </tr>
            </thead>
            <tbody id="gradeTbody">
            </tbody>
        </table>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="public/js/professor.js"></script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
