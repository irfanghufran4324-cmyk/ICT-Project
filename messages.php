<?php
require_once "../includes/db.php";
require_once "../includes/functions.php";
requireAdmin();

$messages = $conn->query("SELECT * FROM messages ORDER BY sent_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Messages - ATHLÉRA</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<main class="page-section">
    <h1>Contact Messages</h1>
    <p><a href="dashboard.php">Back to Dashboard</a></p>

    <?php if ($messages && $messages->num_rows > 0): ?>
        <?php while ($message = $messages->fetch_assoc()): ?>
            <div class="product-card">
                <h2><?= clean($message["subject"]) ?></h2>
                <p>Name: <?= clean($message["name"]) ?></p>
                <p>Email: <?= clean($message["email"]) ?></p>
                <p>Phone: <?= clean($message["phone"] ?? "") ?></p>
                <p>Message: <?= nl2br(clean($message["message"])) ?></p>
                <small>Received: <?= clean($message["sent_at"]) ?></small>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No messages have been received yet.</p>
    <?php endif; ?>
</main>
</body>
</html>