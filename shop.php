
<?php

require_once "includes/db.php";
require_once "includes/functions.php";

$result = $conn->query(
    "SELECT * FROM products ORDER BY product_id DESC"
);

include "includes/header.php";

?>

<main class="shop-section">

    <h1>OUR COLLECTION</h1>

    <div class="product-container" id="productGrid">

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($product = $result->fetch_assoc()): ?>

                <div class="product-card">

                    <div class="product-image">

                        <img
                            src="<?php echo clean($product['image']); ?>"
                            alt="<?php echo clean($product['name']); ?>"
                        >

                    </div>

                    <div class="product-info">

                        <h3>
                            <?php echo clean($product['name']); ?>
                        </h3>

                        <p class="product-price">
                            PKR <?php echo number_format($product['price']); ?>
                        </p>

                        <p class="product-description">
                            <?php echo clean($product['description']); ?>
                        </p>

                        <p>
                            Available:
                            <?php echo (int)$product['stock']; ?>
                        </p>

                        <?php if ((int)$product['stock'] > 0): ?>

                            <form method="POST" action="cart.php">

                                <input
                                    type="hidden"
                                    name="product_id"
                                    value="<?php echo (int)$product['product_id']; ?>"
                                >

                                <button type="submit" name="add_to_cart">
                                    ADD TO CART
                                </button>

                            </form>

                        <?php else: ?>

                            <p>OUT OF STOCK</p>

                        <?php endif; ?>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No products are currently available.</p>

        <?php endif; ?>

    </div>

</main>

<?php include "includes/footer.php"; ?>
