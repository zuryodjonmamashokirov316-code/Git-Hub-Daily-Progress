<?php
// 3) register.php - ro'yxatdan o'tish (validatsiya + password_hash)
require_once __DIR__ . '/functions.php';

$errors = [];
$name = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    if (mb_strlen($name) < 2) $errors[] = "Ism kamida 2 ta belgi bo'lsin.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email noto'g'ri.";
    if (strlen($pass) < 6) $errors[] = "Parol kamida 6 ta belgi bo'lsin.";

    if (!$errors) {
        $st = db()->prepare('SELECT 1 FROM users WHERE email = ?');
        $st->execute([$email]);
        if ($st->fetch()) {
            $errors[] = "Bu email band.";
        } else {
            $st = db()->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
            $st->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
            flash('ok', "Ro'yxatdan o'tdingiz! Endi kiring.");
            redirect('login.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uz"><head><meta charset="UTF-8"><title>Register</title></head>
<body>
<h2>Ro'yxatdan o'tish</h2>
<?php foreach ($errors as $er): ?><p style="color:red"><?= e($er) ?></p><?php endforeach; ?>
<form method="post">
    <?= csrf_field() ?>
    <input name="name" placeholder="Ism" value="<?= e($name) ?>" required><br>
    <input name="email" type="email" placeholder="Email" value="<?= e($email) ?>" required><br>
    <input name="password" type="password" placeholder="Parol" required><br>
    <button>Yuborish</button>
</form>
<a href="login.php">Kirish</a>
</body></html>
