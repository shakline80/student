<?php
/**
 * Helper Functions
 * 
 * Common utility functions used throughout the application.
 */

/**
 * Escape HTML output
 */
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, "UTF-8");
}

/**
 * Format date
 */
function formatDate($date, $format = "Y-m-d H:i:s") {
    if (is_string($date)) {
        $date = new DateTime($date);
    }
    return $date->format($format);
}

/**
 * Format currency
 */
function formatCurrency($amount, $currency = "$") {
    return $currency . number_format($amount, 2);
}

/**
 * Generate random string
 */
function randomString($length = 10) {
    $characters = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
    $string = "";
    for ($i = 0; $i < $length; $i++) {
        $string .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $string;
}

/**
 * Validate email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate phone number
 */
function isValidPhone($phone) {
    // Basic phone validation - can be customized
    $phone = preg_replace("/[^0-9]/", "", $phone);
    return strlen($phone) >= 10;
}

/**
 * Get file extension
 */
function getFileExtension($filename) {
    return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
}

/**
 * Check if file is allowed
 */
function isAllowedFile($filename) {
    $extension = getFileExtension($filename);
    return in_array($extension, ALLOWED_EXTENSIONS);
}

/**
 * Generate slug from string
 */
function generateSlug($string) {
    $string = strtolower($string);
    $string = preg_replace("/[^a-z0-9\s-]/", "", $string);
    $string = preg_replace("/[\s-]+/", "-", $string);
    return trim($string, "-");
}

/**
 * Truncate text
 */
function truncate($text, $length = 100, $suffix = "...") {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . $suffix;
}

/**
 * Get current URL
 */
function currentUrl() {
    $protocol = isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] === "on" ? "https" : "http";
    $host = $_SERVER["HTTP_HOST"];
    $uri = $_SERVER["REQUEST_URI"];
    return $protocol . "://" . $host . $uri;
}

/**
 * Get base URL
 */
function baseUrl() {
    $protocol = isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] === "on" ? "https" : "http";
    $host = $_SERVER["HTTP_HOST"];
    $path = dirname($_SERVER["SCRIPT_NAME"]);
    return $protocol . "://" . $host . $path;
}

/**
 * Redirect to URL
 */
function redirect($url) {
    header("Location: {$url}");
    exit;
}

/**
 * Set flash message
 */
function setFlash($key, $message) {
    $_SESSION["flash"][$key] = $message;
}

/**
 * Get flash message
 */
function getFlash($key) {
    if (isset($_SESSION["flash"][$key])) {
        $message = $_SESSION["flash"][$key];
        unset($_SESSION["flash"][$key]);
        return $message;
    }
    return null;
}

/**
 * Check if flash message exists
 */
function hasFlash($key) {
    return isset($_SESSION["flash"][$key]);
}

/**
 * Display flash message
 */
function displayFlash($key, $class = "alert") {
    $message = getFlash($key);
    if ($message) {
        return "<div class=\"{$class}\">{$message}</div>";
    }
    return "";
}

/**
 * CSRF token generation
 */
function generateCSRFToken() {
    if (!isset($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

/**
 * Verify CSRF token
 */
function verifyCSRFToken($token) {
    return isset($_SESSION["csrf_token"]) && hash_equals($_SESSION["csrf_token"], $token);
}

/**
 * CSRF token input field
 */
function csrfField() {
    $token = generateCSRFToken();
    return "<input type=\"hidden\" name=\"csrf_token\" value=\"{$token}\">";
}

/**
 * Asset URL helper
 */
function asset($path) {
    return baseUrl() . "/assets/" . ltrim($path, "/");
}

/**
 * URL helper
 */
function url($path = "") {
    return baseUrl() . "/" . ltrim($path, "/");
}

/**
 * Old input helper (for form persistence)
 */
function old($key, $default = "") {
    return $_POST[$key] ?? $default;
}

/**
 * Check if request is POST
 */
function isPost() {
    return $_SERVER["REQUEST_METHOD"] === "POST";
}

/**
 * Check if request is GET
 */
function isGet() {
    return $_SERVER["REQUEST_METHOD"] === "GET";
}

/**
 * Check if request is AJAX
 */
function isAjax() {
    return !empty($_SERVER["HTTP_X_REQUESTED_WITH"]) && 
           strtolower($_SERVER["HTTP_X_REQUESTED_WITH"]) == "xmlhttprequest";
}
