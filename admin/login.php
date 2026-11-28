
<?php
require '../config/db.php';
require '../includes/functions.php';

$page_title = 'Admin login';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $q = $pdo->prepare(
        "SELECT * FROM admins WHERE username = ? AND status = 'active'"
    );

    $q->execute([trim($_POST['username'] ?? '')]);
    $a = $q->fetch();

    if ($a && password_verify($_POST['password'] ?? '', $a['password_hash'])) {

        session_regenerate_id(true);

        $_SESSION['admin_id'] = (int)$a['admin_id'];
        $_SESSION['admin_name'] = $a['name'];

        header('Location: dashboard.php');
        exit;

    } else {
        $err = 'Invalid admin credentials.';
    }
}

require '../includes/header.php';
?>

<div class="card form">

    <h1>Factory owner login</h1>

    <?php if ($err): ?>
        <p class="alert error"><?= e($err) ?></p>
    <?php endif; ?>

    <form method="post">

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>

    </form>

    <!-- Demo Admin Credentials -->
    <div class="demo-credentials">

        <h3>Demo Admin Credentials</h3>

        <p>
            <strong>Username:</strong>
            <span>admin</span>
        </p>

        <p>
            <strong>Password:</strong>
            <span>password</span>
        </p>

        <small>
            Use these credentials to access the Factory Owner Dashboard.
        </small>

    </div>

</div>

<?php require '../includes/footer.php'; ?>
