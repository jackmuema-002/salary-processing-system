
<?php
// Temporary development session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['username'] = 'Administrator';
    $_SESSION['role'] = 'admin';
}

// Page information
$basePath = '..';
$pageTitle = 'Employee Management';
$pageDescription = "Manage your organization's employees.";

// Include shared files
require_once '../includes/auth.php';
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<!-- Employee Summary -->
<section class="dashboard-cards">

    <div class="stat-card">
        <h3>Total Employees</h3>
        <h1>0</h1>
        <p>All registered employees</p>
    </div>

    <div class="stat-card">
        <h3>Active Employees</h3>
        <h1>0</h1>
        <p>Currently employed</p>
    </div>

    <div class="stat-card">
        <h3>Inactive Employees</h3>
        <h1>0</h1>
        <p>Not currently active</p>
    </div>

</section>

<!-- Employee Management -->
<section class="employee-section">

    <div class="section-heading">

        <div>
            <h2>Employee Records</h2>
            <p>View and manage employee information.</p>
        </div>

        <button type="button" onclick="showEmployeeForm()">
            + Add Employee
        </button>

    </div>

    <!-- Search -->
    <div class="search-container">

        <input
            type="text"
            id="employeeSearch"
            placeholder="Search employee by name or number..."
            onkeyup="searchEmployees()"
        >

    </div>

    <!-- Registration Form -->
    <div class="employee-form" id="employeeForm">

        <h2>Register New Employee</h2>

        <form id="registrationForm">

            <div class="employee-form-grid">

                <div class="form-group">
                    <label>Employee Number</label>
                    <input type="text" name="employee_number"
                        placeholder="e.g. EMP001" required>
                </div>

                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" name="first_name"
                        placeholder="First name" required>
                </div>

                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" name="last_name"
                        placeholder="Last name" required>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email"
                        placeholder="employee@example.com">
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="phone"
                        placeholder="07XXXXXXXX">
                </div>

                <div class="form-group">
                    <label>National ID</label>
                    <input type="text" name="national_id"
                        placeholder="National ID number">
                </div>

                <div class="form-group">
                    <label>Job Title</label>
                    <input type="text" name="job_title"
                        placeholder="Job title">
                </div>

                <div class="form-group">
                    <label>Employment Date</label>
                    <input type="date" name="employment_date"
                        required>
                </div>

            </div>

            <div class="form-actions">

                <button type="submit">
                    Register Employee
                </button>

                <button type="button" class="cancel-btn"
                    onclick="hideEmployeeForm()">
                    Cancel
                </button>

            </div>

        </form>

    </div>

    <!-- Employee Table -->
    <div class="employee-table">

        <table id="employeeTable">

            <thead>
                <tr>
                    <th>Employee No.</th>
                    <th>Full Name</th>
                    <th>Job Title</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody id="employeeTableBody">

                <tr>
                    <td colspan="6">
                        No employee records available.
                        Database integration is pending.
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</section>

<script src="../assets/js/script.js"></script>

<?php
require_once '../includes/footer.php';
?>
