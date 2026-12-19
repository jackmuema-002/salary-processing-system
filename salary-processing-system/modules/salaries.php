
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

// Initialize salary records
if (!isset($_SESSION['salaries'])) {
    $_SESSION['salaries'] = [];
}

$message = "";

// Save salary record
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_salary'])) {

    $employee_id = trim($_POST['employee_id'] ?? '');
    $basic_salary = (float) ($_POST['basic_salary'] ?? 0);
    $house_allowance = (float) ($_POST['house_allowance'] ?? 0);
    $transport_allowance = (float) ($_POST['transport_allowance'] ?? 0);
    $other_allowance = (float) ($_POST['other_allowance'] ?? 0);
    $paye = (float) ($_POST['paye'] ?? 0);
    $nssf = (float) ($_POST['nssf'] ?? 0);
    $shif = (float) ($_POST['shif'] ?? 0);
    $other_deductions = (float) ($_POST['other_deductions'] ?? 0);

    $amounts = [
        $basic_salary,
        $house_allowance,
        $transport_allowance,
        $other_allowance,
        $paye,
        $nssf,
        $shif,
        $other_deductions
    ];

    if ($employee_id !== "" && $basic_salary > 0 && min($amounts) >= 0) {

        $gross_salary = $basic_salary + $house_allowance
                      + $transport_allowance + $other_allowance;

        $total_deductions = $paye + $nssf + $shif + $other_deductions;

        $net_salary = $gross_salary - $total_deductions;

        if ($net_salary < 0) {

            $message = "Total deductions cannot exceed gross salary.";

        } else {

            $_SESSION['salaries'][] = [
                'employee_id' => $employee_id,
                'basic_salary' => $basic_salary,
                'house_allowance' => $house_allowance,
                'transport_allowance' => $transport_allowance,
                'other_allowance' => $other_allowance,
                'gross_salary' => $gross_salary,
                'paye' => $paye,
                'nssf' => $nssf,
                'shif' => $shif,
                'other_deductions' => $other_deductions,
                'total_deductions' => $total_deductions,
                'net_salary' => $net_salary
            ];

            $message = "Salary record saved successfully.";
        }

    } else {

        $message = "Please enter valid salary details.";
    }
}

// Salary summaries
$salaries = $_SESSION['salaries'];

$total_records = count($salaries);
$total_gross = array_sum(array_column($salaries, 'gross_salary'));
$total_net = array_sum(array_column($salaries, 'net_salary'));
$total_deductions = array_sum(array_column($salaries, 'total_deductions'));

// Page information
$basePath = '..';
$pageTitle = 'Salary Management';
$pageDescription = 'Manage employee salaries, allowances and deductions.';

// Include shared files
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<section class="salary-section">

    <div class="section-heading">
        <div>
            <h2>Salary Management</h2>
            <p>Manage employee salaries, allowances and deductions.</p>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="salary-message">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <!-- Salary Summary -->
    <div class="salary-summary">

        <div class="salary-summary-card">
            <h3>Salary Records</h3>
            <h2><?= $total_records ?></h2>
        </div>

        <div class="salary-summary-card">
            <h3>Total Gross Salary</h3>
            <h2>KES <?= number_format($total_gross, 2) ?></h2>
        </div>

        <div class="salary-summary-card">
            <h3>Total Deductions</h3>
            <h2>KES <?= number_format($total_deductions, 2) ?></h2>
        </div>

        <div class="salary-summary-card">
            <h3>Total Net Salary</h3>
            <h2>KES <?= number_format($total_net, 2) ?></h2>
        </div>

    </div>

    <!-- Salary Form -->
    <div class="salary-form">

        <h3>Add Salary Details</h3>

        <form method="POST">

            <div class="salary-form-grid">

                <div class="salary-form-group">
                    <label>Employee ID</label>
                    <input type="text" name="employee_id" required>
                </div>

                <div class="salary-form-group">
                    <label>Basic Salary (KES)</label>
                    <input type="number" name="basic_salary"
                           min="0.01" step="0.01" required>
                </div>

                <div class="salary-form-group">
                    <label>House Allowance (KES)</label>
                    <input type="number" name="house_allowance"
                           min="0" step="0.01" value="0">
                </div>

                <div class="salary-form-group">
                    <label>Transport Allowance (KES)</label>
                    <input type="number" name="transport_allowance"
                           min="0" step="0.01" value="0">
                </div>

                <div class="salary-form-group">
                    <label>Other Allowances (KES)</label>
                    <input type="number" name="other_allowance"
                           min="0" step="0.01" value="0">
                </div>

                <div class="salary-form-group">
                    <label>PAYE (KES)</label>
                    <input type="number" name="paye"
                           min="0" step="0.01" value="0">
                </div>

                <div class="salary-form-group">
                    <label>NSSF (KES)</label>
                    <input type="number" name="nssf"
                           min="0" step="0.01" value="0">
                </div>

                <div class="salary-form-group">
                    <label>SHIF (KES)</label>
                    <input type="number" name="shif"
                           min="0" step="0.01" value="0">
                </div>

                <div class="salary-form-group">
                    <label>Other Deductions (KES)</label>
                    <input type="number" name="other_deductions"
                           min="0" step="0.01" value="0">
                </div>

            </div>

            <div class="salary-actions">
                <button type="submit" name="save_salary">
                    Save Salary
                </button>
            </div>

        </form>

    </div>

    <!-- Salary Records Table -->
    <div class="salary-table">

        <h3>Salary Records</h3>

        <table>

            <thead>
                <tr>
                    <th>Employee ID</th>
                    <th>Basic Salary</th>
                    <th>Gross Salary</th>
                    <th>Deductions</th>
                    <th>Net Salary</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($salaries)): ?>

                    <tr>
                        <td colspan="5">No salary records found.</td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($salaries as $salary): ?>

                        <tr>
                            <td><?= htmlspecialchars($salary['employee_id']) ?></td>
                            <td>KES <?= number_format($salary['basic_salary'], 2) ?></td>
                            <td>KES <?= number_format($salary['gross_salary'], 2) ?></td>
                            <td>KES <?= number_format($salary['total_deductions'], 2) ?></td>
                            <td>KES <?= number_format($salary['net_salary'], 2) ?></td>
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
