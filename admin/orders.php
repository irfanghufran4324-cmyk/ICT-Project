<?php
require_once "../includes/db.php";
require_once "../includes/functions.php";
requireAdmin();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $order_id = (int)($_POST["order_id"] ?? 0);
    $status = $_POST["status"] ?? "";

    $allowedStatuses = ["Pending", "Processing", "Shipped", "Completed", "Cancelled"];

    if ($order_id > 0 && in_array($status, $allowedStatuses, true)) {
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
        $stmt->bind_param("si", $status, $order_id);
        $stmt->execute();
        $stmt->close();
    }
}

$orders = $conn->query(
    "SELECT orders.*, users.name, users.email
     FROM orders
     JOIN users ON orders.user_id = users.user_id
     ORDER BY orders.order_date DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - ATHLÉRA</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<main class="page-section">
    <h1>Manage Orders</h1>
    <p><a href="dashboard.php">Back to Dashboard</a></p>

    <?php while ($order = $orders->fetch_assoc()): ?>
        <div class="product-card">
            <h2>Order #<?= (int)$order["order_id"] ?></h2>
            <p>Customer: <?= clean($order["name"]) ?></p>
            <p>Email: <?= clean($order["email"]) ?></p>
            <p>Date: <?= clean($order["order_date"]) ?></p>
            <p>Total: PKR <?= number_format((float)$order["total_amount"], 2) ?></p>
            <p>Delivery Address: <?= nl2br(clean($order["address"])) ?></p>

            <form method="POST">
                <input type="hidden" name="order_id"
                       value="<?= (int)$order["order_id"] ?>">

                <label>Order Status</label>
                <select name="status">
                    <?php foreach (["Pending", "Processing", "Shipped", "Completed", "Cancelled"] as $status): ?>
                        <option value="<?= $status ?>"
                            <?= $order["status"] === $status ? "selected" : "" ?>>
                            <?= $status ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit">Update Status</button>
            </form>

            <h3>Items</h3>
            <?php
            $itemStmt = $conn->prepare(
                "SELECT order_items.quantity, order_items.price, products.name
                 FROM order_items
                 JOIN products ON order_items.product_id = products.product_id
                 WHERE order_items.order_id = ?"
            );
            $itemStmt->bind_param("i", $order["order_id"]);
            $itemStmt->execute();
            $items = $itemStmt->get_result();

            while ($item = $items->fetch_assoc()):
            ?>
                <p>
                    <?= clean($item["name"]) ?> —
                    Quantity: <?= (int)$item["quantity"] ?> —
                    PKR <?= number_format((float)$item["price"], 2) ?>
                </p>
            <?php endwhile; $itemStmt->close(); ?>
        </div>
    <?php endwhile; ?>
</main>
</body>
</html>