<?php
include("koneksi.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $review = $_POST['review'];
    $rating = $_POST['rating'];

    // Simpan ulasan ke database
    $sql = "INSERT INTO reviews (name, email, review, rating) VALUES ('$name', '$email', '$review', '$rating')";
    
    if ($conn->query($sql) === TRUE) {
        // Comment added successfully, redirect back to index.php
        header("Location: product-detail.php");
        exit;
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
