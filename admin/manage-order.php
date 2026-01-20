<?php include("partials/menu.php"); ?>

        <!-- Main Content Section starts  -->
        <section class="main-content">
            <div class="wrapper">
                <h1>Manage Pesanan</h1>              

                <br>

                <?php 
                    if(isset($_SESSION['update']))
                    {
                        echo $_SESSION['update'];
                        unset($_SESSION['update']);
                    }
                ?>
                
                <table class="tbl-full">
                    <tr>
                        <th>No</th>
                        <th>Nama Pesanan</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Tanggal Pesanan</th>
                        <th>Status</th>
                        <th>Nama Pemesan</th>
                        <th>Kontak</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th></th>
                    </tr>

                    <?php
                        // 1. query
                        $sql = "SELECT *FROM tbl_order ORDER BY id DESC"; 
                        // 2. execute query
                        $res = mysqli_query($conn, $sql) or die('error'.mysqli_error($conn));
                        // 3. check query 
                        if($res == true)
                        {
                            
                            $count = mysqli_num_rows($res);
                            $sn = 1;
                            
                            if($count>0)
                            {
                                // order tampil
                                while($row = mysqli_fetch_assoc($res))
                                {
                                    //Get order details
                                    $id = $row['id'];
                                    $food = $row['food'];
                                    $price = $row['price'];
                                    $qty = $row['qty'];
                                    $total = $row['total'];
                                    $order_date = $row['order_date'];
                                    $status = $row['status'];
                                    $customer_name = $row['customer_name'];
                                    $customer_contact = $row['customer_contact'];
                                    $customer_email = $row['customer_email'];
                                    $customer_address = $row['customer_address'];
                                    ?> <!-- PHP breaks -->
                                    <tr>
                                        <td><?php echo $sn++?></td>
                                        <td><?php echo $food?></td>
                                        <td>Rp.<?php echo $price?></td>
                                        <td><?php echo $qty?></td>
                                        <td>Rp.<?php echo $total?></td>
                                        <td><?php echo $order_date?></td>
                                        <td>
                                            <?php 
                                                // Ordered, On Delivery, Delivered, Cancelled

                                                if($status=="Ordered")
                                                {
                                                    echo "<label>$status</label>";
                                                }
                                                elseif($status=="On Delivery")
                                                {
                                                    echo "<label style='color: orange;'><b>$status</b></label>";
                                                }
                                                elseif($status=="Delivered")
                                                {
                                                    echo "<label style='color: green;'><b>$status</b></label>";
                                                }
                                                elseif($status=="Cancelled")
                                                {
                                                    echo "<label style='color: red;'><b>$status</b></label>";
                                                }
                                            ?>
                                        </td>
                                        <td><?php echo $customer_name?></td>
                                        <td><?php echo $customer_contact?></td>
                                        <td><?php echo $customer_email?></td>
                                        <td><?php echo $customer_address?></td>
                                        <td>
                                            <a href="<?php echo SITEURL;?>admin/update-order.php?id=<?php echo $id ?>" class="btn-secondary">Edit</a>                                      
                                        </td>
                                    </tr>
                                    <?php // <!-- PHP starts -->
                                } 
                            }
                            else
                            {
                                // order tidak tampil
                                echo "<tr><td colspan='12' class='error'>Orders not Available</td></tr>";
                            }
                        }
                    ?>                   
                </table>

            </div>  
            <div class="clearfix"></div>
            
        </section>
        <!-- Main Content Section ends  -->
