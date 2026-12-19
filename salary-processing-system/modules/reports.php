
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Temporary development access.
// Remove this when real database authentication is connected.
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['username'] = 'Administrator';
    $_SESSION['role'] = 'admin';
}

if (!isset($_SESSION['payroll'])) {
    $_SESSION['payroll'] = [];
}

// Get payroll records
$payroll = $_SESSION['payroll'];

$selected_month = $_GET['month'] ?? 'all';

// Filter payroll by selected month
if ($selected_month !== 'all') {
    $payroll = array_filter($payroll, function ($record) use ($selected_month) {
        return $record['payroll_month'] === $selected_month;
    });
}

$payroll = array_values($payroll);

// Calculate report summaries
$total_employees = count($payroll);

$total_gross = array_sum(
    array_column($payroll, 'gross_salary')
);

$total_deductions = array_sum(
    array_column($payroll, 'total_deductions')
);

$total_net = array_sum(
    array_column($payroll, 'net_salary')
);

// Get available payroll months
$months = array_unique(
    array_column($_SESSION['payroll'], 'payroll_month')
);

sort($months);

// Shared page settings
$basePath = '..';
$pageTitle = 'Payroll Reports';
$pageDescription = 'View and analyze employee payroll records.';

// Include shared files
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<div class="reports-section">

    <div class="reports-header">
        <h2>Payroll Reports</h2>
        <p>View and analyze employee payroll records.</p>
    </div>

    <div class="reports-filter">

        <form method="GET">

            <div class="reports-filter-group">
                <label>Filter by Payroll Month</label>

                <select name="month">
                    <option value="all"
                        <?= $selected_month === 'all' ? 'selected' : '' ?>>
                        All Months
                    </option>

                    <?php foreach ($months as $month): ?>
                        <option value="<?= htmlspecialchars($month) ?>"
                            <?= $selected_month === $month ? 'selected' : '' ?>>
                            <?= htmlspecialchars($month) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <button type="submit">
                Generate Report
            </button>

        </form>

    </div>

    <div class="reports-summary">

        <div class="reports-summary-card">
            <h3>Employees Paid</h3>
            <h2><?= $total_employees ?></h2>
        </div>

        <div class="reports-summary-card">
            <h3>Total Gross Salary</h3>
            <h2>KES <?= number_format($total_gross, 2) ?></h2>
        </div>

        <div class="reports-summary-card">
            <h3>Total Deductions</h3>
            <h2>KES <?= number_format($total_deductions, 2) ?></h2>
        </div>

        <div class="reports-summary-card">
            <h3>Total Net Payroll</h3>
            <h2>KES <?= number_format($total_net, 2) ?></h2>
        </div>

    </div>

    <div class="reports-table-section">

        <h3>Payroll Report Details</h3>

        <div class="reports-table">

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
                            <td colspan="6">No payroll records found.</td>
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

    </div>

    <div class="reports-actions">
        <button type="button" onclick="window.print()">
            Print Report
        </button>
    </div>

</div>

<?php
require_once '../includes/footer.php';
?>
