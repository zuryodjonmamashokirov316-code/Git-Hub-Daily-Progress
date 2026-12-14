<?php
$orders = [
    ["id" => 101, "customer" => "Ali", "total" => 150000],
    ["id" => 102, "customer" => "Sara", "total" => 230000],
    ["id" => 103, "customer" => "Jasur", "total" => 85000],
    ["id" => 104, "customer" => "Madina", "total" => 320000],
    ["id" => 105, "customer" => "Alisher", "total" => 175000]
];

$sort = $_GET["sort"] ?? "asc";

if ($sort !== "asc" && $sort !== "desc") {
    $sort = "asc";
}

usort($orders, function ($a, $b) use ($sort) {
    if ($sort === "asc") {
        return $a["total"] <=> $b["total"];
    }
    return $b["total"] <=> $a["total"];
});

$totalAmount = array_sum(array_column($orders, "total"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Sorting System</title>
</head>
<body>

<h2>Order Sorting System</h2>

<form method="GET">
    <label>Sort by Price:</label>

    <select name="sort">
        <option value="asc" <?= $sort === "asc" ? "selected" : "" ?>>
            Low to High
        </option>
        <option value="desc" <?= $sort === "desc" ? "selected" : "" ?>>
            High to Low
        </option>
    </select>

    <button type="submit">Sort</button>
</form>

<br>

<table border="1" cellpadding="10">
    <tr>
        <th>Order ID</th>
        <th>Customer</th>
        <th>Total</th>
    </tr>

    <?php foreach ($orders as $order): ?>
        <tr>
            <td><?= $order["id"] ?></td>
            <td><?= htmlspecialchars($order["customer"]) ?></td>
            <td><?= number_format($order["total"]) ?> KRW</td>
        </tr>
    <?php endforeach; ?>
</table>

<h3>Total Orders: <?= count($orders) ?></h3>
<h3>Total Amount: <?= number_format($totalAmount) ?> KRW</h3>

</body>
</html>