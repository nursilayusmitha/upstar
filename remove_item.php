<?php
include("koneksi.php");

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    if (isset($_GET['product_id'])) {
        $productId = $_GET['product_id'];

        // Hapus item dari tabel cart berdasarkan product_id
        $sql = "DELETE FROM cart WHERE id = $productId";
        $conn->query($sql);
    }
}
?>
