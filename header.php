<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($pageTitle)) {
    $pageTitle = 'Clinic Management System';
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title><?php echo htmlspecialchars($pageTitle); ?></title>

<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Layout Fix + Theme -->
<style>
html, body {
    height: 100%;
    margin: 0;
    padding: 0;
}
body {
    display: flex;
    flex-direction: column;
    background-color: #f8f9fa;
}
main {
    flex: 1 0 auto;
}
footer {
    flex-shrink: 0;
}
header.navbar {
    background: linear-gradient(90deg, #007bff 0%, #0056b3 100%);
}
header .navbar-brand span {
    color: white;
    font-weight: bold;
}
header .nav-link {
    color: white !important;
    font-weight: 500;
}
header .nav-link:hover {
    color: #ffc107 !important;
}
.btn-primary {
    background-color: #ffc107;
    border-color: #ffc107;
    color: #212529 !important;
}
.btn-primary:hover {
    background-color: #e0a800;
    border-color: #d39e00;
}
</style>

<meta name="robots" content="noindex, nofollow">
</head>
<body>

<header class="navbar navbar-expand-lg shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="/CMS/index.php">
            <img src="/CMS/assets/img/logo.png" alt="Clinic Logo" height="36" class="me-2" onerror="this.style.display='none'">
            <span>Clinic Management System</span>
        </a>

        <button class="navbar-toggler text-white border-white" type="button" data-bs-toggle="collapse" data-bs-target="#cmsNavbar" aria-controls="cmsNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon bg-light rounded"></span>
        </button>

        <div class="collapse navbar-collapse" id="cmsNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="/CMS/index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="/CMS/features.php">Features</a></li>
                <li class="nav-item"><a class="nav-link" href="/CMS/benefits.php">Benefits</a></li>
                <li class="nav-item"><a class="nav-link" href="/CMS/contact.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="/CMS/about.php">About Us</a></li>
            </ul>
            

            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <?php if (!empty($_SESSION['user']) && !empty($_SESSION['role'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa fa-user-circle me-1"></i><?php echo htmlspecialchars($_SESSION['user']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                            <?php if ($_SESSION['role'] === 'admin'): ?>
                                <li><a class="dropdown-item" href="/CMS/admin_dashboard.php">Admin Dashboard</a></li>
                                <li><a class="dropdown-item" href="/CMS/employee_list.php">Employee List</a></li>
                                <li><hr class="dropdown-divider"></li>
                            <?php else: ?>
                                <li><a class="dropdown-item" href="/CMS/profile.php">Profile</a></li>
                                <li><a class="dropdown-item" href="/CMS/appointments.php">My Appointments</a></li>
                                <li><hr class="dropdown-divider"></li>
                            <?php endif; ?>
                            <li><a class="dropdown-item text-danger" href="/CMS/logout.php">Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="/CMS/admin_login.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</header>

<main class="container my-4" id="main-content">
