<?php
session_start();

// Unset all session variables
$_SESSION = array();

// Destroy session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session
session_destroy();

// Start new session just for logout message
session_start();
$_SESSION['logout_success'] = "You have been successfully logged out.";
session_write_close();

// Redirect to home page
header("Location: index.php");
exit();
?>