<?php

// Display text safely on the website
function h($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, "UTF-8");
}

// Redirect the user to another page
function redirect($page) {
    header("Location: {$page}");
    exit;
}

// Check whether the user is logged in
function require_login() {
    if (!isset($_SESSION["username"])) {
        redirect("login.php");
    }
}

// Store a message to display on the next page
function set_message($message) {
    $_SESSION["message"] = $message;
}

// Get the message and remove it from the session
function get_message() {
    if (isset($_SESSION["message"])) {
        $message = $_SESSION["message"];
        unset($_SESSION["message"]);
        return $message;
    }

    return "";
}
?>