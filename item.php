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

// Load the XML file
$xml = simplexml_load_file("catalog.xml");
if ($xml === false) {
    die("Error loading XML file."); // Handle error if XML file cannot be loaded
}

// Retrieve the title from the query parameter
$title = isset($_GET['title']) ? $_GET['title'] : '';

// Find the corresponding manga item
$manga = null;
foreach ($xml->item as $item) {
    if ((string)$item->title === $title) {
        $manga = new Manga(
            (string)$item->title,
            (string)$item->author,
            (string)$item->genre,
            (string)$item->releaseDate,
            (float)$item->rating,
            (string)$item->image
        );
        break; // Stop searching once the manga is found
    }
}

// If no manga is found, display an error message
if ($manga === null) {
    die("Manga not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($manga->title) ?></title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .button {
            display: inline-block;
            padding: 10px 20px;
            margin-top: 20px;
            background-color: #007BFF;
            color: white;
            text-align: center;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }

        .button:hover {
            background-color: #0056b3;
        }

        nav {
            background-color: #333;
            color: #fff;
            padding: 20px; /* Increased padding for thickness */
            text-align: center;
        }

        nav h1 {
            margin: 0;
            font-size: 2.5em; /* Increased font size for better visibility */
        }

        .item-details {
            text-align: center; /* Center-align item details */
        }

        .back-button-container {
            text-align: center; /* Center-align the button */
            margin-top: 20px; /* Add some spacing above the button */
        }
    </style>
</head>
<body>
    <nav>
        <h1><?= htmlspecialchars($manga->title) ?></h1> <!-- Display chosen manga title -->
    </nav>

    <div class="item-details">
        <img class="itemImage" src="<?= htmlspecialchars($manga->image) ?>" alt="<?= htmlspecialchars($manga->title) ?>">
        <h2>Author: <?= htmlspecialchars($manga->author) ?></h2>
        <p>Genre: <?= htmlspecialchars($manga->genre) ?></p>
        <p>Release Date: <?= htmlspecialchars($manga->releaseDate) ?></p>
        <p>Rating: <?= htmlspecialchars($manga->rating) ?></p>
    </div>

    <div class="back-button-container">
        <a href="index.php" class="button">Back to Catalog</a>
    </div>
</body>
</html>