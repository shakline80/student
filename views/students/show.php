<?php
/**
 * Student Show View
 * Displays detailed information about a specific student
 */
?>

<div class="page-header">
    <h2>Student Details</h2>
    <div class="actions">
        <a href="<?php echo url('students'); ?>" class="btn secondary">Back to List</a>
        <a href="<?php echo url('students/' . $student['id'] . '/edit'); ?>" class="btn warning">Edit Student</a>
    </div>
</div>

<div class="student-details">
    <div class="detail-section">
        <h3>Personal Information</h3>
        <div class="detail-grid">
            <div class="detail-item">
                <label>Full Name:</label>
                <span><?php echo e($student['first_name'] . ' ' . $student['last_name']); ?></span>
            </div>
            <div class="detail-item">
                <label>Email:</label>
                <span><?php echo e($student['email']); ?></span>
            </div>
            <div class="detail-item">
                <label>Phone:</label>
                <span><?php echo e($student['phone']); ?></span>
            </div>
            <div class="detail-item">
                <label>Date of Birth:</label>
                <span><?php echo e(formatDate($student['date_of_birth'], 'F j, Y')); ?></span>
            </div>
            <div class="detail-item">
                <label>Address:</label>
                <span><?php echo e($student['address'] ?: 'Not provided'); ?></span>
            </div>
            <div class="detail-item">
                <label>Emergency Contact:</label>
                <span><?php echo e($student['emergency_contact'] ?: 'Not provided'); ?></span>
            </div>
            <div class="detail-item">
                <label>Status:</label>
                <span class="status-badge <?php echo e($student['status']); ?>"><?php echo e(ucfirst($student['status'])); ?></span>
            </div>
            <div class="detail-item">
                <label>Registration Date:</label>
                <span><?php echo e(formatDate($student['created_at'], 'F j, Y')); ?></span>
            </div>
        </div>
    </div>

    <?php if (!empty($lessons)): ?>
    <div class="detail-section">
        <h3>Lesson History</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Instructor</th>
                    <th>Status</th>
                    <th>Notes</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lessons as $lesson): ?>
                <tr>
                    <td><?php echo e(formatDate($lesson['lesson_date'], 'M j, Y')); ?></td>
                    <td><?php echo e(formatDate($lesson['start_time'], 'H:i') . ' - ' . formatDate($lesson['end_time'], 'H:i')); ?></td>
                    <td><?php echo e($lesson['instructor_name']); ?></td>
                    <td><span class="status-badge <?php echo e($lesson['status']); ?>"><?php echo e(ucfirst($lesson['status'])); ?></span></td>
                    <td><?php echo e($lesson['notes'] ?: '-'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <?php if (!empty($invoices)): ?>
    <div class="detail-section">
        <h3>Invoice History</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Invoice #</th>
                    <th>Issue Date</th>
                    <th>Due Date</th>
    <th>Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($invoices as $invoice): ?>
                <tr>
                    <td><?php echo e($invoice['invoice_number']); ?></td>
                    <td><?php echo e(formatDate($invoice['issue_date'], 'M j, Y')); ?></td>
                    <td><?php echo e(formatDate($invoice['due_date'], 'M j, Y')); ?></td>
                    <td><?php echo e(formatCurrency($invoice['amount'])); ?></td>
                    <td><span class="status-badge <?php echo e($invoice['status']); ?>"><?php echo e(ucfirst($invoice['status'])); ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
