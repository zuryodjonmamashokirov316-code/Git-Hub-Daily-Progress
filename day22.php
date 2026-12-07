
<?php
$products = [
    ["name" => "Laptop", "price" => 1200000, "stock" => 5],
    ["name" => "Mouse", "price" => 30000, "stock" => 12],
    ["name" => "Keyboard", "price" => 80000, "stock" => 2],
    ["name" => "Monitor", "price" => 250000, "stock" => 3],
    ["name" => "Headphones", "price" => 100000, "stock" => 0]
];

$lowStock = 0;
$outOfStock = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Low Stock Alert System</title>
</head>
<body>

<h2>Product Stock Alert System</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Status</th>
    </tr>

    <?php foreach ($products as $product): ?>
        <?php
        if ($product["stock"] == 0) {
            $status = "Out of Stock";
            $outOfStock++;
        } elseif ($product["stock"] <= 3) {
            $status = "Low Stock";
            $lowStock++;
        } else {
            $status = "Available";
        }
        ?>
        <tr>
            <td><?= htmlspecialchars($product["name"]) ?></td>
            <td><?= number_format($product["price"]) ?> KRW</td>
            <td><?= $product["stock"] ?></td>
            <td><?= $status ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<h3>Stock Summary</h3>
<p>Total Products: <?= count($products) ?></p>
<p>Low Stock Products: <?= $lowStock ?></p>
<p>Out of Stock Products: <?= $outOfStock ?></p>

</body>
</html>
