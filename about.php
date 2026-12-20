
<?php
require_once "includes/functions.php";
include "includes/header.php";

$members = [
    "Hiba",
    "Talha",
    "Afeera",
    "Dania",
    "Ghufran",
    "Mubeen"
];
?>

<section class="about-section">
    <h1>ABOUT ATHLÉRA</h1>

    <h2>BEYOND THE GAME.</h2>

    <p>
        ATHLÉRA is a sports e-commerce platform created to bring
        sports enthusiasts closer to the equipment, clothing and
        merchandise they love.
    </p>

    <p>
        Our collection includes Football, Cricket and Formula 1
        products, bringing quality, style and performance together.
    </p>

    <h2>OUR MISSION</h2>

    <p>
        Our mission is to make sports shopping simple, accessible
        and enjoyable while celebrating the passion behind every game.
    </p>

    <h2>MEET OUR TEAM</h2>

    <div class="team-grid">

        <?php foreach ($members as $index => $member): ?>

            <div class="team-card">
                <h3><?php echo clean($member); ?></h3>
                <p>Team Member <?php echo $index + 1; ?></p>
            </div>

        <?php endforeach; ?>

    </div>
</section>

<?php include "includes/footer.php"; ?>
