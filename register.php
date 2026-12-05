<?php
require_once "config.php";
require_once "functions.php";

// If the user is already logged in, go to the homepage
if (isset($_SESSION["username"])) {
    redirect("index.php");
}

$error = "";
$username = "";
$first_name = "";
$surname = "";
$address_line1 = "";
$address_line2 = "";
$city = "";
$telephone = "";
$mobile = "";

// Check whether the registration form was submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Get the details entered into the form
    $username = trim($_POST["username"] ?? "");
    $first_name = trim($_POST["first_name"] ?? "");
    $surname = trim($_POST["surname"] ?? "");
    $address_line1 = trim($_POST["address_line1"] ?? "");
    $address_line2 = trim($_POST["address_line2"] ?? "");
    $city = trim($_POST["city"] ?? "");
    $telephone = trim($_POST["telephone"] ?? "");
    $mobile = trim($_POST["mobile"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    // Check that all fields have been completed
    if (
        $username === "" ||
        $first_name === "" ||
        $surname === "" ||
        $address_line1 === "" ||
        $address_line2 === "" ||
        $city === "" ||
        $telephone === "" ||
        $mobile === "" ||
        $password === "" ||
        $confirm_password === ""
    ) {
        $error = "Please complete all fields.";

    // Check that the password is exactly six characters
    } elseif (strlen($password) !== 6) {
        $error = "Password must be exactly 6 characters.";

    // Check that the passwords match
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";

    // Check that the mobile number contains exactly 10 digits
    } elseif (!preg_match("/^[0-9]{10}$/", $mobile)) {
        $error = "Mobile number must contain exactly 10 digits.";

    } else {
        // Check whether the username is already in use
        $sql = "SELECT username FROM users WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = "This username is already taken.";
        } else {
            // Hash the password before saving it
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // Save the new user's details
            $sql = "INSERT INTO users (
                        username, password_hash, first_name, surname,
                        address_line1, address_line2, city, telephone, mobile
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                $username,
                $password_hash,
                $first_name,
                $surname,
                $address_line1,
                $address_line2,
                $city,
                $telephone,
                $mobile
            ]);

            set_message("Your account has been created. You can now log in.");
            redirect("login.php");
        }
    }
}

$page_title = "Register";
require "header.php";
?>

<section class="form-card form-card-wide">
    <h1>Create an account</h1>
    <p class="intro-text">Enter your details to register with the Library Reservation System.</p>

    <?php if ($error !== ""): ?>
        <p class="error-message"><?= h($error) ?></p>
    <?php endif; ?>

<!-- Registration form that sends the entered details to register.php using POST -->
<form method="POST" action="register.php">

    <!-- Grid layout used to organise the registration fields -->
    <div class="form-grid">

        <!-- Username field -->
        <div>
            <label for="username">Username</label>
            <input type="text" id="username" name="username" maxlength="50" value="<?= h($username) ?>" required>
        </div>

        <!-- First name field -->
        <div>
            <label for="first_name">First name</label>
            <input type="text" id="first_name" name="first_name" maxlength="60" value="<?= h($first_name) ?>" required>
        </div>

        <!-- Surname field -->
        <div>
            <label for="surname">Surname</label>
            <input type="text" id="surname" name="surname" maxlength="60" value="<?= h($surname) ?>" required>
        </div>

        <!-- First address line field -->
        <div>
            <label for="address_line1">Address line 1</label>
            <input type="text" id="address_line1" name="address_line1" maxlength="120" value="<?= h($address_line1) ?>" required>
        </div>

        <!-- Second address line field -->
        <div>
            <label for="address_line2">Address line 2</label>
            <input type="text" id="address_line2" name="address_line2" maxlength="120" value="<?= h($address_line2) ?>" required>
        </div>

        <!-- City field -->
        <div>
            <label for="city">City</label>
            <input type="text" id="city" name="city" maxlength="80" value="<?= h($city) ?>" required>
        </div>

        <!-- Telephone number field -->
        <div>
            <label for="telephone">Telephone</label>
            <input type="text" id="telephone" name="telephone" maxlength="20" value="<?= h($telephone) ?>" required>
        </div>

        <!-- Mobile number field, limited to 10 digits -->
        <div>
            <label for="mobile">Mobile (10 digits)</label>
            <input type="text" id="mobile" name="mobile" maxlength="10" value="<?= h($mobile) ?>" required>
        </div>

        <!-- Password field, requiring exactly 6 characters -->
        <div>
            <label for="password">Password (6 characters)</label>
            <input type="password" id="password" name="password" minlength="6" maxlength="6" required>
        </div>

        <!-- Password confirmation field -->
        <div>
            <label for="confirm_password">Confirm password</label>
            <input type="password" id="confirm_password" name="confirm_password" minlength="6" maxlength="6" required>
        </div>
    </div>

    <!-- Button to submit the registration form -->
    <button type="submit">Create account</button>
</form>

<!-- Link for users who already have an account to visit the login page -->
<p class="form-link">Already have an account? <a href="login.php">Log in here</a>.</p>
</section>

<?php require "footer.php"; ?>
