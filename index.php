<?php
// Define the Manga class to represent each manga item
class Manga {
    public $title;
    public $author;
    public $genre;
    public $releaseDate;
    public $rating;
    public $image;

    // Constructor to initialize the Manga object properties
    public function __construct($title, $author, $genre, $releaseDate, $rating, $image) {
        $this->title = $title;
        $this->author = $author;
        $this->genre = $genre;
        $this->releaseDate = $releaseDate;
        $this->rating = $rating;
        $this->image = $image;
    }
}

// Load the XML file containing manga data
$xml = simplexml_load_file("catalog.xml");
if ($xml === false) {
    die("Error loading XML file."); // Handle error if XML file cannot be loaded
}

// Convert XML items into an array of Manga objects
$mangas = [];
foreach ($xml->item as $item) {
    $mangas[] = new Manga(
        (string)$item->title,
        (string)$item->author,
        (string)$item->genre,
        (string)$item->releaseDate,
        (float)$item->rating,
        (string)$item->image
    );
}

// Search functionality: filter manga based on user input
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
if ($search) {
    $mangas = array_filter($mangas, function($manga) use ($search) {
        return stripos($manga->title, $search) !== false; // Case-insensitive search
    });
}

// Sorting logic: sort manga items based on selected criteria
$sortBy = isset($_GET['sort']) ? $_GET['sort'] : 'title'; // Default sort by title
usort($mangas, function($a, $b) use ($sortBy) {
    // Sort by rating from highest to lowest or by other properties
    if ($sortBy === 'rating') {
        return $b->rating <=> $a->rating; // Spaceship operator for comparison
    }
    return strcmp($a->$sortBy, $b->$sortBy); // Sort by string comparison
});

// Pagination logic: determine which items to display on the current page
$itemsPerPage = 6; // Set number of items per page
$totalItems = count($mangas); // Total number of manga items
$totalPages = ceil($totalItems / $itemsPerPage); // Calculate total pages
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1; // Current page from query
$currentPage = max(1, min($currentPage, $totalPages)); // Clamp page number to valid range
$startIndex = ($currentPage - 1) * $itemsPerPage; // Calculate starting index for slice
$mangas = array_slice($mangas, $startIndex, $itemsPerPage); // Get items for the current page
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manga Catalog</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav>
        <h1>Manga Catalog</h1>
        <form method="GET" action="">
            <input type="text" name="search" placeholder="Search mangas..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Search</button>
        </form>
    </nav>

    <div class="sort-container">
        <form method="GET" action="">
            <label for="sort">Sort by:</label>
            <select name="sort" id="sort" onchange="this.form.submit()">
                <option value="title" <?= $sortBy == 'title' ? 'selected' : '' ?>>Title</option>
                <option value="releaseDate" <?= $sortBy == 'releaseDate' ? 'selected' : '' ?>>Release Date</option>
                <option value="rating" <?= $sortBy == 'rating' ? 'selected' : '' ?>>Rating</option>
            </select>
        </form>
    </div>

    <div class="catalog">
        <?php if (count($mangas) > 0): ?>
            <?php foreach ($mangas as $manga): ?>
                <div class="item">
                    <h2><a href="item.php?title=<?= urlencode($manga->title) ?>"><?= htmlspecialchars($manga->title) ?></a></h2>
                    <p>Genre: <?= htmlspecialchars($manga->genre) ?></p>
                    <p>Rating: <?= htmlspecialchars($manga->rating) ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No mangas found.</p> <!-- Message for no results -->
        <?php endif; ?>
    </div>

    <div class="pagination">
        <?php for ($page = 1; $page <= $totalPages; $page++): ?>
            <a href="?page=<?= $page ?>&sort=<?= urlencode($sortBy) ?>&search=<?= urlencode($search) ?>" <?= $page == $currentPage ? 'class="active"' : '' ?>>
                <?= $page ?>
            </a>
        <?php endfor; ?>
    </div>
</body>
</html>