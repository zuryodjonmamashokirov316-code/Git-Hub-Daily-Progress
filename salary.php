
<?php
$salary = 2500000;
$bonus = 300000;
$taxRate = 0.10;

$grossSalary = $salary + $bonus;
$tax = $grossSalary * $taxRate;
$netSalary = $grossSalary - $tax;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Salary Calculator</title>
</head>
<body>
    <h2>Employee Salary Calculator</h2>

    <p>Basic Salary: <?= $salary ?> KRW</p>
    <p>Bonus: <?= $bonus ?> KRW</p>
    <p>Tax: <?= $tax ?> KRW</p>
    <h3>Net Salary: <?= $netSalary ?> KRW</h3>
</body>
</html>
