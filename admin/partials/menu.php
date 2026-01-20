<?php 
    include('../config/constants.php'); 
    include('login-check.php');
?>

<html>
    <head>
        <title>Dapur Cici</title>

        <!-- Link CSS file -->
        <link rel="stylesheet" href="../css/admin.css">
    </head>

    <body>
        
        <!-- Menu Section starts  -->
        <div class="header">
            <nav>
                <h2 class="logo"><a href="index.php">Admin<span>Panel</span> </a></h2>
                <ul>
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="manage-category.php">Kategori</a></li>
                    <li><a href="manage-food.php">Menu</a></li>
                    <li><a href="manage-order.php">Pesanan</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
        <!-- Menu Section ends  -->