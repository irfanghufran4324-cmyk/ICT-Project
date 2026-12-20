
<?php
require_once "includes/db.php";
require_once "includes/functions.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === "" || $email === "" || $password === "") {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email address.";
    } elseif (strlen($password) < 8) {
        $error = "Password must contain at least 8 characters.";
    } else {

        $check = $conn->prepare(
            "SELECT user_id FROM users WHERE email = ?"
        );
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $error = "This email is already registered.";
        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $role = "customer";

            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, password, phone, role)
                 VALUES (?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sssss",
                $name,
                $email,
                $hashedPassword,
                $phone,
                $role
            );

            if ($stmt->execute()) {
                redirect("login.php?registered=1");
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | ATHLÉRA</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php include "includes/header.php"; ?>

    <main>
        <section class="account-section">

            <h1>Create Your ATHLÉRA Account</h1>

            <?php if ($error): ?>
                <p><?php echo clean($error); ?></p>
            <?php endif; ?>

            <form method="POST">

                <input type="text" name="name"
                       placeholder="Full Name" required>

                <input type="email" name="email"
                       placeholder="Email Address" required>

                <input type="text" name="phone"
                       placeholder="Phone Number">

                <input type="password" name="password"
                       placeholder="Password (minimum 8 characters)"
                       required minlength="8">

                <button type="submit">REGISTER</button>

            </form>

            <p>Already have an account?
                <a href="login.php">Login here</a>
            </p>

        </section>
    </main>

    <?php include "includes/footer.php"; ?>

</body>
</html>
