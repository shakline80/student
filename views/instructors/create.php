<?php
/**
 * Instructor Create View
 * Form for creating new instructor
 */
?>

<div class="page-header">
    <h2>Add New Instructor</h2>
    <a href="<?php echo url('instructors'); ?>" class="btn secondary">Back to List</a>
</div>

<?php echo displayFlash('error', 'alert error'); ?>

<form action="<?php echo url('instructors'); ?>" method="POST" class="form">
    <?php echo csrfField(); ?>
    
    <div class="form-row">
        <div class="form-group">
            <label for="first_name">First Name *</label>
            <input type="text" id="first_name" name="first_name" value="<?php echo old('first_name'); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="last_name">Last Name *</label>
            <input type="text" id="last_name" name="last_name" value="<?php echo old('last_name'); ?>" required>
        </div>
    </div>
    
    <div class="form-row">
        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" value="<?php echo old('email'); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="phone">Phone *</label>
            <input type="tel" id="phone" name="phone" value="<?php echo old('phone'); ?>" required>
        </div>
    </div>
    
    <div class="form-group">
        <label for="hire_date">Hire Date *</label>
        <input type="date" id="hire_date" name="hire_date" value="<?php echo old('hire_date'); ?>" required>
    </div>
    
    <div class="form-group">
        <label for="address">Address</label>
        <textarea id="address" name="address" rows="3"><?php echo old('address'); ?></textarea>
    </div>
    
    <div class="form-group">
        <label for="specialization">Specialization</label>
        <input type="text" id="specialization" name="specialization" value="<?php echo old('specialization'); ?>" placeholder="e.g., Manual, Automatic, Defensive Driving">
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn primary">Add Instructor</button>
        <a href="<?php echo url('instructors'); ?>" class="btn secondary">Cancel</a>
    </div>
</form>
