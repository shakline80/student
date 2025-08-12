<div class="card">
    <div class="card-header">
        <h1 class="card-title">Add New Student</h1>
        <p class="text-muted">Fill in the form below to add a new student to the system.</p>
    </div>
    
    <div class="card-body">
        <form method="POST" action="<?= url('students') ?>" class="needs-validation" novalidate>
            <?= csrfField() ?>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="first_name" class="form-label">First Name *</label>
                        <input type="text" 
                               id="first_name" 
                               name="first_name" 
                               class="form-control" 
                               value="<?= old('first_name') ?>" 
                               required>
                        <div class="invalid-feedback">
                            Please provide a first name.
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="last_name" class="form-label">Last Name *</label>
                        <input type="text" 
                               id="last_name" 
                               name="last_name" 
                               class="form-control" 
                               value="<?= old('last_name') ?>" 
                               required>
                        <div class="invalid-feedback">
                            Please provide a last name.
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="email" class="form-label">Email Address *</label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               class="form-control" 
                               value="<?= old('email') ?>" 
                               required>
                        <div class="invalid-feedback">
                            Please provide a valid email address.
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="phone" class="form-label">Phone Number *</label>
                        <input type="tel" 
                               id="phone" 
                               name="phone" 
                               class="form-control" 
                               value="<?= old('phone') ?>" 
                               required>
                        <div class="invalid-feedback">
                            Please provide a phone number.
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="date_of_birth" class="form-label">Date of Birth *</label>
                        <input type="date" 
                               id="date_of_birth" 
                               name="date_of_birth" 
                               class="form-control" 
                               value="<?= old('date_of_birth') ?>" 
                               required>
                        <div class="invalid-feedback">
                            Please provide a date of birth.
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label for="instructor_id" class="form-label">Assigned Instructor</label>
                        <select id="instructor_id" name="instructor_id" class="form-control">
                            <option value="">Select an instructor (optional)</option>
                            <?php foreach ($instructors as $instructor): ?>
                                <option value="<?= $instructor['id'] ?>" 
                                        <?= old('instructor_id') == $instructor['id'] ? 'selected' : '' ?>>
                                    <?= e($instructor['first_name'] . ' ' . $instructor['last_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="form-group mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea id="address" 
                          name="address" 
                          class="form-control" 
                          rows="3"><?= old('address') ?></textarea>
            </div>
            
            <div class="form-group mb-3">
                <label for="emergency_contact" class="form-label">Emergency Contact</label>
                <textarea id="emergency_contact" 
                          name="emergency_contact" 
                          class="form-control" 
                          rows="2" 
                          placeholder="Name, relationship, and phone number"><?= old('emergency_contact') ?></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Student
                </button>
                <a href="<?= url('students') ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
// Form validation
(function() {
    'use strict';
    window.addEventListener('load', function() {
        var forms = document.getElementsByClassName('needs-validation');
        var validation = Array.prototype.filter.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();

// Phone number formatting
document.getElementById('phone').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length > 0) {
        if (value.length <= 3) {
            value = value;
        } else if (value.length <= 6) {
            value = value.slice(0, 3) + '-' + value.slice(3);
        } else {
            value = value.slice(0, 3) + '-' + value.slice(3, 6) + '-' + value.slice(6, 10);
        }
    }
    e.target.value = value;
});
</script>
