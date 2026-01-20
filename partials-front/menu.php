<?php include("config/constants.php") ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- Important to make website responsive -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dapur Cici</title>

    <!-- Link our CSS file -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <!-- Navbar Section Starts Here -->
    <section class="navbar">
        <div class="container">
            <div class="logo">
                <a href="<?php echo SITEURL;?>index.php" title="Logo">
                    <img src="images/logo1.png" alt="Restaurant Logo" class="img-responsive">
                </a>
            </div>

            <div class="menu text-right">
                <ul>
                    <li>
                        <!-- http://localhost/food-order/ -->
                        <a href="<?php SITEURL;?>index.php">Beranda</a>
                    </li>
                    <li>
                        <a href="<?php SITEURL;?>categories.php">Kategori</a>
                    </li>
                    <li>
                        <a href="<?php SITEURL?>foods.php">Menu</a>
                    </li>
                    <li>
                        <a href="contact.php">Kontak</a>
                    </li>
                </ul>
            </div>

            <div class="clearfix"></div>
        </div>
    </section>
    <!-- Navbar Section Ends Here -->