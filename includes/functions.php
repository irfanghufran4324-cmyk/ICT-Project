
<?php

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Clean output
function clean($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Redirect to another page
function redirect($page) {
    if (!headers_sent()) {
        header("Location: " . $page);
        exit();
    }

    exit("Unable to redirect. Headers have already been sent.");
}

// Check login status
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Protect pages requiring login
function requireLogin() {
    if (!isLoggedIn()) {
        redirect("login.php");
    }
}

// Protect admin pages
function requireAdmin() {
    if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
        redirect("../login.php");
    }
}

// Initialise shopping cart
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

?>
