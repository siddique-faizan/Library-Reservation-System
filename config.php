<?php

// Database details
$host = "localhost";
$dbname = "library_reservation";
$username = "root";
$password = "";

// Connect to the database
try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    // Display database errors when something goes wrong
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database. Check that MySQL is running and that config.php has the correct details.");
}

// Start the session
session_start();
?>