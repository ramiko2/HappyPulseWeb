<?php
include 'db.php';

// Log logout event
if (isset($_SESSION['user_id'])) {
    logSecurityEvent('LOGOUT', 'User logged out: ' . $_SESSION['username']);
}

// Clear session data
$_SESSION = array();

// Delete session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session
session_destroy();

header("Location: login.php?logout=1");
exit();
