
<?php
require_once "includes/db.php";
require_once "includes/functions.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare(
        "SELECT user_id, name, email, password, role
         FROM users WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {

        $storedPassword = $user['password'];

        // Support existing plain-text sample accounts
        // and newly registered hashed passwords.
        $validPassword = password_verify($password, $storedPassword);

        if (!$validPassword && $password === $storedPassword) {
            $validPassword = true;

            $newHash = password_hash($password, PASSWORD_DEFAULT);

            $update = $conn->prepare(
                "UPDATE users SET password = ? WHERE user_id = ?"
            );

            $update->bind_param("si", $newHash, $user['user_id']);
            $update->execute();
        }

        if ($validPassword) {

            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                redirect("admin/dashboard.php");
            } else {
                redirect("index.php");
            }

        } else {
            $error = "Incorrect email or password.";
        }

    } else {
        $error = "Incorrect email or password.";
    }
}
?>

<?php include "includes/header.php"; ?>

<section class="account-section">
    <h1>WELCOME BACK</h1>

    <?php if (isset($_GET['registered'])): ?>
        <p>Registration successful! Please log in.</p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p><?php echo clean($error); ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="email" name="email"
               placeholder="Email Address" required>

        <input type="password" name="password"
               placeholder="Password" required>

        <button type="submit">LOGIN</button>
    </form>

    <p>New to ATHLÉRA?
        <a href="register.php">Create an account</a>
    </p>
</section>

<?php include "includes/footer.php"; ?>
