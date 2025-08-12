<div class="card">
    <div class="card-header">
        <h1 class="card-title">Schedule New Lesson</h1>
        <p class="text-muted">Fill in the form below to schedule a new driving lesson.</p>
    </div>
    
    <div class="card-body">
        <form method="POST" action="<?= url('lessons') ?>" class="needs-validation" novalidate>
            <?= csrfField() ?>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="student_id" class="form-label">Student *</label>
                        <select id="student_id" name="student_id" class="form-control" required>
                            <option value="">Select a student</option>
                            <?php foreach ($students as $student): ?>
                                <option value="<?= $student['id'] ?>" <?= old('student_id') == $student['id'] ? 'selected' : '' ?>>
                                    <?= e($student['first_name'] . ' ' . $student['last_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">
                            Please select a student.
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="instructor_id" class="form-label">Instructor *</label>
                        <select id="instructor_id" name="instructor_id" class="form-control" required>
                            <option value="">Select an instructor</option>
                            <?php foreach ($instructors as $instructor): ?>
                                <option value="<?= $instructor['id'] ?>" <?= old('instructor_id') == $instructor['id'] ? 'selected' : '' ?>>
                                    <?= e($instructor['first_name'] . ' ' . $instructor['last_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback">
                            Please select an instructor.
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group mb-3">
                        <label for="lesson_date" class="form-label">Lesson Date *</label>
                        <input type="date" 
                               id="lesson_date" 
                               name="lesson_date" 
                               class="form-control" 
                               value="<?= old('lesson_date') ?>" 
                               min="<?= date('Y-m-d') ?>"
                               required>
                        <div class="invalid-feedback">
                            Please select a lesson date.
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-group mb-3">
                        <label for="start_time" class="form-label">Start Time *</label>
                        <input type="time" 
                               id="start_time" 
                               name="start_time" 
                               class="form-control" 
                               value="<?= old('start_time') ?>" 
                               required>
                        <div class="invalid-feedback">
                            Please select a start time.
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-group mb-3">
                        <label for="duration" class="form-label">Duration (minutes) *</label>
                        <select id="duration" name="duration" class="form-control" required>
                            <option value="">Select duration</option>
                            <option value="30" <?= old('duration') == '30' ? 'selected' : '' ?>>30 minutes</option>
                            <option value="60" <?= old('duration') == '60' ? 'selected' : '' ?>>1 hour</option>
                            <option value="90" <?= old('duration') == '90' ? 'selected' : '' ?>>1.5 hours</option>
                            <option value="120" <?= old('duration') == '120' ? 'selected' : '' ?>>2 hours</option>
                        </select>
                        <div class="invalid-feedback">
                            Please select a duration.
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="form-group mb-3">
                <label for="location" class="form-label">Location</label>
                <input type="text" 
                       id="location" 
                       name="location" 
                       class="form-control" 
                       value="<?= old('location') ?>" 
                       placeholder="e.g., Main Street Practice Area, Highway 101">
            </div>
            
            <div class="form-group mb-3">
                <label for="notes" class="form-label">Notes</label>
                <textarea id="notes" 
                          name="notes" 
                          class="form-control" 
                          rows="3" 
                          placeholder="Any special instructions or notes for this lesson"><?= old('notes') ?></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Schedule Lesson
                </button>
                <a href="<?= url('lessons') ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
// Form validation
(function() {
    'use strict';
    window.addEventListener('load', function() {
        var forms = document.getElementsByClassName('needs-validation');
        var validation = Array.prototype.filter.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();

// Check for scheduling conflicts
document.getElementById('instructor_id').addEventListener('change', function() {
    checkSchedulingConflicts();
});

document.getElementById('lesson_date').addEventListener('change', function() {
    checkSchedulingConflicts();
});

document.getElementById('start_time').addEventListener('change', function() {
    checkSchedulingConflicts();
});

document.getElementById('duration').addEventListener('change', function() {
    checkSchedulingConflicts();
});

function checkSchedulingConflicts() {
    const instructorId = document.getElementById('instructor_id').value;
    const lessonDate = document.getElementById('lesson_date').value;
    const startTime = document.getElementById('start_time').value;
    const duration = document.getElementById('duration').value;
    
    if (instructorId && lessonDate && startTime && duration) {
        // Here you could make an AJAX call to check for conflicts
        // For now, we'll just show a basic validation
        console.log('Checking for scheduling conflicts...');
    }
}

// Set minimum date to today
document.getElementById('lesson_date').min = new Date().toISOString().split('T')[0];
</script>
