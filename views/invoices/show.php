<?php
/**
 * Invoice Show View
 * Displays detailed information about a specific invoice
 */
?>

<div class="page-header">
    <h2>Invoice Details</h2>
    <div class="actions">
        <a href="<?php echo url('invoices'); ?>" class="btn secondary">Back to List</a>
        <a href="<?php echo url('invoices/' . $invoice['id'] . '/edit'); ?>" class="btn warning">Edit Invoice</a>
    </div>
</div>

<div class="invoice-details">
    <div class="detail-section">
        <h3>Invoice Information</h3>
        <div class="detail-grid">
            <div class="detail-item">
                <label>Invoice Number:</label>
                <span><?php echo e($invoice['invoice_number']); ?></span>
            </div>
            <div class="detail-item">
                <label>Student:</label>
                <span><?php echo e($invoice['student_name']); ?></span>
            </div>
            <div class="detail-item">
                <label>Issue Date:</label>
                <span><?php echo e(formatDate($invoice['issue_date'], 'F j, Y')); ?></span>
            </div>
            <div class="detail-item">
                <label>Due Date:</label>
                <span><?php echo e(formatDate($invoice['due_date'], 'F j, Y')); ?></span>
            </div>
            <div class="detail-item">
                <label>Amount:</label>
                <span class="amount"><?php echo e(formatCurrency($invoice['amount'])); ?></span>
            </div>
            <div class="detail-item">
                <label>Status:</label>
                <span class="status-badge <?php echo e($invoice['status']); ?>"><?php echo e(ucfirst($invoice['status'])); ?></span>
            </div>
            <div class="detail-item">
                <label>Description:</label>
                <span><?php echo e($invoice['description'] ?: 'No description'); ?></span>
            </div>
        </div>
    </div>
</div>
