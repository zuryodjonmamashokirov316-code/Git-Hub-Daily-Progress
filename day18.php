
<?php
$host = "localhost";
$dbname = "github_practice";
$username = "root";
$password = "";

$groups = [];
$error = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $sql = "SELECT age_group, COUNT(*) AS total
            FROM (
                SELECT
                    CASE
                        WHEN age < 20 THEN 'Under 20'
                        WHEN age BETWEEN 20 AND 22 THEN '20-22'
                        ELSE '23 and above'
                    END AS age_group
                FROM students
            ) AS grouped_students
            GROUP BY age_group
            ORDER BY
                CASE age_group
                    WHEN 'Under 20' THEN 1
                    WHEN '20-22' THEN 2
                    ELSE 3
                END";

    $stmt = $pdo->query($sql);
    $groups = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log($e->getMessage());
    $error = "Database connection or query failed.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Age Group Statistics</title>
</head>
<body>

<h2>Student Age Group Statistics</h2>

<?php if ($error !== ""): ?>
    <p style="color:red;">
        <?= htmlspecialchars($error) ?>
    </p>
<?php endif; ?>

<table border="1" cellpadding="10">
    <tr>
        <th>Age Group</th>
        <th>Total Students</th>
    </tr>

    <?php foreach ($groups as $group): ?>
        <tr>
            <td><?= htmlspecialchars($group["age_group"]) ?></td>
            <td><?= (int)$group["total"] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>

