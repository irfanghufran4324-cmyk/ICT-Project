<?php
require_once "../includes/db.php";
require_once "../includes/functions.php";
requireAdmin();

$products = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()["total"];
$orders = $conn->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc()["total"];
$users = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role = 'customer'")->fetch_assoc()["total"];
$messages = $conn->query("SELECT COUNT(*) AS total FROM messages")->fetch_assoc()["total"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATHLÉRA Admin Dashboard</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<main class="page-section">
    <h1>ATHLÉRA Admin Dashboard</h1>
    <p>Welcome, <?= clean($_SESSION["user_name"]) ?>.</p>

    <h2>Website Overview</h2>
    <p>Total Products: <?= (int)$products ?></p>
    <p>Total Orders: <?= (int)$orders ?></p>
    <p>Registered Customers: <?= (int)$users ?></p>
    <p>Contact Messages: <?= (int)$messages ?></p>

    <h2>Manage Website</h2>
    <p><a href="products.php">Manage Products</a></p>
    <p><a href="orders.php">Manage Orders</a></p>
    <p><a href="messages.php">View Messages</a></p>
    <p><a href="posts.php">Manage Blog Posts</a></p>
    <p><a href="../logout.php">Logout</a></p>
</main>
</body>
</html>