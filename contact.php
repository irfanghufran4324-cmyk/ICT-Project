<?php
require_once "includes/db.php";
require_once "includes/functions.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if ($name === "" || $email === "" || $subject === "" || $message === "") {
        $error = "Please complete all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO messages (name, email, phone, subject, message)
             VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);

        if ($stmt->execute()) {
            $success = "Your message has been sent successfully.";
        } else {
            $error = "Something went wrong. Please try again.";
        }

        $stmt->close();
    }
}

include "includes/header.php";
?>

<section class="page-section">
    <h1>Contact Us</h1>
    <p>Have a question? Send a message to the ATHLÉRA team.</p>

    <?php if ($success): ?>
        <p><?= clean($success) ?></p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p><?= clean($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="contact.php">
        <label>Your Name *</label>
        <input type="text" name="name" required>

        <label>Email Address *</label>
        <input type="email" name="email" required>

        <label>Phone Number</label>
        <input type="text" name="phone">

        <label>Subject *</label>
        <input type="text" name="subject" required>

        <label>Your Message *</label>
        <textarea name="message" rows="6" required></textarea>

        <button type="submit">Send Message</button>
    </form>
</section>

<?php include "includes/footer.php"; ?>