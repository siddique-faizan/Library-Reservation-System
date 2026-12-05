<?php
require_once "config.php";
require_once "functions.php";

// If the user is already logged in - go to the homepage
if (isset($_SESSION["username"])) {
    redirect("index.php");
}

$error = "";
$username = "";

// Check whether the login form was submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {
        $error = "Please enter your username and password.";
    } else {
        // Find the account with this username
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Check the entered password
        if ($user && password_verify($password, $user["password_hash"])) {
            $_SESSION["username"] = $user["username"];
            $_SESSION["first_name"] = $user["first_name"];
            redirect("index.php");
        } else {
            $error = "Incorrect username or password.";
        }
    }
}

$page_title = "Login";
require "header.php";
?>

<section class="form-card">
    <h1>Welcome back</h1>
    <p class="intro-text">Log in to search for books and manage your reservations.</p>

    <?php if ($error !== ""): ?>
        <p class="error-message"><?= h($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?= h($username) ?>" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Log in</button>
    </form>

    <p class="form-link">Don't have an account? <a href="register.php">Register here</a>.</p>
</section>

<?php require "footer.php"; ?>
