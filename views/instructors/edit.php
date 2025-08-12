<?php
/**
 * Instructor Edit View
 * Form for editing instructor information
 */
?>

<div class="page-header">
    <h2>Edit Instructor</h2>
    <a href="<?php echo url('instructors/' . $instructor['id']); ?>" class="btn secondary">Back to Instructor</a>
</div>

<?php echo displayFlash('error', 'alert error'); ?>

<form action="<?php echo url('instructors/' . $instructor['id']); ?>" method="POST" class="form">
    <?php echo csrfField(); ?>
    <input type="hidden" name="_method" value="PUT">
    
    <div class="form-row">
        <div class="form-group">
            <label for="first_name">First Name *</label>
            <input type="text" id="first_name" name="first_name" value="<?php echo e($instructor['first_name']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="last_name">Last Name *</label>
            <input type="text" id="last_name" name="last_name" value="<?php echo e($instructor['first_name']); ?>" required>
        </div>
    </div>
    
    <div class="form-row">
        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" value="<?php echo e($instructor['email']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="phone">Phone *</label>
            <input type="tel" id="phone" name="phone" value="<?php echo e($instructor['phone']); ?>" required>
        </div>
    </div>
    
    <div class="form-group">
        <label for="hire_date">Hire Date *</label>
        <input type="date" id="hire_date" name="hire_date" value="<?php echo e($instructor['hire_date']); ?>" required>
    </div>
    
    <div class="form-group">
        <label for="address">Address</label>
        <textarea id="address" name="address" rows="3"><?php echo e($instructor['address']); ?></textarea>
    </div>
    
    <div class="form-group">
        <label for="specialization">Specialization</label>
        <input type="text" id="specialization" name="specialization" value="<?php echo e($instructor['specialization']); ?>" placeholder="e.g., Manual, Automatic, Defensive Driving">
    </div>
    
    <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="active" <?php echo ($instructor['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
            <option value="inactive" <?php echo ($instructor['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
            <option value="on_leave" <?php echo ($instructor['status'] == 'on_leave') ? 'selected' : ''; ?>>On Leave</option>
        </select>
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn primary">Update Instructor</button>
        <a href="<?php echo url('instructors/' . $instructor['id']); ?>" class="btn secondary">Cancel</a>
    </div>
</form>
