<?php
/**
 * Invoice Create View
 * Form for creating new invoice
 */
?>

<div class="page-header">
    <h2>Create New Invoice</h2>
    <a href="<?php echo url('invoices'); ?>" class="btn secondary">Back to List</a>
</div>

<?php echo displayFlash('error', 'alert error'); ?>

<form action="<?php echo url('invoices'); ?>" method="POST" class="form">
    <?php echo csrfField(); ?>
    
    <div class="form-group">
        <label for="student_id">Student *</label>
        <select id="student_id" name="student_id" required>
            <option value="">Select Student</option>
            <?php foreach ($students as $student): ?>
                <option value="<?php echo e($student['id']); ?>" <?php echo (old('student_id') == $student['id']) ? 'selected' : ''; ?>>
                    <?php echo e($student['first_name'] . ' ' . $student['last_name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="form-row">
        <div class="form-group">
            <label for="invoice_number">Invoice Number *</label>
            <input type="text" id="invoice_number" name="invoice_number" value="<?php echo old('invoice_number'); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="amount">Amount *</label>
            <input type="number" id="amount" name="amount" step="0.01" min="0" value="<?php echo old('amount'); ?>" required>
        </div>
    </div>
    
    <div class="form-row">
        <div class="form-group">
            <label for="issue_date">Issue Date *</label>
            <input type="date" id="issue_date" name="issue_date" value="<?php echo old('issue_date', date('Y-m-d')); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="due_date">Due Date *</label>
            <input type="date" id="due_date" name="due_date" value="<?php echo old('due_date', date('Y-m-d', strtotime('+30 days'))); ?>" required>
        </div>
    </div>
    
    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="3" placeholder="e.g., Driving lessons package, Theory test fee, etc."><?php echo old('description'); ?></textarea>
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn primary">Create Invoice</button>
        <a href="<?php echo url('invoices'); ?>" class="btn secondary">Cancel</a>
    </div>
</form>
