<?php
require_once "includes/db.php";
require_once "includes/functions.php";

$result = $conn->query("SELECT * FROM posts ORDER BY post_date DESC");

include "includes/header.php";
?>

<section class="page-section">
    <h1>ATHLÉRA Blog & Events</h1>
    <p>Stories, updates and insights from the world of sports.</p>

    <div class="product-grid">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($post = $result->fetch_assoc()): ?>
                <article class="product-card">
                    <?php if (!empty($post['image'])): ?>
                        <img src="<?= clean($post['image']) ?>"
                             alt="<?= clean($post['title']) ?>">
                    <?php endif; ?>

                    <h2><?= clean($post['title']) ?></h2>
                    <p><?= nl2br(clean($post['description'])) ?></p>

                    <small>
                        <?= date("d M Y", strtotime($post['post_date'])) ?>
                    </small>
                </article>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No blog posts are available yet.</p>
        <?php endif; ?>
    </div>
</section>

<?php include "includes/footer.php"; ?>