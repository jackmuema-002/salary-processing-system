
<?php
if (!isset($basePath)) {
    $basePath = (basename(dirname($_SERVER['SCRIPT_NAME'])) === 'modules') ? '..' : '.';
}

$currentPage = basename($_SERVER['SCRIPT_NAME']);
?>

<aside class="sidebar">

    <div class="sidebar-logo">
        <h2>SPS</h2>
        <p>Salary Processing System</p>
    </div>

    <nav>
        <a href="<?php echo $basePath; ?>/dashboard.php"
           class="<?php echo $currentPage === 'dashboard.php' ? 'active' : ''; ?>">
            Dashboard
        </a>

        <a href="<?php echo $basePath; ?>/modules/employees.php"
           class="<?php echo $currentPage === 'employees.php' ? 'active' : ''; ?>">
            Employees
        </a>

        <a href="<?php echo $basePath; ?>/modules/salaries.php"
           class="<?php echo $currentPage === 'salaries.php' ? 'active' : ''; ?>">
            Salary Management
        </a>

        <a href="<?php echo $basePath; ?>/modules/payroll.php"
           class="<?php echo $currentPage === 'payroll.php' ? 'active' : ''; ?>">
            Payroll Processing
        </a>

        <a href="<?php echo $basePath; ?>/modules/payslips.php"
           class="<?php echo $currentPage === 'payslips.php' ? 'active' : ''; ?>">
            Payslips
        </a>

        <a href="<?php echo $basePath; ?>/modules/reports.php"
           class="<?php echo $currentPage === 'reports.php' ? 'active' : ''; ?>">
            Reports
        </a>
    </nav>

    <div class="sidebar-bottom">
        <a href="<?php echo $basePath; ?>/logout.php">Logout</a>
    </div>

</aside>
