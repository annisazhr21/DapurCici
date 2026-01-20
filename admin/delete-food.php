<?php 
    
    include('../config/constants.php');

    
    if(isset($_GET['id']) && isset($_GET['image_name']))
    {
        $id = $_GET['id'];
        $image_name = $_GET['image_name'];

        // 1. Remove  image dari folder
        if($image_name != "")
        {
            $path = "../images/food/".$image_name;
            $remove = unlink($path); 

            if($remove == false)
            {
                
                $_SESSION['remove'] = "<div class='failure'> Failed to Remove Food Image </div>";
                 
                header('location:'.SITEURL.'admin/manage-food.php');
                
                die();
            }
        }

        // 2. Query delete data dari database
        $sql = "DELETE FROM tbl_food WHERE id = $id";

        // 3. Execute Query
        $res = mysqli_query($conn, $sql) or die('error'.mysqli_error($conn));

        // 4. Check Query execute atau tidak execute
        if($res)
        {
           echo "<script>alert('Data Berhasil Dihapus');window.location='manage-food.php'</script>"; 
        }
        else
        {
            echo "<script>alert('Data Gagal Dihapus');window.location='manage-food.php'</script>"; 
        }
    }
    else
    {
        
        
        $_SESSION['unauthorize'] = "<div class='success'> Unauthorize Access </div>";
        
        header('location:'.SITEURL.'admin/manage-food.php');
    }

?>

