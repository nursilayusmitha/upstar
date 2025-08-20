<?php
include("koneksi.php");

if (isset($_SESSION['id'])) {
    $userId = $_SESSION['id'];

    // Ambil data dari tabel cart berdasarkan user_id
    $sqlCart = "SELECT cart.*, products.price, products.variant 
                FROM cart 
                JOIN products ON cart.product_name = products.name AND cart.variant = products.variant
                WHERE cart.user_id = $userId";

    $resultCart = $conn->query($sqlCart);

    // ... Bagian lainnya ...

    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['checkout'])) {
        // Ambil informasi pengguna
        $sqlUser = "SELECT * FROM users WHERE id = $userId";
        $resultUser = $conn->query($sqlUser);
        $userData = $resultUser->fetch_assoc();

        // Loop untuk menyimpan setiap item di cart ke dalam tabel orders
        while ($row = $resultCart->fetch_assoc()) {
            $productName = $row['product_name'];
            $variant = $row['variant'];
            $quantity = $row['quantity'];
            $totalPrice = calculateSubTotal($row['price'], $quantity);
            $shippingCost = 9000; // Sesuaikan dengan biaya pengiriman yang benar
            $grandTotal = calculateGrandTotal($totalPrice, $shippingCost);
            $paymentMethod = $_POST['payment_method'];  // Ambil dari form

            // Simpan data ke dalam tabel orders
            $sqlInsertOrder = "INSERT INTO orders (user_id, product_name, variant, quantity, total_price, shipping_cost, grand_total, payment_method)
                               VALUES ($userId, '$productName', '$variant', $quantity, $totalPrice, $shippingCost, $grandTotal, '$paymentMethod')";
            $conn->query($sqlInsertOrder);
        }

        // Setelah pesanan selesai, kosongkan cart (hapus item dari cart)
        $sqlDeleteCart = "DELETE FROM cart WHERE user_id = $userId";
        $conn->query($sqlDeleteCart);

        // ... Bagian lainnya ...

        // Tampilkan pesan sukses atau alihkan ke halaman sukses
        echo "Pesanan Anda telah berhasil diproses. Terima kasih!";
    }

    // ... Bagian lainnya ...

} else {
    // Redirect atau tampilkan pesan bahwa pengguna belum login
    header("Location: login.php");
    exit;
}
?>



<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>UPSTAR</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">
        <meta content="" name="keywords">
        <meta content="" name="description">

        <link href="img/icon.png" rel="icon">

        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400|Source+Code+Pro:700,900&display=swap" rel="stylesheet">
        <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
        <link href="lib/slick/slick.css" rel="stylesheet">
        <link href="lib/slick/slick-theme.css" rel="stylesheet">

        <link href="css/style.css" rel="stylesheet">
    </head>

    <body>

        <!-- Navbar -->
        <div class="nav">
            <div class="container-fluid">
                <nav class="navbar navbar-expand-md bg-dark navbar-dark">
                    <a href="#" class="navbar-brand">MENU</a>
                    <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                        <div class="navbar-nav mr-auto">
                            <a href="index.php" class="nav-item nav-link active">Home</a>
                            <a href="product-detail.php" class="nav-item nav-link">Product Detail</a>
                            <a href="cart.php" class="nav-item nav-link">Cart</a>
                            <a href="my-account.php" class="nav-item nav-link">My Account</a>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">More Pages</a>
                                <div class="dropdown-menu">
                                    <a href="login.php" class="dropdown-item">Login</a>
                                    <a href="contact.php" class="dropdown-item">Contact Us</a>
                                    <a href="wishlist.php" class="dropdown-item">Admin</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
        </div> 

        <!-- Bottom-bar -->
        <div class="bottom-bar">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <div class="logo">
                            <a href="index.php">
                                <img src="img/logo.svg" alt="Logo">
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="search">
                            <input type="text" id="searchInput" placeholder="Search">
                            <button onclick="searchText()"><i class="fa fa-search"></i></button>
                            <script>
                            function searchText() {
                            var searchTerm = document.getElementById("searchInput").value;
                            if (searchTerm) {
                            window.find(searchTerm, false, false, true, false, false, false);
                            }
                            }
                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>   
        
        <!-- Breadcrumb Start -->
        <div class="breadcrumb-wrap">
            <div class="container-fluid">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Products</a></li>
                    <li class="breadcrumb-item active">Checkout</li>
                </ul>
            </div>
        </div>
        <!-- Breadcrumb End -->
        
        <!-- Checkout Start -->
        <div class="checkout">
    <div class="container-fluid"> 
        <div class="row">
            <div class="col-lg-8">
                <div class="checkout-inner">
                    <h4>Checkout sudah dilakukan, silakan pilih metode pembayaran dan kirim bukti melalui WhatsApp.</h4>

                    <?php
                    // Tampilkan data keranjang
                    if ($result->num_rows > 0) {
                        echo '<div class="checkout-summary">';
                        echo '<h1>Cart Total</h1>';

                        while ($row = $result->fetch_assoc()) {
                            echo '<p>' . $row['product_name'] . ' - ' . $row['variant'] . '<span>' . $row['quantity'] . '</span></p>';
                        }

                        echo '<p class="sub-total">Sub Total<span>' . $subTotal . '</span></p>';
                        echo '<p class="ship-cost">Shipping Cost<span>9000</span></p>';
                        echo '<h2>Grand Total<span>' . calculateGrandTotal($subTotal, 9000) . '</span></h2>';
                        echo '</div>';
                    } else {
                        echo '<p>No items in the cart</p>';
                    }
                    ?>

                            </div>

                            <div class="checkout-payment">
                            <div class="payment-method">
    <div class="custom-control custom-radio">
        <input type="radio" class="custom-control-input" id="payment-1" name="payment_method" value="DANA">
        <label class="custom-control-label" for="payment-1">DANA</label>
    </div>
    <div class="payment-content" id="payment-1-show">
        <p>
            Menggunakan pembayaran melalui DANA dan kirim bukti pembayaran melalui WhatsApp.
        </p>
    </div>
