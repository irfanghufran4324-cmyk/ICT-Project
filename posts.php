<?php
require_once "../includes/db.php";
require_once "../includes/functions.php";
requireAdmin();

$error = "";
$editPost = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "delete") {
        $id = (int)($_POST["post_id"] ?? 0);

        $stmt = $conn->prepare("DELETE FROM posts WHERE post_id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    if ($action === "save") {
        $id = (int)($_POST["post_id"] ?? 0);
        $title = trim($_POST["title"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $image = trim($_POST["image"] ?? "");

        if ($title === "" || $description === "") {
            $error = "Please enter a title and description.";
        } else {
            if ($id > 0) {
                $stmt = $conn->prepare(
                    "UPDATE posts SET title = ?, description = ?, image = ?
                     WHERE post_id = ?"
                );
                $stmt->bind_param("sssi", $title, $description, $image, $id);
            } else {
                $stmt = $conn->prepare(
                    "INSERT INTO posts (title, description, image)
                     VALUES (?, ?, ?)"
                );
                $stmt->bind_param("sss", $title, $description, $image);
            }

            if (!$stmt->execute()) {
                $error = "Could not save the blog post.";
            }

            $stmt->close();
        }
    }
}

if (isset($_GET["edit"])) {
    $id = (int)$_GET["edit"];

    $stmt = $conn->prepare("SELECT * FROM posts WHERE post_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editPost = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$posts = $conn->query("SELECT * FROM posts ORDER BY post_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Blog Posts - ATHLÉRA</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<main class="page-section">
    <h1>Manage Blog Posts</h1>
    <p><a href="dashboard.php">Back to Dashboard</a></p>

    <?php if ($error): ?>
        <p><?= clean($error) ?></p>
    <?php endif; ?>

    <h2><?= $editPost ? "Edit Post" : "Add New Post" ?></h2>

    <form method="POST">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="post_id"
               value="<?= (int)($editPost["post_id"] ?? 0) ?>">

        <label>Post Title</label>
        <input type="text" name="title" required
               value="<?= clean($editPost["title"] ?? "") ?>">

        <label>Description</label>
        <textarea name="description" rows="5" required><?= clean($editPost["description"] ?? "") ?></textarea>

        <label>Image Path</label>
        <input type="text" name="image"
               value="<?= clean($editPost["image"] ?? "") ?>">

        <button type="submit">Save Post</button>
    </form>

    <h2>Existing Posts</h2>

    <?php while ($post = $posts->fetch_assoc()): ?>
        <div class="product-card">
            <h3><?= clean($post["title"]) ?></h3>
            <p><?= clean($post["description"]) ?></p>
            <small><?= clean($post["post_date"]) ?></small>

            <p>
                <a href="posts.php?edit=<?= (int)$post["post_id"] ?>">Edit</a>
            </p>

            <form method="POST"
                  onsubmit="return confirm('Delete this post?');">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="post_id"
                       value="<?= (int)$post["post_id"] ?>">
                <button type="submit">Delete</button>
            </form>
        </div>
    <?php endwhile; ?>
</main>
</body>
</html>