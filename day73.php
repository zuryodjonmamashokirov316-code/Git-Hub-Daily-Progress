
<?php
session_start();

if (!isset($_SESSION["orders"])) {
    $_SESSION["orders"] = [
        ["id" => 101, "customer" => "Ali",
         "total" => 150000, "status" => "Pending"],
        ["id" => 102, "customer" => "Sara",
         "total" => 230000, "status" => "Completed"],
        ["id" => 103, "customer" => "Jasur",
         "total" => 85000, "status" => "Pending"]
    ];
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $status = $_POST["status"] ?? "";

    $allowed = ["Pending", "Completed", "Cancelled"];

    if ($id !== false && $id !== null
        && in_array($status, $allowed, true)) {

        foreach ($_SESSION["orders"] as &$order) {
            if ($order["id"] === $id) {
                $order["status"] = $status;
                break;
            }
        }
        unset($order);
    }

    header("Location: day73.php");
    exit;
}

$orders = $_SESSION["orders"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Status Update</title>
</head>
<body>

<h2>Order Status Management</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Order ID</th>
        <th>Customer</th>
        <th>Total</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php foreach ($orders as $order): ?>
        <tr>
            <td><?= (int)$order["id"] ?></td>
            <td><?= htmlspecialchars($order["customer"]) ?></td>
            <td><?= number_format($order["total"]) ?> KRW</td>
            <td><?= htmlspecialchars($order["status"]) ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="id"
                           value="<?= (int)$order["id"] ?>">

                    <select name="status">
                        <?php foreach (["Pending", "Completed", "Cancelled"] as $s): ?>
                            <option value="<?= $s ?>"
                                <?= $order["status"] === $s
                                    ? "selected" : "" ?>>
                                <?= $s ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit">Update</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
