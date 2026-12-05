
<?php
$products = [
    ["name" => "Laptop", "price" => 1200000, "stock" => 5],
    ["name" => "Mouse", "price" => 30000, "stock" => 12],
    ["name" => "Keyboard", "price" => 80000, "stock" => 8],
    ["name" => "Monitor", "price" => 250000, "stock" => 3]
];

$totalStock = 0;
$totalValue = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Inventory</title>
</head>
<body>

<h2>Product Inventory System</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Total Value</th>
    </tr>

    <?php foreach ($products as $product): ?>
        <?php
        $value = $product["price"] * $product["stock"];
        $totalStock += $product["stock"];
        $totalValue += $value;
        ?>
        <tr>
            <td><?= htmlspecialchars($product["name"]) ?></td>
            <td><?= number_format($product["price"]) ?></td>
            <td><?= $product["stock"] ?></td>
            <td><?= number_format($value) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<h3>Total Stock: <?= $totalStock ?></h3>
<h3>Total Inventory Value:
    <?= number_format($totalValue) ?> KRW
</h3>

</body>
</html>

