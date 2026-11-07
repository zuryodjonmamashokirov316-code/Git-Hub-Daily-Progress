<?php
// 4) login.php - kirish (password_verify + session_regenerate_id)
require_once __DIR__ . '/functions.php';

if (is_logged_in()) redirect('dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    $st = db()->prepare('SELECT * FROM users WHERE email = ?');
    $st->execute([$email]);
    $user = $st->fetch();

    if ($user && password_verify($pass, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        redirect('dashboard.php');
    }
    $error = "Email yoki parol xato.";
}
?>
<!DOCTYPE html>
<html lang="uz"><head><meta charset="UTF-8"><title>Login</title></head>
<body>
<h2>Kirish</h2>
<?php if ($m = flash('ok')): ?><p style="color:green"><?= e($m) ?></p><?php endif; ?>
<?php if ($error): ?><p style="color:red"><?= e($error) ?></p><?php endif; ?>
<form method="post">
    <?= csrf_field() ?>
    <input name="email" type="email" placeholder="Email" required><br>
    <input name="password" type="password" placeholder="Parol" required><br>
    <button>Kirish</button>
</form>
<a href="register.php">Ro'yxatdan o'tish</a>
</body></html>
