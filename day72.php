
<?php
$orders = [
    ["id" => 101, "customer" => "Ali", "total" => 150000, "status" => "Pending"],
    ["id" => 102, "customer" => "Sara", "total" => 230000, "status" => "Completed"],
    ["id" => 103, "customer" => "Jasur", "total" => 85000, "status" => "Pending"],
    ["id" => 104, "customer" => "Madina", "total" => 320000, "status" => "Cancelled"]
];

$filter = $_GET["status"] ?? "All";
$allowed = ["All", "Pending", "Completed", "Cancelled"];

if (!in_array($filter, $allowed, true)) {
    $filter = "All";
}

$totalAmount = 0;
$filteredOrders = [];

foreach ($orders as $order) {
    if ($filter === "All" || $order["status"] === $filter) {
        $filteredOrders[] = $order;
        $totalAmount += $order["total"];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Management</title>
</head>
<body>

<h2>Order Management System</h2>

<form method="GET">
    <label>Filter by Status:</label>
    <select name="status">
        <?php foreach ($allowed as $status): ?>
            <option value="<?= $status ?>"
                <?= $filter === $status ? "selected" : "" ?>>
                <?= $status ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Filter</button>
</form>

<br>

<table border="1" cellpadding="10">
    <tr>
        <th>Order ID</th>
        <th>Customer</th>
        <th>Total</th>
        <th>Status</th>
    </tr>

    <?php foreach ($filteredOrders as $order): ?>
        <tr>
            <td><?= $order["id"] ?></td>
            <td><?= htmlspecialchars($order["customer"]) ?></td>
            <td><?= number_format($order["total"]) ?> KRW</td>
            <td><?= $order["status"] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<h3>Total Orders: <?= count($filteredOrders) ?></h3>
<h3>Total Amount: <?= number_format($totalAmount) ?> KRW</h3>

</body>
</html>
