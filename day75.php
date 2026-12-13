<?php
$orders = [
    ["id" => 101, "customer" => "Ali", "total" => 150000],
    ["id" => 102, "customer" => "Sara", "total" => 230000],
    ["id" => 103, "customer" => "Jasur", "total" => 85000],
    ["id" => 104, "customer" => "Madina", "total" => 320000],
    ["id" => 105, "customer" => "Alisher", "total" => 175000]
];

$search = trim($_GET["search"] ?? "");
$filteredOrders = [];

foreach ($orders as $order) {
    if (stripos($order["customer"], $search) !== false) {
        $filteredOrders[] = $order;
    }
}

$totalAmount = array_sum(array_column($filteredOrders, "total"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Search System</title>
</head>
<body>

<h2>Order Search System</h2>

<form method="GET">
    <input type="text" name="search"
           placeholder="Search customer"
           value="<?= htmlspecialchars($search) ?>">

    <button type="submit">Search</button>
    <a href="day75.php">Reset</a>
</form>

<br>

<table border="1" cellpadding="10">
    <tr>
        <th>Order ID</th>
        <th>Customer</th>
        <th>Total</th>
    </tr>

    <?php foreach ($filteredOrders as $order): ?>
        <tr>
            <td><?= $order["id"] ?></td>
            <td><?= htmlspecialchars($order["customer"]) ?></td>
            <td><?= number_format($order["total"]) ?> KRW</td>
        </tr>
    <?php endforeach; ?>
</table>

<h3>Total Orders: <?= count($filteredOrders) ?></h3>
<h3>Total Amount: <?= number_format($totalAmount) ?> KRW</h3>

</body>
</html>