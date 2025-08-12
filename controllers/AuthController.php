<?php
/**
 * Authentication Controller
 * 
 * Handles user authentication and authorization.
 */

class AuthController extends Controller {
    
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Show login form
     */
    public function showLogin() {
        // Redirect if already logged in
        if ($this->auth->check()) {
            $this->redirect('/dashboard');
        }
        
        $this->render('auth/login');
    }
    
    /**
     * Handle login attempt
     */
    public function login() {
        $email = $this->getPost('email');
        $password = $this->getPost('password');
        $remember = $this->getPost('remember');
        
        // Validate required fields
        $errors = $this->validateRequired($_POST, ['email', 'password']);
        
        if (!empty($errors)) {
            setFlash('error', 'Please fill in all required fields.');
            $this->redirect('/login');
            return;
        }
        
        // Validate email format
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            setFlash('error', 'Please enter a valid email address.');
            $this->redirect('/login');
            return;
        }
        
        // Attempt login
        if ($this->auth->attempt($email, $password)) {
            setFlash('success', 'Welcome back! You have been successfully logged in.');
            
            // Handle remember me
            if ($remember) {
                $this->setRememberMe();
            }
            
            $this->redirect('/dashboard');
        } else {
            setFlash('error', 'Invalid email or password. Please try again.');
            $this->redirect('/login');
        }
    }
    
    /**
     * Handle logout
     */
    public function logout() {
        $this->auth->logout();
        setFlash('success', 'You have been successfully logged out.');
        $this->redirect('/login');
    }
    
    /**
     * Set remember me cookie
     */
    private function setRememberMe() {
        $token = $this->auth->generateToken(32);
        $expires = time() + (30 * 24 * 60 * 60); // 30 days
        
        // Store token in database
        $userId = $this->auth->id();
        $sql = "INSERT INTO remember_tokens (user_id, token, expires_at) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId, $token, date('Y-m-d H:i:s', $expires)]);
        
        // Set cookie
        setcookie('remember_token', $token, $expires, '/', '', true, true);
    }
    
    /**
     * Show forgot password form
     */
    public function showForgotPassword() {
        $this->render('auth/forgot-password');
    }
    
    /**
     * Handle forgot password request
     */
    public function forgotPassword() {
        $email = $this->getPost('email');
        
        if (empty($email)) {
            setFlash('error', 'Please enter your email address.');
            $this->redirect('/forgot-password');
            return;
        }
        
        // Check if user exists
        $sql = "SELECT id, first_name FROM users WHERE email = ? AND status = 'active'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user) {
            // Generate reset token
            $token = $this->auth->generateToken(32);
            $expires = date('Y-m-d H:i:s', time() + (60 * 60)); // 1 hour
            
            // Store reset token
            $sql = "INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$user['id'], $token, $expires]);
            
            // Send reset email (implement email functionality)
            // $this->sendPasswordResetEmail($user['email'], $token);
            
            setFlash('success', 'Password reset instructions have been sent to your email.');
        } else {
            // Don't reveal if user exists or not
            setFlash('success', 'If an account with that email exists, password reset instructions have been sent.');
        }
        
        $this->redirect('/login');
    }
    
    /**
     * Show reset password form
     */
    public function showResetPassword($token) {
        // Verify token
        $sql = "SELECT user_id FROM password_resets WHERE token = ? AND expires_at > NOW() AND used = 0";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$token]);
        $reset = $stmt->fetch();
        
        if (!$reset) {
            setFlash('error', 'Invalid or expired password reset token.');
            $this->redirect('/login');
            return;
        }
        
        $this->render('auth/reset-password', ['token' => $token]);
    }
    
    /**
     * Handle password reset
     */
    public function resetPassword() {
        $token = $this->getPost('token');
        $password = $this->getPost('password');
        $passwordConfirm = $this->getPost('password_confirm');
        
        // Validate required fields
        $errors = $this->validateRequired($_POST, ['token', 'password', 'password_confirm']);
        
        if (!empty($errors)) {
            setFlash('error', 'Please fill in all required fields.');
            $this->redirect("/reset-password/{$token}");
            return;
        }
        
        // Validate password confirmation
        if ($password !== $passwordConfirm) {
            setFlash('error', 'Passwords do not match.');
            $this->redirect("/reset-password/{$token}");
            return;
        }
        
        // Validate password strength
        if (strlen($password) < 8) {
            setFlash('error', 'Password must be at least 8 characters long.');
            $this->redirect("/reset-password/{$token}");
            return;
        }
        
        // Verify token and get user
        $sql = "SELECT user_id FROM password_resets WHERE token = ? AND expires_at > NOW() AND used = 0";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$token]);
        $reset = $stmt->fetch();
        
        if (!$reset) {
            setFlash('error', 'Invalid or expired password reset token.');
            $this->redirect('/login');
            return;
        }
        
        // Update password
        $hashedPassword = $this->auth->hashPassword($password);
        $sql = "UPDATE users SET password = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$hashedPassword, $reset['user_id']]);
        
        // Mark token as used
        $sql = "UPDATE password_resets SET used = 1 WHERE token = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$token]);
        
        setFlash('success', 'Your password has been successfully reset. You can now login with your new password.');
        $this->redirect('/login');
    }
}
