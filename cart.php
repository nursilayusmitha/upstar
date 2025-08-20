<?php
include("koneksi.php");
session_start();

if (isset($_SESSION['id'])) {
    $userId = $_SESSION['id'];

    // Ambil data dari tabel cart berdasarkan user_id
    $sql = "SELECT cart.*, products.price, products.variant 
            FROM cart 
            JOIN products ON cart.product_name = products.name AND cart.variant = products.variant
            WHERE cart.user_id = $userId";

    $result = $conn->query($sql);

    // Fungsi untuk menghitung sub total
    function calculateSubTotal($price, $quantity) {
        return $price * $quantity;
    }

    // Fungsi untuk menghitung grand total
    function calculateGrandTotal($subTotal, $shippingCost) {
        return $subTotal + $shippingCost;
    }

} else {
    // Redirect atau tampilkan pesan bahwa pengguna belum login
    header("Location: login.php");
    exit;
}
?>

<?php
include("koneksi.php");

if (isset($_SESSION['id'])) {
    $userId = $_SESSION['id'];

    // Ambil data dari tabel cart berdasarkan user_id
    $sql = "SELECT cart.*, products.price, products.variant 
            FROM cart 
            JOIN products ON cart.product_name = products.name AND cart.variant = products.variant
            WHERE cart.user_id = $userId";

    $result = $conn->query($sql);

    // Logika pembaruan keranjang
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $productId => $quantity) {
        // Update quantity untuk setiap item dalam cart
        $sql = "UPDATE cart SET quantity = $quantity WHERE id = $productId";
        $conn->query($sql);
    }
    // Redirect agar halaman diperbarui setelah pembaruan
    header("Location: cart.php");
    exit;
}


    // Fungsi dan bagian lainnya ...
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
                    <li class="breadcrumb-item active">Cart</li>
                </ul>
            </div>
        </div>
        <!-- Breadcrumb End -->
        
        <!-- Cart Start -->
        <div class="cart-page">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="cart-page-inner">
                            <div class="table-responsive">
                            <form method="post" action="cart.php">
                                <table class="table table-bordered">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                            <th>Remove</th>
                                        </tr>
                                    </thead>
                                    <tbody class="align-middle">
                                    <?php
                                    $subTotal = 0;

                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            $itemTotal = calculateSubTotal($row['price'], $row['quantity']);
                                            $subTotal += $itemTotal;

                                            echo '<tr>';
                                            echo '<td>';
                                            echo '<div class="img">';
                                            echo '<a href="#"><img src="img/' . $row['variant'] . '.png" alt="Image"></a>';
                                            echo '<p>' . $row['product_name'] . ' - ' . $row['variant'] . '</p>';
                                            echo '</div>';
                                            echo '</td>';
                                            echo '<td>Rp' . $row['price'] . '</td>';
                                            echo '<td>';
                                            echo '<div class="qty">';
                                            echo '<button class="btn-minus"><i class="fa fa-minus"></i></button>';
                                            echo '<input type="text" name="quantity[' . $row['id'] . ']" value="' . $row['quantity'] . '">';
                                            echo '<button class="btn-plus"><i class="fa fa-plus"></i></button>';
                                            echo '</div>';
                                            echo '</td>';
                                            echo '<td>Rp' . $itemTotal . '</td>';
                                            echo '<td><button class="remove-btn" data-product-id="' . $row['id'] . '"><i class="fa fa-trash"></i></button></td>';
                                            echo '</tr>';
                                        }
                                    } else {
                                        echo '<tr><td colspan="5">No items in the cart</td></tr>';
                                    }
                                    ?>
                                </tbody>

                                <script>
                                    document.addEventListener('DOMContentLoaded', function () {
                                        var removeButtons = document.querySelectorAll('.remove-btn');

                                        removeButtons.forEach(function (button) {
                                            button.addEventListener('click', function () {
                                                var productId = this.getAttribute('data-product-id');
                                                removeItem(productId);
                                            });
                                        });

                                        function removeItem(productId) {
                                            // Kirim request AJAX untuk menghapus item dari keranjang
                                            var xhr = new XMLHttpRequest();
                                            xhr.onreadystatechange = function () {
                                                if (xhr.readyState === 4 && xhr.status === 200) {
                                                    // Refresh halaman setelah item dihapus
                                                    location.reload();
                                                }
                                            };
                                            xhr.open('GET', 'remove_item.php?product_id=' + productId, true);
                                            xhr.send();
                                        }
                                    });
                                </script>

                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="cart-page-inner">
                            <div class="row">
                                <div class="col-md-12">
                                <div class="cart-summary">
                                    <div class="cart-content">
                                        <h1>Cart Summary</h1>
                                        <p>Sub Total<span>Rp<?php echo number_format($subTotal); ?></span></p>
                                        <p>Shipping Cost<span>Rp9000</span></p>
                                        <h2>Grand Total<span>Rp<?php echo number_format(calculateGrandTotal($subTotal, 9000)); ?></span></h2>
                                    </div>
                                    <div class="cart-btn">
                                        <button type="submit" name="update_cart">Update Cart</button>
                                        <button value="checkout.php">Checkout</button>
                                    </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Cart End -->
        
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