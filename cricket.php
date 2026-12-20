
<?php
require_once "includes/db.php";
require_once "includes/functions.php";

$category_id = 2;

$stmt = $conn->prepare(
    "SELECT * FROM products WHERE category_id = ? ORDER BY product_id ASC"
);
$stmt->bind_param("i", $category_id);
$stmt->execute();
$result = $stmt->get_result();

$cricketImages = [
    7 => ["cricket ball.jpeg"],
    8 => [
        "batting gloves.jpeg"
    ],
    9 => ["cricket pads.jpeg"],
    10 => ["cricket helmet.jpeg"],
    11 => ["manequin wearning cricket accessories.jpeg"],
    12 => [
        "cricket jeresy.jpeg",
        "manequin wearning cricket jeresy.jpeg"
    ],
    13 => ["manequin wearning full cricket outfit.jpeg"]
];

$cartCount = array_sum($_SESSION['cart'] ?? []);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATHLÉRA | Cricket</title>
    <link rel="stylesheet" href="style.css">
</head>

<body data-category="Cricket">

<?php include "includes/header.php"; ?>

<section class="category-hero cricket-hero">
</section>

<section class="category-search product-search">

    <div class="search-heading">
        <p>FIND YOUR CRICKET ESSENTIALS</p>
        <h2>SEARCH THE COLLECTION.</h2>
    </div>

    <div class="search-box category-search-box">
        <input
            type="text"
            id="productSearch"
            placeholder="Search cricket products..."
        >

        <button type="button" id="searchButton">
            SEARCH
        </button>
    </div>

    <p id="search-message" class="search-message"></p>

</section>

<section class="products-section" id="products">

    <h2>CRICKET COLLECTION</h2>

    <div class="product-grid" id="productGrid">

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($product = $result->fetch_assoc()): ?>

                <?php
                    $id = (int)$product['product_id'];
                    $images = $cricketImages[$id] ?? [];
                    $firstImage = $images[0] ?? '';
                    $imagePath = "images/cricket/" . $firstImage;
                ?>

                <div class="product-card">

                    <div class="product-image">

                        <span class="product-placeholder">
                            ATHLÉRA
                        </span>

                        <img
                            id="product-image-<?php echo $id; ?>"
                            src="<?php echo clean($imagePath); ?>"
                            alt="<?php echo clean($product['name']); ?>"
                            class="zoomable-product-image"
                            onerror="this.style.display='none'"
                        >

                        <div class="image-zoom-controls">

                            <button
                                type="button"
                                onclick="zoomProductImage(<?php echo $id; ?>, 0.2)">
                                +
                            </button>

                            <button
                                type="button"
                                onclick="zoomProductImage(<?php echo $id; ?>, -0.2)">
                                −
                            </button>

                            <button
                                type="button"
                                onclick="zoomProductImage(<?php echo $id; ?>, 0)">
                                RESET
                            </button>

                        </div>

                    </div>

                    <?php if (count($images) > 1): ?>

                        <div class="product-thumbnails">

                            <?php foreach ($images as $index => $image): ?>

                                <button
                                    type="button"
                                    onclick="changeProductImage(
                                        <?php echo $id; ?>,
                                        '<?php echo clean($image); ?>'
                                    )">

                                    <?php
                                        echo $index === 0
                                            ? "PRODUCT VIEW"
                                            : "MANNEQUIN VIEW";
                                    ?>

                                </button>

                            <?php endforeach; ?>

                        </div>

                    <?php endif; ?>

                    <div class="product-info">

                        <p class="product-category">
                            Cricket
                        </p>

                        <h3>
                            <?php echo clean($product['name']); ?>
                        </h3>

                        <p class="product-description">
                            <?php echo clean($product['description']); ?>
                        </p>

                        <p class="product-price">
                            PKR <?php echo number_format($product['price']); ?>
                        </p>

                        <div class="product-card-actions">

                            <a
                                href="features/product.html?id=<?php echo $id; ?>"
                                class="view-product-btn">
                                VIEW DETAILS
                            </a>

                            <?php if ((int)$product['stock'] > 0): ?>

                                <form method="POST" action="cart.php">

                                    <input
                                        type="hidden"
                                        name="product_id"
                                        value="<?php echo $id; ?>"
                                    >

                                    <button
                                        type="submit"
                                        name="add_to_cart">
                                        ADD TO CART +
                                    </button>

                                </form>

                            <?php else: ?>

                                <button type="button" disabled>
                                    OUT OF STOCK
                                </button>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No Cricket products are currently available.</p>

        <?php endif; ?>

    </div>

</section>

<?php include "includes/footer.php"; ?>

<script>

const zoomLevels = {};

function zoomProductImage(id, amount) {

    const image = document.getElementById("product-image-" + id);

    if (!image) return;

    if (amount === 0) {
        zoomLevels[id] = 1;
    } else {
        const current = zoomLevels[id] || 1;

        zoomLevels[id] = Math.min(
            2.5,
            Math.max(1, current + amount)
        );
    }

    image.style.transform = "scale(" + zoomLevels[id] + ")";
}

function changeProductImage(id, filename) {

    const image = document.getElementById("product-image-" + id);

    if (!image) return;

    image.src = "images/cricket/" + filename;
    image.style.display = "block";

    zoomLevels[id] = 1;
    image.style.transform = "scale(1)";
}

const searchInput = document.getElementById("productSearch");
const searchButton = document.getElementById("searchButton");
const productCards = document.querySelectorAll(".product-card");
const searchMessage = document.getElementById("search-message");

function searchCricketProducts() {

    const term = searchInput.value.trim().toLowerCase();

    let count = 0;

    productCards.forEach(card => {

        const matches = card.textContent.toLowerCase().includes(term);

        card.style.display = matches ? "" : "none";

        if (matches) count++;

    });

    if (term === "") {
        searchMessage.textContent = "";
    } else {
        searchMessage.textContent = count
            ? count + " product(s) found."
            : "No matching products. Try another search.";
    }
}

searchButton.addEventListener("click", searchCricketProducts);
searchInput.addEventListener("input", searchCricketProducts);

searchInput.addEventListener("keydown", function(event) {

    if (event.key === "Enter") {
        event.preventDefault();
        searchCricketProducts();
    }

});

const cartCount = <?php echo (int)$cartCount; ?>;

const cartCountElement = document.getElementById("cart-count");

if (cartCountElement) {
    cartCountElement.textContent = cartCount;
}

</script>

</body>
</html>
