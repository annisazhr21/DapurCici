<?php include('partials/menu.php') ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Edit Pesanan</h1>

        <?php        
            if(isset($_GET['id']))
            {
                $id = $_GET['id'];

                // 1. query
                $sql = "SELECT *FROM tbl_order WHERE id = $id";
                // 2. execute query
                $res = mysqli_query($conn, $sql) or die('error'.mysqli_error($conn));
                // 3. check query 
                if($res == true)
                {
                    
                    $count = mysqli_num_rows($res);
                    
                    if($count == 1)
                    {
                        
                        $row = mysqli_fetch_assoc($res);
                        
                        $food = $row['food'];
                        $price = $row['price'];
                        $qty = $row['qty'];
                        $status = $row['status'];
                        $customer_name = $row['customer_name'];
                        $customer_contact = $row['customer_contact'];
                        $customer_email = $row['customer_email'];
                        $customer_address= $row['customer_address'];
                    }
                    else
                    {
                        
                        header('location:'.SITEURL.'admin/manage-order.php');
                    }
                }
            }
            else
            {
                //REdirect ke Manage ORder PAge
                header('location:'.SITEURL.'admin/manage-order.php');
            }        
        ?>

        <form action="" method="POST">
            <table class="tbl-30">
                <br>
                <tr>
                    <td>Nama Menu</td>
                    <td><strong><?php echo $food ?></strong></td>
                </tr>

                <tr>
                    <td>Harga</td>
                    <td>
                        <b><?php echo "Rp.".$price ?></b>
                    </td>
                </tr>

                <tr>
                    <td>Jumlah</td>
                    <td>
                        <input type="number" name="qty" value="<?php echo $qty ?>">
                    </td>    
                </tr>

                <tr>
                    <td>Status</td>
                    <td>
                        <select name="status">
                            <option <?php if($status == 'Ordered'){ echo "Selected"; } ?> value="Ordered">Ordered</option>
                            <option <?php if($status == 'On Delivery'){ echo "Selected"; } ?>value="On Delivery">On-Delivery</option>
                            <option <?php if($status == 'Delivered'){ echo "Selected"; } ?>value="Delivered">Delivered</option>
                            <option <?php if($status == 'Cancelled'){ echo "Selected"; } ?>value="Cancelled">Cancelled</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td>Nama Customer: </td>
                    <td>
                        <b><?php echo $customer_name; ?></b>
                    </td>
                </tr>

                <tr>
                    <td>Kontak Customer: </td>
                    <td>
                        <b><?php echo $customer_contact; ?></b>
                    </td>
                </tr>

                <tr>
                    <td>Email Customer: </td>
                    <td>
                        <b><?php echo $customer_email; ?></b>
                    </td>
                </tr>

                <tr>
                    <td>Alamat Customer: </td>
                    <td>
                        <b><?php echo $customer_address; ?></b>
                    </td>
                </tr>

                <tr>
                    <td clospan="2">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="hidden" name="price" value="<?php echo $price; ?>">
                        <input type="hidden" name="customer_name" value="<?php echo $customer_name; ?>">
                        <input type="hidden" name="customer_contact" value="<?php echo $customer_contact; ?>">
                        <input type="hidden" name="customer_email" value="<?php echo $customer_email; ?>">
                        <textarea hidden name="customer_address" cols="30" rows="5"><?php echo $customer_address; ?></textarea>

                        <input type="submit" name="submit" value="Edit Pesanan" class="btn-secondary">
                    </td>
                </tr>
            </table>
        </form>

        <?php 
             if(isset($_POST['submit']))
             {
                // get data data users Input
                $id = $_POST['id'];
                $price = $_POST['price'];
                $qty = $_POST['qty'];
                $total = $price * $qty; // total 
                $status = $_POST['status'];

                //Update Values
                $sql2 = "UPDATE tbl_order SET 
                    qty = $qty,
                    total = $total,
                    status = '$status'
                    WHERE id = $id
                ";

                //Execute Query
                $res2 = mysqli_query($conn, $sql2) or die('error'.mysqli_error($conn));

                
                if($res2==true)
                {
                    echo "<script>alert('Status pesanan berhasil di edit');window.location='manage-order.php'</script>";
                }
                else
                {
                    echo "<script>alert('Status pesanan  gagal di edit');window.location='manage-order.php'</script>";
                }
            }         
        ?>

    </div>
</div>
