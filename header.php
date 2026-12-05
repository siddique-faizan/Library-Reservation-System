<?php
$page_title = $page_title ?? "Library Reservation System";
$message = get_message();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($page_title) ?> | Library Reservation System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <!-- If username exists go to index, else: go to login page -->
        <a class="brand" href="<?= isset($_SESSION["username"]) ? "index.php" : "login.php" ?>">
            <span class="brand-mark">L</span>
            <span>Library Reservation System</span>
        </a>

        <?php if (isset($_SESSION["username"])): ?>
            <!-- Navigation Section -->
            <nav class="main-nav">
                <a href="index.php">Search books</a>
                <a href="my_reservations.php">My reservations</a>
                <span class="nav-user">Hello, <?= h($_SESSION["first_name"] ?? $_SESSION["username"]) ?></span>
                <a class="nav-logout" href="logout.php">Log out</a>
            </nav>
        <?php endif; ?>
    </div>
</header>

<main class="container">
    <?php if ($message !== ""): ?>
        <div class="message"><?= h($message) ?></div>
    <?php endif; ?>
