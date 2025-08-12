<div class="login-container">
    <div class="login-form">
        <h1 class="login-title"><?= APP_NAME ?></h1>
        <h2 class="text-center mb-3">Sign In</h2>
        
        <form method="POST" action="<?= url('login') ?>">
            <?= csrfField() ?>
            
            <div class="form-group">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       class="form-control" 
                       value="<?= old('email') ?>" 
                       required 
                       autocomplete="email">
            </div>
            
            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       class="form-control" 
                       required 
                       autocomplete="current-password">
            </div>
            
            <div class="form-group">
                <label class="form-check">
                    <input type="checkbox" name="remember" value="1">
                    <span class="form-check-label">Remember me</span>
                </label>
            </div>
            
            <div class="form-group">
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>
            </div>
            
            <div class="text-center">
                <a href="<?= url('forgot-password') ?>" class="text-muted">
                    Forgot your password?
                </a>
            </div>
        </form>
    </div>
</div>
