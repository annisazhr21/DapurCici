<?php include('partials/menu.php'); ?>

        <!-- Main Content Section starts  -->
        <section class="main-content">
            <div class="wrapper">
                <h1>Beranda</h1> <br>

                <?php
                    if(isset($_SESSION['login'])){  
                        echo $_SESSION['login'];
                        unset($_SESSION['login']); 
                    }
                ?>
                
                <br>
                
                <div class="col-4 text-center">                    
                    <?php
                        $sql = "SELECT *FROM tbl_category ";
                        $res = mysqli_query($conn, $sql) or die('error'.mysqli_error($conn));
                        $count = mysqli_num_rows($res);
                    ?>
                    <h1><?php echo $count; ?></h1>
                    <br/>
                    Kategori
                </div>

                <div class="col-4 text-center">
                    <?php
                        $sql = "SELECT *FROM tbl_food";
                        $res = mysqli_query($conn, $sql) or die('error'.mysqli_error($conn));
                        $count = mysqli_num_rows($res);
                    ?>
                    <h1><?php echo $count; ?></h1>
                    <br/>
                    Menu
                </div>
                
                <div class="col-4 text-center">
                    <?php
                        $sql = "SELECT *FROM tbl_order";
                        $res = mysqli_query($conn, $sql) or die('error'.mysqli_error($conn));
                        $count = mysqli_num_rows($res);
                    ?>
                    <h1><?php echo $count; ?></h1>
                    <br/>
                    Total Pesanan
                </div>
                
                <div class="col-4 text-center">
                    <?php
                        // SQL Query  Get Total pemasukan
                        
                        $sql = "SELECT SUM(total) AS Total FROM tbl_order WHERE status='Delivered'";

                        //Execute the Query
                        $res = mysqli_query($conn, $sql);

                        //Get  Value
                        $row5 = mysqli_fetch_assoc($res);
                        
                        //Get Total pemasukan
                        $total_revenue = $row5['Total'];
                    ?>
                    <h1>Rp.<?php echo $total_revenue; ?></h1>
                    <br/>
                    Pemasukan Penjualan
                </div>

            </div>  
            <div class="clearfix"></div>
            
        </section>
        <!-- Main Content Section ends  -->

