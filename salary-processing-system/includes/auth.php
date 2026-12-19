
<?php
// Start session only if one has not already started.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check whether the user is logged in.
if (!isset($_SESSION['user_id'])) {

    // Determine the project URL.
    $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');

    if (basename($basePath) === 'modules') {
        $basePath = dirname($basePath);
    }

    header("Location: " . $basePath . "/login.php");
    exit();
}
?>
