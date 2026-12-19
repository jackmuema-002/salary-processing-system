
<?php
// Temporary development access.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['username'] = 'Administrator';
    $_SESSION['role'] = 'admin';
}

// Page information
$basePath = '.';
$pageTitle = 'Dashboard | Salary Processing System';
$pageDescription = 'Welcome to your salary management system.';

// Include shared files
require_once 'includes/auth.php';
require_once 'includes/header.php';
require_once 'includes/sidebar.php';
?>

        <!-- Dashboard Statistics -->
        <section class="dashboard-cards">

            <div class="stat-card">
                <h3>Total Employees</h3>
                <h1>0</h1>
                <p>Registered employees</p>
            </div>

            <div class="stat-card">
                <h3>Active Employees</h3>
                <h1>0</h1>
                <p>Currently working</p>
            </div>

            <div class="stat-card">
                <h3>Monthly Payroll</h3>
                <h1>KES 0.00</h1>
                <p>Total salary expenditure</p>
            </div>

            <div class="stat-card">
                <h3>Pending Payroll</h3>
                <h1>0</h1>
                <p>Awaiting processing</p>
            </div>

        </section>

        <!-- Recent Payroll Activities -->
        <section class="recent-activity">

            <h2>Recent Payroll Activities</h2>

            <table>
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Payroll Month</th>
                        <th>Gross Salary</th>
                        <th>Net Salary</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td colspan="5">
                            No payroll records available yet.
                        </td>
                    </tr>
                </tbody>
            </table>

        </section>

<?php
require_once 'includes/footer.php';
?>
