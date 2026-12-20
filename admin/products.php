
<?php
require_once "../includes/db.php";
require_once "../includes/functions.php";

requireAdmin();

$error = "";
$editProduct = null;

// ADD, UPDATE OR DELETE PRODUCTS
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $action = $_POST["action"] ?? "";

    // DELETE PRODUCT
    if ($action === "delete") {

        $id = (int)($_POST["product_id"] ?? 0);

        $stmt = $conn->prepare(
            "DELETE FROM products WHERE product_id = ?"
        );

        $stmt->bind_param("i", $id);

        if (!$stmt->execute()) {
            $error = "This product cannot be deleted because it may be included in an existing order.";
        }

        $stmt->close();
    }

    // ADD OR UPDATE PRODUCT
    if ($action === "save") {

        $id = (int)($_POST["product_id"] ?? 0);
        $name = trim($_POST["name"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $price = (float)($_POST["price"] ?? 0);
        $stock = (int)($_POST["stock"] ?? 0);
        $image = trim($_POST["image"] ?? "");
        $category_id = (int)($_POST["category_id"] ?? 0);
        $featured = isset($_POST["featured"]) ? 1 : 0;

        if (
            $name === "" ||
            $price <= 0 ||
            $stock < 0 ||
            $category_id <= 0
        ) {

            $error = "Please enter valid product details.";

        } else {

            if ($id > 0) {

                // UPDATE EXISTING PRODUCT
                $stmt = $conn->prepare(
                    "UPDATE products
                     SET name = ?,
                         description = ?,
                         price = ?,
                         stock = ?,
                         image = ?,
                         category_id = ?,
                         featured = ?
                     WHERE product_id = ?"
                );

                $stmt->bind_param(
                    "ssdisiii",
                    $name,
                    $description,
                    $price,
                    $stock,
                    $image,
                    $category_id,
                    $featured,
                    $id
                );

            } else {

                // INSERT NEW PRODUCT
                $stmt = $conn->prepare(
                    "INSERT INTO products
                    (name, description, price, stock, image, category_id, featured)
                    VALUES (?, ?, ?, ?, ?, ?, ?)"
                );

                $stmt->bind_param(
                    "ssdisii",
                    $name,
                    $description,
                    $price,
                    $stock,
                    $image,
                    $category_id,
                    $featured
                );
            }

            if (!$stmt->execute()) {
                $error = "Could not save the product. Please try again.";
            }

            $stmt->close();
        }
    }
}

// FETCH PRODUCT FOR EDITING
if (isset($_GET["edit"])) {

    $id = (int)$_GET["edit"];

    $stmt = $conn->prepare(
        "SELECT * FROM products WHERE product_id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editProduct = $stmt->get_result()->fetch_assoc();

    $stmt->close();
}

// FETCH CATEGORIES
$categories = $conn->query(
    "SELECT * FROM categories ORDER BY name"
);

// FETCH ALL PRODUCTS
$products = $conn->query(
    "SELECT products.*,
            categories.name AS category_name
     FROM products
     JOIN categories
     ON products.category_id = categories.category_id
     ORDER BY products.product_id DESC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage Products - ATHLÉRA</title>

    <link rel="stylesheet" href="../style.css">
</head>

<body>

<main class="page-section">

    <h1>Manage Products</h1>

    <p>
        <a href="dashboard.php">Back to Dashboard</a>
    </p>

    <?php if ($error): ?>
        <p><?php echo clean($error); ?></p>
    <?php endif; ?>


    <!-- ADD / EDIT PRODUCT FORM -->

    <h2>
        <?php echo $editProduct ? "Edit Product" : "Add New Product"; ?>
    </h2>

    <form method="POST">

        <input type="hidden"
               name="action"
               value="save">

        <input type="hidden"
               name="product_id"
               value="<?php echo (int)($editProduct["product_id"] ?? 0); ?>">

        <label>Product Name</label>

        <input type="text"
               name="name"
               required
               value="<?php echo clean($editProduct["name"] ?? ""); ?>">

        <label>Description</label>

        <textarea name="description" required><?php
            echo clean($editProduct["description"] ?? "");
        ?></textarea>

        <label>Price (PKR)</label>

        <input type="number"
               name="price"
               min="0.01"
               step="0.01"
               required
               value="<?php echo clean($editProduct["price"] ?? ""); ?>">

        <label>Stock</label>

        <input type="number"
               name="stock"
               min="0"
               required
               value="<?php echo clean($editProduct["stock"] ?? "0"); ?>">

        <label>Image Path</label>

        <input type="text"
               name="image"
               value="<?php echo clean($editProduct["image"] ?? ""); ?>">

        <label>Category</label>

        <select name="category_id" required>

            <option value="">Select Category</option>

            <?php while ($category = $categories->fetch_assoc()): ?>

                <option
                    value="<?php echo (int)$category["category_id"]; ?>"
                    <?php
                    echo (
                        (int)($editProduct["category_id"] ?? 0)
                        === (int)$category["category_id"]
                    ) ? "selected" : "";
                    ?>
                >

                    <?php echo clean($category["name"]); ?>

                </option>

            <?php endwhile; ?>

        </select>

        <label>
            <input
                type="checkbox"
                name="featured"
                value="1"
                <?php echo !empty($editProduct["featured"]) ? "checked" : ""; ?>
            >

            Featured Product
        </label>

        <button type="submit">
            Save Product
        </button>

    </form>


    <!-- EXISTING PRODUCTS -->

    <h2>Existing Products</h2>

    <?php while ($product = $products->fetch_assoc()): ?>

        <div class="product-card">

            <h3>
                <?php echo clean($product["name"]); ?>
            </h3>

            <p>
                Category:
                <?php echo clean($product["category_name"]); ?>
            </p>

            <p>
                Price: PKR
                <?php echo number_format((float)$product["price"], 2); ?>
            </p>

            <p>
                Stock:
                <?php echo (int)$product["stock"]; ?>
            </p>

            <p>
                <a href="products.php?edit=<?php echo (int)$product["product_id"]; ?>">
                    Edit Product
                </a>
            </p>

            <form
                method="POST"
                onsubmit="return confirm('Are you sure you want to delete this product?');"
            >

                <input type="hidden"
                       name="action"
                       value="delete">

                <input type="hidden"
                       name="product_id"
                       value="<?php echo (int)$product["product_id"]; ?>">

                <button type="submit">
                    Delete Product
                </button>

            </form>

        </div>

    <?php endwhile; ?>

</main>

</body>
</html>
