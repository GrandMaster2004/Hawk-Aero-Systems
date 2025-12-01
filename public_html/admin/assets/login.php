<?php
session_start();

if (isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true) {
    header('Location: dashboard.php');
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? "";
    $password = $_POST['password'] ?? "";

    if ($username === 'adminhawk' && $password === 'Hawk@123') {
        $_SESSION['admin_logged'] = true;
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body class="login-body">
<div class="login-wrapper">
    <div class="login-card">
        <h2 class="login-title">Agri-Hawk Admin</h2>
        <?php if ($error): ?>
            <div class="login-error"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="post">
            <label>Username</label>
            <input name="username" type="text" required>
            <label>Password</label>
            <input name="password" type="password" required>
            <button type="submit">Login</button>
        </form>
    </div>
</div>
</body>
</html>
