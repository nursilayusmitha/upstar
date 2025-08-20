<?php
include("koneksi.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Periksa apakah pengguna sudah login
    if (!isset($_SESSION['id'])) {
        // Redirect ke halaman login jika belum login
        header("Location: login.php");
        exit();
    }

    // Ambil data dari form
    $user_id = $_SESSION['id'];
    $product_name = "PISCOK"; // Sesuaikan dengan produk yang sedang ditampilkan
    $variant = $_POST['variant'];
    $quantity = $_POST['quantity'];

    // Ambil data harga dari database berdasarkan variant
    $harga_query = "SELECT price FROM products WHERE variant = ?";
    $stmt = $conn->prepare($harga_query);
    $stmt->bind_param("s", $variant);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $harga = $row['price'];

        // Hitung total harga
        $total_price = $harga * $quantity;

        // Simpan ke dalam tabel cart
        $insert_query = "INSERT INTO cart (user_id, product_name, variant, quantity, total_price) 
                         VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insert_query);
        $stmt->bind_param("issii", $user_id, $product_name, $variant, $quantity, $total_price);
        $stmt->execute();

        // Redirect ke halaman cart setelah berhasil dimasukkan ke keranjang
        header("Location: cart.php");
        exit();
    } else {
        // Handle jika variant tidak ditemukan
        echo "Variant not found.";
        exit();
    }
}
?>
