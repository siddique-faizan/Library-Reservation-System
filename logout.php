<?php
require_once "config.php";
require_once "functions.php";

// Clear the user's session and log them out
session_unset();
session_destroy();

redirect("login.php");
