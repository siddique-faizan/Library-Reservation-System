<?php
require_once "config.php";
require_once "functions.php";

// Only logged-in users can cancel reservations
require_login();

// Only accept form submissions using POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("my_reservations.php");
}

$isbn = trim($_POST["isbn"] ?? "");

if ($isbn === "") {
    set_message("Please select a reservation to cancel.");
    redirect("my_reservations.php");
}

// Delete only the reservation belonging to the logged-in user
$sql = "DELETE FROM reservations WHERE isbn = ? AND username = ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$isbn, $_SESSION["username"]]);

if ($stmt->rowCount() > 0) {
    set_message("Reservation cancelled successfully.");
} else {
    set_message("That reservation could not be found.");
}

redirect("my_reservations.php");
