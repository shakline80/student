<?php
/**
 * Lesson Edit View
 * Form for editing lesson information
 */
?>

<div class="page-header">
    <h2>Edit Lesson</h2>
    <a href="<?php echo url('lessons/' . $lesson['id']); ?>" class="btn secondary">Back to Lesson</a>
</div>

<?php echo displayFlash('error', 'alert error'); ?>

<form action="<?php echo url('lessons/' . $lesson['id']); ?>" method="POST" class="form">
    <?php echo csrfField(); ?>
    <input type="hidden" name="_method" value="PUT">
    
    <div class="form-row">
        <div class="form-group">
            <label for="student_id">Student *</label>
            <select id="student_id" name="student_id" required>
                <option value="">Select Student</option>
                <?php foreach ($students as $student): ?>
                    <option value="<?php echo e($student['id']); ?>" <?php echo ($lesson['student_id'] == $student['id']) ? 'selected' : ''; ?>>
                        <?php echo e($student['first_name'] . ' ' . $student['last_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="instructor_id">Instructor *</label>
            <select id="instructor_id" name="instructor_id" required>
                <option value="">Select Instructor</option>
                <?php foreach ($instructors as $instructor): ?>
                    <option value="<?php echo e($instructor['id']); ?>" <?php echo ($lesson['instructor_id'] == $instructor['id']) ? 'selected' : ''; ?>>
                        <?php echo e($instructor['first_name'] . ' ' . $instructor['last_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    
    <div class="form-row">
        <div class="form-group">
            <label for="lesson_date">Date *</label>
            <input type="date" id="lesson_date" name="lesson_date" value="<?php echo e($lesson['lesson_date']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="start_time">Start Time *</label>
            <input type="time" id="start_time" name="start_time" value="<?php echo e($lesson['start_time']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="end_time">End Time *</label>
            <input type="time" id="end_time" name="end_time" value="<?php echo e($lesson['end_time']); ?>" required>
        </div>
    </div>
    
    <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="scheduled" <?php echo ($lesson['status'] == 'scheduled') ? 'selected' : ''; ?>>Scheduled</option>
            <option value="in_progress" <?php echo ($lesson['status'] == 'in_progress') ? 'selected' : ''; ?>>In Progress</option>
            <option value="completed" <?php echo ($lesson['status'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
            <option value="cancelled" <?php echo ($lesson['status'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
            <option value="no_show" <?php echo ($lesson['status'] == 'no_show') ? 'selected' : ''; ?>>No Show</option>
        </select>
    </div>
    
    <div class="form-group">
        <label for="notes">Notes</label>
        <textarea id="notes" name="notes" rows="4"><?php echo e($lesson['notes']); ?></textarea>
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn primary">Update Lesson</button>
        <a href="<?php echo url('lessons/' . $lesson['id']); ?>" class="btn secondary">Cancel</a>
    </div>
</form>
