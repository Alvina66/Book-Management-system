<?php
include 'connection.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); 

    $sql = "DELETE FROM books WHERE id = $id";

    if (mysqli_query($conn, $sql)) {
        header("Location: list.php");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    header("Location: list.php");
    exit();
}
?>
