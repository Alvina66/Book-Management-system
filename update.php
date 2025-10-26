<?php
include 'connection.php';

$id = $_GET['id'];

$sql = "SELECT * FROM books WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "Book not found!";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $genre = $_POST['genre'];
    $year = $_POST['year'];
    $status = $_POST['status'];
    $price = $_POST['price'];

    if (!empty($title) && !empty($author) && !empty($genre) && !empty($price)) {
        $update = "UPDATE books 
                   SET title='$title', author='$author', genre='$genre', year='$year', status='$status', price='$price'
                   WHERE id = $id";
        if (mysqli_query($conn, $update)) {
            header("Location: list.php");
            exit();
        } else {
            echo "Error updating record: " . mysqli_error($conn);
        }
    } else {
        echo "<p style='color:red;text-align:center;'>All required fields must be filled!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method="POST">
        <h1>Update Book</h1>

        <label>Book Title</label>
        <input type="text" name="title" value="<?php echo $row['title']; ?>">

        <label>Author</label>
        <input type="text" name="author" value="<?php echo $row['author']; ?>">

        <label>Genre</label>
        <input type="text" name="genre" value="<?php echo $row['genre']; ?>">

        <label>Publication Year</label>
        <input type="number" name="year" value="<?php echo $row['year']; ?>">

        <label>Status</label>
        <select name="status">
            <option value="Available" <?php if ($row['status']=='Available') echo 'selected'; ?>>Available</option>
            <option value="Not Available" <?php if ($row['status']=='Not Available') echo 'selected'; ?>>Not Available</option>
            <option value="In Order" <?php if ($row['status']=='In Order') echo 'selected'; ?>>In Order</option>
        </select>

        <label>Price</label>
        <input type="number" name="price" value="<?php echo $row['price']; ?>">

        <button class="btn" type="submit">Update</button>
        <a href="list.php" class="btn"> View All Books</a>
    </form>
</body>
</html>
