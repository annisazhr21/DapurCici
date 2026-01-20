<?php include("partials/menu.php"); ?>

<div class="main-content">
    <div class="wrapper">
        <h2>Edit Menu</h2>

        <br> <br>

        <?php
            // mengambil data darj DB
            if(isset($_GET['id']))
            {
                $id = $_GET['id'];

                // 1. Query
                $sql = "SELECT *FROM tbl_food WHERE id = $id";

                // 2. Execute Query
                $res = mysqli_query($conn, $sql) or die('error'.mysqli_error($conn));

                // 3. Check Query
                if($res == true)
                {
                    $count = mysqli_num_rows($res);

                    if($count == 1)
                    {
                        
                        echo "Menu yang tersedia";

                        $rows = mysqli_fetch_assoc($res);

                        $id = $rows['id'];
                        $title = $rows['title'];
                        $description = $rows['description'];
                        $price = $rows['price'];
                        $current_image = $rows['image_name'];
                        $current_category = $rows['category_id'];
                        $featured = $rows['featured'];
                        $active = $rows['active'];
                    }
                    else
                    {
                        
                        $_SESSION["category-not-found"]= "<div class='failure'>Food not found</div>";
                        
                        header('location:'.SITEURL.'admin/manage-food.php');
                    }
                }
            }
            else
            {
                header('location:'.SITEURL.'admin/manage-food.php');
            }
        ?>

    <form action="" method="POST" enctype="multipart/form-data">
        
        <table class="tbl-30">

            <tr>
                <td>Nama Menu: </td>
                <td>
                    <input type="text" name="title" value="<?php echo $title ?>">
                </td>
            </tr>

            <tr>
                <td>Deskripsi: </td>
                <td>
                    <textarea name="description" cols="30" rows="5" ><?php echo $description ?></textarea>
                </td>
            </tr>

            <tr>
                <td>Harga: </td>
                <td>
                    <input type="number" name="price" value="<?php echo $price ?>">
                </td>
            </tr>

            <tr>
                <td>Gambar Saat Ini</td>
                <td>
                    <?php 
                        if($current_image != "")
                        {
                            ?> 
                            <img src="<?php echo SITEURL?>images/food/<?php echo $current_image?>" alt="" width="100px">
                            <?php 
                        } 
                        else
                        {
                            echo "<div class='failure'>Image Not Added</div>";
                        }
                            
                    ?>
                </td>
            </tr>

            <tr>
                <td>Pilih Gambar: </td>
                <td>
                    <input type="file" name="image">
                </td>
            </tr>

            <tr>
                <td>Kategori: </td>
                <td>
                    <select name="category">
                        <?php
                            // Query
                            $sql2 = "SELECT *FROM tbl_category WHERE active = 'Ya'";
                            // execute Query
                            $res = mysqli_query($conn, $sql2) or die('error'.mysqli_error($conn));
                            // check 
                            if($res == true)
                            {
                                
                                $count = mysqli_num_rows($res);

                                if($count > 0)
                                {
                                    while($rows = mysqli_fetch_assoc($res))
                                    {
                                        $category_title = $rows['title'];
                                        $category_id = $rows['id']; ?>

                                        <option <?php if($current_category==$category_id){echo "selected";} ?> value="<?php echo $category_id; ?>"><?php echo $category_title; ?></option>

                                        <?php
                                    }
                                }
                                else
                                {
                                    echo "<option value='0'>Tidak ada kategori</option>";
                                }
                                
                            }
                        ?>
                    </select>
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
                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                    <input type="hidden" name="current_image" value="<?php echo $current_image; ?>">
                    <input type="submit" name="submit" value="Edit Menu" class="btn-secondary">
                </td>
            </tr>

        </table>

    </form> 
    </div>
</div>

<!-- Here we update the food -->
<?php
    if(isset($_POST['submit']))
    {
        

        // 1. get  details dari form
        $id = $_POST['id'];
        $title = $_POST['title'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $current_image = $_POST['current_image'];
        $category = $_POST['category'];
        $featured = $_POST['featured'];
        $active = $_POST['active'];

        //2. Upload image 
        if(isset($_FILES['image']['name']))
        {
            $image_name= $_FILES['image']['name'];

            if($image_name!="")
            {
                
                $tmp = explode('.', $image_name);
                $ext= end($tmp); 

                // Rename image
                $image_name = "Food-Name-".rand(0000,9999).".".$ext;

                $source_path= $_FILES['image']['tmp_name'];

                $destination_path= "../images/food/".$image_name;

                //  upload image
                $upload = move_uploaded_file($source_path, $destination_path);

                
                if($upload==false)
                {
                    // set message 
                    $_SESSION['upload']= "<div class='failure'>Failed to Update Food Image!</div>";
                    // redirect ke add category page
                    header('location:'.SITEURL.'admin/manage-food.php');
                    // stop process 
                    die();
                }

        
                if($current_image!="")
                {
                    $remove_path= "../images/food/".$current_image;
                    $remove= unlink($remove_path);
                

                    if($remove==false)
                    {
                        
                        $_SESSION['failed-remove']= "<div class='failure'>Failed to Remove Food Image</div>";
                        
                        header('location:'.SITEURL.'admin/manage-food.php');
                        
                        die();
                    }
                }
            } 
            else
            {
                $image_name= $current_image;
            }
        } 
        else
        {
            $image_name= $current_image;
        }

        //4. Update Food di Database
        $sql3 = "UPDATE tbl_food SET 
                title = '$title',
                description = '$description',
                price = $price,
                image_name = '$image_name',
                category_id = '$category',
                featured = '$featured',
                active = '$active'
                WHERE id=$id
                ";

        //5. Execute  SQL Query
        $res3 = mysqli_query($conn, $sql3) or die("error".mysqli_error($conn));

        //6. CHeck 
        if($res3==true)
        {
            echo "<script>alert('Data Berhasil Diedit');window.location='manage-food.php'</script>"; 
        }
        else
        {
          echo "<script>alert('Data Gagal Diedit');window.location='manage-food.php'</script>";
        }
    }
?>

