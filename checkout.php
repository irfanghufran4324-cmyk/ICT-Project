
<?php
require_once "includes/db.php";
require_once "includes/functions.php";

requireLogin();

$error = "";
$transactionStarted = false;

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// GET CUSTOMER DETAILS
$userId = (int)$_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT name, email, phone, address
     FROM users
     WHERE user_id = ?"
);

$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    die("User account could not be found.");
}

// HANDLE ORDER SUBMISSION
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $address = trim($_POST['address'] ?? '');
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {

        $error = "Invalid form submission. Please try again.";

    } elseif (empty($_SESSION['cart'])) {

        $error = "Your cart is empty.";

    } elseif ($address === '' || strlen($address) > 1000) {

        $error = "Please enter a valid delivery address.";

    } else {

        try {

            $conn->begin_transaction();
            $transactionStarted = true;

            $total = 0;
            $items = [];

            foreach ($_SESSION['cart'] as $id => $quantity) {

                $id = (int)$id;
                $quantity = (int)$quantity;

                if ($id < 1 || $quantity < 1) {
                    throw new Exception("Invalid cart item.");
                }

                $stmt = $conn->prepare(
                    "SELECT name, price, stock
                     FROM products
                     WHERE product_id = ?
                     FOR UPDATE"
                );

                $stmt->bind_param("i", $id);
                $stmt->execute();

                $product = $stmt->get_result()->fetch_assoc();

                if (!$product || $product['stock'] < $quantity) {
                    throw new Exception(
                        "A product is unavailable or has insufficient stock."
                    );
                }

                $total += $product['price'] * $quantity;

                $items[] = [
                    'id' => $id,
                    'quantity' => $quantity,
                    'price' => $product['price']
                ];
            }

            // CREATE ORDER
            $status = "Pending";

            $stmt = $conn->prepare(
                "INSERT INTO orders
                 (user_id, order_date, total_amount, address, status)
                 VALUES (?, NOW(), ?, ?, ?)"
            );

            $stmt->bind_param(
                "idss",
                $userId,
                $total,
                $address,
                $status
            );

            $stmt->execute();

            $orderId = $conn->insert_id;

            // SAVE ORDER ITEMS AND UPDATE STOCK
            foreach ($items as $item) {

                $stmt = $conn->prepare(
                    "INSERT INTO order_items
                     (order_id, product_id, quantity, price)
                     VALUES (?, ?, ?, ?)"
                );

                $stmt->bind_param(
                    "iiid",
                    $orderId,
                    $item['id'],
                    $item['quantity'],
                    $item['price']
                );

                $stmt->execute();

                $stmt = $conn->prepare(
                    "UPDATE products
                     SET stock = stock - ?
                     WHERE product_id = ? AND stock >= ?"
                );

                $stmt->bind_param(
                    "iii",
                    $item['quantity'],
                    $item['id'],
                    $item['quantity']
                );

                $stmt->execute();

                if ($stmt->affected_rows !== 1) {
                    throw new Exception("Stock update failed.");
                }
            }

            // COMPLETE TRANSACTION
            $conn->commit();
            $transactionStarted = false;

            $_SESSION['last_order_id'] = $orderId;
            $_SESSION['cart'] = [];

            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            redirect("order-confirmation.php");

        } catch (Throwable $e) {

            if ($transactionStarted) {
                $conn->rollback();
            }

            error_log($e->getMessage());

            $error = "Your order could not be completed. Please check your cart and try again.";
        }
    }
}

// GET CART PRODUCTS
$cartProducts = [];
$displayTotal = 0;

if (!empty($_SESSION['cart'])) {

    foreach ($_SESSION['cart'] as $id => $quantity) {

        $id = (int)$id;
        $quantity = (int)$quantity;

        $stmt = $conn->prepare(
            "SELECT product_id, name, price, image
             FROM products
             WHERE product_id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $product = $stmt->get_result()->fetch_assoc();

        if ($product && $quantity > 0) {

            $product['quantity'] = $quantity;
            $product['subtotal'] = $product['price'] * $quantity;

            $displayTotal += $product['subtotal'];

            $cartProducts[] = $product;
        }
    }
}

include "includes/header.php";
?>

<section class="checkout-page">

    <div class="checkout-heading">

        <p class="checkout-tag">ATHLÉRA — BEYOND THE GAME</p>

        <h1>CHECKOUT</h1>

        <p>Complete your details to place your order.</p>

    </div>

    <?php if ($error): ?>

        <div class="checkout-error">
            <?php echo clean($error); ?>
        </div>

    <?php endif; ?>

    <?php if (empty($cartProducts)): ?>

        <div class="checkout-empty">

            <h2>Your cart is empty</h2>

            <p>Add products before proceeding to checkout.</p>

            <a href="cart.php">BACK TO CART</a>

        </div>

    <?php else: ?>

        <div class="checkout-layout">

            <!-- DELIVERY DETAILS -->

            <div class="checkout-form-panel">

                <h2>DELIVERY DETAILS</h2>

                <div class="checkout-customer">

                    <div>
                        <span>NAME</span>
                        <p><?php echo clean($user['name']); ?></p>
                    </div>

                    <div>
                        <span>EMAIL</span>
                        <p><?php echo clean($user['email']); ?></p>
                    </div>

                    <div>
                        <span>PHONE</span>
                        <p><?php echo clean($user['phone'] ?? 'Not provided'); ?></p>
                    </div>

                </div>

                <form method="POST" class="checkout-form">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?php echo clean($_SESSION['csrf_token']); ?>"
                    >

                    <label for="address">DELIVERY ADDRESS</label>

                    <textarea
                        id="address"
                        name="address"
                        placeholder="Enter your complete delivery address"
                        maxlength="1000"
                        required
                    ><?php echo clean($_POST['address'] ?? $user['address'] ?? ''); ?></textarea>

                    <button type="submit">
                        PLACE ORDER
                    </button>

                    <a href="cart.php" class="back-to-cart">
                        BACK TO CART
                    </a>

                </form>

            </div>

            <!-- ORDER SUMMARY -->

            <div class="checkout-summary">

                <h2>YOUR ORDER</h2>

                <?php foreach ($cartProducts as $product): ?>

                    <div class="checkout-product">

                        <div class="checkout-product-image">

                            <img
                                src="<?php echo htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8'); ?>"
                                alt="<?php echo clean($product['name']); ?>"
                            >

                        </div>

                        <div class="checkout-product-info">

                            <h3>
                                <?php echo clean($product['name']); ?>
                            </h3>

                            <p>
                                Quantity: <?php echo (int)$product['quantity']; ?>
                            </p>

                            <strong>
                                PKR <?php echo number_format($product['subtotal']); ?>
                            </strong>

                        </div>

                    </div>

                <?php endforeach; ?>

                <div class="checkout-total">

                    <span>TOTAL</span>

                    <strong>
                        PKR <?php echo number_format($displayTotal); ?>
                    </strong>

                </div>

                <p class="checkout-payment-note">
                    Payment details will be handled separately.
                </p>

            </div>

        </div>

    <?php endif; ?>

</section>

<?php include "includes/footer.php"; ?>
