
<?php
session_start();
require_once 'includes/db.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ATHLÉRA | Beyond The Game</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include 'includes/header.php'; ?>

    <main>

        <!-- Hero Section -->
        <section class="hero">

            <div class="hero-content">

                <p class="hero-tag">
                    THE ART OF SPORT
                </p>

                <h1>
                    BEYOND<br>
                    THE GAME.
                </h1>

                <p class="hero-description">
                    Where passion meets performance.
                    Explore premium sportswear and equipment
                    made for those who live the game.
                </p>

                <a href="#categories" class="hero-button">
                    EXPLORE COLLECTION →
                </a>

            </div>

            <div class="hero-side-text">
                EST. FOR THE GAME — 2026
            </div>

        </section>


        <!-- Sports Categories -->
        <section class="categories" id="categories">

            <div class="section-heading">

                <p>FIND YOUR DISCIPLINE</p>

                <h2>
                    THREE SPORTS.<br>
                    ONE STANDARD.
                </h2>

            </div>

            <div class="category-container">

                <a href="football.php" class="category-card football-card">

                    <img src="images/football.webp" alt="Football">

                    <span>01 / THE BEAUTIFUL GAME</span>

                    <h3>FOOTBALL</h3>

                    <p>Explore collection →</p>

                </a>


                <a href="cricket.php" class="category-card cricket-card">

                    <img src="images/cricket.jpeg" alt="Cricket">

                    <span>02 / BUILT ON TRADITION</span>

                    <h3>CRICKET</h3>

                    <p>Explore collection →</p>

                </a>


                <a href="f1.php" class="category-card f1-card">

                    <img src="images/f1.jpeg" alt="Formula 1">

                    <span>03 / ENGINEERED TO WIN</span>

                    <h3>FORMULA 1</h3>

                    <p>Explore collection →</p>

                </a>

            </div>

        </section>


        <!-- Product Search -->
        <section class="product-search">

            <div class="search-heading">

                <p>DISCOVER YOUR NEXT FAVOURITE</p>

                <h2>FIND YOUR GEAR.</h2>

            </div>

            <div class="search-box">

                <input
                    type="text"
                    id="product-search-input"
                    placeholder="Search jerseys, boots, cricket gear, F1..."
                >

                <button type="button" onclick="searchProducts()">
                    SEARCH
                </button>

            </div>

            <p id="search-message">
                Explore all 20 products across our collections.
            </p>

        </section>


        <!-- Featured Products -->
        <section class="products" id="products">

            <div class="section-heading">

                <p>THE SELECT EDITION</p>

                <h2>FEATURED PRODUCTS.</h2>

            </div>

            <div class="product-container" id="featured-products">

                <!-- Products added through JavaScript -->

            </div>

        </section>

    </main>


    <?php include 'includes/footer.php'; ?>


    <script src="script.js"></script>
    <script src="features/enhancements.js"></script>

</body>
</html>
