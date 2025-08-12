<?php
/**
 * Authentication Class
 * 
 * Handles user authentication, authorization, and session management.
 */

class Auth {
    private $db;

    public function __construct() {
        $this->db = getDBConnection();
    }

    /**
     * Attempt to login user
     */
    public function attempt($email, $password) {
        $sql = "SELECT * FROM users WHERE email = ? AND status = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email, "active"]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user["password"])) {
            $this->login($user);
            return true;
        }
        return false;
    }

    /**
     * Login user and create session
     */
    public function login($user) {
        // Remove password from session data
        unset($user["password"]);
        
        $_SESSION["user"] = $user;
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_role"] = $user["role"];
        $_SESSION["logged_in"] = true;
        $_SESSION["login_time"] = time();
    }

    /**
     * Logout user
     */
    public function logout() {
        session_destroy();
        session_start();
    }

    /**
     * Check if user is logged in
     */
    public function check() {
        return isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true;
    }

    /**
     * Get current user
     */
    public function user() {
        return $_SESSION["user"] ?? null;
    }

    /**
     * Get current user ID
     */
    public function id() {
        return $_SESSION["user_id"] ?? null;
    }

    /**
     * Get current user role
     */
    public function role() {
        return $_SESSION["user_role"] ?? null;
    }

    /**
     * Check if user has specific role
     */
    public function hasRole($role) {
        return $this->role() === $role;
    }

    /**
     * Check if user has any of the specified roles
     */
    public function hasAnyRole($roles) {
        if (!is_array($roles)) {
            $roles = [$roles];
        }
        return in_array($this->role(), $roles);
    }

    /**
     * Require authentication for access
     */
    public function requireAuth() {
        if (!$this->check()) {
            $this->redirect("/login");
        }
    }

    /**
     * Require specific role for access
     */
    public function requireRole($role) {
        $this->requireAuth();
        if (!$this->hasRole($role)) {
            $this->redirect("/unauthorized");
        }
    }

    /**
     * Require any of the specified roles for access
     */
    public function requireAnyRole($roles) {
        $this->requireAuth();
        if (!$this->hasAnyRole($roles)) {
            $this->redirect("/unauthorized");
        }
    }

    /**
     * Redirect to URL
     */
    private function redirect($url) {
        header("Location: {$url}");
        exit;
    }

    /**
     * Hash password
     */
    public function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT, ["cost" => HASH_COST]);
    }

    /**
     * Verify password
     */
    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }

    /**
     * Generate random token
     */
    public function generateToken($length = 32) {
        return bin2hex(random_bytes($length));
    }

    /**
     * Check if session has expired
     */
    public function isSessionExpired() {
        if (!isset($_SESSION["login_time"])) {
            return true;
        }
        
        $currentTime = time();
        $loginTime = $_SESSION["login_time"];
        $sessionLifetime = SESSION_LIFETIME;
        
        return ($currentTime - $loginTime) > $sessionLifetime;
    }

    /**
     * Refresh session
     */
    public function refreshSession() {
        if ($this->check()) {
            $_SESSION["login_time"] = time();
        }
    }
}
