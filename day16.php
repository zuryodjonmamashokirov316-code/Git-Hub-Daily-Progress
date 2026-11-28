
<?php
$host = "localhost";
$dbname = "github_practice";
$username = "root";
$password = "";

$error = "";
$students = [];

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $stmt = $pdo->query(
        "SELECT id, name, age FROM students ORDER BY id"
    );
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (isset($_GET["export"])) {
        header("Content-Type: text/csv; charset=utf-8");
        header("Content-Disposition: attachment; filename=students.csv");

        $output = fopen("php://output", "w");

        fputcsv($output, ["ID", "Name", "Age"]);

        foreach ($students as $student) {
            $name = $student["name"];

            // Prevent spreadsheet formula injection
            if (preg_match('/^[\s]*[=+\-@\t\r]/u', $name)) {
                $name = "'" . $name;
            }

            fputcsv($output, [
                $student["id"],
                $name,
                $student["age"]
            ]);
        }

        fclose($output);
        exit;
    }

} catch (PDOException $e) {
    error_log($e->getMessage());
    $error = "Database error. Check MySQL connection.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student CSV Export</title>
</head>
<body>

<h2>Student CSV Export System</h2>

<?php if ($error !== ""): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<p>Total Students: <?= count($students) ?></p>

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

<br>

<a href="day16.php?export=1">
    <button type="button">Download CSV</button>
</a>

</body>
</html>
