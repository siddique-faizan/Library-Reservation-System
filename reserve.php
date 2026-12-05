<?php
require_once "config.php";
require_once "functions.php";

// Only logged-in users can reserve books
require_login();

// Only accept form submissions using POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirect("index.php");
}

$isbn = trim($_POST["isbn"] ?? "");

if ($isbn === "") {
    set_message("Please select a book.");
    redirect("index.php");
}

// Check that the book exists
$stmt = $conn->prepare("SELECT isbn FROM books WHERE isbn = ?");
$stmt->execute([$isbn]);

if (!$stmt->fetch()) {
    set_message("Book not found.");
    redirect("index.php");
}

// Check whether another user has already reserved the book
$stmt = $conn->prepare("SELECT isbn FROM reservations WHERE isbn = ?");
$stmt->execute([$isbn]);

if ($stmt->fetch()) {
    set_message("This book has already been reserved.");
    redirect("index.php");
}

// Save the reservation and its date
$sql = "INSERT INTO reservations (isbn, username, reserved_date)
        VALUES (?, ?, CURRENT_DATE)";
$stmt = $conn->prepare($sql);
$stmt->execute([$isbn, $_SESSION["username"]]);

set_message("Book reserved successfully.");
redirect("index.php");
