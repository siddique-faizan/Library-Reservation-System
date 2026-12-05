<?php
require_once "config.php";
require_once "functions.php";

// Make sure the user is logged in
require_login();

// Get the search details
$search = trim($_GET["search"] ?? "");
$category = trim($_GET["category"] ?? "");

// Get the page number
$page = (int)($_GET["page"] ?? 1);
if ($page < 1) {
    $page = 1;
}

// Display five books on each page
$booksPerPage = 5;

// Get all categories for the dropdown menu
$sql = "SELECT * FROM categories ORDER BY category_description";
$categories = $conn->query($sql)->fetchAll();

// Add wildcards to allow partial title and author searches
$searchTerm = "%" . $search . "%";

// Count the books that match the search
$sql = "SELECT COUNT(*)
        FROM books
        WHERE (book_title LIKE ? OR author LIKE ?)
        AND (? = '' OR category_id = ?)";

$stmt = $conn->prepare($sql);
$stmt->execute([$searchTerm, $searchTerm, $category, $category]);
$totalBooks = (int)$stmt->fetchColumn();

// Calculate the number of pages
$totalPages = (int)ceil($totalBooks / $booksPerPage);

// Make sure the requested page exists
if ($totalPages > 0 && $page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $booksPerPage;

// Get the books for the current page and check whether each is reserved
$sql = "SELECT books.*, categories.category_description,
               reservations.username AS reserved_by
        FROM books
        JOIN categories ON books.category_id = categories.category_id
        LEFT JOIN reservations ON books.isbn = reservations.isbn
        WHERE (books.book_title LIKE ? OR books.author LIKE ?)
        AND (? = '' OR books.category_id = ?)
        ORDER BY books.book_title
        LIMIT $booksPerPage OFFSET $offset";

$stmt = $conn->prepare($sql);
$stmt->execute([$searchTerm, $searchTerm, $category, $category]);
$books = $stmt->fetchAll();

$page_title = "Search books";
require "header.php";
?>

<!-- SECTION 1. PAGE HEADING -->

<section class="page-heading">
    <h1>Find your next book</h1>
    <p>Search the library collection by title, author or category.</p>
</section>


<!-- SECTION 2: BOOK SEARCH FORM -->

<section class="search-panel">

    <!-- Send user's search detail to index.php using the GET method -->
    <form method="GET" action="index.php" class="search-form">

        <!-- Group the book title and author search field together -->
        <div class="search-field">

            <!-- Label describing what the user should enter -->
            <label for="search">Book title or author</label>

            <!-- Input field that stores the user's search term -->
            <input type="text" id="search" name="search"
                   value="<?= h($search) ?>"
                   placeholder="Enter a title or author">
        </div>

        <!-- Group the category lbel and dropdown together -->
        <div class="search-field">

            <!-- Label for the category dropdown -->
            <label for="category">Category</label>

            <!-- Create a dropdown containing the available book categories -->
            <select id="category" name="category">

                <!-- Default option allowing the user to search all categories -->
                <option value="">All categories</option>

                <!-- Loop through the categories retrieved from the database -->
                <?php foreach ($categories as $cat): ?>

                    <!-- Create an option for each category and keep the selected one highlighted -->
                    <option value="<?= h($cat["category_id"]) ?>"
                        <?= $category === $cat["category_id"] ? "selected" : "" ?>>

                        <!-- Display the category description to the user -->
                        <?= h($cat["category_description"]) ?>

                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <button type="submit">Search books</button>

    </form>
</section>


<!-- SECTION 3: SEARCH RESULTS -->

<section class="results-section">

    <!-- Display the results heading and total number of matching books -->
    <div class="section-heading">
        <h2>Search results</h2>
        <span><?= $totalBooks ?> book(s) found</span>
    </div>


<!-- SECTION 4: DISPLAY BOOK RESULTS -->

    <!-- Check whether the database returned any books -->
    <?php if (count($books) > 0): ?>

        <!-- Container holding all the book results -->
        <div class="book-list">

            <!-- Loop through each book returned by the database -->
            <?php foreach ($books as $book): ?>

                <!-- Display an individual book and its information -->
                <article class="book-card">

                    <!-- Display the book's category, title, author and other details -->
                    <div class="book-details">

                        <!-- Display the book's category -->
                        <span class="category-label"><?= h($book["category_description"]) ?></span>

                        <!-- Display the book title -->
                        <h3><?= h($book["book_title"]) ?></h3>

                        <!-- Display the author's name -->
                        <p class="book-author">by <?= h($book["author"]) ?></p>

                        <!-- Group additional information about the book -->
                        <div class="book-meta">
                            <span>ISBN: <?= h($book["isbn"]) ?></span>
                            <span>Edition: <?= h($book["edition"]) ?></span>
                            <span>Year: <?= h($book["publication_year"]) ?></span>
                        </div>
                    </div>


<!-- SECTION 5: BOOK AVAILABILITY AND RESERVATION -->

                    <!-- Display the book's availability and reservation button -->
                    <div class="book-action">

                        <!-- Check whether the book has already been reserved -->
                        <?php if ($book["reserved_by"] === null): ?>

                            <!-- Display that the book is available -->
                            <span class="availability available">Available</span>

                            <!-- Send the book's ISBN to reserve.php when the form is submitted -->
                            <form method="POST" action="reserve.php">

                                <!-- Hidden input containing the ISBN of the selected book -->
                                <input type="hidden" name="isbn" value="<?= h($book["isbn"]) ?>">

                                <!-- Button allowing the user to reserve the book -->
                                <button type="submit">Reserve book</button>
                            </form>

                        <!-- If the book is already reserved, display its unavailable status -->
                        <?php else: ?>

                            <span class="availability unavailable">Already reserved</span>
                            <button type="button" disabled>Unavailable</button>

                        <?php endif; ?>
                    </div>
                </article>

            <?php endforeach; ?>

        </div>


<!-- SECTION 6: NO SEARCH RESULTS -->

    <!-- If no books were found, display an appropriate message -->
    <?php else: ?>

        <div class="empty-state">
            <h3>No books found</h3>
            <p>Try another title, author or category.</p>
        </div>

    <?php endif; ?>


<!-- SECTION 7: PAGINATION -->

    <!-- Display pagination controls if the search results span multiple pages -->
    <?php if ($totalPages > 1): ?>

        <!-- Navigation links allowing the user to move between result pages -->
        <nav class="pagination" aria-label="Search result pages">

            <!-- Generate a link for every available results page -->
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                <!-- Highlight the current page and preserve the search filters in the URL -->
                <a class="<?= $i === $page ? "current-page" : "" ?>"
                   href="?search=<?= urlencode($search) ?>&category=<?= urlencode($category) ?>&page=<?= $i ?>">

                    <!-- Display the page number -->
                    <?= $i ?>

                </a>
            <?php endfor; ?>

        </nav>

        <!-- Display the current page number and total number of pages -->
        <p class="page-count">Page <?= $page ?> of <?= $totalPages ?></p>

    <?php endif; ?>

</section>


<!-- SECTION 8: PAGE FOOTER -->

<!-- Include the shared footer at the bottom of the page -->
<?php require "footer.php"; ?>