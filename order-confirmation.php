
<?php
require_once "includes/db.php";
require_once "includes/functions.php";

requireLogin();

$orderId = $_SESSION['last_order_id'] ?? null;

if (!$orderId) {
    redirect("index.php");
}

$userId = (int)$_SESSION['user_id'];

// Fetch order details
$stmt = $conn->prepare(
    "SELECT order_id, order_date, total_amount, address, status
     FROM orders
     WHERE order_id = ? AND user_id = ?"
);

$stmt->bind_param("ii", $orderId, $userId);
$stmt->execute();

$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    unset($_SESSION['last_order_id']);
    redirect("index.php");
}

// Fetch ordered products
$stmt = $conn->prepare(
    "SELECT p.name, p.image, oi.quantity, oi.price
     FROM order_items oi
     JOIN products p ON oi.product_id = p.product_id
     WHERE oi.order_id = ?"
);

$stmt->bind_param("i", $orderId);
$stmt->execute();

$items = $stmt->get_result();

include "includes/header.php";
?>

<section class="confirmation-page">

    <div class="confirmation-card">

        <div class="success-icon">✓</div>

        <p class="confirmation-tag">
            ATHLÉRA — BEYOND THE GAME
        </p>

        <h1>ORDER CONFIRMED!</h1>

        <p class="confirmation-message">
            Thank you for shopping with ATHLÉRA.
            Your order has been successfully placed.
        </p>

        <div class="confirmation-order-number">
            <span>ORDER NUMBER</span>
            <strong>#<?php echo (int)$order['order_id']; ?></strong>
        </div>

        <div class="confirmation-details">

            <h2>ORDER DETAILS</h2>

            <div class="confirmation-detail-row">
                <span>Order Date</span>
                <strong>
                    <?php echo date("d M Y", strtotime($order['order_date'])); ?>
                </strong>
            </div>

            <div class="confirmation-detail-row">
                <span>Order Status</span>
                <strong><?php echo clean($order['status']); ?></strong>
            </div>

            <div class="confirmation-detail-row">
                <span>Total Amount</span>
                <strong>
                    PKR <?php echo number_format($order['total_amount']); ?>
                </strong>
            </div>

            <div class="confirmation-address">
                <span>DELIVERY ADDRESS</span>
                <p><?php echo nl2br(clean($order['address'])); ?></p>
            </div>

        </div>

        <div class="confirmation-products">

            <h2>ITEMS ORDERED</h2>

            <?php while ($item = $items->fetch_assoc()): ?>

                <div class="confirmation-product">

                    <div class="confirmation-product-image">
                        <img
                            src="<?php echo htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8'); ?>"
                            alt="<?php echo clean($item['name']); ?>"
                        >
                    </div>

                    <div class="confirmation-product-info">
                        <h3><?php echo clean($item['name']); ?></h3>

                        <p>Quantity: <?php echo (int)$item['quantity']; ?></p>

                        <strong>
                            PKR <?php echo number_format(
                                $item['price'] * $item['quantity']
                            ); ?>
                        </strong>
                    </div>

                </div>

            <?php endwhile; ?>

        </div>

        <p class="confirmation-thanks">
            WE APPRECIATE YOUR SUPPORT.
        </p>

        <a href="index.php" class="confirmation-button">
            CONTINUE SHOPPING
        </a>

    </div>

</section>

<?php
unset($_SESSION['last_order_id']);
include "includes/footer.php";
?>
