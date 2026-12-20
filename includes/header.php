
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$cartCount = array_sum($_SESSION['cart'] ?? []);
?>

<link rel="stylesheet" href="style.css">

<header class="site-header">
    <nav class="navbar">

        <a href="index.php" class="logo">
            ATHLÉRA<span>.</span>
        </a>

        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="football.php">Football</a></li>
            <li><a href="cricket.php">Cricket</a></li>
            <li><a href="f1.php">Formula 1</a></li>

            <li class="nav-dropdown">
                <button class="dropdown-toggle" type="button" aria-expanded="false">
                    More <span class="dropdown-arrow">▾</span>
                </button>

                <ul class="dropdown-menu">
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="blog.php">Blog</a></li>
                    <li><a href="contact.php">Contact</a></li>
                    <li><a href="events.html">Events</a></li>
                    <li><a href="faq.html">FAQ</a></li>
                    <li><a href="account-dashboard.html">My Dashboard</a></li>
                    <li><a href="features/wishlist.html">My Wishlist</a></li>
                </ul>
            </li>
        </ul>

        <div class="nav-right">
            <a href="login.php" class="account-link">Account</a>

            <a href="cart.php" class="cart-link">
                Cart <span id="cart-count"><?php echo $cartCount; ?></span>
            </a>
        </div>

    </nav>
</header>
