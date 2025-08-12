<?php
/**
 * Instructor Show View
 * Displays detailed information about a specific instructor
 */
?>

<div class="page-header">
    <h2>Instructor Details</h2>
    <div class="actions">
        <a href="<?php echo url('instructors'); ?>" class="btn secondary">Back to List</a>
        <a href="<?php echo url('instructors/' . $instructor['id'] . '/edit'); ?>" class="btn warning">Edit Instructor</a>
    </div>
</div>

<div class="instructor-details">
    <div class="detail-section">
        <h3>Personal Information</h3>
        <div class="detail-grid">
            <div class="detail-item">
                <label>Full Name:</label>
                <span><?php echo e($instructor['first_name'] . ' ' . $instructor['last_name']); ?></span>
            </div>
            <div class="detail-item">
                <label>Email:</label>
                <span><?php echo e($instructor['email']); ?></span>
            </div>
            <div class="detail-item">
                <label>Phone:</label>
                <span><?php echo e($instructor['phone']); ?></span>
            </div>
            <div class="detail-item">
                <label>Hire Date:</label>
                <span><?php echo e(formatDate($instructor['hire_date'], 'F j, Y')); ?></span>
            </div>
            <div class="detail-item">
                <label>Address:</label>
                <span><?php echo e($instructor['address'] ?: 'Not provided'); ?></span>
            </div>
            <div class="detail-item">
                <label>Specialization:</label>
                <span><?php echo e($instructor['specialization'] ?: 'Not specified'); ?></span>
            </div>
            <div class="detail-item">
                <label>Status:</label>
                <span class="status-badge <?php echo e($instructor['status']); ?>"><?php echo e(ucfirst($instructor['status'])); ?></span>
            </div>
        </div>
    </div>

    <?php if (!empty($lessons)): ?>
    <div class="detail-section">
        <h3>Upcoming Lessons</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Student</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lessons as $lesson): ?>
                <tr>
                    <td><?php echo e(formatDate($lesson['lesson_date'], 'M j, Y')); ?></td>
                    <td><?php echo e(formatDate($lesson['start_time'], 'H:i') . ' - ' . formatDate($lesson['end_time'], 'H:i')); ?></td>
                    <td><?php echo e($lesson['student_name']); ?></td>
                    <td><span class="status-badge <?php echo e($lesson['status']); ?>"><?php echo e(ucfirst($lesson['status'])); ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