</div>
<div class="payment-method">
    <div class="custom-control custom-radio">
        <input type="radio" class="custom-control-input" id="payment-2" name="payment_method" value="ShopeePay">
        <label class="custom-control-label" for="payment-2">ShopeePay</label>
    </div>
    <div class="payment-content" id="payment-2-show">
        <p>
            Menggunakan pembayaran melalui ShopeePay dan kirim bukti pembayaran melalui WhatsApp.
        </p>
    </div>
</div>
<div class="payment-method">
    <div class="custom-control custom-radio">
        <input type="radio" class="custom-control-input" id="payment-5" name="payment_method" value="Cash on Delivery">
        <label class="custom-control-label" for="payment-5">Cash on Delivery</label>
    </div>
    <div class="payment-content" id="payment-5-show">
        <p>
            Beli dan datang langsung ke area SMKN 1 Purwosari.
        </p>
    </div>
</div>

                                <div class="checkout-btn">
                                <form method="post" action="checkout.php">
        <button type="submit" name="checkout">Checkout Sekarang</button>
    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Checkout End -->
        
        <!-- Footer Start -->
        <div class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="footer-widget" id="about">
                            <h2>Get in Touch</h2>
                            <div class="contact-info">
                                <p><i class="fa fa-map-marker"></i>SMKN 1 Purwosari</p>
                                <p><i class="fa fa-envelope"></i>angghanixxx@gmail.com</p>
                                <p><i class="fa fa-phone"></i>+62-851-5855-6806</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                        <div class="footer-widget">
                            <h2>Follow Us</h2>
                            <div class="contact-info">
                                <div class="social">
                                    <a href="https://twitter.com/appledayas" target="_blank"><i class="fab fa-twitter"></i></a>
                                    <a href="https://www.facebook.com/profile.php?id=100083269261624" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                    <a href="https://www.linkedin.com/in/nursila-yusmitha-angghani-a53b182a5" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                                    <a href="https://www.instagram.com/nursilayusmitha/" target="_blank"><i class="fab fa-instagram"></i></a>
                                    <a href="https://www.youtube.com/@nursilayusmithaangghani" target="_blank"><i class="fab fa-youtube"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <div class="footer-widget">
                            <h2>Company Info</h2>
                            <h6>Berjualan Piscok di SMKN 1 Purwosari guna menyelesaikan Tugas PKK.</h6>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <div class="footer-widget">
                            <h2>Purchase Info</h2>
                            <ul>
                                <li><a href="tel:https://api.whatsapp.com/send?phone=6285158556806">Via WhatsApp</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End -->
        
        <!-- Footer Bottom Start -->
        <div class="footer-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 copyright">
                        <p>Copyright &copy;Nursila Yusmitha. All Rights Reserved</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer Bottom End -->       
        
        <!-- Back to Top -->
        <a href="#" class="back-to-top"><i class="fa fa-chevron-up"></i></a>
        
        <!-- JavaScript -->
        <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
        <script src="lib/easing/easing.min.js"></script>
        <script src="lib/slick/slick.min.js"></script>
        
        <script src="js/main.js"></script>

    </body>
</html>