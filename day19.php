
<?php
$students = [
    ["name" => "Ali", "score" => 95],
    ["name" => "Sara", "score" => 85],
    ["name" => "Jasur", "score" => 72],
    ["name" => "Madina", "score" => 91],
    ["name" => "Akmal", "score" => 58]
];

$totalScore = 0;
$passed = 0;
$failed = 0;

foreach ($students as $student) {
    $totalScore += $student["score"];

    if ($student["score"] >= 60) {
        $passed++;
    } else {
        $failed++;
    }
}

$average = $totalScore / count($students);

function getGrade($score) {
    if ($score >= 90) {
        return "A";
    } elseif ($score >= 80) {
        return "B";
    } elseif ($score >= 70) {
        return "C";
    } elseif ($score >= 60) {
        return "D";
    } else {
        return "F";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Grade Analyzer</title>
</head>
<body>

<h2>Student Grade Analyzer</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Name</th>
        <th>Score</th>
        <th>Grade</th>
    </tr>

    <?php foreach ($students as $student): ?>
    <tr>
        <td><?= htmlspecialchars($student["name"]) ?></td>
        <td><?= $student["score"] ?></td>
        <td><?= getGrade($student["score"]) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

<h3>Statistics</h3>
<p>Total Students: <?= count($students) ?></p>
<p>Average Score: <?= number_format($average, 1) ?></p>
<p>Passed: <?= $passed ?></p>
<p>Failed: <?= $failed ?></p>

</body>
</html>
