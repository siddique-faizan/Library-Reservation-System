<?php
require_once "config.php";
require_once "functions.php";

// Make sure the user is logged in
require_login();

// Get the books reserved by the logged-in user
$sql = "SELECT books.*, categories.category_description, reservations.reserved_date
        FROM reservations
        JOIN books ON reservations.isbn = books.isbn
        JOIN categories ON books.category_id = categories.category_id
        WHERE reservations.username = ?
        ORDER BY reservations.reserved_date DESC";

$stmt = $conn->prepare($sql);
$stmt->execute([$_SESSION["username"]]);
$reservations = $stmt->fetchAll();

$page_title = "My reservations";
require "header.php";
?>

<!-- Display the page heading and introduction -->
<section class="page-heading">
    <h1>My reservations</h1>
    <p>Here are the books you have currently reserved.</p>
</section>

<!-- Check whether the user has any reservations -->
<?php if (count($reservations) > 0): ?>

    <!-- Display each reserved book -->
    <div class="book-list">
        <?php foreach ($reservations as $book): ?>

            <!-- Container displaying the details of one reserved book -->
            <article class="book-card">
                <div class="book-details">

                    <!-- Display the book category, title and author -->
                    <span class="category-label"><?= h($book["category_description"]) ?></span>
                    <h3><?= h($book["book_title"]) ?></h3>
                    <p class="book-author">by <?= h($book["author"]) ?></p>

                    <!-- Display additional book information and reservation date -->
                    <div class="book-meta">
                        <span>ISBN: <?= h($book["isbn"]) ?></span>
                        <span>Edition: <?= h($book["edition"]) ?></span>
                        <span>Year: <?= h($book["publication_year"]) ?></span>
                        <span>Reserved: <?= h($book["reserved_date"]) ?></span>
                    </div>
                </div>

                <!-- Display reservation status and cancellation button -->
                <div class="book-action">
                    <span class="availability reserved">Reserved by you</span>

                    <!-- Send the book's ISBN to cancel_reservation.php -->
                    <form method="POST" action="cancel_reservation.php">
                        <input type="hidden" name="isbn" value="<?= h($book["isbn"]) ?>">
                        <button class="button-secondary" type="submit">Cancel reservation</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

<!-- Display a message if the user has no reservations -->
<?php else: ?>
    <div class="empty-state">
        <h3>You have no reservations</h3>
        <p>When you reserve a book, it will appear here.</p>

        <!-- Provide a link back to the book search page -->
        <a class="text-link" href="index.php">Search for books</a>
    </div>
<?php endif; ?>

<!-- Include the shared footer -->
<?php require "footer.php"; ?>