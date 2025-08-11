<?php include 'header.php'; ?>
<?php
// User credentials (username => password)
$allowed_users = [
    'admin'  => 'Admin123',
    'staff'  => 'Staff123',
    'doctor' => 'Doctor123'
];

$login_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = strtolower(trim($_POST['admin']));
    $password = trim($_POST['password']);

    // Validate credentials
    if (isset($allowed_users[$username]) && $password === $allowed_users[$username]) {
        session_start();
        $_SESSION['role'] = $username;
        header('Location: admin_dashboard.php');
        exit;
    } else {
        $login_error = 'Invalid username or password.';
    }
}
?>

<main class="login-wrapper">
    <div class="login-card">
        <h2>🔐 Secure Login</h2>
        <p>Access restricted to Admin, Staff, or Doctor accounts.</p>

        <?php if ($login_error): ?>
            <div class="error-msg"><?= htmlspecialchars($login_error) ?></div>
        <?php endif; ?>

        <form method="POST" action="" class="login-form">
            <label for="admin-user">Username</label>
            <input type="text" id="admin-user" name="admin" placeholder="Enter role name" required>

            <label for="admin-pass">Password</label>
            <input type="password" id="admin-pass" name="password" placeholder="Enter password" required>

            <input type="submit" value="Login">
        </form>
    </div>
</main>

<?php include 'footer.php'; ?>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(to right, #e3f2fd, #ffffff);
    margin: 0;
    padding: 0;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

main.login-wrapper {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 30px 15px;
}

.login-card {
    background: #fff;
    padding: 35px 40px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    width: 100%;
    max-width: 400px;
    animation: fadeInUp 0.6s ease;
}

h2 {
    text-align: center;
    margin-bottom: 8px;
    color: #1a237e;
}

.error-msg {
    background-color: #ffebee;
    color: #c62828;
    padding: 10px;
    border-radius: 6px;
    text-align: center;
    font-size: 14px;
    margin-bottom: 20px;
    border: 1px solid #ef9a9a;
}

.login-form {
    display: flex;
    flex-direction: column;
}

.login-form label {
    font-weight: 500;
    margin-bottom: 5px;
    color: #333;
}

.login-form input[type="text"],
.login-form input[type="password"] {
    padding: 12px;
    margin-bottom: 18px;
    border: 1px solid #cfd8dc;
    border-radius: 6px;
    background-color: #fafafa;
    transition: all 0.3s ease;
}

.login-form input[type="text"]:focus,
.login-form input[type="password"]:focus {
    border-color: #1a73e8;
    background: #fff;
    outline: none;
    box-shadow: 0 0 4px rgba(26,115,232,0.3);
}

.login-form input[type="submit"] {
    padding: 12px;
    background: linear-gradient(45deg, #1a73e8, #1976d2);
    color: #fff;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s ease;
}

.login-form input[type="submit"]:hover {
    background: linear-gradient(45deg, #1565c0, #0d47a1);
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
