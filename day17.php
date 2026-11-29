
<?php
$host = "localhost";
$dbname = "github_practice";
$username = "root";
$password = "";

$students = [];
$error = "";
$total = 0;
$averageAge = null;

$minAge = filter_input(INPUT_GET, "min_age", FILTER_VALIDATE_INT);
$maxAge = filter_input(INPUT_GET, "max_age", FILTER_VALIDATE_INT);

$minAge = ($minAge !== false && $minAge !== null && $minAge >= 1)
    ? $minAge : 1;

$maxAge = ($maxAge !== false && $maxAge !== null && $maxAge <= 120)
    ? $maxAge : 120;

if ($minAge > $maxAge) {
    $error = "Minimum age cannot exceed maximum age.";
}

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    if ($error === "") {
        $stmt = $pdo->prepare(
            "SELECT id, name, age
             FROM students
             WHERE age BETWEEN ? AND ?
             ORDER BY age ASC"
        );
        $stmt->execute([$minAge, $maxAge]);
        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stats = $pdo->prepare(
            "SELECT COUNT(*) AS total, AVG(age) AS average_age
             FROM students
             WHERE age BETWEEN ? AND ?"
        );
        $stats->execute([$minAge, $maxAge]);
        $result = $stats->fetch(PDO::FETCH_ASSOC);

        $total = (int)$result["total"];
        $averageAge = $result["average_age"];
    }

} catch (PDOException $e) {
    error_log($e->getMessage());
    $error = "Database connection or query failed.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Age Filter - Day 17</title>
</head>
<body>

<h2>Student Age Filter</h2>

<form method="GET">
    <label>Minimum Age:</label>
    <input type="number" name="min_age"
           min="1" max="120"
           value="<?= $minAge ?>">

    <label>Maximum Age:</label>
    <input type="number" name="max_age"
           min="1" max="120"
           value="<?= $maxAge ?>">

    <button type="submit">Filter</button>
    <a href="day17.php">Reset</a>
</form>

<?php if ($error !== ""): ?>
    <p style="color:red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<h3>Student List</h3>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Age</th>
    </tr>

    <?php foreach ($students as $student): ?>
        <tr>
            <td><?= (int)$student["id"] ?></td>
            <td><?= htmlspecialchars($student["name"]) ?></td>
            <td><?= (int)$student["age"] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<h3>Statistics</h3>
<p>Total Students: <?= $total ?></p>
<p>Average Age:
    <?= $averageAge !== null
        ? number_format((float)$averageAge, 1)
        : "N/A" ?>
</p>

</body>
</html>
