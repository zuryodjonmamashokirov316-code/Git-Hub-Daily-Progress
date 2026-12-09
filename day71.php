
<?php
$products = [
    ["name" => "Laptop", "price" => 1200000],
    ["name" => "Mouse", "price" => 30000],
    ["name" => "Keyboard", "price" => 80000],
    ["name" => "Monitor", "price" => 250000],
    ["name" => "Headphones", "price" => 100000]
];

function calculateDiscount($price) {
    if ($price >= 1000000) {
        return 20;
    } elseif ($price >= 100000) {
        return 10;
    } else {
        return 5;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Discount Calculator</title>
</head>
<body>

<h2>Product Discount Calculator</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Product</th>
        <th>Original Price</th>
        <th>Discount</th>
        <th>Final Price</th>
    </tr>

    <?php foreach ($products as $product): ?>
        <?php
        $discount = calculateDiscount($product["price"]);
        $finalPrice = $product["price"] * (1 - $discount / 100);
        ?>
        <tr>
            <td><?= htmlspecialchars($product["name"]) ?></td>
            <td><?= number_format($product["price"]) ?> KRW</td>
            <td><?= $discount ?>%</td>
            <td><?= number_format($finalPrice) ?> KRW</td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
