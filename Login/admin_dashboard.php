<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($pageTitle)) {
    $pageTitle = 'HR Dashboard – Payroll Management';
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo htmlspecialchars($pageTitle); ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
html, body { height: 100%; margin: 0; padding: 0; background-color: #f5f7fa; display: flex; flex-direction: column; }
main { flex: 1 0 auto; }
header.navbar { background: linear-gradient(90deg, #0069d9 0%, #004085 100%); }
header .navbar-brand span { color: white; font-weight: bold; }
header .nav-link { color: white !important; font-weight: 500; }
header .nav-link:hover { color: #ffc107 !important; }
.dashboard-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 30px; }
.card { text-decoration: none; padding: 20px; border-radius: 12px; color: #212529; background: white; box-shadow: 0 2px 8px rgba(0,0,0,0.05); transition: transform 0.2s, box-shadow 0.2s; }
.card:hover { transform: translateY(-5px); box-shadow: 0 4px 16px rgba(0,0,0,0.1); }
.card-icon { font-size: 40px; margin-bottom: 15px; }
.card-1 { border-top: 4px solid #28a745; }
.card-2 { border-top: 4px solid #17a2b8; }
.card-3 { border-top: 4px solid #ffc107; }
.logout-btn { background-color: #dc3545; border: none; color: white !important; padding: 8px 14px; border-radius: 5px; text-decoration: none; }
.logout-btn:hover { background-color: #c82333; color: white !important; }
footer { background: #343a40; color: white; padding-top: 20px; }
footer h6 { color: #ffc107; font-weight: bold; }
footer a { color: white; text-decoration: none; }
footer a:hover { text-decoration: underline; color: #ffc107; }
</style>
</head>
<body>

<header class="navbar navbar-expand-lg shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <span>HR Dashboard</span>
        </a>
        <div class="ms-auto">
            <a href="admin_login.php" class="logout-btn">Logout</a>
        </div>
    </div>
</header>

<main class="container my-4">
    <h2>HR Dashboard – Payroll Management</h2>
    <p>
        This dashboard provides HR teams with a centralized, intuitive interface for managing payroll, employee records, and accounts.
        With real-time access to data, you can process salaries, monitor financial activities, and maintain compliance without switching between multiple systems.
        The clean design and logical navigation help reduce administrative overhead and ensure accuracy in every transaction.
    </p>

    <div class="dashboard-grid">
        <a href="payroll_form.php" class="card card-1">
            <div class="card-icon">💰</div>
            <h3>Generate Salary</h3>
            <p>Calculate monthly payroll automatically based on employee data, allowances, deductions, and leave records. Export payslips instantly and maintain payment history for audits.</p>
        </a>
        <a href="employee_list.php" class="card card-2">
            <div class="card-icon">👥</div>
            <h3>Employee List</h3>
            <p>Access and update comprehensive employee profiles including job roles, salary structures, contact details, and joining dates — all in one searchable list.</p>
        </a>
        <a href="accounts.php" class="card card-3">
            <div class="card-icon">📊</div>
            <h3>Accounts Management</h3>
            <p>Monitor cash flow, record operational expenses, and track vendor payments. Generate detailed reports for financial planning and compliance purposes.</p>
        </a>
    </div>
</main>

<footer class="mt-auto">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-3">
                <h6>Clinic Management System</h6>
                <p class="small mb-0">Empowering healthcare providers with efficient, secure, and easy-to-use patient and HR management solutions for smooth operations and better care delivery.</p>
            </div>
            <div class="col-md-3 mb-3">
                <h6>Quick Links</h6>
                <ul class="list-unstyled small">
                    <li><a href="/CMS/index.php">Home</a></li>
                    <li><a href="/CMS/features.php">Features</a></li>
                    <li><a href="/CMS/benefits.php">Benefits</a></li>
                    <li><a href="/CMS/contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-3 mb-3">
                <h6>Contact</h6>
                <ul class="list-unstyled small">
                    <li>Email: <a href="mailto:info@clinicms.com">info@clinicms.com</a></li>
                    <li>Phone: +91-72XXXXXXX7</li>
                    <li>Address: 21, MI Road, Near Ajmeri Gate, Jaipur, Rajasthan, India</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary">
        <div class="text-center small pb-2">
            &copy; <?php echo date('Y'); ?> Clinic Management System. All Rights Reserved. <br>
            <span class="fw-bold">&#8482; HarshVardhan</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
