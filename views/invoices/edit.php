<?php
/**
 * Invoice Edit View
 * Form for editing invoice information
 */
?>

<div class="page-header">
    <h2>Edit Invoice</h2>
    <a href="<?php echo url('invoices/' . $invoice['id']); ?>" class="btn secondary">Back to Invoice</a>
</div>

<?php echo displayFlash('error', 'alert error'); ?>

<form action="<?php echo url('invoices/' . $invoice['id']); ?>" method="POST" class="form">
    <?php echo csrfField(); ?>
    <input type="hidden" name="_method" value="PUT">
    
    <div class="form-group">
        <label for="student_id">Student *</label>
        <select id="student_id" name="student_id" required>
            <option value="">Select Student</option>
            <?php foreach ($students as $student): ?>
                <option value="<?php echo e($student['id']); ?>" <?php echo ($invoice['student_id'] == $student['id']) ? 'selected' : ''; ?>>
                    <?php echo e($student['first_name'] . ' ' . $student['last_name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <div class="form-row">
        <div class="form-group">
            <label for="invoice_number">Invoice Number *</label>
            <input type="text" id="invoice_number" name="invoice_number" value="<?php echo e($invoice['invoice_number']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="amount">Amount *</label>
            <input type="number" id="amount" name="amount" step="0.01" min="0" value="<?php echo e($invoice['amount']); ?>" required>
        </div>
    </div>
    
    <div class="form-row">
        <div class="form-group">
            <label for="issue_date">Issue Date *</label>
            <input type="date" id="issue_date" name="issue_date" value="<?php echo e($invoice['issue_date']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="due_date">Due Date *</label>
            <input type="date" id="due_date" name="due_date" value="<?php echo e($invoice['due_date']); ?>" required>
        </div>
    </div>
    
    <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="pending" <?php echo ($invoice['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
            <option value="paid" <?php echo ($invoice['status'] == 'paid') ? 'selected' : ''; ?>>Paid</option>
            <option value="overdue" <?php echo ($invoice['status'] == 'overdue') ? 'selected' : ''; ?>>Overdue</option>
            <option value="cancelled" <?php echo ($invoice['invoice_number'] == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
        </select>
    </div>
    
    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="3" placeholder="e.g., Driving lessons package, Theory test fee, etc."><?php echo e($invoice['description']); ?></textarea>
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn primary">Update Invoice</button>
        <a href="<?php echo url('invoices/' . $invoice['id']); ?>" class="btn secondary">Cancel</a>
    </div>
</form>
