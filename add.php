<?php
include 'connection.php';

$titleErr = $authorErr = $genreErr = $priceErr = $yearErr = "";
$title = $author = $genre = $status = $price = $year = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valid = true;

    if (empty($_POST["title"])) {
        $titleErr = "Book title is required";
        $valid = false;
    } else {
        $title = $_POST["title"];
    }

    if (empty($_POST["author"])) {
        $authorErr = "Author name is required";
        $valid = false;
    } else {
        $author = $_POST["author"];
    }

    if (empty($_POST["genre"])) {
        $genreErr = "Genre is required";
        $valid = false;
    } else {
        $genre = $_POST["genre"];
    }

    if (empty($_POST["price"])) {
        $priceErr = "Price is required";
        $valid = false;
    } elseif ($_POST["price"] <= 0) {
        $priceErr = "Price must be a positive number";
        $valid = false;
    } else {
        $price = $_POST["price"];
    }

    if (!empty($_POST["year"])) {
        if ($_POST["year"] <= 0) {
            $yearErr = "Year must be a positive number";
            $valid = false;
        } else {
            $year = $_POST["year"];
        }
    }

    $status = $_POST["status"];

    if ($valid) {
        $sql = "INSERT INTO books (title, author, genre, year, status, price)
                VALUES ('$title', '$author', '$genre', '$year', '$status', '$price')";

        if (mysqli_query($conn, $sql)) {
            header("Location: list.php");
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
   <form method="POST" action="">
    <h1>Add New Book</h1>

    <label>Book Title</label>
    <input type="text" name="title" required>
    <span class="error"><?php echo $titleErr; ?></span>

    <label>Author</label>
    <input type="text" name="author" required>
    <span class="error"><?php echo $authorErr; ?></span>

    <label>Genre</label>
    <input type="text" name="genre" required>
    <span class="error"><?php echo $genreErr; ?></span>

    <label>Publication Year</label>
    <input type="number" name="year" placeholder="e.g. 2024">
    <span class="error"><?php echo $yearErr; ?></span>

    <label>Status</label>
    <select name="status">
        <option value="Available">Available</option>
        <option value="Not Available">Not Available</option>
        <option value="In Order">In Order</option>
    </select>

    <label>Price</label>
    <input type="number" name="price" required>
    <span class="error"><?php echo $priceErr; ?></span>

    <button class="btn" type="submit">Submit</button>
    <a href="list.php" class="btn"> View All Books</a>
</form>

</body>
</html>
