<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h2>Tambah Kategori</h2>   
        
        <br>

        <?php 
            if(isset($_SESSION['add'])){
                echo $_SESSION['add'];
                unset($_SESSION['add']);
            }

            if(isset($_SESSION['upload'])){
                echo $_SESSION['upload'];
                unset($_SESSION['upload']);
            }
        ?>
        
        <br>

        <!-- Add category starts here -->
            <form action="" method="POST" enctype="multipart/form-data">
                <table class="tbl-30">
                    <tr>
                        <td>Nama Kategori:</td>
                        <td>
                            <input type="text" name="title" placeholder="Masukkan nama" required>
                        </td>
                    </tr>

                    <tr>
                        <td>Pilih Gambar:</td>
                        <td>
                            <input type="file" name="image" required>
                        </td>
                    </tr>

                    <tr>
                        <td>Populer:</td>
                        <td>
                            <input type="radio" name="featured" id="featured_yes" value="Ya" required> 
                            <label for="featured_yes">Ya</label>

                            <input type="radio" name="featured" id="featured_no" value="Tidak"> 
                            <label for="featured_no">Tidak</label>
                        </td>
                    </tr>

                    <tr>
                        <td>Status:</td>
                        <td>
                            <input type="radio" name="active" id="active_yes" value="Ya" required> 
                            <label for="active_yes">Ya</label>

                            <input type="radio" name="active" id="active_no" value="Tidak"> 
                            <label for="active_no">Tidak</label>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2">
                            <input type="submit" name="submit" value="Tambah Kategori" class="btn-secondary">
                        </td>
                    </tr>
                </table>
            </form>
        <!-- Add category ends here -->

    </div>
</div>



<?php 


    if(isset($_POST['submit'])){
        // 1. get value dari category form
        $title= $_POST['title'];


        if(isset($_POST['featured'])){
            // get value dari form
            $featured= $_POST['featured'];
        } else{
            //default value 
            $featured= "No";
        }

        
        if(isset($_POST['active'])){
            // get value dari form
            $active= $_POST['active'];
        } else{
            //default value 
            $active= "No";
        }

       
       //periksa apakah gambar dipilih atau tidak dan atur nilai untuk nama gambar yang sesuai
            if(isset($_FILES['image']['name'])){
                // image upload 
                $image_name= $_FILES['image']['name'];

                if($image_name != ""){
                    
                    $ext= end(explode('.', $image_name)); 

                    // Rename  image
                    $image_name= "Food_Category_".$title."_".rand(0, 999).".".$ext; 

                    $source_path= $_FILES['image']['tmp_name'];

                    $destination_path= "../images/category/".$image_name;

                    // final upload  image
                    $upload= move_uploaded_file($source_path, $destination_path);

                    
                    if($upload==false){
                        // set message 
                        $_SESSION['upload']= "<div class='failure'>Failed to Upload Image!</div>";
                        
                        header('location:'.SITEURL.'admin/add-category.php');
                        
                        die();
                    }
                }   
            } else{
                
                $image_name= "";
            }

        // 2. SQL query untuk save data di database 
        $sql= "INSERT INTO tbl_category SET
                title='$title',
                image_name='$image_name',
                featured='$featured',
                active='$active'
                ";
        
        // 3. Execute query and save data in di database
        $res= mysqli_query($conn, $sql) or die('error'.mysqli_error($conn));


        // 4. periksa apakah (Query dieksekusi) data dimasukkan atau tidak dan diaplay pesan yang sesuai
        if($res==true){
            echo "<script>alert('Kategori berhasil ditambahkan');window.location='manage-category.php'</script>";
        } else{
           echo "<script>alert('Kategori gagal ditambahkan');window.location='manage-category.php'</script>";
        }
    }

?>