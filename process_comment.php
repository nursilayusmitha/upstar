<?php
session_start();
include("koneksi.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
    $rating = $_POST['rating'];
    $comment_text = $_POST['comment_text'];

    $sql = "INSERT INTO comments (username, rating, comment_text) VALUES ('$username', '$rating', '$comment_text')";

    if ($conn->query($sql) === TRUE) {
        // Comment added successfully, redirect back to index.php
        header("Location: index.php#recent-comments");
        exit;
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    // Redirect or handle if the user is not logged in
    header("Location: login.php");
    exit;
}

$conn->close();
?>
 