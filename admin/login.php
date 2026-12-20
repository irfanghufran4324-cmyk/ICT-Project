<?php
require_once "../includes/db.php";
require_once "../includes/functions.php";

$error = "";

if (isset($_SESSION["user_id"]) && ($_SESSION["role"] ?? "") === "admin") {
    redirect("dashboard.php");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare(
        "SELECT user_id, name, email, password, role
         FROM users WHERE email = ? LIMIT 1"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && $user["role"] === "admin" &&
        password_verify($password, $user["password"])) {

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["user_id"];
        $_SESSION["user_name"] = $user["name"];
        $_SESSION["user_email"] = $user["email"];
        $_SESSION["role"] = $user["role"];

        redirect("dashboard.php");
    } else {
        $error = "Invalid administrator email or password.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATHLÉRA Admin Login</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <main class="page-section">
        <h1>Administrator Login</h1>

        <?php if ($error): ?>
            <p><?= clean($error) ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>
        </form>

        <p><a href="../index.php">Return to ATHLÉRA</a></p>
    </main>
</body>
</html>