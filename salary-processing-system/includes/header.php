
<?php
if (!isset($pageTitle)) {
    $pageTitle = "Salary Processing System";
}

if (!isset($pageDescription)) {
    $pageDescription = "Manage employees and process salaries.";
}

if (!isset($basePath)) {
    $basePath = (basename(dirname($_SERVER['SCRIPT_NAME'])) === 'modules') ? '..' : '.';
}

$username = $_SESSION['username'] ?? 'Administrator';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($pageTitle); ?></title>

    <link rel="stylesheet"
          href="<?php echo $basePath; ?>/assets/css/style.css">
</head>

<body>

<div class="dashboard-container">

    <main class="main-content">

        <header class="topbar">
            <div>
                <h2><?php echo htmlspecialchars($pageTitle); ?></h2>
                <p><?php echo htmlspecialchars($pageDescription); ?></p>
            </div>

            <div class="admin-profile">
                <strong><?php echo htmlspecialchars($username); ?></strong>
                <span>System Administrator</span>
            </div>
        </header>
