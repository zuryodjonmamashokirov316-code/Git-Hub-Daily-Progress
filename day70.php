
<?php
$products = [
    ["name" => "Laptop", "price" => 1200000],
    ["name" => "Mouse", "price" => 30000],
    ["name" => "Keyboard", "price" => 80000],
    ["name" => "Monitor", "price" => 250000],
    ["name" => "Headphones", "price" => 100000]
];

$search = trim($_GET["search"] ?? "");
$maxPrice = $_GET["max_price"] ?? "";

$filteredProducts = [];

foreach ($products as $product) {
    $nameMatch = stripos($product["name"], $search) !== false;

    $priceMatch = $maxPrice === "" ||
                  $product["price"] <= (float)$maxPrice;

    if ($nameMatch && $priceMatch) {
        $filteredProducts[] = $product;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Product Search</title>
</head>
<body>

<h2>Product Search & Filter</h2>

<form method="GET">
    <input type="text" name="search"
           placeholder="Product name"
           value="<?= htmlspecialchars($search) ?>">

    <input type="number" name="max_price"
           placeholder="Maximum price" min="0"
           value="<?= htmlspecialchars($maxPrice) ?>">

    <button type="submit">Search</button>
    <a href="day70.php">Reset</a>
</form>

<h3>Product List</h3>

<table border="1" cellpadding="10">
    <tr>
        <th>Product</th>
        <th>Price</th>
    </tr>

    <?php foreach ($filteredProducts as $product): ?>
    <tr>
        <td><?= htmlspecialchars($product["name"]) ?></td>
        <td><?= number_format($product["price"]) ?> KRW</td>
    </tr>
    <?php endforeach; ?>
</table>

<p>Results: <?= count($filteredProducts) ?></p>

</body>
</html>
