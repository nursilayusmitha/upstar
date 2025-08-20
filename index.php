<?php
session_start();
include("koneksi.php");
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
        <style>
/**********************************/
/****** Comment Form CSS ******/
/**********************************/
.comment-form {
    position: relative;
    padding-top: 30px;
    padding-left: 65px;
    padding-right: 65px;
}

.comment-form form {
    padding: 30px;
    background: #ffffff;
    margin-bottom: 30px;
}

.comment-form label {
    font-weight: bold;
}

.comment-form select,
.comment-form textarea,
.comment-form input[type="submit"] {
    width: 100%;
    padding: 3px;
    margin-top: 3px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

.comment-form select{
    margin-bottom: 50px;
    padding-bottom: 0px;
}

.comment-form input[type="submit"] {
    background-color: #353535;
    color: #fff;
    cursor: pointer;
}

.comment-form p {
    margin-top: 10px;
    font-size: 16px;
}

.comment-form a {
    color: #007bff;
}

.comment-form a:hover {
    text-decoration: underline;
}
        </style>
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

        <!-- Main Slider -->
        <div class="header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-3">
                        <nav class="navbar bg-light">
                            <ul class="navbar-nav">
                                <li class="nav-item">
                                    <a class="nav-link" href="index.php"><i class="fa fa-home"></i>Home</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#bestselling"><i class="fa fa-shopping-bag"></i>Best Selling</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#newarrivals"><i class="fa fa-plus-square"></i>New Arrivals</a>
                                </li>
                            </ul>
                        </nav>
                    </div>
                    <div class="col-md-6">
                        <div class="header-slider normal-slider">
                            <div class="header-slider-item">
                                <img src="img/tirachoco.png" alt="Slider Image" />
                                <div class="header-slider-caption">
                                    <p>Enaknya piscok dibaluri Tiramisu dan chocochips!!</p>
                                    <a class="btn" href="product-detail.php"><i class="fa fa-shopping-cart"></i>Buy Now</a>
                                </div>
                            </div>
                            <div class="header-slider-item" id="bestselling">
                                <img src="img/tirachoco mix.png" alt="Slider Image" />
                                <div class="header-slider-caption">
                                    <p>TERLARIS!! Dark choco yang di mix dengan Tiramisu!!</p>
                                    <a class="btn" href="product-detail.php"><i class="fa fa-shopping-cart"></i>Buy Now</a>
                                </div>
                            </div>
                            <div class="header-slider-item" id="newarrivals">
                                <img src="img/tiragreenkeju.png" alt="Slider Image" />
                                <div class="header-slider-caption">
                                    <p>TERBARU!! Perpaduan pas antara Tiramisu dan Greantea yang dibaluri keju!</p>
                                    <a class="btn" href="product-detail.php"><i class="fa fa-shopping-cart"></i>Buy Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="header-img">
                            <div class="img-item">
                                <img src="img/dark choco original.jpg" />
                                <a class="img-text" href="">
                                    <p>Piscok favorit rasa dark choco original</p>
                                </a>
                            </div>
                            <div class="img-item">
                                <img src="img/dark choco keju.jpg" />
                                <a class="img-text" href="">
                                    <p>Dark choco topping keju</p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>  
        
        <!-- Call to Action -->
        <div class="call-to-action">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-md-6" id="wa">
                        <h1>Request hubungi</h1>
                    </div>
                    <div class="col-md-6">
                        <a href="tel:https://api.whatsapp.com/send?phone=6285158556806" target="_blank">+62-851-5855-6806</a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Featured Product -->
        <div class="featured-product product">
            <div class="container-fluid">
                <div class="section-header">
                    <h1>Varian Piscok Kami</h1>
                </div>
                <div class="row align-items-center product-slider product-slider-4">
                    <div class="col-lg-3">
                        <div class="product-item">
                            <div class="product-title">
                                <a href="#">Dark Choco Ori</a>
                                <div class="ratting">
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                            </div>
                            <div class="product-image">
                                <a href="product-detail.php">
                                    <img src="img/dark choco original.jpg" alt="Product Image">
                                </a>
                                <div class="product-action">
                                    <a href="product-detail.php#belanja"><i class="fa fa-cart-plus"></i></a>
                                    <a href="product-detail.php#deskripsi"><i class="fa fa-search"></i></a>
                                </div>
                            </div>
                            <div class="product-price">
                                <h3><span>Rp</span>8000</h3>
                                <a class="btn" href="product-detail.php"><i class="fa fa-shopping-cart"></i>Buy Now</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="product-item">
                            <div class="product-title">
                                <a href="#">Dark Choco Keju</a>
                                <div class="ratting">
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                            </div>
                            <div class="product-image">
                                <a href="product-detail.php">
                                    <img src="img/dark choco keju.jpg" alt="Product Image">
                                </a>
                                <div class="product-action">
                                    <a href="product-detail.php#belanja"><i class="fa fa-cart-plus"></i></a>
                                    <a href="product-detail.php#deskripsi"><i class="fa fa-search"></i></a>
                                </div>
                            </div>
                            <div class="product-price">
                                <h3><span>Rp</span>8000</h3>
                                <a class="btn" href="product-detail.php"><i class="fa fa-shopping-cart"></i>Buy Now</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="product-item">
                            <div class="product-title">
                                <a href="#">Dark Choco mix Tiramisu</a>
                                <div class="ratting">
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                            </div>
                            <div class="product-image">
                                <a href="product-detail.php">
                                    <img src="img/dark choco mix tiramisu.jpg" alt="Product Image">
                                </a>
                                <div class="product-action">
                                    <a href="product-detail.php#belanja"><i class="fa fa-cart-plus"></i></a>
                                    <a href="product-detail.php#deskripsi"><i class="fa fa-search"></i></a>
                                </div>
                            </div>
                            <div class="product-price">
                                <h3><span>Rp</span>8000</h3>
                                <a class="btn" href="product-detail.php"><i class="fa fa-shopping-cart"></i>Buy Now</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="product-item">
                            <div class="product-title">
                                <a href="#">Tiramisu Chocochips</a>
                                <div class="ratting">
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                            </div>
                            <div class="product-image">
                                <a href="product-detail.php">
                                    <img src="img/tiramisu chocochips.jpg" alt="Product Image">
                                </a>
                                <div class="product-action">
                                    <a href="product-detail.php#belanja"><i class="fa fa-cart-plus"></i></a>
                                    <a href="product-detail.php#deskripsi"><i class="fa fa-search"></i></a>
                                </div>
                            </div>
                            <div class="product-price">
                                <h3><span>Rp</span>8000</h3>
                                <a class="btn" href="product-detail.php"><i class="fa fa-shopping-cart"></i>Buy Now</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="product-item">
                            <div class="product-title">
                                <a href="#">Tiramisu-Greentea Keju</a>
                                <div class="ratting">
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                            </div>
                            <div class="product-image">
                                <a href="product-detail.php">
                                    <img src="img/tiramisu-greentea keju.jpg" alt="Product Image">
                                </a>
                                <div class="product-action">
                                    <a href="product-detail.php#belanja"><i class="fa fa-cart-plus"></i></a>
                                    <a href="product-detail.php#deskripsi"><i class="fa fa-search"></i></a>
                                </div>
                            </div>
                            <div class="product-price">
                                <h3><span>Rp</span>8000</h3>
                                <a class="btn" href="product-detail.php"><i class="fa fa-shopping-cart"></i>Buy Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>    
        
        <!-- Newsletter -->
        <div class="newsletter">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        <h1>Dapatkan Info Terbaru Kami</h1>
                    </div>
                    <div class="col-md-6">
                        <div class="form">
                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                            <input type="email" name="email" placeholder="Your email here" required>
                            <button type="submit">Submit</button>
                        </form>
                        </div>
                    </div>
                </div>
                <?php
                        include("koneksi.php");
                            
                        // Cek apakah formulir telah dikirim
                        if ($_SERVER["REQUEST_METHOD"] == "POST") {
                            // Ambil email dari formulir
                            $email = $_POST['email'];

                        // Masukkan email ke dalam database
                        $sql = "INSERT INTO subscribers (email) VALUES ('$email')";

                        if ($conn->query($sql) === TRUE) {
                            echo "<p class='success-message'>Berhasil berlangganan newsletter!</p>";
                        } else {
                            echo "<p class='error-message'>Error: " . $sql . "<br>" . $conn->error . "</p>";
                        }
                        }       

                ?>
            </div>
        </div>
        
        <!-- Recent Comment -->
        <div class="recent-product product">
            <div class="container-fluid">
                <div class="section-header">
                    <h1>Komen Testimoni</h1>
                </div>
            </div>
        </div>
        
        <!-- Tambah Komen -->
        <div class="comment-form" id="recent-comments">
        <h3>Add Your Comment</h3>
        <?php
        include("koneksi.php");
        if (isset($_SESSION['username'])) {
        echo '
            <form action="process_comment.php" method="POST">
                <div class="row">
                    <div class="col-md-6">
                        <label for="rating">Rating</label>
                        <select name="rating" class="form-control" required>
                            <option value="1">1 Star</option>
                            <option value="2">2 Stars</option>
                            <option value="3">3 Stars</option>
                            <option value="4">4 Stars</option>
                            <option value="5">5 Stars</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="comment_text">Your Comment</label>
                        <textarea name="comment_text" class="form-control" placeholder="Write your comment here..." required></textarea>
                    </div>
                    <div class="col-md-12">
                        <input type="submit" value="Post Comment">
                    </div>
                </div>
            </form>
        ';
        } else {
        echo '<p>Please <a href="login.php">login</a> to post a comment.</p>';
        }
        ?>
        </div>

        <!-- Review -->
        <div class="review">
            <div class="container-fluid">
                <div class="row align-items-center review-slider normal-slider">
                    <div class="col-md-6">
                        <div class="review-slider-item">
                            <div class="review-img">
                                <img src="img/review-1.jpg" alt="Image">
                            </div>
                            <div class="review-text">
                                <h2>Delia</h2>
                                <h3>10 Desember 2023</h3>
                                <div class="ratting">
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                                <p>
                                    Enak banget, ga boong! Fav banget yang varian Dark Choco mix Tiramisu
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="review-slider-item">
                            <div class="review-img">
                                <img src="img/review-2.jpg" alt="Image">
                            </div>
                            <div class="review-text">
                                <h2>Mahfud</h2>
                                <h3>10 Desember 2023</h3>
                                <div class="ratting">
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                                <p>
                                    Rekomendasi yang Dark Choco Original, favorit saya dan sejuta umat 
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="review-slider-item">
                            <div class="review-img">
                                <img src="img/review-3.jpg" alt="Image">
                            </div>
                            <div class="review-text">
                                <h2>Maya</h2>
                                <h3>9 Desember 2023</h3>
                                <div class="ratting">
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                    <i class="fa fa-star"></i>
                                </div>
                                <p>
                                    SUKAA BANGEETTT ENAAAA!! PINGIN BELI TERUS RASANYA:>
                                </p>
                            </div>
                        </div>
                    </div>
                    <?php
                        include("koneksi.php");
                        // Fetch and display comments from the database
                        $commentSql = "SELECT * FROM comments ORDER BY created_at DESC LIMIT 3";
                        $commentResult = $conn->query($commentSql);

                        if ($commentResult->num_rows > 0) {
                        while ($comment = $commentResult->fetch_assoc()) {
                            echo '
                                    <div class="col-md-6">
                                    <div class="review-slider-item">
                                    <div class="review-img">
                                    <img src="img/default_profile.png" alt="Image">
                                    </div>
                                    <div class="review-text">
                                    <h2>' . $comment['username'] . '</h2>
                                    <h3>' . $comment['created_at'] . '</h3>
                                    <div class="ratting">';
                        // Display stars based on the rating
                        for ($i = 0; $i < $comment['rating']; $i++) {
                            echo '<i class="fa fa-star"></i>';
                        }
                            echo '
                                    </div>
                                    <p>' . $comment['comment_text'] . '</p>
                                    </div>
                                    </div>
                                    </div>
                                ';
                        }
                        } else {
                            
                        }
                        $conn->close();
                    ?>
                </div>
            </div>
        </div>     
        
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
                                <li><a href="#wa">Via WhatsApp</a></li>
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
