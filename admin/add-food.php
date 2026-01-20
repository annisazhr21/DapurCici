<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Tambah Menu</h1>
        <br>


        <br><br>

        <?php 
            if(isset($_SESSION['upload']))
            {
                echo $_SESSION['upload'];
                unset($_SESSION['upload']);
            }
        ?>

        <form action="" method="POST" enctype="multipart/form-data">
        
            <table class="tbl-30">

                <tr>
                    <td>Nama Menu: </td>
                    <td>
                        <input type="text" name="title" placeholder="Masukan Nama Menu" required>
                    </td>
                </tr>

                <tr>
                    <td>Deskripsi: </td>
                    <td>
                        <textarea name="description" cols="30" rows="5" placeholder="Masukan Deskripsi Menu." required></textarea>
                    </td>
                </tr>

                <tr>
                    <td>Harga: </td>
                    <td>
                        <input type="number" name="price" required>
                    </td>
                </tr>

                <tr>
                    <td>Pilih Gambar: </td>
                    <td>
                        <input type="file" name="image" required>
                    </td>
                </tr>

                <tr>
                    <td>Kategori: </td>
                    <td>
                        <select name="category" required>

                            <?php 
                                //display categories dari Database
                                //1. SQL untuk get active categories dari database
                                $sql = "SELECT * FROM tbl_category WHERE active='Ya'";
                                
                                //Execute qUery
                                $res = mysqli_query($conn, $sql);

                                
                                $count = mysqli_num_rows($res);

                               
                                if($count>0)
                                {
                                    
                                    while($row=mysqli_fetch_assoc($res))
                                    {
                                       
                                        $id = $row['id'];
                                        $title = $row['title'];

                                        ?>

                                        <option value="<?php echo $id; ?>"><?php echo $title; ?></option>

                                        <?php
                                    }
                                }
                                else
                                {
                                    
                                    ?>
                                    <option value="0">Tidak ada kategori</option>
                                    <?php
                                }
                            

                                
                            ?>

                        </select>
                    </td>
                </tr>

                <tr>
                    <td>Populer: </td>
                    <td>
                        <input type="radio" name="featured" value="Ya" required> Ya 
                        <input type="radio" name="featured" value="Tidak"> Tidak
                    </td>
                </tr>

                <tr>
                    <td>Status: </td>
                    <td>
                        <input type="radio" name="active" value="Ya" required> Ya 
                        <input type="radio" name="active" value="Tidak"> Tidak
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Tambah Menu" class="btn-secondary">
                    </td>
                </tr>

            </table>

        </form>

        
        <?php 

            
            if(isset($_POST['submit']))
            {
                
                
                //1. Get  DAta dari Form
                $title = $_POST['title'];
                $description = $_POST['description'];
                $price = $_POST['price'];
                $category = $_POST['category'];

                
                if(isset($_POST['featured']))
                {
                    $featured = $_POST['featured'];
                }
                else
                {
                    $featured = "No"; //SEtDefault Value
                }

                if(isset($_POST['active']))
                {
                    $active = $_POST['active'];
                }
                else
                {
                    $active = "No"; //Set Default Value
                }

                //2. Upload  Image jiaka dipilih
                
                if(isset($_FILES['image']['name']))
                {
                    
                    $image_name = $_FILES['image']['name'];

                    
                    if($image_name!="")
                    {
                        
                        //A. REname Image
                       
                        $ext = end(explode('.', $image_name));

                        
                        $image_name = "Food-Name-".rand(0000,9999).".".$ext; 

                        //B. Upload  Image
                        

                        
                        $src = $_FILES['image']['tmp_name'];

                        
                        $dst = "../images/food/".$image_name;

                        
                        $upload = move_uploaded_file($src, $dst);

                        
                        if($upload==false)
                        {
                            
                            
                            $_SESSION['upload'] = "<div class='error'>Failed to Upload Image.</div>";
                            header('location:'.SITEURL.'admin/add-food.php');
                            
                            die();
                        }

                    }

                }
                else
                {
                    $image_name = ""; 
                }

                //3. Insert ke Database

                
                
                $sql2 = "INSERT INTO tbl_food SET 
                    title = '$title',
                    description = '$description',
                    price = $price,
                    image_name = '$image_name',
                    category_id = $category,
                    featured = '$featured',
                    active = '$active'
                ";

                //Execute  Query
                $res2 = mysqli_query($conn, $sql2);

                
                //4. Redirect ke Manage Food page
                if($res2)
                {
                   echo "<script>alert('Data Berhasil Ditambahkan');window.location='manage-food.php'</script>"; 
                }
                else
                {
                    echo "<script>alert('Data Gagal Ditambahkan');window.location='manage-food.php'</script>"; 
                }

                
            }

        ?>


    </div>
</div>


