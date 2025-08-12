<?php
/**
 * Lesson Show View
 * Displays detailed information about a specific lesson
 */
?>

<div class="page-header">
    <h2>Lesson Details</h2>
    <div class="actions">
        <a href="<?php echo url('lessons'); ?>" class="btn secondary">Back to List</a>
        <a href="<?php echo url('lessons/' . $lesson['id'] . '/edit'); ?>" class="btn warning">Edit Lesson</a>
    </div>
</div>

<div class="lesson-details">
    <div class="detail-section">
        <h3>Lesson Information</h3>
        <div class="detail-grid">
            <div class="detail-item">
                <label>Student:</label>
                <span><?php echo e($lesson['student_name']); ?></span>
            </div>
            <div class="detail-item">
                <label>Instructor:</label>
                <span><?php echo e($lesson['instructor_name']); ?></span>
            </div>
            <div class="detail-item">
                <label>Date:</label>
                <span><?php echo e(formatDate($lesson['lesson_date'], 'F j, Y')); ?></span>
            </div>
            <div class="detail-item">
                <label>Time:</label>
                <span><?php echo e(formatDate($lesson['start_time'], 'H:i') . ' - ' . formatDate($lesson['end_time'], 'H:i')); ?></span>
            </div>
            <div class="detail-item">
                <label>Duration:</label>
                <span><?php echo e($lesson['duration']); ?> minutes</span>
            </div>
            <div class="detail-item">
                <label>Status:</label>
                <span class="status-badge <?php echo e($lesson['status']); ?>"><?php echo e(ucfirst($lesson['status'])); ?></span>
            </div>
            <div class="detail-item">
                <label>Notes:</label>
                <span><?php echo e($lesson['notes'] ?: 'No notes'); ?></span>
            </div>
        </div>
    </div>
</div>
