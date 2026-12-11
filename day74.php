
<?php
session_start();

if (!isset($_SESSION["day74_orders"])) {
    $_SESSION["day74_orders"] = [
        ["id" => 101, "customer" => "Ali", "total" => 150000],
        ["id" => 102, "customer" => "Sara", "total" => 230000],
        ["id" => 103, "customer" => "Jasur", "total" => 85000],
        ["id" => 104, "customer" => "Madina", "total" => 320000]
    ];
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    if ($id !== false && $id !== null) {
        foreach ($_SESSION["day74_orders"] as $index => $order) {
            if ($order["id"] === $id) {
                unset($_SESSION["day74_orders"][$index]);
                break;
            }
        }

        $_SESSION["day74_orders"] = array_values(
            $_SESSION["day74_orders"]
        );
    }

    header("Location: day74.php");
    exit;
}

$orders = $_SESSION["day74_orders"];
$totalAmount = array_sum(array_column($orders, "total"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Delete System</title>
</head>
<body>

<h2>Order Management System</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Order ID</th>
        <th>Customer</th>
        <th>Total</th>
        <th>Action</th>
    </tr>

    <?php foreach ($orders as $order): ?>
        <tr>
            <td><?= (int)$order["id"] ?></td>
            <td><?= htmlspecialchars($order["customer"]) ?></td>
            <td><?= number_format($order["total"]) ?> KRW</td>
            <td>
                <form method="POST"
                      onsubmit="return confirm('Delete this order?');">

                    <input type="hidden" name="id"
                           value="<?= (int)$order["id"] ?>">

                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<h3>Total Orders: <?= count($orders) ?></h3>
<h3>Total Amount: <?= number_format($totalAmount) ?> KRW</h3>

</body>
</html>