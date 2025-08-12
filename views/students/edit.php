<?php
/**
 * Student Edit View
 * Form for editing student information
 */
?>

<div class="page-header">
    <h2>Edit Student</h2>
    <a href="<?php echo url('students/' . $student['id']); ?>" class="btn secondary">Back to Student</a>
</div>

<?php echo displayFlash('error', 'alert error'); ?>

<form action="<?php echo url('students/' . $student['id']); ?>" method="POST" class="form">
    <?php echo csrfField(); ?>
    <input type="hidden" name="_method" value="PUT">
    
    <div class="form-row">
        <div class="form-group">
            <label for="first_name">First Name *</label>
            <input type="text" id="first_name" name="first_name" value="<?php echo e($student['first_name']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="last_name">Last Name *</label>
            <input type="text" id="last_name" name="last_name" value="<?php echo e($student['last_name']); ?>" required>
        </div>
    </div>
    
    <div class="form-row">
        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" value="<?php echo e($student['email']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="phone">Phone *</label>
            <input type="tel" id="phone" name="phone" value="<?php echo e($student['phone']); ?>" required>
        </div>
    </div>
    
    <div class="form-group">
        <label for="date_of_birth">Date of Birth *</label>
        <input type="date" id="date_of_birth" name="date_of_birth" value="<?php echo e($student['date_of_birth']); ?>" required>
    </div>
    
    <div class="form-group">
        <label for="address">Address</label>
        <textarea id="address" name="address" rows="3"><?php echo e($student['address']); ?></textarea>
    </div>
    
    <div class="form-group">
        <label for="emergency_contact">Emergency Contact</label>
        <input type="text" id="emergency_contact" name="emergency_contact" value="<?php echo e($student['emergency_contact']); ?>">
    </div>
    
    <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="active" <?php echo ($student['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
            <option value="inactive" <?php echo ($student['status'] == 'inactive') ? 'selected' : ''; ?>>Inactive</option>
            <option value="suspended" <?php echo ($student['status'] == 'suspended') ? 'selected' : ''; ?>>Suspended</option>
        </select>
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn primary">Update Student</button>
        <a href="<?php echo url('students/' . $student['id']); ?>" class="btn secondary">Cancel</a>
    </div>
</form>
