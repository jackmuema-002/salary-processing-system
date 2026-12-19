
<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Temporary development session
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['username'] = 'Administrator';
    $_SESSION['role'] = 'admin';
}

// Initialize payroll records
if (!isset($_SESSION['payroll'])) {
    $_SESSION['payroll'] = [];
}

$search_result = null;
$message = "";

// Search for payslip
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['search_payslip'])) {

    $employee_id = trim($_GET['employee_id'] ?? '');
    $month = trim($_GET['payroll_month'] ?? '');

    if ($employee_id === '' || $month === '') {

        $message = "Enter an employee ID and payroll month.";

    } else {

        foreach ($_SESSION['payroll'] as $record) {

            if (
                $record['employee_id'] === $employee_id &&
                $record['payroll_month'] === $month
            ) {
                $search_result = $record;
                break;
            }
        }

        if ($search_result === null) {
            $message = "No payslip found for the employee and selected month.";
        }
    }
}

// Page information
$basePath = '..';
$pageTitle = 'Employee Payslips';
$pageDescription = 'Search, view and print employee salary payslips.';

// Include shared files
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<section class="payslip-section">

    <div class="payslip-header">
        <h2>Employee Payslips</h2>
        <p>Search, view and print employee salary payslips.</p>
    </div>

    <!-- Payslip Search -->
    <div class="payslip-search">

        <form method="GET">

            <div class="payslip-form-group">
                <label>Employee ID</label>
                <input
                    type="text"
                    name="employee_id"
                    value="<?= htmlspecialchars($_GET['employee_id'] ?? '') ?>"
                    required
                >
            </div>

            <div class="payslip-form-group">
                <label>Payroll Month</label>
                <input
                    type="month"
                    name="payroll_month"
                    value="<?= htmlspecialchars($_GET['payroll_month'] ?? '') ?>"
                    required
                >
            </div>

            <button type="submit" name="search_payslip">
                Search Payslip
            </button>

        </form>

    </div>

    <?php if ($message): ?>
        <div class="payroll-message">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <!-- Payslip Document -->
    <?php if ($search_result !== null): ?>

        <div class="payslip-document">

            <div class="payslip-title">
                <h2>SALARY PROCESSING SYSTEM</h2>
                <p>EMPLOYEE PAYSLIP</p>

                <p>
                    Payroll Month:
                    <?= htmlspecialchars($search_result['payroll_month']) ?>
                </p>
            </div>

            <!-- Employee Information -->
            <div class="payslip-information">

                <div>
                    <p>
                        <strong>Employee ID:</strong>
                        <?= htmlspecialchars($search_result['employee_id']) ?>
                    </p>

                    <p>
                        <strong>Payroll Month:</strong>
                        <?= htmlspecialchars($search_result['payroll_month']) ?>
                    </p>
                </div>

                <div>
                    <p>
                        <strong>Date Processed:</strong>
                        <?= htmlspecialchars($search_result['date_processed']) ?>
                    </p>
                </div>

            </div>

            <!-- Earnings -->
            <h3 style="margin-bottom: 15px;">Earnings</h3>

            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Amount (KES)</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>Basic Salary</td>
                        <td>
                            <?= number_format($search_result['basic_salary'], 2) ?>
                        </td>
                    </tr>

                    <tr>
                        <td>Gross Salary</td>
                        <td>
                            <?= number_format($search_result['gross_salary'], 2) ?>
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Deductions -->
            <h3 style="margin-bottom: 15px;">Deductions</h3>

            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Amount (KES)</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>PAYE</td>
                        <td>
                            <?= number_format($search_result['paye'] ?? 0, 2) ?>
                        </td>
                    </tr>

                    <tr>
                        <td>NSSF</td>
                        <td>
                            <?= number_format($search_result['nssf'] ?? 0, 2) ?>
                        </td>
                    </tr>

                    <tr>
                        <td>SHIF</td>
                        <td>
                            <?= number_format($search_result['shif'] ?? 0, 2) ?>
                        </td>
                    </tr>

                    <tr>
                        <td>Other Deductions</td>
                        <td>
                            <?= number_format($search_result['other_deductions'] ?? 0, 2) ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Total Deductions</th>
                        <th>
                            <?= number_format($search_result['total_deductions'], 2) ?>
                        </th>
                    </tr>
                </tbody>
            </table>

            <!-- Net Salary -->
            <div class="payslip-net-pay">
                <span>NET SALARY</span>

                <span>
                    KES <?= number_format($search_result['net_salary'], 2) ?>
                </span>
            </div>

            <div class="payslip-footer">
                <p>This is a computer-generated payslip.</p>
                <p>Salary Processing System</p>
            </div>

        </div>

        <!-- Print Button -->
        <div class="payslip-actions">
            <button type="button" onclick="window.print()">
                Print Payslip
            </button>
        </div>

    <?php endif; ?>

</section>

<?php
require_once '../includes/footer.php';
?>
