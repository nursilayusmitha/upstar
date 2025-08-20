<?php
session_start();
include("koneksi.php");
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    // Periksa apakah pengguna sudah login
    if (!isset($_SESSION['user_id'])) {
        // Redirect ke halaman login jika belum login
        header("Location: login.php");
        exit();
    }

    // Dapatkan data dari formulir
    $user_id = $_SESSION['user_id'];
    $product_name = "PISCOK"; // Sesuaikan dengan produk yang sedang ditampilkan
    $variant = $_POST['variant'];
    $quantity = $_POST['quantity'];
    $price = 8000; // Harga per piscok

    // Hitung total harga
    $total_price = $price * $quantity;

    // Simpan ke database (asumsi tabel cart sudah dibuat)
    $insert_query = "INSERT INTO cart (user_id, product_name, variant, quantity, total_price) VALUES ('$user_id', '$product_name', '$variant', '$quantity', '$total_price')";
    $result = $conn->query($insert_query);

    // Tambahkan pemeriksaan hasil query (untuk debugging)
    if ($result) {
        echo "Data berhasil disimpan ke database.";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!-- ... your HTML code ... -->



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
                    <li class="breadcrumb-item active">Product Detail</li>
                </ul>
            </div>
        </div>
        <!-- Breadcrumb End -->
        
        <!-- Product Detail Start -->
        <div class="product-detail">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="product-detail-top">
                            <div class="row align-items-center">
                                <div class="col-md-5">
                                    <div class="product-slider-single normal-slider">
                                        <img src="img/13x3.png" alt="Product Image">
                                        <img src="img/23x3.png" alt="Product Image">
                                        <img src="img/33x3.png" alt="Product Image">
                                        <img src="img/43x3.png" alt="Product Image">
                                        <img src="img/53x3.png" alt="Product Image">
                                    </div>
                                    <div class="product-slider-single-nav normal-slider">
                                        <div class="slider-nav-img"><img src="img/13x3.png" alt="Product Image"></div>
                                        <div class="slider-nav-img"><img src="img/23x3.png" alt="Product Image"></div>
                                        <div class="slider-nav-img"><img src="img/33x3.png" alt="Product Image"></div>
                                        <div class="slider-nav-img"><img src="img/43x3.png" alt="Product Image"></div>
                                        <div class="slider-nav-img"><img src="img/53x3.png" alt="Product Image"></div>
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="product-content" id="belanja">
                                        <div class="title"><h2>PISCOK</h2></div>
                                        <div class="ratting">
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                            <i class="fa fa-star"></i>
                                        </div>
                                        <div class="price">
                                            <h4>Price:</h4>
                                            <p>Rp.8000</p>
                                        </div>
                                        <form action="save-to-cart.php" method="post" class="belanja">
                                        <div class="col-md-12">
                                        <label for="variant">Choose Variant:</label>
                                        <select name="variant" id="variant">
                                        <option value="dark_choco_ori">Dark Choco Ori</option>
                                        <option value="dark_choco_topping_keju">Dark Choco Topping Keju</option>
                                        <option value="dark_choco_mix_tiramisu">Dark Choco Mix Tiramisu</option>
                                        <option value="tiramisu_topping_chocochips">Tiramisu Topping Chocochips</option>
                                        <option value="tiramisu_greentea_topping_keju">Tiramisu-Greentea Topping Keju</option>
                                        </select><br>
                                        
                                        <label for="quantity">Quantity:</label>
                                        <input type="number" name="quantity" id="quantity" min="1" value="1">
                                        <br>
                                        <input type="submit" name="submit" value="Masukkan Keranjang">
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row product-detail-bottom">
                            <div class="col-lg-12">
                                <ul class="nav nav-pills nav-justified">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-toggle="pill" href="#description">Description</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="pill" href="#specification">Specification</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="pill" href="#reviews">Reviews </a>
                                    </li>
                                </ul>

                                <div class="tab-content">
                                    <div id="description" class="container tab-pane active" id="deskripsi">
                                        <h4>Product description</h4>
                                        <p>
                                        Piscok, singkatan dari "Pisang Coklat," adalah jajanan atau makanan ringan yang populer di Indonesia. Makanan ini terdiri dari pisang yang dibelah dan diisi dengan campuran coklat, keju, dan kadang-kadang juga keju susu kental manis. Setelah itu, pisang tersebut biasanya digoreng hingga kulitnya menjadi renyah dan isinya meleleh.
                                        <br>Piscok sering dijajakan di warung-warung pinggir jalan atau pasar tradisional. Rasanya yang manis, gurih, dan lezat membuatnya menjadi favorit di kalangan masyarakat Indonesia. Piscok merupakan salah satu variasi dari pisang goreng, dan keunikan rasa hasil perpaduan antara pisang, coklat, dan keju membuatnya menjadi camilan yang menggugah selera bagi banyak orang.
                                        </p>
                                    </div>
                                    <div id="specification" class="container tab-pane fade">
                                        <h4>Product specification</h4>
                                        <ul>
                                            <li>Lezat</li>
                                            <li>Enak</li>
                                            <li>Bergizi</li>
                                            <li>Chruncy</li>
                                            <li>Lumer</li>
                                        </ul>
                                    </div>
                                    <div id="reviews" class="container tab-pane fade">
                                        <div class="reviews-submitted">
                                            <div class="reviewer">Delia - <span>11 Des 2023</span></div>
                                            <div class="ratting">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                            </div>
                                            <p>
                                                Sumpah renyah!! Recommended banget!!
                                            </p>
                                        </div>
                                        <?php
                                        include("koneksi.php");

                                        // Ambil ulasan dari database
                                        $sql = "SELECT * FROM reviews";
                                        $result = $conn->query($sql);

                                        if ($result->num_rows > 0) {
                                            echo '<div class="reviews-submitted">';
                                            while ($row = $result->fetch_assoc()) {
                                                echo '<div class="reviewer">' . $row['name'] . ' - <span>' . date("d M Y", strtotime($row['date'])) . '</span></div>';
                                                echo '<div class="ratting">';
                                                for ($i = 0; $i < $row['rating']; $i++) {
                                                    echo '<i class="fa fa-star"></i>';
                                                }
                                                echo '</div>';
                                                echo '<p>' . $row['review'] . '</p>';
                                            }
                                            echo '</div>';
                                        }

                                        $conn->close();
                                        ?>

                                        <div class="reviews-submit">
                                            <h4>Give your Review:</h4>
                                            <form action="submit_review.php" method="POST">
                                            <div class="ratting">
                                             <!-- Ratings input will go here -->
                                            <label for="rating">Rating:</label>
                                            <select name="rating" id="rating" required>
                                                    <option value="1">1 Star</option>
                                                    <option value="2">2 Stars</option>
                                                    <option value="3">3 Stars</option>
                                                    <option value="4">4 Stars</option>
                                                    <option value="5">5 Stars</option>
                                            </select>
                                            </div>
                                            <div class="row form">
                                                <div class="col-sm-6">
                                                    <input type="text" name="name" placeholder="Name" required>
                                                </div>
                                                <div class="col-sm-6">
                                                    <input type="email" name="email" placeholder="Email" required>
                                                </div>
                                                <div class="col-sm-12">
                                                    <textarea name="review" placeholder="Review" required></textarea>
                                                </div>
                                                <div class="col-sm-12">
                                                    <button type="submit">Submit</button>
                                                </div>
                                            </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Product Detail End -->
        
        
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