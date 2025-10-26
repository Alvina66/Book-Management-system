<?php
include 'connection.php';

// Get book ID from URL
$id = $_GET['id'];

// Fetch book details
$sql = "SELECT * FROM books WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "<h2 style='text-align:center;color:red;'>Book not found!</h2>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form>
        <h1>Book Details</h1>

        <label><b>Book Title:</b></label>
        <p><?php echo $row['title']; ?></p>

        <label><b>Author:</b></label>
        <p><?php echo $row['author']; ?></p>

        <label><b>Genre:</b></label>
        <p><?php echo $row['genre']; ?></p>

        <label><b>Publication Year:</b></label>
        <p><?php echo $row['year']; ?></p>

        <label><b>Status:</b></label>
        <p><?php echo $row['status']; ?></p>

        <label><b>Price:</b></label>
        <p>Rs. <?php echo $row['price']; ?></p>

       <a href="list.php" class="btn"> View All Books</a>
    </form>
</body>
</html>
