<?php 

    
    include('../config/constants.php');

    
    if(isset($_GET['id']) && isset($_GET['imagae_name'])){
        // get  value danimage 
        $id= $_GET['id'];
        $image_name= $_GET['imagae_name'];

        // 1. Remove image dari folder
        if($image_name != ""){
            $path= "../images/category/".$image_name;
            $remove= unlink($path);    
            
            
            if($remove==false){
                
                $_SESSION['remove']= "<div class='failure'>Failed to Remove Category Image</div>";
                
                header('location:'.SITEURL.'admin/manage-category.php');
            
                die();
            }
        }

        // 2. delete data dari database
        
        $sql= "DELETE FROM tbl_category WHERE id= $id ";

        
        $res= mysqli_query($conn, $sql) or die('error'.mysqli_error($conn));

        
        if($res==true){
            
            $_SESSION['delete']= "<div class='success'>Category deleted successfully!</div>";
            
            header('location:'.SITEURL.'admin/manage-category.php');
        } else{
            
            $_SESSION['delete']= "<div class='failure'>Failed to delete Category</div>";
            // redirect to Manage category page 
            header('location:'.SITEURL.'admin/manage-category.php');
        }

        
        
    } else{
        
        header('location:'.SITEURL.'admin/manage-category.php');
    }

?>