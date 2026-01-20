<?php 
    
    include('../config/constants.php');

    // session destroy
    session_destroy(); 

    // redirect ke login page
    header('location:'.SITEURL.'admin/login.php');

?>