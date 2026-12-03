
<?php
session_start();

$students = ["Ali", "Sara", "Jasur", "Madina", "Akmal"];

if (!isset($_SESSION["attendance"])) {
    $_SESSION["attendance"] = [];
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $present = $_POST["present"] ?? [];

    $_SESSION["attendance"] = [];

    foreach ($students as $student) {
        $_SESSION["attendance"][$student] =
            in_array($student, $present, true);
    }

    header("Location: day20.php");
    exit;
}

$attendance = $_SESSION["attendance"];

$presentCount = count(array_filter($attendance));
$total = count($students);
$percentage = ($presentCount / $total) * 100;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Attendance System</title>
</head>
<body>

<h2>Student Attendance System</h2>

<form method="POST">
    <?php foreach ($students as $student): ?>
        <label>
            <input type="checkbox" name="present[]"
                   value="<?= htmlspecialchars($student) ?>"
                   <?= ($attendance[$student] ?? false)
                       ? "checked" : "" ?>>
            <?= htmlspecialchars($student) ?>
        </label>
        <br><br>
    <?php endforeach; ?>

    <button type="submit">Save Attendance</button>
</form>

<h3>Attendance Statistics</h3>

<p>Present: <?= $presentCount ?></p>
<p>Absent: <?= $total - $presentCount ?></p>
<p>Attendance Rate: <?= number_format($percentage, 1) ?>%</p>

</body>
</html>

