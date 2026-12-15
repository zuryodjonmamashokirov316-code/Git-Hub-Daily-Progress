<?php
session_start();

$products = [
    1 => ["name" => "Laptop", "price" => 1200000],
    2 => ["name" => "Mouse", "price" => 30000],
    3 => ["name" => "Keyboard", "price" => 80000],
    4 => ["name" => "Monitor", "price" => 250000],
    5 => ["name" => "Headphones", "price" => 100000]
];

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $action = $_POST["action"] ?? "";

    if ($id !== false && $id !== null && isset($products[$id])) {

        if ($action === "add") {
            if (!isset($_SESSION["cart"][$id])) {
                $_SESSION["cart"][$id] = 0;
            }

            $_SESSION["cart"][$id]++;
        }

        if ($action === "remove") {
            unset($_SESSION["cart"][$id]);
        }
    }

    header("Location: day77.php");
    exit;
}

$search = trim($_GET["search"] ?? "");
$sort = $_GET["sort"] ?? "asc";

if (!in_array($sort, ["asc", "desc"], true)) {
    $sort = "asc";
}

$filteredProducts = [];

foreach ($products as $id => $product) {
    if ($search === "" ||
        stripos($product["name"], $search) !== false) {

        $filteredProducts[] = [
            "id" => $id,
            "name" => $product["name"],
            "price" => $product["price"]
        ];
    }
}

usort($filteredProducts, function ($a, $b) use ($sort) {
    if ($sort === "asc") {
        return $a["price"] <=> $b["price"];
    }

    return $b["price"] <=> $a["price"];
});

function calculateTotal($cart, $products) {
    $total = 0;

    foreach ($cart as $id => $quantity) {
        if (isset($products[$id])) {
            $total += $products[$id]["price"] * $quantity;
        }
    }

    return $total;
}

$total = calculateTotal($_SESSION["cart"], $products);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mini Online Shop</title>
</head>
<body>

<h1>Mini Online Shop</h1>

<h2>Search Products</h2>

<form method="GET">
    <input type="text" name="search"
           placeholder="Search product"
           value="<?= htmlspecialchars($search) ?>">

    <select name="sort">
        <option value="asc" <?= $sort === "asc" ? "selected" : "" ?>>
            Low to High
        </option>

        <option value="desc" <?= $sort === "desc" ? "selected" : "" ?>>
            High to Low
        </option>
    </select>

    <button type="submit">Search</button>
    <a href="day77.php">Reset</a>
</form>

<h2>Available Products</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Action</th>
    </tr>

    <?php foreach ($filteredProducts as $product): ?>
        <tr>
            <td><?= htmlspecialchars($product["name"]) ?></td>
            <td><?= number_format($product["price"]) ?> KRW</td>

            <td>
                <form method="POST">
                    <input type="hidden" name="id"
                           value="<?= $product["id"] ?>">

                    <input type="hidden" name="action" value="add">

                    <button type="submit">Add to Cart</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<h2>Shopping Cart</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Product</th>
        <th>Quantity</th>
        <th>Subtotal</th>
        <th>Action</th>
    </tr>

    <?php foreach ($_SESSION["cart"] as $id => $quantity): ?>
        <?php if (isset($products[$id])): ?>
            <tr>
                <td><?= htmlspecialchars($products[$id]["name"]) ?></td>
                <td><?= (int)$quantity ?></td>

                <td>
                    <?= number_format(
                        $products[$id]["price"] * $quantity
                    ) ?> KRW
                </td>

                <td>
                    <form method="POST">
                        <input type="hidden" name="id"
                               value="<?= (int)$id ?>">

                        <input type="hidden" name="action"
                               value="remove">

                        <button type="submit">Remove</button>
                    </form>
                </td>
            </tr>
        <?php endif; ?>
    <?php endforeach; ?>
</table>

<h2>Total: <?= number_format($total) ?> KRW</h2>

</body>
</html>