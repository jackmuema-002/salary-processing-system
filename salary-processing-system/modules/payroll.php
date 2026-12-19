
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

// Initialize payroll and salary records
if (!isset($_SESSION['payroll'])) {
    $_SESSION['payroll'] = [];
}

if (!isset($_SESSION['salaries'])) {
    $_SESSION['salaries'] = [];
}

$message = "";

// Process payroll
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['process_payroll'])) {

    $employee_id = trim($_POST['employee_id'] ?? '');
    $month = trim($_POST['payroll_month'] ?? '');

    // Find employee salary record
    $salary = null;

    foreach ($_SESSION['salaries'] as $record) {
        if ($record['employee_id'] === $employee_id) {
            $salary = $record;
            break;
        }
    }

    if ($employee_id === '' || $month === '') {

        $message = "Please enter the employee ID and payroll month.";

    } elseif ($salary === null) {

        $message = "No salary record found for this employee. Add salary details first.";

    } else {

        // Prevent duplicate payroll
        $duplicate = false;

        foreach ($_SESSION['payroll'] as $record) {
            if (
                $record['employee_id'] === $employee_id &&
                $record['payroll_month'] === $month
            ) {
                $duplicate = true;
                break;
            }
        }

        if ($duplicate) {

            $message = "Payroll has already been processed for this employee and month.";

        } else {

            $_SESSION['payroll'][] = [
                'employee_id' => $employee_id,
                'payroll_month' => $month,
                'basic_salary' => $salary['basic_salary'],
                'gross_salary' => $salary['gross_salary'],
                'paye' => $salary['paye'],
                'nssf' => $salary['nssf'],
                'shif' => $salary['shif'],
                'other_deductions' => $salary['other_deductions'],
                'total_deductions' => $salary['total_deductions'],
                'net_salary' => $salary['net_salary'],
                'date_processed' => date('Y-m-d')
            ];

            $message = "Payroll processed successfully.";
        }
    }
}

// Payroll summaries
$payroll = $_SESSION['payroll'];

$total_employees = count($payroll);
$total_gross = array_sum(array_column($payroll, 'gross_salary'));
$total_deductions = array_sum(array_column($payroll, 'total_deductions'));
$total_net = array_sum(array_column($payroll, 'net_salary'));

// Page information
$basePath = '..';
$pageTitle = 'Payroll Processing';
$pageDescription = 'Process and manage monthly employee payroll.';

// Include shared files
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<section class="payroll-section">

    <div class="payroll-header">
        <div>
            <h2>Payroll Processing</h2>
            <p>Process and manage monthly employee payroll.</p>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="payroll-message">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <!-- Payroll Summary -->
    <div class="payroll-summary">

        <div class="payroll-summary-card">
            <h3>Processed Records</h3>
            <h2><?= $total_employees ?></h2>
        </div>

        <div class="payroll-summary-card">
            <h3>Total Gross Salary</h3>
            <h2>KES <?= number_format($total_gross, 2) ?></h2>
        </div>

        <div class="payroll-summary-card">
            <h3>Total Deductions</h3>
            <h2>KES <?= number_format($total_deductions, 2) ?></h2>
        </div>

        <div class="payroll-summary-card">
            <h3>Total Net Payroll</h3>
            <h2>KES <?= number_format($total_net, 2) ?></h2>
        </div>

    </div>

    <!-- Payroll Form -->
    <div class="payroll-form">

        <h3>Process Employee Payroll</h3>

        <form method="POST">

            <div class="payroll-form-grid">

                <div class="payroll-form-group">
                    <label>Employee ID</label>
                    <input type="text" name="employee_id" required>
                </div>

                <div class="payroll-form-group">
                    <label>Payroll Month</label>
                    <input type="month" name="payroll_month" required>
                </div>

            </div>

            <div class="payroll-actions">
                <button type="submit" name="process_payroll">
                    Process Payroll
                </button>
            </div>

        </form>

    </div>

    <!-- Processed Payroll Records -->
    <div class="payroll-table">

        <h3>Processed Payroll Records</h3>

        <table>

            <thead>
                <tr>
                    <th>Employee ID</th>
                    <th>Payroll Month</th>
                    <th>Gross Salary</th>
                    <th>Deductions</th>
                    <th>Net Salary</th>
                    <th>Date Processed</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($payroll)): ?>

                    <tr>
                        <td colspan="6">No payroll records available.</td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($payroll as $record): ?>

                        <tr>
                            <td><?= htmlspecialchars($record['employee_id']) ?></td>
                            <td><?= htmlspecialchars($record['payroll_month']) ?></td>
                            <td>KES <?= number_format($record['gross_salary'], 2) ?></td>
                            <td>KES <?= number_format($record['total_deductions'], 2) ?></td>
                            <td>KES <?= number_format($record['net_salary'], 2) ?></td>
                            <td><?= htmlspecialchars($record['date_processed']) ?></td>
                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>

<?php
require_once '../includes/footer.php';
?>
