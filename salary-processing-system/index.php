
<?php
session_start();

// Check whether the user is logged in
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Redirect users who are not logged in
header("Location: login.php");
exit();
?>
