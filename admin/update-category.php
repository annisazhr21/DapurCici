<?php include("partials/menu.php"); ?>

<div class="main-content">
    <div class="wrapper">
        <h2>Update Kategori</h2>

        <br> <br>

        <?php
        // mengambil data dari db & show di fields
            if(isset($_GET['id'])){
                $id= $_GET['id'];

                // sql query
                $sql= "SELECT *FROM tbl_category WHERE id= $id";

                // execute sql query 
                $res= mysqli_query($conn, $sql) or die("error".mysqli_error($conn));

                // check 
                if($res==true){
                    $count= mysqli_num_rows($res);

                    if($count==1){
                        
                        echo "Category Available";
                        
                        $rows= mysqli_fetch_assoc($res);

                        $id= $rows['id'];
                        $title= $rows['title'];
                        $current_image= $rows['image_name'];
                        $featured= $rows['featured'];
                        $active= $rows['active'];

                    } else{
                        
                        $_SESSION["category-not-found"]= "<div class='failure'>Category not  found</div>";
                        
                        header('location:'.SITEURL.'admin/manage-category.php');
                    }
                }
            }
            else
            {
                header('location:'.SITEURL.'admin/manage-category.php');
            }
        ?>

        <form action="" method="POST" enctype="multipart/form-data">
                <table class="tbl-30">
                    <tr>
                        <td>Nama Kategori:</td>
                        <td>
                            <input type="text" name="title" value="<?php echo $title; ?>">
                        </td>
                    </tr>

                    <tr>
                        <td>Gambar Saat Ini</td>

                        <td>
                            <?php 
                                if($current_image != ""){
                                    ?> 
                                    <img src="<?php echo SITEURL?>images/category/<?php echo $current_image?>" alt="" width="100px">
                                    <?php 
                                } else{
                                    echo "<div class='failure'>Tidak ada gambar yang ditambahkan</div>";
                                }
                            
                            ?>
                        </td>
                    </tr>

                    <tr>
                        <td>Pilih Gambar:</td>
                        <td>
                            <input type="file" name="image" >
                        </td>
                    </tr>

                    <tr>
                        <td>Populer:</td>
                        <td>
                            <input <?php if($featured == 'Yes'){echo "checked" ;} ?> type="radio" name="featured" id="featured_yes" value="Ya"> 
                            <label for="featured_yes">Ya</label>

                            <input <?php if($featured == 'No'){echo "checked" ;} ?> type="radio" name="featured" id="featured_no" value="Tidak"> 
                            <label for="featured_no">Tidak</label>
                        </td>
                    </tr>

                    <tr>
                        <td>Status:</td>
                        <td>
                            <input <?php if($active == 'Yes'){echo "checked" ;} ?> type="radio" name="active" id="active_yes" value="Ya"> 
                            <label for="active_yes">Ya</label>

                            <input <?php if($active == 'No'){echo "checked" ;} ?> type="radio" name="active" id="active_no" value="Tidak"> 
                            <label for="active_no">Tidak</label>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2">
                            <input type="hidden" name="current_image" value="<?php echo $current_image; ?>">
                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                            <input type="submit" name="submit" value="Edit Kategori" class="btn-secondary">
                        </td>
                    </tr>
                </table>                       
        </form>
    </div>
</div>

<!-- Now update the data -->

<?php 
    if(isset($_POST['submit'])){
        // 1. get values dari form
        $id= $_POST['id'];
        $title= $_POST['title'];
        $current_image= $_POST['current_image'];
        $featured= $_POST['featured'];
        $active= $_POST['active'];

        // 2. update image
        if(isset($_FILES['image']['name'])){
            $image_name= $_FILES['image']['name'];

            if($image_name!=""){
                
                $ext= end(explode('.', $image_name)); 

                // Rename  image
                $image_name= "Food_Category_".$title."_".rand(0, 999).".".$ext; 

                $source_path= $_FILES['image']['tmp_name'];

                $destination_path= "../images/category/".$image_name;

                // final upload image
                $upload= move_uploaded_file($source_path, $destination_path);

                
                if($upload==false){
                    // set message 
                    $_SESSION['upload']= "<div class='failure'>Failed to Update Image!</div>";
                    // redirect ke add category page
                    header('location:'.SITEURL.'admin/manage-category.php');
                    // stop  process 
                    die();
                }

                
                if($current_image!=""){
                    $remove_path= "../images/category/".$current_image;
                    $remove= unlink($remove_path);    
                
                    
                    if($remove==false){
                       
                        $_SESSION['failed-remove']= "<div class='failure'>Failed to Remove Category Image</div>";
                         
                        header('location:'.SITEURL.'admin/manage-category.php');
                        
                        die();
                    }
                }
                
            } else{
                $image_name= $current_image;
            }
        } else{
            $image_name= $current_image;
        }

        // 3. update database
        $sql2= "UPDATE tbl_category 
                SET title= '$title',
                image_name = '$image_name',
                featured= '$featured',
                active= '$active' 
                WHERE id= $id ";

        $res2= mysqli_query($conn, $sql2) or die("error".mysqli_error($conn));

        if($res2==true){
            echo "<script>alert('Kategori berhasil di edit');window.location='manage-category.php'</script>";
        } else{
            echo "<script>alert('Kategori gagal di edit');window.location='manage-category.php'</script>";
        }

        // 4. Redirect ke category 

    }

?>

