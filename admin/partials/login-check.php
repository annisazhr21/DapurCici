<?php

    // Authorization - Access Control
    // Check  user is logged in atau tidak
    if(!isset($_SESSION['user'])){
        // jika tidak tampil error message
        $_SESSION['no-login-message']= "<div class='failure text-center'>Please! login to access Admin Panel</div>";
        
        header('location:'.SITEURL.'admin/login.php');
    }

?>